<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AccessManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_updating_a_user_replaces_roles(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('member'));
        $role = Role::findOrCreate('staff');

        $this->actingAs($this->userWithPermission('users.update'))
            ->patch(route('users.update', $user), ['name' => 'Alex', 'role' => [$role->id]])
            ->assertRedirect(route('users.index'));

        $this->assertSame('Alex', $user->refresh()->name);
        $this->assertSame(['staff'], $user->getRoleNames()->all());
    }

    public function test_updating_a_role_replaces_permissions(): void
    {
        $role = Role::findOrCreate('staff');
        $role->givePermissionTo(Permission::findOrCreate('equipment.view'));
        $permission = Permission::findOrCreate('categories.view');

        $this->actingAs($this->userWithPermission('roles.update'))
            ->patch(route('roles.update', $role), ['name' => 'editor', 'permissions' => [$permission->id]])
            ->assertRedirect(route('roles.index'));

        $this->assertSame('editor', $role->refresh()->name);
        $this->assertSame(['categories.view'], $role->permissions->pluck('name')->all());
    }

    public function test_invalid_role_prevents_user_changes(): void
    {
        $user = User::factory()->create(['name' => 'Alex']);

        $this->actingAs($this->userWithPermission('users.update'))
            ->patch(route('users.update', $user), ['name' => 'Sam', 'role' => [0]])
            ->assertSessionHasErrors('role.0');

        $this->assertSame('Alex', $user->refresh()->name);
    }

    public function test_invalid_permission_prevents_role_changes(): void
    {
        $role = Role::findOrCreate('staff');

        $this->actingAs($this->userWithPermission('roles.update'))
            ->patch(route('roles.update', $role), ['name' => 'editor', 'permissions' => [0]])
            ->assertSessionHasErrors('permissions.0');

        $this->assertSame('staff', $role->refresh()->name);
    }

    public function test_active_user_can_be_deactivated(): void
    {
        $user = User::factory()->create(['status' => true]);

        $this->actingAs($this->userWithPermission('users.toggle-status'))
            ->post(route('users.toggle.status', $user))->assertOk();

        $this->assertFalse($user->refresh()->status);
    }

    public function test_unauthorized_role_writes_are_rejected_before_validation(): void
    {
        $role = Role::findOrCreate('staff');

        $this->actingAs(User::factory()->create());
        $this->post(route('roles.store'))->assertForbidden();
        $this->patch(route('roles.update', $role))->assertForbidden();
    }

    public function test_unauthorized_user_updates_are_rejected_before_validation(): void
    {
        $user = User::factory()->create();

        $this->actingAs(User::factory()->create())
            ->patch(route('users.update', $user))
            ->assertForbidden();
    }

    public function test_authorized_user_can_create_a_role(): void
    {
        $this->actingAs($this->userWithPermission('roles.create'))
            ->post(route('roles.store'), ['name' => 'editor'])
            ->assertRedirect(route('roles.edit', Role::where('name', 'editor')->firstOrFail()));
    }

    private function userWithPermission(string $permission): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate($permission));

        return $user;
    }
}
