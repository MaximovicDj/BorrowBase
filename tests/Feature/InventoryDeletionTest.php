<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Database\Factories\EquipmentFactory;
use Database\Factories\EquipmentUnitFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class InventoryDeletionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_role_without_delete_permissions_cannot_delete_inventory(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('admin'));
        $category = Category::factory()->create(['name' => 'Cameras', 'slug' => 'cameras']);
        $equipment = EquipmentFactory::new()->create();

        $this->actingAs($user);
        $this->delete(route('categories.destroy', $category))->assertForbidden();
        $this->delete(route('equipments.destroy', $equipment))->assertForbidden();

        $this->assertModelExists($category);
        $this->assertModelExists($equipment);
    }

    public function test_category_with_equipment_cannot_be_deleted(): void
    {
        $equipment = EquipmentFactory::new()->create(['status' => false]);
        $category = $equipment->category;

        $this->actingAs($this->userWithPermission('categories.delete'))
            ->from(route('categories.index'))
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHasErrors(['delete' => 'This category contains equipment. Move or delete the equipment before deleting the category.']);

        $this->assertModelExists($category);
        $this->assertModelExists($equipment);
    }

    public function test_equipment_with_even_a_retired_unit_cannot_be_deleted(): void
    {
        $unit = EquipmentUnitFactory::new()->create(['status' => 'retired']);
        $equipment = $unit->equipment;

        $this->actingAs($this->userWithPermission('equipment.delete'))
            ->from(route('equipments.edit', $equipment))
            ->delete(route('equipments.destroy', $equipment))
            ->assertRedirect(route('equipments.edit', $equipment))
            ->assertSessionHasErrors(['delete' => 'This equipment has linked units. Move or delete the units before deleting the equipment.']);

        $this->assertModelExists($equipment);
        $this->assertModelExists($unit);
    }

    public function test_empty_category_can_be_deleted(): void
    {
        $category = Category::factory()->create(['name' => 'Cameras', 'slug' => 'cameras']);

        $this->actingAs($this->userWithPermission('categories.delete'))
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHasNoErrors();

        $this->assertModelMissing($category);
    }

    public function test_equipment_without_units_can_be_deleted(): void
    {
        $equipment = EquipmentFactory::new()->create();

        $this->actingAs($this->userWithPermission('equipment.delete'))
            ->delete(route('equipments.destroy', $equipment))
            ->assertRedirect(route('equipments.index'))
            ->assertSessionHasNoErrors();

        $this->assertModelMissing($equipment);
    }

    private function userWithPermission(string $permission): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate($permission));

        return $user;
    }
}
