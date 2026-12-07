<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TaskController extends Controller
{
    public function store(Request $request, DashboardService $dashboard): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'due_date' => ['nullable', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
        ], [], ['title' => 'اسم التاسك']);

        Task::create([
            'title' => $data['title'],
            'category_id' => $data['category_id'] ?? null,
            'due_date' => $data['due_date'] ?? Carbon::today()->toDateString(),
            'due_time' => $data['due_time'] ?? null,
            'priority' => 2,
        ]);

        $dashboard->syncTodayScore();

        return back()->with('status', 'التاسك اتضاف.');
    }

    public function toggle(Task $task, DashboardService $dashboard): RedirectResponse
    {
        $done = ! $task->is_done;

        $task->update(['is_done' => $done, 'done_at' => $done ? Carbon::now() : null]);

        $dashboard->syncTodayScore();

        return back()->with('status', $done ? 'تمام، التاسك خلص.' : 'رجّعنا التاسك للمفتوح.');
    }
}
