<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\DashboardService;
use App\Support\Day;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TaskController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
            'due_time' => ['nullable', 'date_format:H:i'],
            'priority' => ['nullable', 'integer', 'in:1,2,3'],
        ], [], [
            'title' => 'اسم التاسك',
            'due_date' => 'التاريخ',
            'due_time' => 'الوقت',
        ]);

        $due = isset($data['due_date']) ? Day::parse($data['due_date']) : Day::fromRequest($request);

        Task::create([
            'title' => trim($data['title']),
            'category_id' => $data['category_id'] ?? null,
            'due_date' => $due->toDateString(),
            'due_time' => $data['due_time'] ?? null,
            'priority' => (int) ($data['priority'] ?? 2),
        ]);

        $this->dashboard->syncTodayScore($due);

        return back()->with('status', $due->isToday()
            ? 'التاسك اتضاف للنهارده.'
            : 'التاسك اتضاف ليوم '.ar_short_day($due).'.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $done = ! $task->is_done;

        $task->update(['is_done' => $done, 'done_at' => $done ? Carbon::now() : null]);

        $this->dashboard->syncTodayScore($task->due_date);

        return back()->with('status', $done ? 'تمام، التاسك خلص.' : 'رجّعنا التاسك للمفتوح.');
    }

    /** نقل التاسك ليوم تاني (بكرة / النهارده) */
    public function move(Request $request, Task $task): RedirectResponse
    {
        $data = $request->validate(['to' => ['required', 'in:today,tomorrow']]);

        $from = $task->due_date;
        $to = $data['to'] === 'today' ? Carbon::today() : Carbon::tomorrow();

        $task->update(['due_date' => $to->toDateString()]);

        $this->dashboard->syncTodayScore($from);
        $this->dashboard->syncTodayScore($to);

        return back()->with('status', $data['to'] === 'today' ? 'التاسك اتنقل للنهارده.' : 'التاسك اتأجل لبكرة.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $day = $task->due_date;
        $task->delete();

        $this->dashboard->syncTodayScore($day);

        return back()->with('status', 'التاسك اتمسح.');
    }
}
