<?php

namespace App\Http\Controllers;

use App\Models\DayCounter;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CounterController extends Controller
{
    public function adjust(Request $request, string $key, DashboardService $dashboard): JsonResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:inc,dec'],
            'step' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $counter = DayCounter::firstOrCreate(
            ['day' => Carbon::today()->toDateString(), 'key' => $key],
            ['label' => $key === 'water' ? 'كوباية مية' : $key, 'target' => (int) config('dashboard.water_goal', 12), 'value' => 0]
        );

        $step = (int) ($data['step'] ?? 1);
        $value = $data['action'] === 'inc' ? $counter->value + $step : $counter->value - $step;

        $counter->update(['value' => max(0, min($counter->target ?: 999, $value))]);

        $dashboard->syncTodayScore();

        return response()->json([
            'value' => $counter->value,
            'target' => $counter->target,
            'label' => ar_num($counter->value),
        ]);
    }
}
