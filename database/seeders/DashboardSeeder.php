<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ChecklistItem;
use App\Models\DailyLog;
use App\Models\DayBlock;
use App\Models\DayCounter;
use App\Models\Goal;
use App\Models\Note;
use App\Models\Routine;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        $this->categories();
        $this->tasks($today);
        $this->checklist($today);
        $this->routines($today);
        $this->day($today);
        $this->goals($today);
        $this->notes($today);
        $this->history($today);

        // آخر حركة تبان حقيقية (مش كل حاجة بنفس الثانية)
        DB::table('tasks')
            ->where('title', 'مراجعة خطة ديسمبر')
            ->update(['updated_at' => Carbon::now()->subMinutes(25)]);
        DB::table('notes')
            ->where('kind', 'routine')
            ->update(['updated_at' => Carbon::now()->subMinutes(9)]);
    }

    private function categories(): void
    {
        $rows = [
            ['home', 'مساحتي', 'يومك كله: التاسكات، الروتين، العادات، والذكريات.', 'home', 'sea', 'teal', 1],
            ['goals', 'الأهداف', 'من هدف السنة للربع للشهر لخطة اليوم.', 'target', 'mountain', 'gold', 2],
            ['month', 'الشهر', 'خطة الشهر: الشغل، العلاقات، والصحة.', 'calendar', 'coffee', 'gold', 3],
            ['health', 'الصحة', 'الوزن، الجيم، ٣ لتر مية، و ٧ ساعات نوم.', 'heart', 'stretch', 'pink', 4],
            ['growth', 'التطوير', 'الكورسات، المكتبة، والبريزنتيشن، والبراندنج.', 'book', 'books', 'pink', 5],
            ['work', 'الشغل', 'صفحة لكل عميل، التاسكات، والمستحقات.', 'briefcase', 'desk', 'gold', 6],
            ['money', 'الفلوس', 'الدخل والمصاريف، و ١٠٪ صدقة محسوبة.', 'wallet', 'plant', 'teal', 7],
            ['log', 'السجل', 'سكور كل يوم، إنجاز اليوم، وفواتير.', 'clock', 'pen', 'pink', 8],
        ];

        foreach ($rows as [$slug, $title, $description, $icon, $scene, $accent, $sort]) {
            Category::updateOrCreate(
                ['slug' => $slug],
                compact('title', 'description', 'icon', 'scene', 'accent', 'sort') + ['is_active' => true]
            );
        }
    }

    private function tasks(Carbon $today): void
    {
        $ids = Category::pluck('id', 'slug');

        $rows = [
            ['مراجعة خطة ديسمبر', 'month', 0, null, 1, true],
            ['اجتماع مع عميل على الزوم', 'work', 0, '11:00', 1, false],
            ['تسجيل ريل عن Antigravity', 'growth', 0, '16:30', 2, false],
            ['تمرين ٤٥ دقيقة', 'health', 0, '18:00', 1, true],
            ['قراءة ٢٠ صفحة', 'growth', 0, '21:00', 3, false],
            ['مراجعة فواتير الشهر', 'money', 0, null, 2, false],
            ['ترتيب مكتب التصوير', 'month', 0, null, 3, false],
            ['تسليم صفحة العيادة', 'work', 1, '13:00', 1, false],
            ['تحليل مصاريف الأسبوع', 'money', 2, null, 2, false],
            ['حجز تحليل دم', 'health', 3, '10:00', 2, false],
            ['مراجعة أهداف الربع', 'goals', 4, null, 1, false],
            ['كويز C# درس ٤', 'growth', -1, null, 2, true],
            ['دفع اشتراك الإنترنت', 'money', -2, null, 1, true],
            ['متابعة عميل A', 'work', -3, null, 2, true],
        ];

        foreach ($rows as [$title, $slug, $offset, $time, $priority, $done]) {
            Task::updateOrCreate(
                ['title' => $title],
                [
                    'category_id' => $ids[$slug] ?? null,
                    'due_date' => $today->copy()->addDays($offset)->toDateString(),
                    'due_time' => $time,
                    'priority' => $priority,
                    'is_done' => $done,
                    'done_at' => $done ? $today->copy()->subDay()->setTime(20, 0) : null,
                ]
            );
        }
    }

    private function checklist(Carbon $today): void
    {
        if (ChecklistItem::query()->where('day', $today->toDateString())->exists()) {
            return;
        }

        $items = [['شرب ٣ لتر مية', true], ['تمرين ٣٠ دقيقة', false], ['قراءة ٢٠ صفحة', false]];

        foreach ($items as $position => [$label, $done]) {
            ChecklistItem::create([
                'day' => $today->toDateString(),
                'label' => $label,
                'position' => $position,
                'is_done' => $done,
                'done_at' => $done ? $today->copy()->setTime(9, 20) : null,
            ]);
        }
    }

    private function routines(Carbon $today): void
    {
        $rows = [
            ['صلاة الفجر', 'morning', 1],
            ['أذكار الصباح', 'morning', 2],
            ['تمرين', 'morning', 3],
            ['قراءة', 'evening', 4],
            ['مراجعة اليوم', 'evening', 5],
            ['تخطيط بكرة', 'evening', 6],
        ];

        foreach ($rows as [$name, $slot, $position]) {
            $routine = Routine::updateOrCreate(['name' => $name], compact('slot', 'position') + ['is_active' => true]);

            if (in_array($name, ['صلاة الفجر', 'أذكار الصباح'], true)) {
                $routine->checks()->updateOrCreate(['day' => $today->toDateString()], ['is_done' => true]);
            }
        }
    }

    private function day(Carbon $today): void
    {
        $key = $today->toDateString();

        if (! DayBlock::query()->where('day', $key)->exists()) {
            foreach (\App\Services\DayPlanner::TEMPLATE as [$start, $end, $label, $kind]) {
                DayBlock::create([
                    'day' => $key, 'start_minute' => $start, 'end_minute' => $end,
                    'label' => $label, 'kind' => $kind,
                ]);
            }
        }

        DayCounter::updateOrCreate(
            ['day' => $key, 'key' => 'water'],
            ['label' => 'كوباية مية', 'target' => (int) config('dashboard.water_goal', 12), 'value' => 5]
        );

        DayCounter::updateOrCreate(
            ['day' => $key, 'key' => 'timer'],
            ['label' => 'تايمر اليوم', 'target' => 0, 'value' => 0, 'started_at' => null]
        );
    }

    private function goals(Carbon $today): void
    {
        $rows = [
            ['تسليم ٣ مشاريع', 'month', 3, 1],
            ['١٢ ريل للبراند', 'month', 12, 5],
            ['قراءة كتابين', 'month', 2, 1],
            ['وزن ٧٥ كجم', 'quarter', 10, 4],
            ['إيراد ٥٠ ألف', 'year', 50, 32],
        ];

        foreach ($rows as [$title, $scope, $target, $progress]) {
            Goal::updateOrCreate(
                ['title' => $title],
                [
                    'scope' => $scope,
                    'year' => $today->year,
                    'month' => $scope === 'month' ? $today->month : null,
                    'target' => $target,
                    'progress' => $progress,
                ]
            );
        }
    }

    private function notes(Carbon $today): void
    {
        Note::updateOrCreate(
            ['kind' => 'routine', 'day' => $today->toDateString()],
            ['body' => 'قبل النوم: راجع تاسكات بكرة، اقفل اللابتوب، واكتب حاجة واحدة اتعلمتها النهارده.']
        );

        foreach ([
            'فكرة ريل: قبل/بعد لصفحة العيادة — ١٥ ثانية.',
            'مكالمة د. سارة — الخميس ٧ م.',
        ] as $body) {
            Note::updateOrCreate(['kind' => 'pinned', 'body' => $body], ['is_pinned' => true]);
        }
    }

    private function history(Carbon $today): void
    {
        $scores = [5 => 72, 4 => 64, 3 => 80, 2 => 55, 1 => 90];

        foreach ($scores as $ago => $score) {
            DailyLog::updateOrCreate(
                ['day' => $today->copy()->subDays($ago)->toDateString()],
                ['score' => $score, 'tasks_total' => 5, 'tasks_done' => (int) round($score / 20)]
            );
        }
    }
}
