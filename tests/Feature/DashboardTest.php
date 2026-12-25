<?php

namespace Tests\Feature;

use App\Enum\PermissionEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_permission_names_are_shared_separately_from_granted_permissions(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate(PermissionEnum::CategoryViewAny->value));

        $this->actingAs($user)->get(route('dashboard'))
            ->assertInertia(fn (Assert $page): Assert => $page
                ->has('auth.permissionNames', count(PermissionEnum::cases()))
                ->where('auth.permissionNames.CategoryViewAny', 'categories.viewAny')
                ->where('auth.permissionNames.EquipmentUnitDelete', 'equipment_units.delete')
                ->has('auth.permissions', 1)
                ->where('auth.permissions.0.name', 'categories.viewAny'));
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));
        $response->assertOk();
    }
}
