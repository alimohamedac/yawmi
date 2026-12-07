<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function index(Request $request): View
    {
        $data = $this->dashboard->build();

        // تنقّل التقويم: /?month=2026-11
        if ($month = $this->requestedMonth($request)) {
            $data['calendar'] = $this->dashboard->calendar($data['today'], $month);
        }

        $data['js'] = [
            'now' => $data['now']->toIso8601String(),
            'timezone' => config('app.timezone'),
            'dayStart' => config('dashboard.day_start'),
            'dayEnd' => config('dashboard.day_end'),
            'timerSeconds' => $data['timerSeconds'],
            'timerRunning' => (bool) ($data['timer']?->started_at),
            'nowPct' => $data['nowPct'],
            'calendarMonth' => $month ? $month->format('Y-m') : $data['today']->format('Y-m'),
        ];

        return view('dashboard.index', $data);
    }

    private function requestedMonth(Request $request): ?Carbon
    {
        $value = (string) $request->query('month', '');

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value)) {
            return null;
        }

        return Carbon::createFromFormat('Y-m-d', $value.'-01')->startOfMonth();
    }
}
