<?php

namespace Tests\Feature;

use App\Services\DashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_with_seeded_data(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('لوحة النهارده')
            ->assertSee('الأقسام')
            ->assertSee('رسمة اليوم');
    }

    public function test_toggling_a_task_updates_the_day_score(): void
    {
        $this->seed();

        $task = \App\Models\Task::query()->where('is_done', false)->firstOrFail();

        $this->patch(route('tasks.toggle', $task))->assertRedirect();

        $this->assertTrue($task->fresh()->is_done);
        $this->assertDatabaseCount('daily_logs', 6);
    }

    public function test_dashboard_uses_a_small_number_of_queries(): void
    {
        $this->seed();
        app(DashboardService::class)->build(); // تسخين الكاش

        $count = 0;
        \Illuminate\Support\Facades\DB::listen(function () use (&$count) {
            $count++;
        });

        app(DashboardService::class)->build();

        $this->assertLessThanOrEqual(15, $count, "اللوحة استخدمت {$count} استعلام");
    }
}
