<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\EquipmentUnit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_inventory_and_users_can_be_seeded_twice_without_duplicates(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('categories', 25);
        $this->assertDatabaseCount('equipment', 12);
        $this->assertDatabaseCount('equipment_units', 36);
        $this->assertDatabaseCount('users', 10);
        $this->assertSame(12, Equipment::has('equipmentUnits', '=', 3)->count());

        $this->post(route('login.store'), ['email' => 'admin@example.com', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs(User::where('email', 'admin@example.com')->firstOrFail());
    }

    public function test_seeded_roles_have_the_expected_equipment_unit_permissions(): void
    {
        $this->seed();

        $unit = EquipmentUnit::firstOrFail();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $staff = User::where('email', 'staff@example.com')->firstOrFail();
        $member = User::where('email', 'member@example.com')->firstOrFail();

        $this->assertTrue($admin->can('toggleStatus', $unit->equipment));
        $this->assertFalse($staff->can('toggleStatus', $unit->equipment));

        foreach (['viewAny', 'view', 'create', 'update', 'delete'] as $ability) {
            $subject = in_array($ability, ['viewAny', 'create'], true) ? EquipmentUnit::class : $unit;

            $this->assertTrue($admin->hasPermissionTo("equipment_units.{$ability}"));
            $this->assertTrue($admin->can($ability, $subject));
            $this->assertSame(in_array($ability, ['viewAny', 'view'], true), $staff->can($ability, $subject));
            $this->assertFalse($member->can($ability, $subject));
        }
    }
}
