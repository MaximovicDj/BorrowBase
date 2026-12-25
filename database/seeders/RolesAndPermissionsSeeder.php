<?php

namespace Database\Seeders;

use App\Enum\RoleEnum;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(PermissionRegistrar $registrar): void
    {
        $registrar->forgetCachedPermissions();

        $actions = ['view', 'viewAny', 'create', 'update', 'delete'];
        $resources = [
            'categories' => [...$actions, 'toggle-status'],
            'users' => [...$actions, 'assign-roles', 'toggle-status'],
            'roles' => [...$actions, 'assign-permissions'],
            'equipment' => [...$actions, 'assign-permissions'],
            'equipment_units' => $actions,
        ];

        $permissions = [];
        foreach ($resources as $resource => $abilities) {
            foreach ($abilities as $ability) {
                $permissions[] = Permission::findOrCreate("{$resource}.{$ability}", 'web');
            }
        }

        $registrar->forgetCachedPermissions();

        Role::findOrCreate(RoleEnum::Admin->value, 'web')->givePermissionTo($permissions);
        Role::findOrCreate(RoleEnum::Staff->value, 'web')->givePermissionTo([
            'equipment_units.viewAny', 'equipment_units.view',
        ]);
        Role::findOrCreate(RoleEnum::Member->value, 'web');
    }
}
