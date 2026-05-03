<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class OtpController extends Controller
{
    public function send(Request $request)
    {


        $request->validate([
            'mobile' => ['required', 'regex:/^09[0-9]{9}$/']
        ]);

        $mobile = $request->mobile;

        $otp = random_int(100000, 999999);

        Log::info("OTP for $mobile : $otp");

        Cache::put('otp_' . $mobile, Hash::make($otp), now()->addMinutes(5));
        Cache::put('otp_wait_' . $mobile, true, now()->addSeconds(60));

        $templateId = config('services.smsir.otp_template_id');
        $templateId = is_numeric($templateId) ? (int) $templateId : null;
        if (!$templateId) {
            Log::error('SMSIR OTP template id is not configured', [
                'template_id' => config('services.smsir.otp_template_id'),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'قالب پیامک ورود (OTP) تنظیم نشده است',
            ], 500);
        }

        try {

            $response = Http::timeout(10)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'x-api-key' => config('services.smsir.api_key'),
                ])
                ->post(config('services.smsir.base_url') . '/send/verify', [
                    "mobile" => $mobile,
                    "templateId" => $templateId,
                    "parameters" => [
                        [
                            "name" => "code",
                            "value" => $otp
                        ]
                    ]
                ]);

            Log::info($response->body());
        } catch (\Throwable $e) {

            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }

        $json = $response->json();

        if (($json['status'] ?? 0) != 1) {
            return response()->json([
                'status' => false,
                'message' => 'خطا در ارسال',
                'debug' => $json
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'کد ارسال شد',
        ]);
    }
}
