<?php

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

if (! function_exists('ar_num')) {
    /**
     * تحويل الأرقام لصيغة عربية-هندية (٠١٢٣٤٥٦٧٨٩).
     */
    function ar_num(string|int|float|null $value): string
    {
        return strtr((string) $value, [
            '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤',
            '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩',
        ]);
    }
}

if (! function_exists('ar_time')) {
    /**
     * وقت بصيغة ٥:٣٧ م / ٧:٠٠ ص.
     */
    function ar_time(?CarbonInterface $time): string
    {
        if (! $time) {
            return '—';
        }

        return ar_num($time->format('g:i')).' '.($time->format('A') === 'AM' ? 'ص' : 'م');
    }
}

if (! function_exists('ar_day')) {
    /**
     * تاريخ طويل: السبت ٥ ديسمبر ٢٠٢٦
     */
    function ar_day(?CarbonInterface $date): string
    {
        if (! $date) {
            return '—';
        }

        return ar_num($date->translatedFormat('l j F Y'));
    }
}

if (! function_exists('ar_short_day')) {
    /**
     * تاريخ قصير: السبت ٥ ديسمبر
     */
    function ar_short_day(?CarbonInterface $date): string
    {
        if (! $date) {
            return '—';
        }

        return ar_num($date->translatedFormat('l j F'));
    }
}

if (! function_exists('ar_tasks_label')) {
    /**
     * صيغة عربية سليمة لعدد التاسكات: تاسك واحد / تاسكين / ٣ تاسكات / ١١ تاسك
     */
    function ar_tasks_label(int $count): string
    {
        return match (true) {
            $count === 1 => 'تاسك واحد مفتوح',
            $count === 2 => 'تاسكين مفتوحين',
            $count <= 10 => ar_num($count).' تاسكات مفتوحة',
            default => ar_num($count).' تاسك مفتوح',
        };
    }
}

if (! function_exists('minutes_label')) {
    /**
     * ٢٧٠ دقيقة => ٤ ساعات ٣٠ دقيقة
     */
    function minutes_label(int $minutes): string
    {
        $minutes = max(0, $minutes);
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        $parts = [];
        if ($hours > 0) {
            $parts[] = ar_num($hours).' '.(($hours === 1) ? 'ساعة' : 'ساعات');
        }
        if ($mins > 0) {
            $parts[] = ar_num($mins).' دقيقة';
        }

        return $parts ? implode(' و ', $parts) : 'خلص اليوم';
    }
}

if (! function_exists('day_start_at')) {
    /**
     * بداية اليوم من الإعدادات على تاريخ معيّن.
     */
    function day_start_at(?CarbonInterface $date = null): Carbon
    {
        $date = $date ? $date->copy() : Carbon::now();
        [$h, $m] = array_map('intval', explode(':', (string) config('dashboard.day_start', '07:00')));

        return $date->setTime($h, $m, 0);
    }
}
