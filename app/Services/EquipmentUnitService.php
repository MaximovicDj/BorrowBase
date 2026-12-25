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
        return EquipmentUnit::create($this->withAttributeOrder($attributes));
    }

    /**
     * @param  array{equipment_id: int|string, asset_tag: string, serial_number?: string|null, status: string, attributes?: array<array-key, mixed>|null, condition_notes?: string|null}  $attributes
     */
    public function update(EquipmentUnit $equipmentUnit, array $attributes): void
    {
        $equipmentUnit->update($this->withAttributeOrder($attributes));
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withAttributeOrder(array $data): array
    {
        if (array_key_exists('attributes', $data)) {
            $data['attribute_order'] = $data['attributes'] ? array_keys($data['attributes']) : null;
        }

        return $data;
    }

    public function delete(EquipmentUnit $equipmentUnit): void
    {
        $equipmentUnit->delete();
    }
}
