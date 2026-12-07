<?php

namespace App\Models\Concerns;

use Illuminate\Support\Carbon;

/**
 * أعمدة التاريخ (date) في SQLite بتتخزّن كنص، ولارافيل بيكتبها "Y-m-d H:i:s"
 * لو استخدمنا cast عادي — وده بيكسر أي مقارنة زي where('day', '2026-12-06')
 * وبيخلّي الفهرس مش شغال. الـ trait ده بيخزّن اليوم بس ويرجّع Carbon.
 */
trait DateOnly
{
    protected function asDateOnly(mixed $value): ?Carbon
    {
        return ($value === null || $value === '') ? null : Carbon::parse($value)->startOfDay();
    }

    protected function fromDateOnly(mixed $value): ?string
    {
        return ($value === null || $value === '') ? null : Carbon::parse($value)->toDateString();
    }
}
