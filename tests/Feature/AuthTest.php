<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\EssentialsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/c/goals')->assertRedirect(route('login'));
        $this->post('/tasks', ['title' => 'x'])->assertRedirect(route('login'));
        $this->postJson('/counter/water', ['action' => 'inc'])->assertUnauthorized();

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_login_page_renders(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('دخول');
    }

    public function test_user_can_log_in_and_out(): void
    {
        $user = User::factory()->create(['email' => 'me@example.com', 'password' => 'secret-pass']);

        $this->post(route('login.attempt'), ['email' => 'me@example.com', 'password' => 'secret-pass'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected_and_throttled(): void
    {
        User::factory()->create(['email' => 'me@example.com', 'password' => 'secret-pass']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.attempt'), ['email' => 'me@example.com', 'password' => 'wrong'])
                ->assertSessionHasErrors('email');
        }

        // حتى بالباسورد الصح، بعد ٥ محاولات غلط لازم يستنى
        $this->post(route('login.attempt'), ['email' => 'me@example.com', 'password' => 'secret-pass'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_create_user_command(): void
    {
        $this->artisan('yawmi:user', ['email' => 'Owner@Example.com', '--name' => 'علي', '--password' => 'long-enough'])
            ->assertSuccessful();

        $this->assertDatabaseHas('users', ['email' => 'owner@example.com', 'name' => 'علي']);

        $this->artisan('yawmi:user', ['email' => 'owner@example.com', '--password' => 'short'])
            ->assertFailed();
    }

    public function test_production_seed_has_categories_but_no_demo_data(): void
    {
        $this->seed(EssentialsSeeder::class);
        $this->seed(EssentialsSeeder::class); // مرتين = مفيش تكرار

        $this->assertDatabaseCount('categories', 8);
        $this->assertDatabaseCount('routines', 6);
        $this->assertDatabaseCount('tasks', 0);
        $this->assertDatabaseCount('users', 0);
    }
}
