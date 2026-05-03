<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'city'        => 'required|string|max:255',
            'address'     => 'required|string|max:1000',
            'postal_code' => 'nullable|string|max:20',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'job_category'=> 'nullable|string|max:255',
        ], [
            'name.required'    => 'نام الزامی است',
            'city.required'    => 'شهر الزامی است',
            'address.required' => 'آدرس الزامی است',
        ]);

        $user->update($validated);

        return back()->with('success', 'اطلاعات پروفایل با موفقیت ذخیره شد.');
    }
}
