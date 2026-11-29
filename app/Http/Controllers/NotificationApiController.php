<?php

namespace App\Http\Controllers;

use App\Models\CustomerNotification;
use App\Models\DeviceToken;
use Illuminate\Http\Request;

/** The customer's notification list (bell + badge), mark-as-read, and push-token registration. Used by the website and the app. */
class NotificationApiController extends Controller
{
    private function unread(string $uuid): int
    {
        return CustomerNotification::where('user_uuid', $uuid)->whereNull('read_at')->count();
    }

    public function index(Request $request)
    {
        $uuid = $request->user()->uuid;
        // paged like the other lists: min = how many to skip, max = page size (the list keeps growing day by day)
        $min = max(0, (int) $request->input('min', 0));
        $max = min(50, max(1, (int) $request->input('max', 20)));
        $base = CustomerNotification::where('user_uuid', $uuid);
        $total = (clone $base)->count();
        $rows = $base->latest('id')->skip($min)->take($max)->get()->map->toApi()->values();

        return response()->json(['status' => 1, 'message' => 'OK', 'data' => ['notifications' => $rows, 'count' => $total, 'unread_count' => $this->unread($uuid)]]);
    }

    public function unreadCount(Request $request)
    {
        return response()->json(['status' => 1, 'message' => 'OK', 'data' => ['unread_count' => $this->unread($request->user()->uuid)]]);
    }

    /** One notification (id) as read. */
    public function read(Request $request)
    {
        $uuid = $request->user()->uuid;
        CustomerNotification::where('user_uuid', $uuid)->where('id', (int) $request->input('id'))->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json(['status' => 1, 'message' => 'Marked as read', 'data' => ['unread_count' => $this->unread($uuid)]]);
    }

    public function readAll(Request $request)
    {
        $uuid = $request->user()->uuid;
        CustomerNotification::where('user_uuid', $uuid)->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json(['status' => 1, 'message' => 'All marked as read', 'data' => ['unread_count' => 0]]);
    }

    /** The phone sends its Firebase token after login so push notifications can reach it. */
    public function registerDevice(Request $request)
    {
        $data = $request->validate(['token' => 'required|string|max:512', 'platform' => 'nullable|string|max:20']);
        \Illuminate\Support\Facades\Log::info('Push: phone registered for user ' . $request->user()->uuid);
        DeviceToken::updateOrCreate(['token' => $data['token']], ['user_uuid' => $request->user()->uuid, 'platform' => $data['platform'] ?? 'android']);

        return response()->json(['status' => 1, 'message' => 'Device registered']);
    }

    public function unregisterDevice(Request $request)
    {
        DeviceToken::where('user_uuid', $request->user()->uuid)->where('token', (string) $request->input('token'))->delete();

        return response()->json(['status' => 1, 'message' => 'Device removed']);
    }
}
