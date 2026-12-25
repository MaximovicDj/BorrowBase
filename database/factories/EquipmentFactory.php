<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'category_id' => CategoryFactory::new()->state([
                'name' => fake()->unique()->word(),
                'slug' => fake()->unique()->slug(),
            ]),
            'name' => $name,
            'slug' => str($name)->slug()->toString(),
        ];
    }
}
