<?php

namespace App\Services;

use App\Models\Equipment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EquipmentService
{
    /**
     * @param  array{name: string, category_id: int|string, description?: string|null, status?: bool|int|string|null}  $attributes
     */
    public function create(array $attributes): Equipment
    {
        $equipment = new Equipment;
        $this->saveWithSlug($equipment, $attributes);

        return $equipment;
    }

    /**
     * @param  array{name: string, category_id: int|string, description?: string|null, status?: bool|int|string|null}  $attributes
     */
    public function update(Equipment $equipment, array $attributes): void
    {
        $this->saveWithSlug($equipment, $attributes);
    }

    public function delete(Equipment $equipment): void
    {
        DB::transaction(function () use ($equipment): void {
            $lockedEquipment = Equipment::lockForUpdate()->findOrFail($equipment->id);
            if ($lockedEquipment->equipmentUnits()->exists()) {
                throw ValidationException::withMessages([
                    'delete' => 'This equipment has linked units. Move or delete the units before deleting the equipment.',
                ]);
            }

            $lockedEquipment->delete();
        });
    }

    public function toggleStatus(Equipment $equipment): void
    {
        $equipment->update(['status' => ! $equipment->status]);
    }

    /**
     * @param  array{name: string, category_id: int|string, description?: string|null, status?: bool|int|string|null}  $attributes
     */
    private function saveWithSlug(Equipment $equipment, array $attributes): void
    {
        $slug = Str::slug($attributes['name']);

        if ($slug === '' || Str::length($slug) > 255) {
            throw ValidationException::withMessages([
                'name' => 'Enter a name that generates a slug between 1 and 255 characters.',
            ]);
        }

        try {
            $equipment->fill([...$attributes, 'slug' => $slug])->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'name' => 'Another equipment item already uses this slug. Choose a different name.',
            ]);
        }
    }
}
