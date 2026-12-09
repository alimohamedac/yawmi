<?php

namespace Tests\Feature;

use App\Models\ChecklistItem;
use App\Models\DailyLog;
use App\Models\DayBlock;
use App\Models\DayCounter;
use App\Models\Goal;
use App\Models\Note;
use App\Models\Routine;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DayActionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->actingAs(User::query()->firstOrFail());
    }

    private function today(): string
    {
        return Carbon::today()->toDateString();
    }

    public function test_toggling_a_task_updates_the_day_score(): void
    {
        $task = Task::query()->where('due_date', $this->today())->where('is_done', false)->firstOrFail();
        $before = (int) DailyLog::query()->where('day', $this->today())->value('score');

        $this->from('/')->patch(route('tasks.toggle', $task))->assertRedirect('/');

        $this->assertTrue($task->fresh()->is_done);
        $this->assertGreaterThan($before, (int) DailyLog::query()->where('day', $this->today())->value('score'));
    }

    public function test_task_can_be_added_to_a_future_day(): void
    {
        $date = Carbon::today()->addDays(5)->toDateString();

        $this->post(route('tasks.store'), ['title' => 'مهمة جاية', 'due_date' => $date, 'due_time' => '10:30', 'priority' => 1])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tasks', ['title' => 'مهمة جاية', 'due_date' => $date, 'priority' => 1]);
        // الأيام الجاية مش بتتسجل في السجل
        $this->assertDatabaseMissing('daily_logs', ['day' => $date]);
    }

    public function test_quick_task_uses_the_selected_day(): void
    {
        $date = Carbon::today()->addDay()->toDateString();

        $this->post(route('tasks.store'), ['title' => 'لبكرة', 'day' => $date])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tasks', ['title' => 'لبكرة', 'due_date' => $date]);
    }

    public function test_task_validation(): void
    {
        $this->post(route('tasks.store'), ['title' => ''])->assertSessionHasErrors('title');
        $this->post(route('tasks.store'), ['title' => 'x', 'due_date' => 'bad'])->assertSessionHasErrors('due_date');
        $this->post(route('tasks.store'), ['title' => 'x', 'due_time' => '25:99'])->assertSessionHasErrors('due_time');
    }

    public function test_task_can_be_postponed_and_deleted(): void
    {
        $task = Task::query()->where('due_date', $this->today())->where('is_done', false)->firstOrFail();

        $this->patch(route('tasks.move', $task), ['to' => 'tomorrow'])->assertSessionHasNoErrors();
        $this->assertSame(Carbon::tomorrow()->toDateString(), $task->fresh()->due_date->toDateString());

        $this->delete(route('tasks.destroy', $task))->assertRedirect();
        $this->assertModelMissing($task);
    }

    public function test_overdue_tasks_show_on_today_and_can_move_to_today(): void
    {
        $task = Task::create(['title' => 'حاجة متأخرة', 'due_date' => Carbon::today()->subDays(3)->toDateString(), 'priority' => 2]);

        $this->get('/')->assertSee('حاجة متأخرة')->assertSee('متأخر');

        $this->patch(route('tasks.move', $task), ['to' => 'today']);
        $this->assertSame($this->today(), $task->fresh()->due_date->toDateString());
    }

    public function test_routine_toggle_marks_and_unmarks(): void
    {
        $routine = Routine::query()->where('name', 'تمرين')->firstOrFail();

        $this->patch(route('routines.toggle', $routine), ['day' => $this->today()]);
        $this->assertDatabaseHas('routine_checks', ['routine_id' => $routine->id, 'day' => $this->today()]);

        $this->patch(route('routines.toggle', $routine), ['day' => $this->today()]);
        $this->assertDatabaseMissing('routine_checks', ['routine_id' => $routine->id, 'day' => $this->today()]);
    }

    public function test_routine_add_and_remove(): void
    {
        $this->post(route('routines.store'), ['name' => 'سنن الفجر', 'slot' => 'evening'])->assertSessionHasNoErrors();
        $routine = Routine::query()->where('name', 'سنن الفجر')->firstOrFail();

        $this->get('/')->assertSee('سنن الفجر');

        $this->delete(route('routines.destroy', $routine));
        $this->assertFalse($routine->fresh()->is_active);
        $this->get('/')->assertDontSee('سنن الفجر');
    }

    public function test_checklist_add_toggle_delete(): void
    {
        $this->post(route('checklist.store'), ['label' => 'بند جديد'])->assertSessionHasNoErrors();
        $item = ChecklistItem::query()->where('label', 'بند جديد')->firstOrFail();

        $this->patch(route('checklist.toggle', $item));
        $this->assertTrue($item->fresh()->is_done);

        $this->delete(route('checklist.destroy', $item));
        $this->assertModelMissing($item);
    }

    public function test_water_counter_is_clamped_and_only_known_keys_work(): void
    {
        DayCounter::query()->where('key', 'water')->update(['value' => 11]);

        $this->postJson(route('counter.adjust', 'water'), ['action' => 'inc'])->assertOk()->assertJson(['value' => 12]);
        $this->postJson(route('counter.adjust', 'water'), ['action' => 'inc'])->assertOk()->assertJson(['value' => 12]);

        $this->postJson('/counter/anything', ['action' => 'inc'])->assertNotFound();
        $this->assertDatabaseMissing('day_counters', ['key' => 'anything']);
    }

    public function test_timer_start_stop_reset(): void
    {
        $this->postJson(route('timer.handle', 'start'))->assertOk()->assertJson(['running' => true]);
        $this->postJson(route('timer.handle', 'stop'))->assertOk()->assertJson(['running' => false]);
        $this->postJson(route('timer.handle', 'reset'))->assertOk()->assertJson(['running' => false, 'seconds' => 0]);

        // من غير JS: يرجع للصفحة بدل ما يعرض JSON
        $this->from('/')->post(route('timer.handle', 'reset'))->assertRedirect('/');
        $this->post('/timer/explode')->assertNotFound();
    }

    public function test_start_day_builds_the_plan_for_an_empty_day(): void
    {
        $date = Carbon::today()->addDays(10)->toDateString();

        $this->post(route('day.start'), ['day' => $date])->assertRedirect(route('dashboard', ['day' => $date]));

        $this->assertSame(9, DayBlock::query()->where('day', $date)->count());
        $this->assertSame(3, ChecklistItem::query()->where('day', $date)->count());

        // مرة تانية = مفيش تكرار
        $this->post(route('day.start'), ['day' => $date]);
        $this->assertSame(9, DayBlock::query()->where('day', $date)->count());
    }

    public function test_blocks_add_validate_delete(): void
    {
        $this->post(route('blocks.store'), ['label' => 'مذاكرة', 'kind' => 'work', 'start' => '20:00', 'end' => '21:30'])
            ->assertSessionHasNoErrors();
        $block = DayBlock::query()->where('label', 'مذاكرة')->firstOrFail();
        $this->assertSame(1200, $block->start_minute);
        $this->assertSame(1290, $block->end_minute);

        $this->post(route('blocks.store'), ['label' => 'غلط', 'kind' => 'work', 'start' => '10:00', 'end' => '09:00'])
            ->assertSessionHasErrors('end');
        $this->post(route('blocks.store'), ['label' => 'غلط', 'kind' => 'hacker', 'start' => '10:00', 'end' => '11:00'])
            ->assertSessionHasErrors('kind');

        $this->delete(route('blocks.destroy', $block));
        $this->assertModelMissing($block);
    }

    public function test_notes_pin_autosave_and_single_daily_note(): void
    {
        $this->post(route('notes.store'), ['kind' => 'pinned', 'body' => 'ميعاد مهم'])->assertSessionHasNoErrors();
        $note = Note::query()->where('body', 'ميعاد مهم')->firstOrFail();
        $this->assertTrue($note->is_pinned);

        $this->patch(route('notes.pin', $note));
        $this->assertFalse($note->fresh()->is_pinned);

        $this->postJson(route('notes.autosave'), ['body' => 'أول نسخة'])->assertOk()->assertJson(['saved' => true]);
        $this->post(route('notes.store'), ['kind' => 'routine', 'body' => 'تاني نسخة']);

        $this->assertSame(1, Note::query()->where('kind', 'routine')->where('day', $this->today())->count());
        $this->assertDatabaseHas('notes', ['kind' => 'routine', 'body' => 'تاني نسخة']);
    }

    public function test_goals_add_step_delete(): void
    {
        $this->post(route('goals.store'), ['title' => 'قراءة ٣ كتب', 'scope' => 'month', 'target' => 2])->assertSessionHasNoErrors();
        $goal = Goal::query()->where('title', 'قراءة ٣ كتب')->firstOrFail();

        $this->patch(route('goals.step', $goal), ['action' => 'inc']);
        $this->patch(route('goals.step', $goal), ['action' => 'inc']);
        $this->patch(route('goals.step', $goal), ['action' => 'inc']);

        $goal->refresh();
        $this->assertSame(2, $goal->progress);
        $this->assertTrue($goal->is_done);

        $this->delete(route('goals.destroy', $goal));
        $this->assertModelMissing($goal);
    }
}
