<?php

namespace App\Http\Controllers;

use App\Models\{AuditLog, Product};
use App\Services\EmailAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index(EmailAlertService $emailAlert)
    {
        return view('settings', [
            'emailEnabled' => $emailAlert->isEnabled(),
            'customRecipient' => $emailAlert->getCustomRecipient(),
            'emailRecipient' => $emailAlert->getRecipient(),
            'mailer' => config('mail.default', 'log'),
        ]);
    }

    public function saveProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($data);
        AuditLog::record('Settings', 'Updated profile', "Updated account email to {$data['email']}");

        return back()->with('success', 'Account profile and email updated.');
    }

    public function saveAlerts(Request $request)
    {
        $data = $request->validate([
            'email_recipient' => 'nullable|email|max:255',
        ]);

        $userId = $request->user()->id;
        $recipient = isset($data['email_recipient']) ? trim($data['email_recipient']) : '';

        Cache::forever("email_alerts_enabled_{$userId}", $request->boolean('email_enabled'));
        if ($recipient !== '') {
            Cache::forever("email_alerts_recipient_{$userId}", $recipient);
        } else {
            Cache::forget("email_alerts_recipient_{$userId}");
        }

        AuditLog::record(
            'Settings',
            'Updated email alerts',
            $recipient !== ''
                ? "Set low-stock alert email to {$recipient}"
                : "Reset low-stock alert email to registered account email ({$request->user()->email})"
        );

        return back()->with('success', 'Email stock alert settings saved.');
    }

    public function testAlert(EmailAlertService $emailAlert)
    {
        $lowProduct = Product::where('is_active', true)
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->orderBy('quantity')
            ->first();

        $result = $lowProduct
            ? $emailAlert->sendLowStockAlert($lowProduct)
            : $emailAlert->send(
                '[BERNICE Inventory] Test Stock Alert',
                "Hello,\n\nThis is a test email from BERNICE Inventory. Low-stock email notifications are configured and working.\n"
            );

        return back()->with($result['sent'] ? 'success' : 'error', $result['message']);
    }
}
