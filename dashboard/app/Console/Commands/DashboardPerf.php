<?php

namespace App\Console\Commands;

use App\Services\DashboardService;
use App\Support\NaiveDashboard;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardPerf extends Command
{
    protected $signature = 'dashboard:perf';

    protected $description = 'يقيس عدد استعلامات اللوحة: قبل (N+1) وبعد (محسّنة، بكاش وبدونه)';

    public function handle(DashboardService $dashboard): int
    {
        $count = 0;
        $time = 0.0;

        DB::listen(function ($query) use (&$count, &$time) {
            $count++;
            $time += $query->time;
        });

        // ١) قبل: N+1
        $count = 0;
        $time = 0.0;
        (new NaiveDashboard)->run();
        $before = $count;
        $beforeTime = $time;

        // ٢) بعد — كاش بارد
        Cache::flush();
        $count = 0;
        $time = 0.0;
        $dashboard->build();
        $cold = $count;
        $coldTime = $time;

        // ٣) بعد — كاش دافي
        $count = 0;
        $time = 0.0;
        $dashboard->build();
        $warm = $count;
        $warmTime = $time;

        $this->newLine();
        $this->line('  <fg=red>قبل</> (N+1، من غير كاش):      <fg=red>'.$before.'</> استعلام — '.round($beforeTime, 1).' ms');
        $this->line('  <fg=yellow>بعد</> (كاش بارد):            <fg=yellow>'.$cold.'</> استعلام — '.round($coldTime, 1).' ms');
        $this->line('  <fg=green>بعد</> (كاش دافي):            <fg=green>'.$warm.'</> استعلام — '.round($warmTime, 1).' ms');
        $this->newLine();
        $this->line('  أقل بنسبة '.round((1 - $warm / max(1, $before)) * 100).'% في عدد الاستعلامات.');
        $this->newLine();

        return self::SUCCESS;
    }
}
