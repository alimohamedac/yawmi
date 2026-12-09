<?php

namespace App\Http\Controllers;

use App\Models\DayCounter;
use App\Services\DashboardService;
use App\Support\Day;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CounterController extends Controller
{
    /** العدادات المسموحة بس — مفيش مفاتيح عشوائية تتخزّن */
    private const COUNTERS = ['water' => 'كوباية مية'];

    public function adjust(Request $request, string $key, DashboardService $dashboard): JsonResponse
    {
        abort_unless(array_key_exists($key, self::COUNTERS), 404);

        $data = $request->validate([
            'action' => ['required', 'in:inc,dec'],
            'step' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $day = Day::fromRequest($request);

        $counter = DayCounter::firstOrCreate(
            ['day' => $day->toDateString(), 'key' => $key],
            ['label' => self::COUNTERS[$key], 'target' => (int) config('dashboard.water_goal', 12), 'value' => 0]
        );

        $step = (int) ($data['step'] ?? 1);
        $value = $data['action'] === 'inc' ? $counter->value + $step : $counter->value - $step;

        $counter->update(['value' => max(0, min($counter->target ?: 999, $value))]);

        $dashboard->syncTodayScore($day);

        return response()->json([
            'value' => $counter->value,
            'target' => $counter->target,
            'label' => ar_num($counter->value),
        ]);
    }
}
