<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Database\Factories\EquipmentFactory;
use Database\Factories\EquipmentUnitFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class EquipmentControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_shows_the_total_unit_count_for_each_equipment(): void
    {
        EquipmentFactory::new()->create();
        $equipment = EquipmentFactory::new()->create();
        EquipmentUnitFactory::new()->create(['equipment_id' => $equipment->id, 'status' => 'available']);
        EquipmentUnitFactory::new()->create(['equipment_id' => $equipment->id, 'status' => 'maintenance']);

        $this->actingAs($this->userWithPermission('equipment.viewAny'))
            ->get(route('equipments.index'))
            ->assertInertia(fn (Assert $page): Assert => $page
                ->component('equipments/Index')
                ->where('equipments.data.0.unitsCount', 2)
                ->where('equipments.data.1.unitsCount', 0));
    }

    public function test_creating_equipment_generates_a_slug(): void
    {
        $category = Category::factory()->create(['name' => 'Cameras', 'slug' => 'cameras']);
        $attributes = ['name' => 'Studio Camera', 'category_id' => $category->id];

        $this->actingAs($this->userWithPermission('equipment.create'))
            ->post(route('equipments.store'), $attributes)
            ->assertRedirect(route('equipments.index'));

        $this->assertDatabaseHas(Equipment::class, [...$attributes, 'slug' => 'studio-camera']);
    }

    public function test_renaming_equipment_updates_its_slug(): void
    {
        $equipment = EquipmentFactory::new()->create();

        $this->actingAs($this->userWithPermission('equipment.update'))
            ->patch(route('equipments.update', $equipment), ['name' => 'Studio Camera', 'category_id' => $equipment->category_id])
            ->assertRedirect(route('equipments.index'));

        $this->assertDatabaseHas(Equipment::class, ['id' => $equipment->id, 'name' => 'Studio Camera', 'slug' => 'studio-camera']);
    }

    public function test_equipment_can_keep_its_own_name_and_slug(): void
    {
        $equipment = EquipmentFactory::new()->create();

        $this->actingAs($this->userWithPermission('equipment.update'))
            ->patch(route('equipments.update', $equipment), [
                'name' => $equipment->name,
                'category_id' => $equipment->category_id,
                'description' => 'New description',
            ])->assertRedirect(route('equipments.index'));

        $this->assertDatabaseHas(Equipment::class, ['id' => $equipment->id, 'description' => 'New description', 'slug' => $equipment->slug]);
    }

    public function test_equipment_cannot_take_another_items_name_or_slug(): void
    {
        EquipmentFactory::new()->create(['name' => 'Studio Camera', 'slug' => 'studio-camera']);
        $equipment = EquipmentFactory::new()->create();
        $this->actingAs($this->userWithPermission('equipment.update'));

        foreach (['Studio Camera', 'Studio-Camera'] as $name) {
            $this->patch(route('equipments.update', $equipment), ['name' => $name, 'category_id' => $equipment->category_id])
                ->assertSessionHasErrors('name');
        }

        $this->assertDatabaseHas(Equipment::class, ['id' => $equipment->id, 'name' => $equipment->name, 'slug' => $equipment->slug]);
    }

    public function test_creation_rejects_duplicate_empty_and_oversized_slugs(): void
    {
        $equipment = EquipmentFactory::new()->create(['name' => 'Studio Camera', 'slug' => 'studio-camera']);
        $this->actingAs($this->userWithPermission('equipment.create'));

        foreach (['Studio-Camera', '!!!', str_repeat('a@', 100)] as $name) {
            $this->post(route('equipments.store'), ['name' => $name, 'category_id' => $equipment->category_id])
                ->assertSessionHasErrors('name');
        }

        $this->assertDatabaseCount(Equipment::class, 1);
    }

    public function test_only_authorized_users_can_toggle_equipment_status(): void
    {
        $equipment = EquipmentFactory::new()->create(['status' => true]);
        $url = route('equipments.toggle.status', $equipment);

        $this->actingAs(User::factory()->create())->post($url)->assertForbidden();
        $this->assertTrue((bool) $equipment->refresh()->status);

        $this->actingAs($this->userWithPermission('equipment.toggle-status'))->post($url)->assertOk();
        $this->assertFalse((bool) $equipment->refresh()->status);
    }

    public function test_unauthorized_equipment_writes_are_rejected_before_validation(): void
    {
        $equipment = EquipmentFactory::new()->create();

        $this->actingAs(User::factory()->create());
        $this->post(route('equipments.store'))->assertForbidden();
        $this->patch(route('equipments.update', $equipment))->assertForbidden();
    }

    private function userWithPermission(string $permission): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate($permission));

        return $user;
    }
}
