<?php

namespace App\Traits;

use App\Services\NotificationService;

trait HasNotifications
{
    /**
     * Send notification to related user
     */
    public function notifyUser($type, $title, $message, $data = [])
    {
        if (method_exists($this, 'user') && $user = $this->user) {
            $notificationService = app(NotificationService::class);
            return $notificationService->sendNotification($user, $type, $title, $message, $data);
        }
        
        return false;
    }

    /**
     * Notify multiple users
     */
    public function notifyUsers($users, $type, $title, $message, $data = [])
    {
        $notificationService = app(NotificationService::class);
        $results = [];
        
        foreach ($users as $user) {
            $results[] = $notificationService->sendNotification($user, $type, $title, $message, $data);
        }
        
        return $results;
    }
}