<?php

namespace App\Helpers;

class Jalali
{
    private static string $timezone = 'Asia/Tehran';

    public static function toJalali($date = null, string $format = 'Y/m/d'): string
    {
        if (!$date) return '';

        $dt = self::toDateTime($date);
        if (!$dt) return '';

        // ✅ تبدیل به timezone ایران
        $dt->setTimezone(new \DateTimeZone(self::$timezone));

        [$gy, $gm, $gd] = [(int)$dt->format('Y'), (int)$dt->format('m'), (int)$dt->format('d')];
        [$jy, $jm, $jd] = self::gregorianToJalali($gy, $gm, $gd);

        $result = str_replace(
            ['Y', 'm', 'd', 'H', 'i', 's'],
            [
                $jy,
                str_pad($jm, 2, '0', STR_PAD_LEFT),
                str_pad($jd, 2, '0', STR_PAD_LEFT),
                $dt->format('H'),  // ✅ ساعت ایران
                $dt->format('i'),
                $dt->format('s'),
            ],
            $format
        );

        return $result;
    }

    public static function toJalaliWithMonthName($date = null): string
    {
        if (!$date) return '';

        $dt = self::toDateTime($date);
        if (!$dt) return '';

        $dt->setTimezone(new \DateTimeZone(self::$timezone));

        [$gy, $gm, $gd] = [(int)$dt->format('Y'), (int)$dt->format('m'), (int)$dt->format('d')];
        [$jy, $jm, $jd] = self::gregorianToJalali($gy, $gm, $gd);

        return $jd . ' ' . self::monthName($jm) . ' ' . $jy;
    }

    public static function monthName(int $month): string
    {
        $months = [
            1 => 'فروردین', 2 => 'اردیبهشت', 3 => 'خرداد',
            4 => 'تیر',     5 => 'مرداد',    6 => 'شهریور',
            7 => 'مهر',     8 => 'آبان',     9 => 'آذر',
            10 => 'دی',     11 => 'بهمن',    12 => 'اسفند',
        ];
        return $months[$month] ?? '';
    }

    // ✅ تبدیل هر نوع ورودی به DateTime
    private static function toDateTime($date): ?\DateTime
    {
        if ($date instanceof \DateTimeInterface) {
            $dt = \DateTime::createFromFormat(
                'Y-m-d H:i:s',
                $date->setTimezone(new \DateTimeZone(self::$timezone))->format('Y-m-d H:i:s'),
                new \DateTimeZone(self::$timezone)
            );
            return $dt ?: null;
        }
    
        if (is_numeric($date)) {
            $dt = new \DateTime('now', new \DateTimeZone(self::$timezone));
            $dt->setTimestamp((int)$date);
            return $dt;
        }
    
        $dt = \DateTime::createFromFormat('Y-m-d H:i:s', (string)$date, new \DateTimeZone(self::$timezone));
        if ($dt) return $dt;
    
        $dt = \DateTime::createFromFormat('Y-m-d', (string)$date, new \DateTimeZone(self::$timezone));
        if ($dt) return $dt;
    
        try {
            return new \DateTime((string)$date, new \DateTimeZone(self::$timezone));
        } catch (\Exception $e) {
            return null;
        }
    }
    

    private static function gregorianToJalali(int $gy, int $gm, int $gd): array
    {
        $g_days_in_month = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        $j_days_in_month = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

        $gy2 = ($gm > 2) ? ($gy + 1) : $gy;

        $days = 355666
            + (365 * $gy)
            + (int)(($gy2 + 3) / 4)
            - (int)(($gy2 + 99) / 100)
            + (int)(($gy2 + 399) / 400)
            + $gd;

        for ($i = 0; $i < $gm - 1; $i++) {
            $days += $g_days_in_month[$i];
        }

        $jy = -1595 + (33 * (int)($days / 12053));
        $days %= 12053;

        $jy += 4 * (int)($days / 1461);
        $days %= 1461;

        if ($days > 365) {
            $jy += (int)(($days - 1) / 365);
            $days = ($days - 1) % 365;
        }

        $jm = 0;
        $jd = 0;

        for ($i = 0; $i < 11; $i++) {
            if ($days < $j_days_in_month[$i]) {
                $jm = $i + 1;
                $jd = $days + 1;
                break;
            }
            $days -= $j_days_in_month[$i];
        }

        if ($jm === 0) {
            $jm = 12;
            $jd = $days + 1;
        }

        return [$jy, $jm, $jd];
    }
}


/*
in blade :
{{ \App\Helpers\Jalali::toJalali($order->created_at) }}
{{-- خروجی: 1404/02/12 --}}

{{ \App\Helpers\Jalali::toJalali($order->created_at, 'Y/m/d H:i') }}
{{-- خروجی: 1404/02/12 14:30 --}}

{{ \App\Helpers\Jalali::toJalaliWithMonthName($order->created_at) }}
{{-- خروجی: 12 اردیبهشت 1404 --}}

in PHP:
use App\Helpers\Jalali;

Jalali::toJalali(now());
Jalali::toJalali('2025-05-02', 'Y/m/d');
Jalali::toJalaliWithMonthName($user->created_at);



* */