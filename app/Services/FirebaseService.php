<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FirebaseService
{
    protected $messaging;

    /** Key file used before FIREBASE_CREDENTIALS was shared; kept as the fallback so push never stops. */
    public const FALLBACK_CREDENTIALS = 'app/firebase/gig-ctd-app.json';

    public function __construct()
    {
        $firebase = (new Factory)
            ->withServiceAccount(self::credentialsPath());

        $this->messaging = $firebase->createMessaging();
    }

    /**
     * Same key file as Google sign-in and the chat token (FIREBASE_CREDENTIALS, relative paths
     * from the project folder like kreait/laravel-firebase), or the old storage file when that
     * setting is empty or points to a file that isn't there.
     */
    public static function credentialsPath(): string
    {
        $configured = trim((string) config('firebase.projects.app.credentials', ''));

        if ($configured !== '' && ! str_starts_with($configured, '{')) {
            $path = str_starts_with($configured, '/') || str_contains($configured, ':\\')
                ? $configured
                : base_path($configured);

            if (is_file($path)) {
                return $path;
            }
        }

        return storage_path(self::FALLBACK_CREDENTIALS);
    }

    public function sendNotificationToToken($deviceToken, $title, $body, $data = [])
    {
        $message = CloudMessage::withTarget('token', $deviceToken)
            ->withNotification(Notification::create($title, $body))
            ->withData($data);

        return $this->messaging->send($message);
    }
}

