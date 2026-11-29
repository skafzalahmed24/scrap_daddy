<?php

namespace App\Services;

use App\Models\DeviceToken;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Push notifications through Firebase Cloud Messaging (HTTP v1).
 *
 * Needs, in .env (never in git):
 *   FIREBASE_ENABLED=true
 *   FIREBASE_PROJECT_ID=<project id from the Firebase console>
 *   FIREBASE_CREDENTIALS=<full path to the service-account JSON file, kept outside public/>
 * Without them nothing is sent (the in-app notification list still works).
 *
 * Every step writes a line to storage/logs/laravel.log that starts with "Push:", so it is easy to see why a phone did not get one.
 */
class FcmService
{
    public static function enabled(): bool
    {
        return filter_var(env('FIREBASE_ENABLED', false), FILTER_VALIDATE_BOOLEAN)
            && filled(env('FIREBASE_PROJECT_ID'))
            && filled(env('FIREBASE_CREDENTIALS'))
            && is_file((string) env('FIREBASE_CREDENTIALS'));
    }

    /** Why push is off (for the log and the test command). */
    public static function whyOff(): ?string
    {
        if (!filter_var(env('FIREBASE_ENABLED', false), FILTER_VALIDATE_BOOLEAN)) {
            return 'FIREBASE_ENABLED is not true';
        }
        if (!filled(env('FIREBASE_PROJECT_ID'))) {
            return 'FIREBASE_PROJECT_ID is empty';
        }
        if (!filled(env('FIREBASE_CREDENTIALS'))) {
            return 'FIREBASE_CREDENTIALS is empty';
        }
        if (!is_file((string) env('FIREBASE_CREDENTIALS'))) {
            return 'FIREBASE_CREDENTIALS file not found: ' . env('FIREBASE_CREDENTIALS');
        }

        return null;
    }

    /**
     * Sends one push to every device of the customer. Never throws.
     *
     * @return array{devices:int, sent:int, errors:array<int,string>}
     */
    public static function toUser(string $userUuid, string $title, string $body, array $data = []): array
    {
        $result = ['devices' => 0, 'sent' => 0, 'errors' => []];

        if (!self::enabled()) {
            $result['errors'][] = 'Push is off: ' . self::whyOff();
            Log::info('Push: skipped - ' . self::whyOff());

            return $result;
        }
        try {
            $devices = DeviceToken::where('user_uuid', $userUuid)->get();
            $result['devices'] = $devices->count();
            if ($devices->isEmpty()) {
                $result['errors'][] = 'This customer has no registered phone (they must log in on the new app, allow notifications and open Home once)';
                Log::info('Push: no registered phone for user ' . $userUuid);

                return $result;
            }

            $token = self::accessToken();
            if (!$token) {
                $result['errors'][] = 'Google refused the service-account key (check FIREBASE_CREDENTIALS and the project)';
                Log::warning('Push: could not get a Google access token');

                return $result;
            }

            $project = env('FIREBASE_PROJECT_ID');
            foreach ($devices as $device) {
                $res = Http::withToken($token)->timeout(10)->post("https://fcm.googleapis.com/v1/projects/{$project}/messages:send", [
                    'message' => [
                        'token' => $device->token,
                        // a "data" message: the app builds the notification itself (also when closed) and opens the right order on tap
                        'data' => array_map('strval', $data + ['title' => $title, 'body' => $body]),
                        'android' => ['priority' => 'HIGH'],
                    ],
                ]);
                if ($res->successful()) {
                    $result['sent']++;
                    Log::info('Push: sent to device #' . $device->id . ' of user ' . $userUuid);
                } elseif ($res->status() === 404 || str_contains((string) $res->body(), 'UNREGISTERED')) {
                    // a phone that uninstalled the app: forget its token
                    $device->delete();
                    $result['errors'][] = 'Device #' . $device->id . ' was uninstalled / unregistered (removed)';
                    Log::info('Push: removed unregistered device #' . $device->id);
                } else {
                    $result['errors'][] = 'Google answered ' . $res->status() . ': ' . substr($res->body(), 0, 200);
                    Log::warning('Push: FCM send failed', ['status' => $res->status(), 'body' => $res->body()]);
                }
            }
        } catch (\Throwable $e) {
            $result['errors'][] = $e->getMessage();
            Log::warning('Push: error - ' . $e->getMessage());
        }

        return $result;
    }

    /** OAuth2 access token from the service account (cached for about 55 minutes). */
    private static function accessToken(): ?string
    {
        return Cache::remember('fcm_access_token', 3300, function () {
            $key = json_decode((string) file_get_contents((string) env('FIREBASE_CREDENTIALS')), true);
            if (!is_array($key) || empty($key['private_key']) || empty($key['client_email'])) {
                return null;
            }
            $now = time();
            $b64 = fn ($s) => rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
            $header = $b64(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
            $claims = $b64(json_encode([
                'iss' => $key['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud' => 'https://oauth2.googleapis.com/token',
                'iat' => $now,
                'exp' => $now + 3600,
            ]));
            openssl_sign("$header.$claims", $signature, $key['private_key'], OPENSSL_ALGO_SHA256);
            $res = Http::asForm()->timeout(10)->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => "$header.$claims." . $b64($signature),
            ]);

            return $res->successful() ? $res->json('access_token') : null;
        });
    }
}
