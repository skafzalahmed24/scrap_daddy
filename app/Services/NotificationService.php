<?php

namespace App\Services;

use App\Models\CustomerNotification;
use App\Models\Order;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * One place that tells the customer about their orders: saves it in the notification list (bell + badge on the
 * website and the app) and sends a push to their phone. Every call is safe: a failure here never breaks an order.
 */
class NotificationService
{
    public static function ref(Order $order): string
    {
        return '#ORD-' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT);
    }

    private static function when(Order $order): string
    {
        $date = $order->pickup_date ? Carbon::parse($order->pickup_date)->format('d M Y') : '';

        return trim($date . ($order->pickup_time ? ', ' . $order->pickup_time : ''));
    }

    /** Saves the notification and pushes it (the push runs after the response is sent). */
    public static function notify(?string $userUuid, string $type, string $title, string $body, ?Order $order = null): void
    {
        if (!$userUuid) {
            return;
        }
        try {
            $n = CustomerNotification::create([
                'user_uuid' => $userUuid, 'type' => $type, 'title' => $title, 'body' => $body, 'order_id' => $order?->id,
            ]);
            Log::info('Push: notification #' . $n->id . ' (' . $type . ') saved for user ' . $userUuid . (FcmService::enabled() ? ' - sending push' : ' - push is OFF: ' . FcmService::whyOff()));
            if (FcmService::enabled()) {
                $data = ['type' => $type, 'notification_id' => (string) $n->id, 'order_id' => (string) ($order?->id ?? '')];
                app()->terminating(fn () => FcmService::toUser($userUuid, $title, $body, $data));
            }
        } catch (\Throwable $e) {
            Log::warning('Notification error: ' . $e->getMessage());
        }
    }

    public static function orderBooked(Order $order): void
    {
        self::notify($order->user_uuid, 'order_booked', 'Pickup booked',
            self::ref($order) . ' is booked for ' . self::when($order) . '. Our team will confirm it shortly.', $order);
    }

    /** The status changed (admin action or cancellation): tell the customer, once per real change. */
    public static function orderStatusChanged(Order $order, ?string $oldStatus = null): void
    {
        if ($oldStatus !== null && $oldStatus === $order->status) {
            return;
        }
        $ref = self::ref($order);
        [$title, $body] = match ($order->status) {
            'accepted' => ['Pickup confirmed', "{$ref} is confirmed. Our team will arrive on " . self::when($order) . '.'],
            'assigned' => ['Pickup team assigned', "A team is assigned to {$ref}. Expected: " . self::when($order) . '.'],
            'completed' => ['Pickup completed', "{$ref} is completed. Thank you for choosing Scrap Daddy!"],
            'cancelled' => ['Pickup cancelled', "{$ref} has been cancelled. Contact us if this was not expected."],
            'rejected' => ['Pickup could not be accepted', "We are sorry, {$ref} could not be accepted. Please contact us."],
            default => ['Pickup update', "{$ref} is now " . str_replace('_', ' ', (string) $order->status) . '.'],
        };
        self::notify($order->user_uuid, 'order_' . $order->status, $title, $body, $order);
    }

    public static function paymentReceived(Order $order, float $amount, bool $fullyPaid): void
    {
        $money = 'Rs ' . rtrim(rtrim(number_format($amount, 2, '.', ''), '0'), '.');
        self::notify(
            $order->user_uuid,
            $fullyPaid ? 'payment_completed' : 'payment_received',
            $fullyPaid ? 'Payment complete' : 'Payment received',
            $fullyPaid
                ? "We received {$money} for " . self::ref($order) . '. Your payment is complete.'
                : "We received {$money} for " . self::ref($order) . '. The balance is due after pickup.',
            $order
        );
    }
}
