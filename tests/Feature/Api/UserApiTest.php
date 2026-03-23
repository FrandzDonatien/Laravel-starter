<?php

namespace Tests\Feature\Api;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_users(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory(5)->create();

        $this->actingAs($admin, 'sanctum')
             ->getJson('/api/v1/users')
             ->assertOk()
             ->assertJsonPath('success', true)
             ->assertJsonStructure(['data', 'meta' => ['total', 'current_page']]);
    }

    public function test_user_can_view_own_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
             ->getJson("/api/v1/users/{$user->uuid}")
             ->assertOk()
             ->assertJsonPath('data.email', $user->email);
    }

    public function test_admin_can_delete_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user  = User::factory()->create();

        $this->actingAs($admin, 'sanctum')
             ->deleteJson("/api/v1/users/{$user->uuid}")
             ->assertNoContent();

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_non_admin_cannot_delete_user(): void
    {
        $user   = User::factory()->create();
        $target = User::factory()->create();

        $this->actingAs($user, 'sanctum')
             ->deleteJson("/api/v1/users/{$target->uuid}")
             ->assertStatus(403);
    }
}
