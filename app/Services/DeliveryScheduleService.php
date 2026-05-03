<?php

namespace App\Services;

use App\Models\DeliverySchedule;
use App\Helpers\Jalali;
use Carbon\Carbon;

class DeliveryScheduleService
{
    /**
     * تبدیل روز هفته میلادی به شمسی (شنبه = 0)
     * Carbon: Saturday=6, Sunday=0, Monday=1, ... Friday=5
     * ما: شنبه=0, یکشنبه=1, دوشنبه=2, ... جمعه=6
     */
    public static function carbonDayToPersianDay(int $carbonDayOfWeek): int
    {
        $map = [
            Carbon::SATURDAY  => 0, // شنبه
            Carbon::SUNDAY    => 1, // یکشنبه
            Carbon::MONDAY    => 2, // دوشنبه
            Carbon::TUESDAY   => 3, // سه‌شنبه
            Carbon::WEDNESDAY => 4, // چهارشنبه
            Carbon::THURSDAY  => 5, // پنجشنبه
            Carbon::FRIDAY    => 6, // جمعه
        ];

        return $map[$carbonDayOfWeek] ?? 0;
    }

    /**
     * تبدیل روز فارسی به Carbon day
     */
    public static function persianDayToCarbonDay(int $persianDay): int
    {
        $map = [
            0 => Carbon::SATURDAY,
            1 => Carbon::SUNDAY,
            2 => Carbon::MONDAY,
            3 => Carbon::TUESDAY,
            4 => Carbon::WEDNESDAY,
            5 => Carbon::THURSDAY,
            6 => Carbon::FRIDAY,
        ];

        return $map[$persianDay] ?? Carbon::SATURDAY;
    }

    /**
     * پیدا کردن نزدیک‌ترین روز ارسال برای یک شهر
     *
     * @return array|null ['date' => Carbon, 'day_name' => string, 'jalali_date' => string]
     */
    public function getNextDeliveryDate(string $city): ?array
    {
        $schedule = DeliverySchedule::where('city', $city)
            ->where('is_active', true)
            ->first();

        if (!$schedule || empty($schedule->delivery_days)) {
            return null;
        }

        $dayNames = DeliverySchedule::persianDayNames();
        $today = Carbon::now('Asia/Tehran');

        // از فردا شروع می‌کنیم (حداقل 1 روز فاصله)
        for ($i = 1; $i <= 7; $i++) {
            $checkDate = $today->copy()->addDays($i);
            $checkPersianDay = self::carbonDayToPersianDay($checkDate->dayOfWeek);

            if (in_array($checkPersianDay, $schedule->delivery_days)) {
                $jalali = Jalali::toJalali($checkDate, 'Y/m/d');

                return [
                    'date' => $checkDate,
                    'day_index' => $checkPersianDay,
                    'day_name' => $dayNames[$checkPersianDay],
                    'jalali_date' => $jalali,
                    'days_until' => $i,
                ];
            }
        }

        return null;
    }

    /**
     * گرفتن شهر مشتری از سفارش
     */
    public function getCityFromOrder($order): ?string
    {
        // اول از delivery_city سفارش
        if (!empty($order->delivery_city)) {
            return $this->normalizeCity($order->delivery_city);
        }

        // بعد از شهر کاربر
        if ($order->user && !empty($order->user->city)) {
            return $this->normalizeCity($order->user->city);
        }

        return null;
    }

    /**
     * نرمال‌سازی نام شهر (حذف فاصله اضافی و ...)
     */
    protected function normalizeCity(string $city): string
    {
        $city = trim($city);
        $city = preg_replace('/\s+/', ' ', $city);

        // تبدیل‌های رایج
        $aliases = [
            'قائمشهر' => 'قائم‌شهر',
            'قائم شهر' => 'قائم‌شهر',
            'عباس آباد' => 'عباس‌آباد',
            'عباسآباد' => 'عباس‌آباد',
            'فریدون کنار' => 'فریدونکنار',
            'فریدون‌کنار' => 'فریدونکنار',
            'سواد کوه' => 'سوادکوه',
            'سواد‌کوه' => 'سوادکوه',
            'کلارد شت' => 'کلاردشت',
            'کلار دشت' => 'کلاردشت',
            'محمود آباد' => 'محمودآباد',
            'محمود‌آباد' => 'محمودآباد',
            'میان دورود' => 'میاندورود',
            'میان‌دورود' => 'میاندورود',
        ];

        return $aliases[$city] ?? $city;
    }
}
