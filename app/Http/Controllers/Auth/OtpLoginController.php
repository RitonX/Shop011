<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OtpLoginController extends Controller
{
    public function login(Request $request)
    {

        $request->validate([
            'mobile' => ['required', 'regex:/^09[0-9]{9}$/'],
            'otp' => ['required', 'digits:6'],
        ]);

        $mobile = $request->mobile;
        $otp = $request->otp;

        $cachedOtp = Cache::get('otp_' . $mobile);

        if (!$cachedOtp || !Hash::check($otp, $cachedOtp)) {
            return back()->withErrors([
                'otp' => 'کد تأیید اشتباه است.'
            ]);
        }

        Cache::forget('otp_' . $mobile);

        $user = User::where('mobile', $mobile)->first();

        if (!$user) {
            $user = User::create([
                'name' => 'کاربر ' . substr($mobile, -4),
                'mobile' => $mobile,
                'password' => Hash::make(Str::random(16))
            ]);
        }

        Auth::login($user, true);

        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('home'));
    }
}
