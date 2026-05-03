<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    public function create(array $input): User
    {
        Validator::make($input, [
            'name'   => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'regex:/^09[0-9]{9}$/'],
            'otp'    => ['required', 'digits:6'],
        ])->validate();

        $mobile = $input['mobile'];
        $otp = $input['otp'];

        $cachedOtp = Cache::get('otp_'.$mobile);

        if (!$cachedOtp || $cachedOtp != $otp) {
            abort(422, 'کد تأیید نامعتبر است.');
        }

        Cache::forget('otp_'.$mobile);

        // اگر کاربر وجود داشت همان را برگردان
        $user = User::where('mobile', $mobile)->first();

        if ($user) {
            return $user;
        }

        // اگر وجود نداشت بساز
        return User::create([
            'name' => $input['name'],
            'mobile' => $mobile,
            'password' => bcrypt(Str::random(16)),
        ]);
    }
}
