<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AdibartaSmsService
{
    /**
     * Normalize a Bangladeshi phone number to 8801XXXXXXXXX or return null if invalid.
     */
    public static function normalizeBangladeshiPhone(string $input): ?string
    {
        $digits = preg_replace('/\D+/', '', $input);

        if (preg_match('/^01[3-9]\d{8}$/', $digits)) {
            return '88' . $digits;
        }

        if (preg_match('/^8801[3-9]\d{8}$/', $digits)) {
            return $digits;
        }

        return null;
    }

    /**
     * Send an SMS via Adi Barta API (voice.adibarta.com).
     *
     * @return array{success: bool, message: string, request_id?: mixed}
     */
    public function send(string $phone, string $message, string $label = 'BrandValue OTP'): array
    {
        $apiKey = SiteSetting::getValue('adibarta_api_key') ?: config('services.adibarta.api_key');
        $baseUrl = rtrim((string) (SiteSetting::getValue('adibarta_base_url') ?: config('services.adibarta.base_url', 'https://voice.adibarta.com/api/v1')), '/');
        $gatewayId = SiteSetting::getValue('adibarta_gateway_id') ?: config('services.adibarta.gateway_id');

        if (empty($apiKey)) {
            Log::warning('Adi Barta SMS API key is not configured.');
            return ['success' => false, 'message' => 'SMS gateway is not configured.'];
        }

        $payload = [
            'number' => $phone,
            'message' => $message,
            'name' => $label,
        ];

        if (!empty($gatewayId)) {
            $payload['gateway_id'] = (int) $gatewayId;
        }

        try {
            $response = Http::timeout(15)
                ->withToken($apiKey)
                ->acceptJson()
                ->post("{$baseUrl}/sms/send", $payload);

            $json = $response->json();

            if ($response->successful() && ($json['status'] ?? '') === 'success') {
                return [
                    'success' => true,
                    'message' => 'SMS queued successfully.',
                    'request_id' => $json['request_id'] ?? null,
                ];
            }

            Log::error('Adi Barta SMS failed', ['status' => $response->status(), 'body' => $response->body()]);
            return [
                'success' => false,
                'message' => $json['message'] ?? 'Failed to send SMS.',
            ];
        } catch (\Throwable $e) {
            Log::error('Adi Barta SMS exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'SMS service unreachable.'];
        }
    }

    /**
     * Send an alert SMS to the configured Admin Notification SMS Number.
     *
     * @return array{success: bool, message: string, request_id?: mixed}
     */
    public function notifyAdmin(string $message, string $label = 'Admin Alert'): array
    {
        $rawPhone = (string) SiteSetting::getValue('admin_notification_phone', '');
        $adminPhone = self::normalizeBangladeshiPhone($rawPhone);

        if (!$adminPhone) {
            return ['success' => false, 'message' => 'Admin notification phone is not configured or invalid.'];
        }

        return $this->send($adminPhone, $message, $label);
    }
}
