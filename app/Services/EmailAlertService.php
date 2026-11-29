<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailAlertService
{
    protected function userKey(string $prefix): string
    {
        $userId = Auth::id() ?? User::query()->value('id') ?? 'default';
        return "{$prefix}_{$userId}";
    }

    public function isEnabled(): bool
    {
        return (bool) Cache::get($this->userKey('email_alerts_enabled'), true);
    }

    public function getCustomRecipient(): ?string
    {
        $cached = Cache::get($this->userKey('email_alerts_recipient'));
        return ($cached && trim((string) $cached) !== '') ? trim((string) $cached) : null;
    }

    public function getRecipient(): ?string
    {
        if ($custom = $this->getCustomRecipient()) {
            return $custom;
        }

        $userEmail = Auth::user()?->email ?? User::query()->value('email');
        return $userEmail ? trim((string) $userEmail) : null;
    }

    public function sendLowStockAlert(Product $product): array
    {
        $qty = rtrim(rtrim(number_format((float) $product->quantity, 2), '0'), '.');
        $min = rtrim(rtrim(number_format((float) $product->minimum_stock, 2), '0'), '.');
        $subject = "[BERNICE Inventory] Low Stock Alert: {$product->name}";
        $body = "Hello,\n\n"
            . "This is an automated low-stock alert from BERNICE Inventory.\n\n"
            . "Product: {$product->name} ({$product->sku})\n"
            . "Remaining Stock: {$qty} {$product->unit}\n"
            . "Minimum Threshold: {$min} {$product->unit}\n\n"
            . "Please restock this item soon.\n";

        return $this->send($subject, $body);
    }

    public function send(string $subject, string $body): array
    {
        if (!$this->isEnabled()) {
            return ['sent' => false, 'mailer' => 'disabled', 'message' => 'Email stock alerts are disabled.'];
        }

        $recipient = $this->getRecipient();
        if (!$recipient) {
            return ['sent' => false, 'mailer' => config('mail.default', 'log'), 'message' => 'No recipient email address found.'];
        }

        $mailer = config('mail.default', 'log');

        try {
            Mail::raw($body, function ($message) use ($recipient, $subject) {
                $message->to($recipient)->subject($subject);
            });

            Log::info('Email stock alert processed', [
                'mailer' => $mailer,
                'to' => $recipient,
                'subject' => $subject,
            ]);

            if ($mailer === 'log') {
                return [
                    'sent' => true,
                    'mailer' => 'log',
                    'message' => "Email alert logged for {$recipient} (set MAIL_MAILER=smtp in .env to send live emails).",
                ];
            }

            return [
                'sent' => true,
                'mailer' => $mailer,
                'message' => "Low-stock email alert sent to {$recipient}.",
            ];
        } catch (\Throwable $e) {
            Log::error('Email stock alert failed', ['to' => $recipient, 'error' => $e->getMessage()]);
            return [
                'sent' => false,
                'mailer' => $mailer,
                'message' => 'Failed to send email alert: ' . $e->getMessage(),
            ];
        }
    }
}
