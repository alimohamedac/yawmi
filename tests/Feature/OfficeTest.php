<?php

namespace Tests\Feature;

use App\Models\OfficeTask;
use App\Models\User;
use Database\Seeders\OfficeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfficeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(OfficeSeeder::class);
    }

    /** يفتح الصفحة ويرجّع التوكن المطبوع في الـ meta */
    private function tokenFor(User $user): string
    {
        $html = $this->actingAs($user)->get('/office')->assertOk()->getContent();
        preg_match('/<meta name="office-token" content="([^"]+)"/', $html, $m);
        $this->assertNotEmpty($m[1] ?? null);

        return $m[1];
    }

    public function test_guests_cannot_reach_the_office(): void
    {
        $this->get('/office')->assertRedirect(route('login'));
        $this->getJson('/api/office')->assertUnauthorized();
        $this->getJson('/api/office', ['Authorization' => 'Bearer nope'])->assertUnauthorized();
        $this->postJson('/api/office/tasks', ['title' => 'x'])->assertUnauthorized();
    }

    public function test_page_wires_assets_config_and_token(): void
    {
        $user = User::factory()->create();
        $html = $this->actingAs($user)->get('/office')->assertOk()->getContent();

        $this->assertStringContainsString('vendor/office/styles.css', $html);
        $this->assertStringContainsString('vendor/office/app.js', $html);
        $this->assertStringContainsString('window.YAWMY_CONFIG', $html);
        $this->assertStringNotContainsString('mock-data.js', $html);
        $this->assertNotNull($user->fresh()->office_token);
    }

    public function test_index_matches_the_example_shape(): void
    {
        $user = User::factory()->create();
        $res = $this->actingAs($user)->getJson('/api/office')->assertOk();

        $res->assertJsonMissingPath('data')
            ->assertJsonCount(8, 'workers')
            ->assertJsonCount(10, 'tasks')
            ->assertJsonPath('workers.0.id', 'w1')
            ->assertJsonPath('workers.0.desk_index', 0)
            ->assertJsonPath('tasks.0.id', 't1')
            ->assertJsonPath('tasks.0.assignee', 'w1')
            ->assertJsonPath('tasks.4.assignee', null);

        $this->assertStringContainsString('تفريغ الكلام', $res->getContent()); // مش \uXXXX

        $example = json_decode(file_get_contents(base_path('api-response.example.json')), true);
        $json = $res->json();
        $this->assertSame(array_keys($example), array_keys($json));
        $this->assertSame(array_keys($example['workers'][0]), array_keys($json['workers'][0]));
        $this->assertSame(array_keys($example['tasks'][0]), array_keys($json['tasks'][0]));
        foreach ($example['workers'] as $i => $w) {
            $this->assertSame($w, $json['workers'][$i]);
        }
        foreach ($example['tasks'] as $i => $t) {
            unset($t['created_at'], $json['tasks'][$i]['created_at']);
            $this->assertEquals($t['done_at'] ? strtotime($t['done_at']) : null, $json['tasks'][$i]['done_at'] ? strtotime($json['tasks'][$i]['done_at']) : null);
            unset($t['done_at'], $json['tasks'][$i]['done_at']);
            $this->assertEquals($t, $json['tasks'][$i]);
        }
    }

    public function test_bearer_token_reads_and_writes(): void
    {
        $token = $this->tokenFor(User::factory()->create());
        $this->app['auth']->forgetGuards();
        $h = ['Authorization' => 'Bearer '.$token];

        $this->getJson('/api/office', $h)->assertOk()->assertJsonCount(8, 'workers');

        $this->postJson('/api/office/tasks', ['title' => 'مهمة جديدة', 'kind' => 'agent', 'worker_id' => 'w3'], $h)
            ->assertCreated()
            ->assertJsonPath('id', 't11')
            ->assertJsonPath('assignment', 'manual')
            ->assertJsonPath('assignee', 'w3')
            ->assertJsonPath('status', 'waiting');

        $this->postJson('/api/office/tasks', ['title' => 'من غير موظف'], $h)
            ->assertCreated()->assertJsonPath('assignment', 'auto')->assertJsonPath('assignee', null);

        $this->postJson('/api/office/tasks', ['title' => str_repeat('x', 71)], $h)->assertUnprocessable();
        $this->postJson('/api/office/tasks', ['title' => 'x', 'worker_id' => 'w99'], $h)->assertUnprocessable();

        $this->patchJson('/api/office/tasks/5', ['status' => 'working', 'assignee' => 'w6', 'progress' => 0.5], $h)
            ->assertOk()->assertJsonPath('id', 't5')->assertJsonPath('assignee', 'w6')->assertJsonPath('progress', 0.5);

        $this->patchJson('/api/office/tasks/5', ['status' => 'done'], $h)->assertOk()->assertJsonPath('progress', 1);
        $this->assertNotNull(OfficeTask::find(5)->done_at);
    }

    public function test_session_alone_cannot_write(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/office/tasks', ['title' => 'x'])->assertUnauthorized();
    }
}
