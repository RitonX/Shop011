<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {

        /*
        |--------------------------------------------------------------------------
        | Disable password based flows
        |--------------------------------------------------------------------------
        */

        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);

        // اگر OTP-only می‌خواهی این دو هم حتی می‌توانند حذف شوند
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);



        /*
        |--------------------------------------------------------------------------
        | REMOVE PASSWORD AUTH PIPELINE
        |--------------------------------------------------------------------------
        */

        Fortify::authenticateThrough(function () {

            return [
                \Laravel\Fortify\Actions\EnsureLoginIsNotThrottled::class,
                \Laravel\Fortify\Actions\PrepareAuthenticatedSession::class,
            ];

        });



        /*
        |--------------------------------------------------------------------------
        | OTP LOGIN WITH MOBILE
        |--------------------------------------------------------------------------
        */

        Fortify::authenticateUsing(function (Request $request) {

            $request->validate([
                'mobile' => ['required','regex:/^09[0-9]{9}$/'],
                'otp' => ['required','digits:6'],
            ]);

            $mobile = $request->mobile;
            $otp = $request->otp;

            $cachedOtp = Cache::get('otp_'.$mobile);

            if (!$cachedOtp || $cachedOtp != $otp) {
                return null;
            }

            Cache::forget('otp_'.$mobile);

            $user = User::where('mobile',$mobile)->first();

            if (!$user) {

                $user = User::create([
                    'name' => 'کاربر '.substr($mobile,-4),
                    'mobile' => $mobile,
                    'password' => Hash::make(Str::random(16))
                ]);

            }

            return $user;

        });



        /*
        |--------------------------------------------------------------------------
        | RATE LIMIT
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('login', function (Request $request) {

            $key = ($request->mobile ?? 'guest').'|'.$request->ip();

            return Limit::perMinute(5)->by($key);

        });

        RateLimiter::for('two-factor', function (Request $request) {

            return Limit::perMinute(5)->by(
                $request->session()->get('login.id')
            );

        });

    }
}
