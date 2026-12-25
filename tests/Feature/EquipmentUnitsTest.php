<?php

namespace Tests\Feature;

use App\Models\EquipmentUnit;
use App\Models\User;
use Database\Factories\EquipmentFactory;
use Database\Factories\EquipmentUnitFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Collection;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class EquipmentUnitsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('equipment_units.index'))->assertRedirect(route('login'));
    }

    public function test_users_without_permissions_cannot_access_equipment_unit_routes(): void
    {
        $unit = EquipmentUnitFactory::new()->create();
        $this->actingAs(User::factory()->create());

        $this->get(route('equipment_units.index'))->assertForbidden();
        $this->get(route('equipment_units.create'))->assertForbidden();
        $this->post(route('equipment_units.store'))->assertForbidden();
        $this->get(route('equipment_units.show', $unit))->assertForbidden();
        $this->get(route('equipment_units.edit', $unit))->assertForbidden();
        $this->patch(route('equipment_units.update', $unit))->assertForbidden();
        $this->delete(route('equipment_units.destroy', $unit))->assertForbidden();
    }

    public function test_equipment_edit_does_not_disclose_units_without_list_permission(): void
    {
        $unit = EquipmentUnitFactory::new()->create();
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('equipment.update'));

        $this->actingAs($user)->get(route('equipments.edit', $unit->equipment_id))
            ->assertOk()
            ->assertInertia(fn (Assert $page): Assert => $page->missing('equipment.data.equipmentUnits'));
    }

    public function test_authorized_users_can_view_an_empty_equipment_unit_list(): void
    {
        $user = $this->createViewer();

        $this->actingAs($user)
            ->get(route('equipment_units.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page): Assert => $page
                ->component('equipment_units/Index')
                ->has('equipmentUnits.data', 0)
                ->where('equipmentUnits.meta.per_page', 10));
    }

    public function test_equipment_units_are_paginated_newest_first_with_their_equipment_name(): void
    {
        $equipment = EquipmentFactory::new()->create();
        $units = EquipmentUnitFactory::new()->count(7)->create([
            'equipment_id' => $equipment->id,
            'attributes' => ['ram' => '16GB', 'charger_included' => false],
        ]);

        $this->actingAs($this->createViewer())
            ->get(route('equipment_units.index', ['page' => 2, 'perPage' => 5]))
            ->assertOk()
            ->assertInertia(fn (Assert $page): Assert => $page
                ->has('equipmentUnits.data', 2)
                ->where('equipmentUnits.meta.current_page', 2)
                ->where('equipmentUnits.meta.total', 7)
                ->where('equipmentUnits.data.0.id', $units[1]->id)
                ->where('equipmentUnits.data.0.equipment_id', $equipment->id)
                ->where('equipmentUnits.data.0.equipment_name', $equipment->name)
                ->where('equipmentUnits.data.0.attributes.ram', '16GB')
                ->where('equipmentUnits.data.0.attributes.charger_included', false)
                ->where('equipmentUnits.data.1.asset_tag', $units[0]->asset_tag));
    }

    public function test_search_matches_either_identifier_and_applies_status_to_both(): void
    {
        $equipment = EquipmentFactory::new()->create();
        $factory = EquipmentUnitFactory::new()->state(['equipment_id' => $equipment->id, 'status' => 'maintenance']);
        $tag = $factory->create(['asset_tag' => 'TAG-Alpha-1']);
        $serial = $factory->create(['serial_number' => 'SN-Alpha-2']);
        $factory->create(['asset_tag' => 'TAG-Alpha-3', 'status' => 'retired']);
        $factory->create(['serial_number' => 'SN-Alpha-4', 'status' => 'available']);
        $factory->create(['asset_tag' => 'UNRELATED']);

        $this->actingAs($this->createViewer())
            ->get(route('equipment_units.index', ['name' => 'alpha', 'status' => 'maintenance']))
            ->assertInertia(fn (Assert $page): Assert => $page
                ->where('name', 'alpha')
                ->where('status', 'maintenance')
                ->where('equipmentUnits.meta.total', 2)
                ->where('equipmentUnits.data.0.id', $serial->id)
                ->where('equipmentUnits.data.1.id', $tag->id));
    }

    public function test_authorized_user_can_create_and_view_a_unit_with_json_attributes(): void
    {
        $equipment = EquipmentFactory::new()->create();
        $this->actingAs($this->createViewer('create', 'view'));
        $this->get(route('equipment_units.create'))
            ->assertInertia(fn (Assert $page): Assert => $page
                ->component('equipment_units/Create')
                ->where('equipments.0.id', $equipment->id)
                ->where('statuses', ['available', 'maintenance', 'retired']));

        $this->post(route('equipment_units.store'), [
            'equipment_id' => $equipment->id,
            'asset_tag' => 'EQ-001',
            'serial_number' => 'SN-001',
            'status' => 'available',
            'attributes' => '{"color":"Black","charger":false}',
            'condition_notes' => 'New',
            'create_another' => true,
        ])->assertRedirect(route('equipment_units.create'));

        $unit = EquipmentUnit::sole();
        $this->get(route('equipment_units.show', $unit))
            ->assertInertia(fn (Assert $page): Assert => $page
                ->component('equipment_units/Show')
                ->where('equipmentUnit.data.asset_tag', 'EQ-001')
                ->where('equipmentUnit.data.serial_number', 'SN-001')
                ->where('equipmentUnit.data.equipment_name', $equipment->name)
                ->where('equipmentUnit.data.attributes.charger', false)
                ->where('equipmentUnit.data.condition_notes', 'New'));
    }

    public function test_edit_restores_attribute_entry_order_after_create_and_update(): void
    {
        $this->actingAs($this->createViewer('create', 'update'));
        $data = [
            'equipment_id' => EquipmentFactory::new()->create()->id,
            'asset_tag' => 'EQ-ORDER',
            'status' => 'available',
            'attributes' => ['ram' => '128', 'ssd' => '128', 'rom' => '512'],
        ];
        $this->post(route('equipment_units.store'), $data)->assertSessionHasNoErrors();
        $unit = EquipmentUnit::sole();
        $this->assertSame(['ram', 'ssd', 'rom'], $unit->attribute_order);

        $data['attributes'] = ['ram' => '128', 'ssd' => '128', 'cpu' => 'i5'];
        $this->patch(route('equipment_units.update', $unit), $data)->assertSessionHasNoErrors();
        $this->assertSame(['ram', 'ssd', 'cpu'], $unit->refresh()->attribute_order);

        $unit->update(['attributes' => array_reverse($data['attributes'], true)]);
        $this->get(route('equipment_units.edit', $unit))
            ->assertInertia(fn (Assert $page): Assert => $page
                ->where('equipmentUnit.data.attributes', fn (Collection $attributes): bool => $attributes->keys()->all() === ['ram', 'ssd', 'cpu']));
    }

    public function test_edit_can_keep_identifiers_and_clear_optional_fields(): void
    {
        $unit = EquipmentUnitFactory::new()->create(['serial_number' => 'SN-001', 'attributes' => ['color' => 'Blue']]);
        $this->actingAs($this->createViewer('update'));
        $this->get(route('equipment_units.edit', $unit))
            ->assertInertia(fn (Assert $page): Assert => $page
                ->component('equipment_units/Edit')
                ->where('equipmentUnit.data.id', $unit->id));

        $this->patch(route('equipment_units.update', $unit), [
            'equipment_id' => $unit->equipment_id,
            'asset_tag' => $unit->asset_tag,
            'serial_number' => $unit->serial_number,
            'status' => 'retired',
            'attributes' => '',
        ])->assertRedirect(route('equipment_units.index'));

        $this->assertDatabaseHas('equipment_units', ['id' => $unit->id, 'status' => 'retired', 'attributes' => null]);
    }

    public function test_invalid_fields_and_duplicate_identifiers_are_rejected(): void
    {
        $unit = EquipmentUnitFactory::new()->create(['serial_number' => 'SN-001']);
        $this->actingAs($this->createViewer('create'))
            ->post(route('equipment_units.store'), [
                'equipment_id' => -1,
                'asset_tag' => $unit->asset_tag,
                'serial_number' => $unit->serial_number,
                'status' => 'invalid',
                'attributes' => '{bad json}',
            ])->assertSessionHasErrors(['equipment_id', 'asset_tag', 'serial_number', 'status', 'attributes']);

        $this->assertDatabaseCount('equipment_units', 1);
    }

    public function test_authorized_user_can_delete_a_unit(): void
    {
        $unit = EquipmentUnitFactory::new()->create();

        $this->actingAs($this->createViewer('delete'))
            ->delete(route('equipment_units.destroy', $unit))
            ->assertRedirect(route('equipment_units.index'));

        $this->assertModelMissing($unit);
        $this->assertDatabaseHas('equipment', ['id' => $unit->equipment_id]);
    }

    private function createViewer(string ...$abilities): User
    {
        $user = User::factory()->create();
        foreach (['viewAny', ...$abilities] as $ability) {
            $user->givePermissionTo(Permission::findOrCreate("equipment_units.{$ability}"));
        }

        return $user;
    }
}
