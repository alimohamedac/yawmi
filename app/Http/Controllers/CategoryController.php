<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use App\Models\Goal;
use App\Models\Task;
use App\Services\DashboardService;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/** صفحة القسم: كل تاسكاته (متأخر / جاي / خلص)، والأهداف والسجل لأقسامهم */
class CategoryController extends Controller
{
    public function show(string $slug, DashboardService $dashboard): View
    {
        $categories = $dashboard->categories();
        $category = $categories->firstWhere('slug', $slug);

        abort_if($category === null, 404);

        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $todayKey = $today->toDateString();

        $open = Task::query()
            ->where('category_id', $category->id)
            ->where('is_done', false)
            ->orderBy('due_date')
            ->orderByRaw('due_time is null')
            ->orderBy('due_time')
            ->limit(100)
            ->get();

        $done = Task::query()
            ->where('category_id', $category->id)
            ->where('is_done', true)
            ->orderByDesc('done_at')
            ->limit(15)
            ->get();

        $goals = $slug === 'goals'
            ? Goal::query()->where('year', $today->year)
                ->orderByRaw("CASE scope WHEN 'year' THEN 1 WHEN 'quarter' THEN 2 ELSE 3 END")
                ->orderBy('is_done')->orderBy('id')->get()
            : collect();

        $logs = $slug === 'log'
            ? DailyLog::query()->where('day', '>=', $today->copy()->subDays(29)->toDateString())
                ->orderByDesc('day')->get()
            : collect();

        return view('categories.show', [
            'now' => $now,
            'today' => $today,
            'brand' => config('dashboard.brand'),
            'category' => $category,
            'categories' => $categories,
            'overdue' => $open->filter(fn (Task $t) => $t->due_date->toDateString() < $todayKey)->values(),
            'upcoming' => $open->filter(fn (Task $t) => $t->due_date->toDateString() >= $todayKey)->values(),
            'done' => $done,
            'goals' => $goals,
            'logs' => $logs,
        ]);
    }
}
