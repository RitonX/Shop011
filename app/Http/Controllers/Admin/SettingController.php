<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'app_name' => config('app.name'),
            'smsir_api_key' => config('services.smsir.api_key'),
            'smsir_otp_line_number' => config('services.smsir.otp_line_number'),
            'smsir_otp_template_id' => config('services.smsir.otp_template_id'),
            'smsir_order_line_number' => config('services.smsir.order_line_number'),
            'smsir_order_template_id' => config('services.smsir.order_template_id'),
            'session_lifetime' => config('session.lifetime'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'smsir_api_key' => 'nullable|string',
            'smsir_otp_line_number' => 'nullable|string',
            'smsir_otp_template_id' => 'nullable|string',
            'smsir_order_line_number' => 'nullable|string',
            'smsir_order_template_id' => 'nullable|string',
            'session_lifetime' => 'required|integer|min:1',
        ]);

        $envUpdates = [
            'APP_NAME' => '"' . $validated['app_name'] . '"',
            'SESSION_LIFETIME' => $validated['session_lifetime'],
        ];

        // فقط اگر مقدار وارد شده باشد روی env بنویسیم (جلوگیری از پاک شدن ناخواسته تنظیمات)
        if (!empty($validated['smsir_api_key'])) {
            $envUpdates['SMSIR_API_KEY'] = $validated['smsir_api_key'];
        }
        if (!empty($validated['smsir_otp_line_number'])) {
            $envUpdates['SMSIR_OTP_LINE_NUMBER'] = $validated['smsir_otp_line_number'];
        }
        if (!empty($validated['smsir_otp_template_id'])) {
            $envUpdates['SMSIR_OTP_TEMPLATE_ID'] = $validated['smsir_otp_template_id'];
        }
        if (!empty($validated['smsir_order_line_number'])) {
            $envUpdates['SMSIR_ORDER_LINE_NUMBER'] = $validated['smsir_order_line_number'];
        }
        if (!empty($validated['smsir_order_template_id'])) {
            $envUpdates['SMSIR_ORDER_TEMPLATE_ID'] = $validated['smsir_order_template_id'];
        }

        $this->updateDotEnv($envUpdates);

        // پاک کردن کش تنظیمات
        Artisan::call('config:clear');

        return back()->with('success', 'تنظیمات با موفقیت بروزرسانی شد.');
    }

    protected function updateDotEnv(array $data)
    {
        $path = base_path('.env');

        if (!File::exists($path)) {
            return;
        }

        $content = File::get($path);

        foreach ($data as $key => $value) {
            // اگر کلید وجود داشت، آن را جایگزین کن
            if (preg_match("/^{$key}=/m", $content)) {
                $content = preg_replace("/^{$key}=.*/m", "{$key}={$value}", $content);
            } else {
                // اگر کلید وجود نداشت، آن را به انتهای فایل اضافه کن
                $content .= "\n{$key}={$value}";
            }
        }

        File::put($path, $content);
    }
}
