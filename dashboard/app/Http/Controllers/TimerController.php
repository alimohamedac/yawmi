<?php

namespace App\Http\Controllers;

use App\Models\DayCounter;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class TimerController extends Controller
{
    public function handle(string $action): JsonResponse
    {
        abort_unless(in_array($action, ['start', 'stop', 'reset'], true), 404);

        $timer = DayCounter::firstOrCreate(
            ['day' => Carbon::today()->toDateString(), 'key' => 'timer'],
            ['label' => 'تايمر اليوم', 'target' => 0, 'value' => 0]
        );

        if ($action === 'start' && ! $timer->started_at) {
            $timer->update(['started_at' => Carbon::now()]);
        }

        if ($action === 'stop' && $timer->started_at) {
            $timer->update([
                'value' => $timer->value + (int) $timer->started_at->diffInSeconds(Carbon::now()),
                'started_at' => null,
            ]);
        }

        if ($action === 'reset') {
            $timer->update(['value' => 0, 'started_at' => null]);
        }

        return response()->json([
            'running' => (bool) $timer->started_at,
            'seconds' => (int) $timer->value + ($timer->started_at ? (int) $timer->started_at->diffInSeconds(Carbon::now()) : 0),
        ]);
    }
}
