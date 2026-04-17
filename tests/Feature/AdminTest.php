<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    // -----------------------------------------------------------------------
    // Access control
    // -----------------------------------------------------------------------

    public function test_guest_cannot_access_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $this->actingAs(User::factory()->create())
             ->get('/admin')
             ->assertForbidden();
    }

    public function test_admin_can_access_admin_panel(): void
    {
        $this->actingAs(User::factory()->admin()->create())
             ->get('/admin')
             ->assertOk();
    }

    public function test_admin_can_view_users_list(): void
    {
        $this->actingAs(User::factory()->admin()->create())
             ->get('/admin/users')
             ->assertOk();
    }

    public function test_regular_user_cannot_access_users_list(): void
    {
        $this->actingAs(User::factory()->create())
             ->get('/admin/users')
             ->assertForbidden();
    }

    // -----------------------------------------------------------------------
    // Role helpers
    // -----------------------------------------------------------------------

    public function test_admin_user_is_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertTrue($admin->isAdmin());
    }

    public function test_regular_user_is_not_admin(): void
    {
        $user = User::factory()->create();

        $this->assertFalse($user->isAdmin());
    }

    public function test_factory_default_role_is_user(): void
    {
        $user = User::factory()->create();

        $this->assertEquals('user', $user->role);
    }

    public function test_admins_scope_returns_only_admins(): void
    {
        User::factory(3)->create();
        User::factory(2)->admin()->create();

        $this->assertCount(2, User::admins()->get());
    }
}
