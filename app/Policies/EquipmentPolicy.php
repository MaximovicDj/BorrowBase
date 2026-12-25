<?php

namespace App\Policies;

use App\Enum\PermissionEnum;
use App\Models\Equipment;
use App\Models\User;

class EquipmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionEnum::EquipmentViewAny->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Equipment $equipment): bool
    {
        return $user->can(PermissionEnum::EquipmentView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionEnum::EquipmentCreate->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Equipment $equipment): bool
    {
        return $user->can(PermissionEnum::EquipmentUpdate->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Equipment $equipment): bool
    {
        return $user->can(PermissionEnum::EquipmentDelete->value);
    }

    public function toggleStatus(User $user, Equipment $equipment): bool
    {
        return $user->can(PermissionEnum::EquipmentToggleStatus->value);
    }
}
