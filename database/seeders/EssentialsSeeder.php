<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Routine;
use App\Services\DashboardService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

/**
 * الأساسيات اللي اللوحة محتاجاها عشان تشتغل: الأقسام الـ ٨ والروتين الافتراضي.
 * آمن يتشغّل على السيرفر أكتر من مرة (مش بيكرّر ومش بيمسح حاجة).
 */
class EssentialsSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['goals', 'الأهداف', 'من هدف السنة للربع للشهر لخطة اليوم.', 'target', 'mountain', 'gold', 1],
            ['work', 'الشغل', 'صفحة لكل عميل، التاسكات، والمستحقات.', 'briefcase', 'desk', 'gold', 2],
            ['growth', 'التطوير', 'الكورسات، المكتبة، والبريزنتيشن، والبراندنج.', 'book', 'books', 'pink', 3],
            ['money', 'الفلوس', 'الدخل والمصاريف، و ١٠٪ صدقة محسوبة.', 'wallet', 'plant', 'teal', 4],
        ];

        foreach ($rows as [$slug, $title, $description, $icon, $scene, $accent, $sort]) {
            Category::firstOrCreate(
                ['slug' => $slug],
                compact('title', 'description', 'icon', 'scene', 'accent', 'sort') + ['is_active' => true]
            );
        }

        Cache::forget(DashboardService::categoriesCacheKey());

        // الروتين الافتراضي — بيتحط مرة واحدة بس لو مفيش روتين خالص
        if (Routine::query()->exists()) {
            return;
        }

        $routines = [
            ['صلاة الفجر', 'morning'],
            ['أذكار الصباح', 'morning'],
            ['تمرين', 'morning'],
            ['قراءة', 'evening'],
            ['مراجعة اليوم', 'evening'],
            ['تخطيط بكرة', 'evening'],
        ];

        foreach ($routines as $position => [$name, $slot]) {
            Routine::create(['name' => $name, 'slot' => $slot, 'position' => $position + 1, 'is_active' => true]);
        }
    }
}
