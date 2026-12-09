<?php

namespace App\Services;

use App\Models\Category;
use App\Models\ChecklistItem;
use App\Models\DailyLog;
use App\Models\DayBlock;
use App\Models\DayCounter;
use App\Models\Goal;
use App\Models\Note;
use App\Models\Routine;
use App\Models\Task;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * كل بيانات اللوحة بتتبني هنا، بحد أقصى استعلام واحد لكل كارت.
 * مفيش أي استعلام جوه loop، ولا lazy loading.
 */
class DashboardService
{
    private const WEIGHTS = ['tasks' => 50, 'checklist' => 25, 'routines' => 15, 'water' => 10];

    public function build(?Carbon $day = null): array
    {
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $todayKey = $today->toDateString();
        $day = ($day ?? $today)->copy()->startOfDay();
        $dayKey = $day->toDateString();
        $isToday = $dayKey === $todayKey;

        // ١) الأقسام (كاش ٥ دقايق) + إحصائياتها (استعلام واحد مجمّع)
        $categories = $this->categories();
        $categoryStats = $this->categoryStats($today);

        // ٢) تاسكات اليوم — استعلام واحد، والأقسام بتتربط من الكوليكشن المحمّل
        $tasks = Task::query()
            ->dueOn($dayKey)
            ->orderBy('is_done')
            ->orderByRaw('due_time is null')
            ->orderBy('due_time')
            ->orderByDesc('priority')
            ->get();

        // التاسكات المتأخرة (أيام فاتت ولسه مفتوحة) — بتظهر في النهارده بس
        $overdue = $isToday
            ? Task::query()->where('due_date', '<', $todayKey)->where('is_done', false)
                ->orderBy('due_date')->orderBy('due_time')->limit(20)->get()
            : collect();

        $tasks->concat($overdue)->each(function (Task $task) use ($categories) {
            $task->setRelation('category', $categories->firstWhere('id', $task->category_id));
        });

        // ٣) الشيك ليست
        $checklist = ChecklistItem::query()
            ->where('day', $dayKey)
            ->orderBy('position')
            ->get();

        // ٤) الروتين + مين اتعمل النهارده (استعلام واحد بـ exists)
        $routines = Routine::query()
            ->where('is_active', true)
            ->orderBy('position')
            ->withExists(['checks as done_today' => fn ($query) => $query->where('day', $dayKey)->where('is_done', true)])
            ->get();

        // ٥) عدادات اليوم (مية + تايمر)
        $counters = DayCounter::query()->where('day', $dayKey)->get()->keyBy('key');
        $water = $counters->get('water');
        $timer = $counters->get('timer');

        // ٦) رسمة اليوم
        $blocks = DayBlock::query()
            ->where('day', $dayKey)
            ->orderBy('start_minute')
            ->get()
            ->map(fn (DayBlock $block) => [
                'id' => $block->id,
                'label' => $block->label,
                'kind' => $block->kind,
                'start' => $block->start_minute,
                'end' => $block->end_minute,
                'start_pct' => round($block->start_minute / 1440 * 100, 3),
                'width_pct' => round(max(0.4, ($block->end_minute - $block->start_minute) / 1440 * 100), 3),
            ]);

        // ٧) سجل آخر ٦٠ يوم (للسكور الأسبوعي والسلسلة)
        $logs = DailyLog::query()
            ->where('day', '>=', $today->copy()->subDays(59)->toDateString())
            ->orderBy('day')
            ->get(['day', 'score']);

        // ٨) الأهداف + تقدّم الشهر
        $goals = Goal::query()->where('year', $day->year)->get();
        $monthGoals = $goals->where('scope', 'month')->where('month', $day->month);
        $goalTarget = (int) $monthGoals->sum('target');
        $goalProgress = (int) $monthGoals->sum('progress');
        $goalPct = $goalTarget > 0 ? (int) round(min(1, $goalProgress / $goalTarget) * 100) : 0;

        // ٩) المثبت + آخر تعديل
        // ملاحظات المثبت + ملاحظة روتين النهارده — استعلام واحد
        $notes = Note::query()
            ->where(function ($query) use ($dayKey) {
                $query->where('is_pinned', true)
                    ->orWhere(fn ($inner) => $inner->where('kind', 'routine')->where('day', $dayKey));
            })
            ->orderByDesc('updated_at')
            ->limit(10)
            ->get();

        $pinned = $notes->where('is_pinned', true)->take(3);
        $routineNote = $notes->first(fn ($note) => $note->kind === 'routine');

        $lastActivity = $this->lastActivity();

        // ١٠) السكور (بيتحسب من نفس البيانات المحمّلة — صفر استعلامات زيادة)
        $tasksDone = $tasks->where('is_done', true)->count();
        $checklistDone = $checklist->where('is_done', true)->count();
        $routinesDone = $routines->where('done_today', true)->count();
        $waterValue = (int) ($water->value ?? 0);
        $waterTarget = (int) ($water->target ?? config('dashboard.water_goal', 12));

        $parts = [
            'tasks' => [$tasksDone, $tasks->count(), self::WEIGHTS['tasks']],
            'checklist' => [$checklistDone, $checklist->count(), self::WEIGHTS['checklist']],
            'routines' => [$routinesDone, $routines->count(), self::WEIGHTS['routines']],
            'water' => [min($waterValue, $waterTarget), $waterTarget, self::WEIGHTS['water']],
        ];
        $score = self::score($parts);

        $scores = $logs->mapWithKeys(fn ($log) => [$log->day->toDateString() => (int) $log->score]);
        if ($isToday && $score > 0) {
            $scores[$todayKey] = $score;
        }
        [$weekScore, $streak] = $this->weekAndStreak($scores, $todayKey);
        $weekDays = $this->weekDays($scores, $today);

        // ١١) التقويم (كاش)
        $calendar = $this->calendar($today, $day->copy()->startOfMonth(), $day);

        $dayEnd = $today->copy()->setTimeFromTimeString((string) config('dashboard.day_end', '23:30'));

        return [
            'now' => $now,
            'today' => $today,
            'day' => $day,
            'isToday' => $isToday,
            'overdue' => $overdue,
            'brand' => config('dashboard.brand'),
            'categories' => $categories,
            'categoryStats' => $categoryStats,
            'tasks' => $tasks,
            'tasksTotal' => $tasks->count(),
            'tasksDone' => $tasksDone,
            'checklist' => $checklist,
            'checklistDone' => $checklistDone,
            'routines' => $routines,
            'routinesDone' => $routinesDone,
            'water' => $water,
            'waterValue' => $waterValue,
            'waterTarget' => $waterTarget,
            'timer' => $timer,
            'timerSeconds' => $this->timerSeconds($timer),
            'blocks' => $blocks,
            'blockKinds' => config('dashboard.block_kinds'),
            'score' => $score,
            'weekScore' => $weekScore,
            'weekDays' => $weekDays,
            'streak' => $streak,
            'goals' => $goals,
            'monthGoals' => $monthGoals,
            'goalPct' => $goalPct,
            'goalProgress' => $goalProgress,
            'goalTarget' => $goalTarget,
            'pinned' => $pinned,
            'routineNote' => $routineNote,
            'lastActivity' => $lastActivity,
            'calendar' => $calendar,
            'nowPct' => round(($now->hour * 60 + $now->minute) / 1440 * 100, 3),
            'remaining' => $isToday ? max(0, (int) $now->diffInMinutes($dayEnd, false)) : null,
        ];
    }

    /** الأقسام: كاش ٥ دقايق — بنكاش مصفوفات مش موديلز (أسرع، ومفيش مشاكل تسلسل) */
    public function categories(): Collection
    {
        $key = self::categoriesCacheKey();
        $rows = Cache::get($key);

        if (! is_array($rows) || $rows === []) {
            $rows = Category::query()
                ->where('is_active', true)
                ->orderBy('sort')
                ->get()
                ->map(fn (Category $category) => $category->getAttributes())
                ->all();

            // قايمة فاضية مش بتتكاش (عشان أول seed على السيرفر يبان على طول)
            if ($rows !== []) {
                Cache::put($key, $rows, config('dashboard.cache_ttl', 300));
            }
        }

        return Category::hydrate($rows);
    }

    public static function categoriesCacheKey(): string
    {
        return 'dash:categories:all';
    }

    /** إحصائيات الأقسام للشهر الحالي — استعلام واحد مجمّع */
    public function categoryStats(Carbon $today): Collection
    {
        $rows = DB::table('tasks')
            ->whereBetween('due_date', [
                $today->copy()->startOfMonth()->toDateString(),
                $today->copy()->endOfMonth()->toDateString(),
            ])
            ->groupBy('category_id')
            ->selectRaw('category_id, COUNT(*) as total, SUM(CASE WHEN is_done = 1 THEN 1 ELSE 0 END) as done')
            ->get();

        return $rows->keyBy('category_id')->map(fn ($row) => [
            'total' => (int) $row->total,
            'done' => (int) $row->done,
            'open' => (int) $row->total - (int) $row->done,
        ]);
    }

    /** آخر حركة في اللوحة — استعلام واحد بـ union */
    public function lastActivity(): ?array
    {
        $row = DB::query()
            ->fromSub(
                DB::table('tasks')
                    ->selectRaw("'تاسك' as kind, title as label, updated_at")
                    ->whereNotNull('updated_at')
                    ->unionAll(
                        DB::table('notes')->selectRaw("'ملاحظة' as kind, substr(body, 1, 60) as label, updated_at")
                    )
                    ->unionAll(
                        DB::table('checklist_items')->selectRaw("'بداية اليوم' as kind, label, updated_at")
                    ),
                'u'
            )
            ->orderByDesc('updated_at')
            ->limit(1)
            ->first();

        return $row ? ['kind' => $row->kind, 'label' => $row->label, 'at' => Carbon::parse($row->updated_at)] : null;
    }

    /** السكور الأسبوعي + السلسلة من نفس الكوليكشن المحمّل */
    private function weekAndStreak(Collection $scores, string $todayKey): array
    {
        $lastSeven = collect(range(0, 6))
            ->map(fn ($i) => Carbon::parse($todayKey)->subDays($i)->toDateString())
            ->filter(fn ($day) => $scores->has($day))
            ->map(fn ($day) => $scores[$day]);

        $weekScore = $lastSeven->isNotEmpty() ? (int) round($lastSeven->avg()) : 0;

        $streak = 0;
        $cursor = Carbon::parse($todayKey);
        if (! $scores->has($todayKey) || $scores[$todayKey] < 70) {
            $cursor->subDay();
        }
        while ($scores->has($cursor->toDateString()) && $scores[$cursor->toDateString()] >= 70) {
            $streak++;
            $cursor->subDay();
        }

        return [$weekScore, $streak];
    }

    /** أيام الأسبوع الأخيرة لعرض الشرائط الصغيرة */
    private function weekDays(Collection $scores, Carbon $today): array
    {
        $letters = ['س', 'ح', 'ن', 'ث', 'ر', 'خ', 'ج'];

        return collect(range(6, 0))->map(function ($i) use ($scores, $today, $letters) {
            $day = $today->copy()->subDays($i);

            return [
                'letter' => $letters[($day->dayOfWeek + 1) % 7],
                'score' => $scores[$day->toDateString()] ?? null,
                'is_today' => $i === 0,
            ];
        })->all();
    }

    /** شبكة الشهر للتقويم — استعلامين + كاش ٥ دقايق */
    public function calendar(Carbon $today, ?Carbon $monthStart = null, ?Carbon $selected = null): array
    {
        $month = ($monthStart ?? $today)->copy()->startOfMonth();
        $key = 'dash:calendar:'.($this->userId() ?? 'all').':'.$month->format('Y-m');

        $marks = Cache::remember($key, config('dashboard.cache_ttl', 300), function () use ($month) {
            $start = $month->toDateString();
            $end = $month->copy()->endOfMonth()->toDateString();

            $tasks = DB::table('tasks')
                ->whereBetween('due_date', [$start, $end])
                ->groupBy('due_date')
                ->selectRaw('due_date as day, COUNT(*) as total, SUM(CASE WHEN is_done = 1 THEN 1 ELSE 0 END) as done')
                ->get();

            $blocks = DB::table('day_blocks')
                ->whereBetween('day', [$start, $end])
                ->groupBy('day')
                ->selectRaw('day, COUNT(*) as total')
                ->get();

            return [
                'tasks' => $tasks->mapWithKeys(fn ($row) => [$row->day => ['total' => (int) $row->total, 'done' => (int) $row->done]])->all(),
                'blocks' => $blocks->mapWithKeys(fn ($row) => [$row->day => (int) $row->total])->all(),
            ];
        });

        $days = [];
        $cursor = $month->copy();
        while ($cursor->month === $month->month) {
            $key2 = $cursor->toDateString();
            $days[] = [
                'day' => $cursor->day,
                'key' => $key2,
                'is_today' => $cursor->isSameDay($today),
                'is_selected' => $selected !== null && $cursor->isSameDay($selected) && ! $cursor->isSameDay($today),
                'is_past' => $cursor->lt($today),
                'tasks' => $marks['tasks'][$key2]['total'] ?? 0,
                'done' => $marks['tasks'][$key2]['done'] ?? 0,
                'blocks' => $marks['blocks'][$key2] ?? 0,
            ];
            $cursor->addDay();
        }

        // الأسبوع يبدأ السبت: ٠ = السبت
        $offset = ($month->dayOfWeek + 1) % 7;

        return [
            'label' => ar_num($month->translatedFormat('F Y')),
            'weekdays' => ['س', 'ح', 'ن', 'ث', 'ر', 'خ', 'ج'],
            'offset' => $offset,
            'days' => $days,
            'prev' => $month->copy()->subMonthNoOverflow()->format('Y-m'),
            'next' => $month->copy()->addMonthNoOverflow()->format('Y-m'),
            'prev_label' => $month->copy()->subMonthNoOverflow()->translatedFormat('F'),
            'next_label' => $month->copy()->addMonthNoOverflow()->translatedFormat('F'),
        ];
    }

    /** توزيع الدرجة على الأجزاء المتاحة، من غير ما يقلّل الدرجة لو جزء فاضي */
    public static function score(array $parts): int
    {
        $weightSum = 0;
        $value = 0.0;

        foreach ($parts as [$done, $total, $weight]) {
            if ($total <= 0) {
                continue;
            }
            $weightSum += $weight;
            $value += $weight * min(1, $done / $total);
        }

        return $weightSum > 0 ? (int) round($value / $weightSum * 100) : 0;
    }

    /** تحديث سجل اليوم — بيتنادى بعد أي تعديل، عشان السلسلة والسكور الأسبوعي يبقوا حقيقيين */
    public function syncTodayScore(?Carbon $day = null): void
    {
        $day = ($day ?? Carbon::today())->copy()->startOfDay();
        $todayKey = $day->toDateString();

        $tasks = DB::table('tasks')->where('due_date', $todayKey)
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_done = 1 THEN 1 ELSE 0 END) as done')->first();
        $checklist = DB::table('checklist_items')->where('day', $todayKey)
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_done = 1 THEN 1 ELSE 0 END) as done')->first();
        $routines = DB::table('routines')->where('is_active', 1)
            ->selectRaw('COUNT(*) as total')->first();
        $routineDone = DB::table('routine_checks')
            ->join('routines', 'routines.id', '=', 'routine_checks.routine_id')
            ->where('routines.is_active', 1)
            ->where('routine_checks.day', $todayKey)
            ->where('routine_checks.is_done', 1)
            ->count();
        $water = DB::table('day_counters')->where('day', $todayKey)->where('key', 'water')->first();

        $waterTarget = (int) ($water->target ?? config('dashboard.water_goal', 12));
        $waterValue = (int) ($water->value ?? 0);

        $score = self::score([
            'tasks' => [(int) $tasks->done, (int) $tasks->total, self::WEIGHTS['tasks']],
            'checklist' => [(int) $checklist->done, (int) $checklist->total, self::WEIGHTS['checklist']],
            'routines' => [$routineDone, (int) $routines->total, self::WEIGHTS['routines']],
            'water' => [min($waterValue, $waterTarget), $waterTarget, self::WEIGHTS['water']],
        ]);

        // الأيام الجاية مالهاش سكور لسه — بنسجّل بس النهارده واللي فات
        if ($day->lte(Carbon::today())) {
            DailyLog::updateOrCreate(
                ['day' => $todayKey],
                ['score' => $score, 'tasks_total' => (int) $tasks->total, 'tasks_done' => (int) $tasks->done]
            );
        }

        $this->forgetCalendar($day);
    }

    /** الكاش بتاع شهر معيّن (بيتنادى لما تاسك يتنقل من شهر لشهر) */
    public function forgetCalendar(Carbon $day): void
    {
        Cache::forget('dash:calendar:'.($this->userId() ?? 'all').':'.$day->format('Y-m'));
    }

    public function timerSeconds(?DayCounter $timer): int
    {
        if (! $timer) {
            return 0;
        }

        $seconds = (int) $timer->value;

        if ($timer->started_at) {
            $seconds += max(0, (int) $timer->started_at->diffInSeconds(Carbon::now()));
        }

        return $seconds;
    }

    private function userId(): ?int
    {
        // مستخدم واحد دلوقتي. لما يبقى فيه تسجيل دخول: auth()->id()
        return null;
    }
}
