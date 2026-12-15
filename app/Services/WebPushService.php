<?php

namespace App\Services;

use App\Models\User;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class WebPushService
{
    public function sendToUser(User $user, array $payload): void
    {
        $subscriptions = $user->pushSubscriptions()->get();
        if ($subscriptions->isEmpty()) {
            return;
        }

        $auth = $this->auth();
        if ($auth === null) {
            return;
        }

        $webPush = new WebPush($auth);
        $webPush->setAutomaticPadding(false);

        foreach ($subscriptions as $sub) {
            try {
                $subscription = Subscription::create([
                    'endpoint' => $sub->endpoint,
                    'publicKey' => $sub->public_key,
                    'authToken' => $sub->auth_token,
                    'contentEncoding' => $sub->content_encoding ?: 'aesgcm',
                ]);

                $report = $webPush->sendOneNotification($subscription, json_encode($payload, JSON_UNESCAPED_UNICODE));

                if (! $report->isSuccess()) {
                    $status = $report->getResponse()?->getStatusCode();
                    // Subscription expired/gone
                    if (in_array($status, [404, 410], true)) {
                        $sub->delete();
                    }
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }

    private function auth(): ?array
    {
        $public = (string) config('asrama.webpush.public_key', '');
        $private = (string) config('asrama.webpush.private_key', '');
        $subject = (string) config('asrama.webpush.subject', 'mailto:admin@asrama.com');

        if ($public === '' || $private === '') {
            return null;
        }

        return [
            'VAPID' => [
                'subject' => $subject,
                'publicKey' => $public,
                'privateKey' => $private,
            ],
        ];
    }
}
