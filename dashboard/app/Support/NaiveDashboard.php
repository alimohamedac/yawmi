<?php

namespace App\Support;

use App\Models\Category;
use App\Models\ChecklistItem;
use App\Models\DayBlock;
use App\Models\DayCounter;
use App\Models\Goal;
use App\Models\Note;
use App\Models\Routine;
use App\Models\Task;
use Illuminate\Support\Carbon;

/**
 * ⚠️ للقياس بس: نفس اللوحة بأسلوب N+1 (استعلام جوه loop، من غير كاش،
 * ومن غير eager loading). مش مستخدمة في التطبيق — أمر
 * `php artisan dashboard:perf` هو اللي بينادي عليها عشان يطلع
 * "عدد الاستعلامات قبل / بعد".
 */
class NaiveDashboard
{
    public function run(): void
    {
        $today = Carbon::today()->toDateString();

        // الأقسام: استعلام للأقسام + استعلامين لكل قسم
        foreach (Category::query()->get() as $category) {
            $category->tasks()->count();
            $category->tasks()->where('is_done', true)->count();
        }

        // التاسكات: استعلام + استعلام لكل تاسك عشان القسم
        foreach (Task::query()->where('due_date', $today)->get() as $task) {
            $task->category?->title;
        }

        foreach (ChecklistItem::query()->where('day', $today)->get() as $item) {
            $item->is_done;
        }

        // الروتين: استعلام لكل روتين عشان التشييك
        foreach (Routine::query()->where('is_active', true)->get() as $routine) {
            $routine->checks()->where('day', $today)->exists();
        }

        DayCounter::query()->where('day', $today)->get();
        DayBlock::query()->where('day', $today)->get();
        Goal::query()->get();
        Note::query()->where('is_pinned', true)->get();

        // التقويم: استعلام لكل يوم في الشهر
        $month = Carbon::today()->startOfMonth();
        while ($month->month === Carbon::today()->month) {
            Task::query()->where('due_date', $month->toDateString())->count();
            DayBlock::query()->where('day', $month->toDateString())->count();
            $month->addDay();
        }

        // السلسلة: استعلام لكل يوم
        foreach (range(1, 60) as $i) {
            \App\Models\DailyLog::query()->where('day', Carbon::today()->subDays($i)->toDateString())->first();
        }
    }
}
