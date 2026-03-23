<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    // ── Register ─────────────────────────────────────────────────

    public function test_user_can_register_via_api(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'name'                  => 'Jean Dupont',
            'email'                 => 'jean@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertStatus(201)
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data' => ['user' => ['uuid', 'name', 'email'], 'token']]);

        $this->assertDatabaseHas('users', ['email' => 'jean@example.com']);
    }

    public function test_register_fails_with_duplicate_email(): void
    {
        User::factory()->create(['email' => 'jean@example.com']);

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Jean', 'email' => 'jean@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])
        ->assertStatus(422)
        ->assertJsonPath('success', false)
        ->assertJsonStructure(['errors' => ['email']]);
    }

    // ── Login ────────────────────────────────────────────────────

    public function test_user_can_login_via_api(): void
    {
        User::factory()->create(['email' => 'jean@example.com', 'password' => 'password123']);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'jean@example.com', 'password' => 'password123',
        ])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['email' => 'jean@example.com']);

        $this->postJson('/api/v1/auth/login', ['email' => 'jean@example.com', 'password' => 'wrong'])
             ->assertStatus(401);
    }

    // ── Protected routes ─────────────────────────────────────────

    public function test_me_returns_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
             ->getJson('/api/v1/auth/me')
             ->assertOk()
             ->assertJsonPath('data.email', $user->email)
             ->assertJsonPath('data.uuid', $user->uuid);
    }

    public function test_unauthenticated_cannot_access_me(): void
    {
        $this->getJson('/api/v1/auth/me')->assertStatus(401);
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
             ->postJson('/api/v1/auth/logout')
             ->assertOk();
    }

    public function test_user_can_refresh_token(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
             ->postJson('/api/v1/auth/refresh')
             ->assertOk()
             ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_api_returns_json_on_unauthenticated(): void
    {
        $this->getJson('/api/v1/auth/me')
             ->assertStatus(401)
             ->assertJson(['success' => false]);
    }
}
