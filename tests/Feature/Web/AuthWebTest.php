<?php

namespace Tests\Feature\Web;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_loads(): void
    {
        $this->get(route('login'))->assertOk()->assertViewIs('pages.auth.login');
    }

    public function test_register_page_loads(): void
    {
        $this->get(route('register'))->assertOk()->assertViewIs('pages.auth.register');
    }

    public function test_user_can_login_via_form(): void
    {
        $user = User::factory()->create(['email' => 'jean@test.com', 'password' => 'password']);

        $this->post(route('login.submit'), ['email' => 'jean@test.com', 'password' => 'password'])
             ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        User::factory()->create(['email' => 'jean@test.com']);

        $this->post(route('login.submit'), ['email' => 'jean@test.com', 'password' => 'wrong'])
             ->assertRedirect()
             ->assertSessionHasErrors('email');
    }

    public function test_authenticated_user_redirected_from_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('login'))->assertRedirect(route('dashboard'));
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_dashboard_requires_auth(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_dashboard_accessible_when_authenticated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
    }
}
