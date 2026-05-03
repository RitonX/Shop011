<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsIrService
{
    protected string $apiKey;
    protected string $baseUrl;
    protected ?string $otpLineNumber;
    protected ?string $orderLineNumber;

    public function __construct()
    {
        $this->apiKey = config('services.smsir.api_key');
        $this->baseUrl = rtrim(config('services.smsir.base_url'), '/');
        $this->otpLineNumber = config('services.smsir.otp_line_number');
        $this->orderLineNumber = config('services.smsir.order_line_number');
    }

    public function send(string $mobile, string $message, ?string $lineNumber = null): array
    {
        try {
            $lineNumber = $lineNumber ?? $this->otpLineNumber;
            if (!$lineNumber) {
                return [
                    'success' => false,
                    'error' => 'SMS line number is not configured',
                ];
            }

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'x-api-key' => $this->apiKey,
            ])->post($this->baseUrl . '/send/bulk', [
                'lineNumber' => $lineNumber,
                'messageText' => $message,
                'mobiles' => [$mobile],
            ]);

            $result = $response->json();

            return [
                'success' => $response->successful() && ($result['status'] ?? 0) == 1,
                'data' => $result,
            ];

        } catch (\Exception $e) {
            Log::error('SMS Error', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * ارسال پیامک از طریق وب‌سرویس Verify (الگو)
     */
    public function sendVerify(string $mobile, int $templateId, array $parameters): array
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'x-api-key' => $this->apiKey,
            ])->post($this->baseUrl . '/send/verify', [
                'mobile' => $mobile,
                'templateId' => $templateId,
                'parameters' => $parameters,
            ]);

            $result = $response->json();

            return [
                'success' => $response->successful() && ($result['status'] ?? 0) == 1,
                'data' => $result,
            ];

        } catch (\Exception $e) {
            Log::error('SMS Verify Error', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * ارسال پیامک اطلاع‌رسانی زمان ارسال سفارش
     */
    public function sendOrderShippingNotification(string $mobile, string $customerName, string $orderNumber, string $deliveryDay): array
    {
        $templateId = config('services.smsir.order_template_id');

        if (!$templateId) {
            // اگر Template ID تنظیم نشده بود، پیامک عادی بفرست
            $message = "سلام {$customerName}\nسفارش شما با شماره {$orderNumber} تایید شد.\nزمان ارسال تقریبی: {$deliveryDay}\nفروشگاه آنی لیا";
            return $this->send($mobile, $message, $this->orderLineNumber);
        }

        return $this->sendVerify($mobile, $templateId, [
            ['name' => 'customer_name', 'value' => $customerName],
            ['name' => 'order_number', 'value' => $orderNumber],
            ['name' => 'delivery_day', 'value' => $deliveryDay],
        ]);
    }
}
