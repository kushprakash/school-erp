<?php

namespace App\Services;

use App\Models\MobileDeviceToken;
use App\Models\NotificationLog;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;

class MobileNotificationService
{
    /**
     * Create an in-app NotificationLog entry and dispatch FCM push notification if configured.
     */
    public function notify(
        int $branchId,
        string $receiverType,
        int $receiverId,
        string $title,
        string $message,
        array $dataPayload = [],
        ?int $senderId = null,
        ?int $schoolId = null
    ): NotificationLog {
        $log = NotificationLog::create([
            'branch_id' => $branchId,
            'sender_id' => $senderId,
            'receiver_type' => $receiverType,
            'receiver_id' => $receiverId,
            'title' => $title,
            'message' => $message,
            'status' => 'unread',
        ]);

        try {
            $this->sendFcmPush($receiverType, $receiverId, $title, $message, $dataPayload, $schoolId);
        } catch (\Throwable) {
            // Never block ERP workflow if FCM is not configured or unreachable
        }

        return $log;
    }

    public function sendFcmPush(
        string $receiverType,
        int $receiverId,
        string $title,
        string $message,
        array $dataPayload = [],
        ?int $schoolId = null
    ): void {
        MobileDeviceToken::ensureTableExists();

        $tokens = MobileDeviceToken::where('user_role', $receiverType)
            ->where('user_ref_id', $receiverId)
            ->where('is_active', true)
            ->pluck('device_token')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($tokens)) {
            return;
        }

        $serverKey = env('FCM_SERVER_KEY', '');
        if ($serverKey === '' && $schoolId) {
            $serverKey = (string) Setting::where('school_id', $schoolId)
                ->where('key_name', 'fcm_server_key')
                ->value('key_value');
        }

        if ($serverKey === '') {
            return;
        }

        Http::timeout(4)
            ->withHeaders([
                'Authorization' => 'key=' . $serverKey,
                'Content-Type' => 'application/json',
            ])
            ->post('https://fcm.googleapis.com/fcm/send', [
                'registration_ids' => $tokens,
                'notification' => [
                    'title' => $title,
                    'body' => $message,
                    'sound' => 'default',
                ],
                'data' => array_merge($dataPayload, [
                    'title' => $title,
                    'body' => $message,
                ]),
            ]);
    }
}

