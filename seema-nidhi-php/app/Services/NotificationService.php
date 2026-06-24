<?php

namespace App\Services;

use App\Models\Notification as NotificationModel;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public static function send(User $user, string $title, string $body, string $event = 'GENERAL', array $channels = ['inapp']): void
    {
        foreach ($channels as $ch) {
            NotificationModel::create([
                'user_id' => $user->id,
                'channel' => $ch,
                'title'   => $title,
                'body'    => $body,
                'event'   => $event,
                'sent_at' => now(),
            ]);

            // Stub for external dispatch
            if ($ch === 'sms')      Log::info("[SMS] $user->mobile_number: $title — $body");
            if ($ch === 'whatsapp') Log::info("[WA]  $user->mobile_number: $title — $body");
            if ($ch === 'email' && $user->email) {
                try {
                    Mail::raw($body, fn ($m) => $m->to($user->email)->subject($title));
                } catch (\Throwable $e) {
                    Log::warning('Email send failed: '.$e->getMessage());
                }
            }
        }
    }
}
