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
            ->assertJsonCount(10, 'workers')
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

        $this->getJson('/api/office', $h)->assertOk()->assertJsonCount(10, 'workers');

        $this->postJson('/api/office/tasks', ['title' => 'مهمة جديدة', 'kind' => 'agent', 'worker_id' => 'w3'], $h)
            ->assertCreated()
            ->assertJsonPath('id', 't11')
            ->assertJsonPath('assignment', 'manual')
            ->assertJsonPath('assignee', 'w3')
            ->assertJsonPath('status', 'waiting');

        // من غير موظف ومن غير كلمة معروفة → سب-إيجنت البحث والمهام العامة
        $this->postJson('/api/office/tasks', ['title' => 'حاجة عامة'], $h)
            ->assertCreated()->assertJsonPath('assignment', 'auto')
            ->assertJsonPath('role_key', 'research')->assertJsonPath('assignee', 'w10');

        // الواجهة بتبعت worker_id رقم مش "w3"
        $this->postJson('/api/office/tasks', ['title' => 'رقم', 'worker_id' => 3], $h)
            ->assertCreated()->assertJsonPath('assignee', 'w3')->assertJsonPath('role_key', 'write');

        $this->postJson('/api/office/tasks', ['title' => str_repeat('x', 71)], $h)->assertUnprocessable();
        $this->postJson('/api/office/tasks', ['title' => 'x', 'worker_id' => 'w99'], $h)->assertUnprocessable();

        $this->patchJson('/api/office/tasks/5', ['status' => 'working', 'assignee' => 'w6', 'progress' => 0.5], $h)
            ->assertOk()->assertJsonPath('id', 't5')->assertJsonPath('assignee', 'w6')->assertJsonPath('progress', 0.5);

        $this->patchJson('/api/office/tasks/5', ['status' => 'done'], $h)->assertOk()->assertJsonPath('progress', 1);
        $this->assertNotNull(OfficeTask::find(5)->done_at);
    }

    public function test_tasks_are_routed_to_the_right_sub_agent(): void
    {
        $h = ['Authorization' => 'Bearer '.$this->tokenFor(User::factory()->create())];
        $this->app['auth']->forgetGuards();

        $cases = [
            'نشر ريل المطعم' => ['publish', 'w8'],      // أول كلمة بتكسب (مش المونتاج)
            'مونتاج ريل جديد' => ['edit', 'w5'],
            'كاروسيل عن العروض' => ['carousel', 'w6'],
            'محتوى لصفحة العيادة' => ['write', 'w3'],
            'ضيف منتجات جديدة على المتجر' => ['ecommerce', 'w9'],
            'Shopify order export' => ['ecommerce', 'w9'],
        ];
        foreach ($cases as $title => [$role, $worker]) {
            $this->postJson('/api/office/tasks', ['title' => $title, 'source' => 'telegram'], $h)
                ->assertCreated()
                ->assertJsonPath('role_key', $role)
                ->assertJsonPath('assignee', $worker)
                ->assertJsonPath('assignment', 'auto')
                ->assertJsonPath('source', 'telegram');
        }

        // role_key صريح بيغلب التخمين، ومهام "أنا" مش بتروح لحد
        $this->postJson('/api/office/tasks', ['title' => 'أي حاجة', 'role_key' => 'analyze'], $h)
            ->assertJsonPath('role_key', 'analyze')->assertJsonPath('assignee', 'w4');
        $this->postJson('/api/office/tasks', ['title' => 'نشر بوست', 'kind' => 'self'], $h)
            ->assertJsonPath('role_key', null)->assertJsonPath('assignee', null);
        $this->postJson('/api/office/tasks', ['title' => 'x', 'role_key' => 'nope'], $h)->assertUnprocessable();
    }

    public function test_progress_and_reopen_are_persisted(): void
    {
        $h = ['Authorization' => 'Bearer '.$this->tokenFor(User::factory()->create())];
        $this->app['auth']->forgetGuards();

        $this->patchJson('/api/office/tasks/5', ['status' => 'working', 'progress' => 0.4], $h)
            ->assertJsonPath('status', 'working')->assertJsonPath('done_at', null);
        $this->patchJson('/api/office/tasks/5', ['status' => 'done'], $h)->assertJsonPath('progress', 1);
        $this->patchJson('/api/office/tasks/5', ['status' => 'waiting'], $h)
            ->assertJsonPath('progress', 0)->assertJsonPath('done_at', null);
    }

    public function test_patch_accepts_prefixed_ids_like_the_frontend_sends(): void
    {
        $h = ['Authorization' => 'Bearer '.$this->tokenFor(User::factory()->create())];
        $this->app['auth']->forgetGuards();

        $this->patchJson('/api/office/tasks/t5', ['status' => 'working', 'progress' => 0.3], $h)
            ->assertOk()->assertJsonPath('id', 't5')->assertJsonPath('status', 'working');
        $this->patchJson('/api/office/tasks/t999', ['progress' => 0.1], $h)->assertNotFound();
        $this->patchJson('/api/office/tasks/abc', ['progress' => 0.1], $h)->assertNotFound();
    }

    public function test_auto_assign_routes_back_to_the_specialist(): void
    {
        $h = ['Authorization' => 'Bearer '.$this->tokenFor(User::factory()->create())];
        $this->app['auth']->forgetGuards();

        // مهمة الثمبنيل كانت متسندة بالإيد لكريم — "توزيع تلقائي" يرجّعها لصاحب التخصص مش يسيبها من غير حد
        $this->patchJson('/api/office/tasks/t6', ['assignee' => null], $h)
            ->assertJsonPath('assignment', 'auto')->assertJsonPath('assignee', 'w7');
    }

    public function test_cli_api_token_for_external_tools(): void
    {
        $user = User::factory()->create(['email' => 'me@example.com']);
        $this->artisan('yawmi:office-token', ['email' => 'me@example.com'])->assertSuccessful();
        $hash = $user->fresh()->office_api_token;
        $this->assertNotNull($hash);

        // التوكن بيتطبع مرة واحدة — نعمل واحد معروف بنفس الطريقة عشان نجرّبه
        $user->forceFill(['office_api_token' => hash('sha256', 'yo_tool')])->save();
        $h = ['Authorization' => 'Bearer yo_tool'];
        $this->postJson('/api/office/tasks', ['title' => 'تفريغ فويس', 'source' => 'whatsapp'], $h)
            ->assertCreated()->assertJsonPath('assignee', 'w1');

        // فتح الصفحة (اللي بيغيّر توكن الصفحة) مش بيبوّظ توكن التول
        $this->actingAs($user)->get('/office')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->postJson('/api/office/tasks', ['title' => 'x'], $h)->assertCreated();

        $this->artisan('yawmi:office-token', ['email' => 'me@example.com', '--revoke' => true])->assertSuccessful();
        $this->postJson('/api/office/tasks', ['title' => 'x'], $h)->assertUnauthorized();
    }

    public function test_session_alone_cannot_write(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/office/tasks', ['title' => 'x'])->assertUnauthorized();
    }
}
