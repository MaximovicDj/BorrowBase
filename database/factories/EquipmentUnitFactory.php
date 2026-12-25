<?php

namespace Database\Factories;

use App\Models\EquipmentUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EquipmentUnit>
 */
class EquipmentUnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'equipment_id' => EquipmentFactory::new(),
            'asset_tag' => fake()->unique()->bothify('EQ-######'),
        ];
    }
}
