<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Throwable;

class RoleService
{
    /**
     * @param  array{name: string}  $attributes
     */
    public function create(array $attributes): \Spatie\Permission\Contracts\Role
    {
        return Role::create($attributes);
    }

    /**
     * @param  array{name: string, permissions?: array<int, int|string>|null}  $attributes
     *
     * @throws Throwable
     */
    public function update(Role $role, array $attributes): void
    {
        DB::transaction(function () use ($role, $attributes): void {
            $permissionIds = array_map('intval', $attributes['permissions'] ?? []);
            unset($attributes['permissions']);

            $role->update($attributes);
            $role->syncPermissions($permissionIds);
        });
    }

    public function delete(Role $role): void
    {
        $role->delete();
    }
}
