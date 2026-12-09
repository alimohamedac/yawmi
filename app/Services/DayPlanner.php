<?php

namespace App\Services;

use App\Models\ChecklistItem;
use App\Models\DayBlock;
use App\Models\DayCounter;
use Illuminate\Support\Carbon;

/**
 * "إبدأ يومي": بيجهّز بلوكات رسمة اليوم والشيك ليست والعدادات من قالب واحد.
 */
class DayPlanner
{
    /** القالب الافتراضي لليوم (بالدقايق من بداية اليوم) */
    public const TEMPLATE = [
        [300, 335, 'فجر + قرآن', 'worship'],
        [335, 375, 'أذكار وقراءة', 'worship'],
        [420, 450, 'مفطار', 'food'],
        [540, 780, 'شغل: مراجعة وتنفيذ', 'work'],
        [780, 840, 'بريك وغدا', 'break'],
        [840, 1050, 'شغل: تسليمات', 'work'],
        [1080, 1140, 'تمرين', 'gym'],
        [1200, 1230, 'عشا', 'food'],
        [1260, 1380, 'وقت حر ومذاكرة', 'free'],
    ];

    public const CHECKLIST = ['شرب ٣ لتر مية', 'تمرين ٣٠ دقيقة', 'قراءة ٢٠ صفحة'];

    public function __construct(private readonly DashboardService $dashboard) {}

    /** @return array{blocks:int, checklist:int, counters:int} */
    public function start(Carbon $today): array
    {
        $key = $today->toDateString();
        $created = ['blocks' => 0, 'checklist' => 0, 'counters' => 0];

        if (! DayBlock::query()->where('day', $key)->exists()) {
            foreach (self::TEMPLATE as [$start, $end, $label, $kind]) {
                DayBlock::create([
                    'day' => $key,
                    'start_minute' => $start,
                    'end_minute' => $end,
                    'label' => $label,
                    'kind' => $kind,
                ]);
            }
            $created['blocks'] = count(self::TEMPLATE);
        }

        if (! ChecklistItem::query()->where('day', $key)->exists()) {
            foreach (self::CHECKLIST as $position => $label) {
                ChecklistItem::create(['day' => $key, 'label' => $label, 'position' => $position]);
            }
            $created['checklist'] = count(self::CHECKLIST);
        }

        foreach ([['water', 'كوباية مية', (int) config('dashboard.water_goal', 12)], ['timer', 'تايمر اليوم', 0]] as [$counterKey, $label, $target]) {
            $counter = DayCounter::firstOrCreate(
                ['day' => $key, 'key' => $counterKey],
                ['label' => $label, 'target' => $target, 'value' => 0]
            );
            $created['counters'] += $counter->wasRecentlyCreated ? 1 : 0;
        }

        $this->dashboard->syncTodayScore($today);

        return $created;
    }
}
