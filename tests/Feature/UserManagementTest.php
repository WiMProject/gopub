<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        $roleModel = Role::firstOrCreate(
            ['name' => $role],
            ['description' => ucfirst($role)]
        );

        return User::factory()->create(['role_id' => $roleModel->id]);
    }

    public function test_admins_can_access_user_management(): void
    {
        $admin = $this->userWithRole(Role::ADMIN);

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk();
    }

    public function test_regular_users_cannot_access_user_management(): void
    {
        $user = $this->userWithRole(Role::USER);

        $this->actingAs($user)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_admins_cannot_delete_themselves(): void
    {
        $admin = $this->userWithRole(Role::ADMIN);

        $this->actingAs($admin)
            ->delete(route('users.destroy', $admin))
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_the_last_admin_cannot_be_demoted(): void
    {
        $admin = $this->userWithRole(Role::ADMIN);
        $userRole = Role::firstOrCreate(
            ['name' => Role::USER],
            ['description' => 'Regular user']
        );

        $this->actingAs($admin)
            ->put(route('users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role_id' => $userRole->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role_id' => Role::where('name', Role::ADMIN)->value('id'),
        ]);
    }
}
