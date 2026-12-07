<?php

namespace App\Http\Controllers;

use App\Models\ChecklistItem;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ChecklistController extends Controller
{
    public function store(Request $request, DashboardService $dashboard): RedirectResponse
    {
        $data = $request->validate(['label' => ['required', 'string', 'max:80']], [], ['label' => 'البند']);

        $position = (int) ChecklistItem::query()->where('day', Carbon::today()->toDateString())->max('position');

        ChecklistItem::create([
            'day' => Carbon::today()->toDateString(),
            'label' => $data['label'],
            'position' => $position + 1,
        ]);

        $dashboard->syncTodayScore();

        return back()->with('status', 'البند اتضاف لبداية اليوم.');
    }

    public function toggle(ChecklistItem $item, DashboardService $dashboard): RedirectResponse
    {
        $done = ! $item->is_done;

        $item->update(['is_done' => $done, 'done_at' => $done ? Carbon::now() : null]);

        $dashboard->syncTodayScore();

        return back();
    }
}
