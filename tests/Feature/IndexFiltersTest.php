<?php

namespace Tests\Feature;

use App\Enum\PermissionEnum;
use App\Enum\RoleEnum;
use App\Models\Role;
use App\Models\User;
use Database\Factories\EquipmentFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class IndexFiltersTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['categories', PermissionEnum::CategoryViewAny, 'status'])]
    #[TestWith(['equipments', PermissionEnum::EquipmentViewAny, 'category'])]
    #[TestWith(['equipment_units', PermissionEnum::EquipmentUnitViewAny, 'status'])]
    #[TestWith(['users', PermissionEnum::UserViewAny, 'roleSearch'])]
    #[TestWith(['roles', PermissionEnum::RoleViewAny, 'name'])]
    public function test_index_authorizes_before_validating_filters(string $resource, PermissionEnum $permission, string $filter): void
    {
        $user = User::factory()->create();
        $url = route($resource.'.index', [$filter => ['invalid'], 'perPage' => 100000, 'page' => 0]);

        $this->actingAs($user)->getJson($url)->assertForbidden();

        $user->givePermissionTo(Permission::findOrCreate($permission->value));
        $response = $this->getJson($url)->assertUnprocessable()->assertInvalid($filter);

        if ($resource === 'roles') {
            $response->assertValid(['page', 'perPage']);
        } else {
            $response->assertInvalid(['page', 'perPage']);
        }
    }

    public function test_equipment_filters_combine_name_status_and_category(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate(PermissionEnum::EquipmentViewAny->value));
        $camera = EquipmentFactory::new()->create(['name' => 'Studio camera', 'status' => true]);
        EquipmentFactory::new()->create(['name' => 'Travel camera', 'status' => true]);
        EquipmentFactory::new()->create(['name' => 'Old camera', 'category_id' => $camera->category_id, 'status' => false]);
        EquipmentFactory::new()->create(['name' => 'Lens', 'category_id' => $camera->category_id, 'status' => true]);

        $this->actingAs($user)->get(route('equipments.index', [
            'name' => 'camera', 'category' => $camera->category_id, 'status' => 'active',
        ]))->assertInertia(fn (Assert $page): Assert => $page
            ->where('equipments.meta.per_page', 10)
            ->has('equipments.data', 1)
            ->where('equipments.data.0.id', $camera->id)
            ->where('equipments.data.0.status', true));
    }

    public function test_user_pagination_preserves_role_and_status_filters(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate(PermissionEnum::UserViewAny->value));
        $role = Role::findOrCreate(RoleEnum::Staff->value);
        User::factory()->count(6)->create()->each(fn (User $member) => $member->assignRole($role));

        $this->actingAs($user)->get(route('users.index', [
            'roleSearch' => $role->name, 'status' => 'active', 'perPage' => 5,
        ]))->assertInertia(fn (Assert $page): Assert => $page
            ->where('users.meta.total', 6)
            ->has('users.data', 5)
            ->where('users.links.next', fn (string $url): bool => str_contains($url, 'roleSearch=Staff')
                && str_contains($url, 'status=active') && str_contains($url, 'perPage=5')));
    }
}
