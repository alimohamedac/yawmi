<?php

namespace App\Http\Controllers;

use App\Models\ChecklistItem;
use App\Services\DashboardService;
use App\Support\Day;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ChecklistController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['label' => ['required', 'string', 'max:80']], [], ['label' => 'البند']);

        $day = Day::fromRequest($request);
        $position = (int) ChecklistItem::query()->where('day', $day->toDateString())->max('position');

        ChecklistItem::create([
            'day' => $day->toDateString(),
            'label' => trim($data['label']),
            'position' => min(255, $position + 1),
        ]);

        $this->dashboard->syncTodayScore($day);

        return back()->with('status', 'البند اتضاف لبداية اليوم.');
    }

    public function toggle(ChecklistItem $item): RedirectResponse
    {
        $done = ! $item->is_done;

        $item->update(['is_done' => $done, 'done_at' => $done ? Carbon::now() : null]);

        $this->dashboard->syncTodayScore($item->day);

        return back();
    }

    public function destroy(ChecklistItem $item): RedirectResponse
    {
        $day = $item->day;
        $item->delete();

        $this->dashboard->syncTodayScore($day);

        return back()->with('status', 'البند اتشال.');
    }
}
