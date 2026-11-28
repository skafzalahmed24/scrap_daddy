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

    /** Sends one push to every device of the customer. Never throws. */
    public static function toUser(string $userUuid, string $title, string $body, array $data = []): void
    {
        if (!self::enabled()) {
            return;
        }
        try {
            $token = self::accessToken();
            if (!$token) {
                return;
            }
            $project = env('FIREBASE_PROJECT_ID');
            foreach (DeviceToken::where('user_uuid', $userUuid)->get() as $device) {
                $res = Http::withToken($token)->timeout(10)->post("https://fcm.googleapis.com/v1/projects/{$project}/messages:send", [
                    'message' => [
                        'token' => $device->token,
                        // a "data" message: the app builds the notification itself (also when closed) and opens the right order on tap
                        'data' => array_map('strval', $data + ['title' => $title, 'body' => $body]),
                        'android' => ['priority' => 'HIGH'],
                    ],
                ]);
                // a phone that uninstalled the app: forget its token
                if ($res->status() === 404 || str_contains((string) $res->body(), 'UNREGISTERED')) {
                    $device->delete();
                } elseif (!$res->successful()) {
                    Log::warning('FCM send failed', ['status' => $res->status(), 'body' => $res->body()]);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('FCM error: ' . $e->getMessage());
        }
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
