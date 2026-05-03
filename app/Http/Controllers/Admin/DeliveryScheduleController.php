<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliverySchedule;
use Illuminate\Http\Request;

class DeliveryScheduleController extends Controller
{
    public function index()
    {
        $schedules = DeliverySchedule::orderBy('city')->get();
        $cities = DeliverySchedule::mazandranCities();
        $dayNames = DeliverySchedule::persianDayNames();

        // شهرهایی که هنوز اضافه نشدن
        $existingCities = $schedules->pluck('city')->toArray();
        $availableCities = array_diff($cities, $existingCities);

        return view('admin.delivery-schedules.index', compact(
            'schedules', 'cities', 'dayNames', 'availableCities'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:100|unique:delivery_schedules,city',
            'delivery_days' => 'required|array|min:1',
            'delivery_days.*' => 'integer|between:0,6',
        ], [
            'city.required' => 'انتخاب شهر الزامی است.',
            'city.unique' => 'این شهر قبلاً ثبت شده است.',
            'delivery_days.required' => 'حداقل یک روز ارسال انتخاب کنید.',
        ]);

        DeliverySchedule::create([
            'city' => $request->city,
            'delivery_days' => array_map('intval', $request->delivery_days),
            'is_active' => true,
        ]);

        return back()->with('success', 'زمان‌بندی ارسال برای «' . $request->city . '» با موفقیت ثبت شد.');
    }

    public function update(Request $request, DeliverySchedule $deliverySchedule)
    {
        $request->validate([
            'delivery_days' => 'required|array|min:1',
            'delivery_days.*' => 'integer|between:0,6',
        ], [
            'delivery_days.required' => 'حداقل یک روز ارسال انتخاب کنید.',
        ]);

        $deliverySchedule->update([
            'delivery_days' => array_map('intval', $request->delivery_days),
        ]);

        return back()->with('success', 'زمان‌بندی «' . $deliverySchedule->city . '» بروزرسانی شد.');
    }

    public function toggleActive(DeliverySchedule $deliverySchedule)
    {
        $deliverySchedule->update([
            'is_active' => !$deliverySchedule->is_active,
        ]);

        $status = $deliverySchedule->is_active ? 'فعال' : 'غیرفعال';

        return back()->with('success', 'ارسال به «' . $deliverySchedule->city . '» ' . $status . ' شد.');
    }

    public function destroy(DeliverySchedule $deliverySchedule)
    {
        $cityName = $deliverySchedule->city;
        $deliverySchedule->delete();

        return back()->with('success', 'زمان‌بندی «' . $cityName . '» حذف شد.');
    }
}

