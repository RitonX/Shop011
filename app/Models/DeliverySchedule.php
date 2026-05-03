<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliverySchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'city',
        'delivery_days',
        'is_active',
    ];

    protected $casts = [
        'delivery_days' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * لیست کامل شهرستان‌های مازندران
     */
    public static function mazandranCities(): array
    {
        return [
            'آمل',
            'بابل',
            'بابلسر',
            'بهشهر',
            'تنکابن',
            'جویبار',
            'چالوس',
            'رامسر',
            'ساری',
            'سوادکوه',
            'سوادکوه شمالی',
            'سیمرغ',
            'عباس‌آباد',
            'فریدونکنار',
            'قائم‌شهر',
            'کلاردشت',
            'گلوگاه',
            'محمودآباد',
            'میاندورود',
            'نکا',
            'نور',
            'نوشهر',
        ];
    }

    /**
     * نام روزهای هفته فارسی (شنبه = 0)
     */
    public static function persianDayNames(): array
    {
        return [
            0 => 'شنبه',
            1 => 'یکشنبه',
            2 => 'دوشنبه',
            3 => 'سه‌شنبه',
            4 => 'چهارشنبه',
            5 => 'پنجشنبه',
            6 => 'جمعه',
        ];
    }

    /**
     * گرفتن نام روزهای ارسال به فارسی
     */
    public function getDeliveryDayNamesAttribute(): array
    {
        $dayNames = self::persianDayNames();
        $names = [];

        foreach ($this->delivery_days as $day) {
            $names[] = $dayNames[$day] ?? '';
        }

        return $names;
    }
}
