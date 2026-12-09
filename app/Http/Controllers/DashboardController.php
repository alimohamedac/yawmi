<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Support\Day;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function index(Request $request): View
    {
        $day = Day::fromRequest($request);
        $data = $this->dashboard->build($day);

        // تنقّل التقويم: /?month=2026-11
        if ($month = $this->requestedMonth($request)) {
            $data['calendar'] = $this->dashboard->calendar($data['today'], $month, $day);
        }

        $data['js'] = [
            'now' => $data['now']->toIso8601String(),
            'timezone' => config('app.timezone'),
            'dayStart' => config('dashboard.day_start'),
            'dayEnd' => config('dashboard.day_end'),
            'timerSeconds' => $data['timerSeconds'],
            'timerRunning' => (bool) ($data['timer']?->started_at),
            'nowPct' => $data['nowPct'],
            'isToday' => $data['isToday'],
            'calendarMonth' => $month ? $month->format('Y-m') : $day->format('Y-m'),
        ];

        return view('dashboard.index', $data);
    }

    private function requestedMonth(Request $request): ?Carbon
    {
        $value = (string) $request->query('month', '');

        if (! preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $value, $m) || abs((int) $m[1] - (int) date('Y')) > 5) {
            return null;
        }

        return Carbon::createFromFormat('!Y-m-d', $value.'-01')->startOfMonth();
    }
}
