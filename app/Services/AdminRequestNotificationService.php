<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdminRequestNotificationService
{
    public function notifyNewRequest(string $type, array $payload = []): void
    {
        $adminEmail = config('mail.admin_notification_email');

        if (! $adminEmail) {
            return;
        }

        $lines = [
            'Nouvelle demande recue sur la plateforme.',
            'Type: '.$type,
            'Date: '.now()->toDateTimeString(),
        ];

        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $value = implode(', ', $value);
            }

            $lines[] = ucfirst((string) $key).': '.(string) $value;
        }

        try {
            Mail::raw(implode("\n", $lines), function ($message) use ($adminEmail, $type): void {
                $message->to($adminEmail)
                    ->subject('[NB Web] Nouvelle demande - '.$type);
            });
        } catch (Throwable $e) {
            Log::warning('Impossible d\'envoyer l\'email admin pour une nouvelle demande.', [
                'error' => $e->getMessage(),
                'type' => $type,
            ]);
        }
    }
}
