<?php

use App\Services\DashboardService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** الأقسام بقت أربعة بس: الأهداف، الشغل، التطوير، الفلوس — الباقي بيتقفل (التاسكات بتفضل زي ما هي) */
return new class extends Migration
{
    private array $order = ['goals' => 1, 'work' => 2, 'growth' => 3, 'money' => 4];

    public function up(): void
    {
        DB::table('categories')->whereIn('slug', ['home', 'month', 'health', 'log'])->update(['is_active' => false]);

        foreach ($this->order as $slug => $sort) {
            DB::table('categories')->where('slug', $slug)->update(['sort' => $sort]);
        }

        Cache::forget(DashboardService::categoriesCacheKey());
    }

    public function down(): void
    {
        DB::table('categories')->whereIn('slug', ['home', 'month', 'health', 'log'])->update(['is_active' => true]);
        Cache::forget(DashboardService::categoriesCacheKey());
    }
};
