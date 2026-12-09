<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\DashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->actingAs(User::query()->where('email', 'demo@yawmi.test')->firstOrFail());
    }

    public function test_dashboard_renders_with_seeded_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('لوحة النهارده')
            ->assertSee('الأقسام')
            ->assertSee('رسمة اليوم')
            ->assertSee('اجتماع مع عميل على الزوم')
            ->assertSee('brand/mark.svg', false);
    }

    public function test_dashboard_shows_another_day(): void
    {
        $tomorrow = now()->addDay()->toDateString();

        $this->get('/?day='.$tomorrow)
            ->assertOk()
            ->assertSee('تسليم صفحة العيادة')
            ->assertSee('ارجع للنهارده')
            ->assertViewHas('isToday', false)
            ->assertViewHas('tasks', fn ($tasks) => $tasks->pluck('title')->all() === ['تسليم صفحة العيادة']);
    }

    public function test_invalid_day_and_month_fall_back_to_today(): void
    {
        $this->get('/?day=2026-02-31')->assertOk()->assertSee('لوحة النهارده');
        $this->get('/?day=<script>')->assertOk()->assertSee('لوحة النهارده');
        $this->get('/?day=1999-01-01')->assertOk()->assertSee('لوحة النهارده');
        $this->get('/?month=9999-99')->assertOk();
    }

    public function test_dashboard_uses_a_small_number_of_queries(): void
    {
        app(DashboardService::class)->build(); // تسخين الكاش

        $count = 0;
        DB::listen(function () use (&$count) {
            $count++;
        });

        app(DashboardService::class)->build();

        $this->assertLessThanOrEqual(15, $count, "اللوحة استخدمت {$count} استعلام");
    }

    public function test_category_pages_render(): void
    {
        foreach (['goals', 'month', 'health', 'growth', 'work', 'money', 'log'] as $slug) {
            $this->get(route('categories.show', $slug))->assertOk();
        }

        $this->get(route('categories.show', 'goals'))->assertSee('تسليم ٣ مشاريع');
        $this->get(route('categories.show', 'log'))->assertSee('سكور آخر ٣٠ يوم');
        $this->get(route('categories.show', 'nope'))->assertNotFound();
    }

    public function test_responses_send_security_headers(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
