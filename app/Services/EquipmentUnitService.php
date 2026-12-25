<?php

namespace App\Services;

use App\Models\EquipmentUnit;

class EquipmentUnitService
{
    /**
     * @param  array{equipment_id: int|string, asset_tag: string, serial_number?: string|null, status: string, attributes?: array<array-key, mixed>|null, condition_notes?: string|null}  $attributes
     */
    public function create(array $attributes): EquipmentUnit
    {
        return EquipmentUnit::create($attributes);
    }

    /**
     * @param  array{equipment_id: int|string, asset_tag: string, serial_number?: string|null, status: string, attributes?: array<array-key, mixed>|null, condition_notes?: string|null}  $attributes
     */
    public function update(EquipmentUnit $equipmentUnit, array $attributes): void
    {
        $equipmentUnit->update($attributes);
    }

    public function delete(EquipmentUnit $equipmentUnit): void
    {
        $equipmentUnit->delete();
    }
}
