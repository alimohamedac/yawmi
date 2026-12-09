<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * اليوم اللي المستخدم شغال عليه (?day=2026-12-08) — والنهارده لو مفيش.
 * محصور في سنتين ورا وقدّام عشان مفيش قيم غريبة توصل للداتابيز.
 */
final class Day
{
    public static function fromRequest(Request $request): Carbon
    {
        return self::parse((string) $request->input('day', $request->query('day', '')));
    }

    public static function parse(?string $value): Carbon
    {
        $today = Carbon::today();

        if (! is_string($value) || ! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m)
            || ! checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return $today;
        }

        $day = Carbon::createFromFormat('!Y-m-d', $value);

        if ($day->lt($today->copy()->subYears(2)) || $day->gt($today->copy()->addYears(2))) {
            return $today;
        }

        return $day;
    }

    /** باراميتر الـ URL لليوم — فاضي لو النهارده عشان الرابط يفضل نضيف */
    public static function query(Carbon $day): array
    {
        return $day->isToday() ? [] : ['day' => $day->toDateString()];
    }
}
