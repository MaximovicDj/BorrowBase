<?php

namespace Database\Seeders;

use App\Enum\PermissionEnum;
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

        $permissions = [];
        foreach (PermissionEnum::cases() as $permission) {
            $permissions[] = Permission::findOrCreate($permission->value, 'web');
        }

        $registrar->forgetCachedPermissions();

        Role::findOrCreate(RoleEnum::Admin->value, 'web')->givePermissionTo($permissions);
        Role::findOrCreate(RoleEnum::Staff->value, 'web')->givePermissionTo([
            PermissionEnum::EquipmentUnitViewAny->value,
            PermissionEnum::EquipmentUnitView->value,
        ]);
        Role::findOrCreate(RoleEnum::Member->value, 'web');
    }
}
