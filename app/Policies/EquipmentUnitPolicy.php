<?php

namespace App\Policies;

use App\Enum\PermissionEnum;
use App\Models\EquipmentUnit;
use App\Models\User;

class EquipmentUnitPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionEnum::EquipmentUnitViewAny->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, EquipmentUnit $equipmentUnit): bool
    {
        return $user->can(PermissionEnum::EquipmentUnitView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionEnum::EquipmentUnitCreate->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, EquipmentUnit $equipmentUnit): bool
    {
        return $user->can(PermissionEnum::EquipmentUnitUpdate->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, EquipmentUnit $equipmentUnit): bool
    {
        return $user->can(PermissionEnum::EquipmentUnitDelete->value);
    }
}
