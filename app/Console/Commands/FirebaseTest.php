<?php

namespace App\Console\Commands;

use App\Models\CustomerNotification;
use App\Models\DeviceToken;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Console\Command;

/**
 * php artisan firebase:test 9876543210
 * Sends one test notification to that customer (saved in their bell list AND pushed to their phone) and explains every step.
 * It does not touch any order.
 */
class FirebaseTest extends Command
{
    protected $signature = 'firebase:test {phone : the customer phone number (10 digits)}';

    protected $description = 'Send a test notification + push to one customer and show why it did or did not arrive';

    public function handle(): int
    {
        $digits = preg_replace('/\D/', '', (string) $this->argument('phone'));
        $digits = substr($digits, -10);
        $user = User::where('phone_number', 'like', '%' . $digits)->first();
        if (!$user) {
            $this->error("No customer with phone ending {$digits}.");

            return self::FAILURE;
        }
        $this->line("Customer: {$user->full_name} ({$user->phone_number})");

        $off = FcmService::whyOff();
        $this->line('Push switch : ' . ($off ? "OFF - {$off}" : 'ON'));
        $devices = DeviceToken::where('user_uuid', $user->uuid)->count();
        $this->line("Phones      : {$devices} registered" . ($devices ? '' : '  <- none: log in on the new app, allow notifications, open Home once'));

        $n = CustomerNotification::create([
            'user_uuid' => $user->uuid, 'type' => 'test', 'title' => 'Test notification',
            'body' => 'If you can read this on your phone, push works. - Scrap Daddy',
        ]);
        $this->line("In-app list : saved (notification #{$n->id}) - check the bell in the app / website");

        $r = FcmService::toUser($user->uuid, 'Test notification', 'If you can read this on your phone, push works. - Scrap Daddy', ['type' => 'test', 'notification_id' => (string) $n->id, 'order_id' => '']);
        $this->line("Push result : {$r['sent']} of {$r['devices']} phone(s) accepted by Google");
        foreach ($r['errors'] as $e) {
            $this->warn(' - ' . $e);
        }

        return $r['sent'] > 0 ? self::SUCCESS : self::FAILURE;
    }
}
