<?php

namespace App\Policies;

use App\Models\EquipmentUnit;
use App\Models\User;

class EquipmentUnitPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('equipment_units.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, EquipmentUnit $equipmentUnit): bool
    {
        return $user->can('equipment_units.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('equipment_units.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, EquipmentUnit $equipmentUnit): bool
    {
        return $user->can('equipment_units.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, EquipmentUnit $equipmentUnit): bool
    {
        return $user->can('equipment_units.delete');
    }
}
