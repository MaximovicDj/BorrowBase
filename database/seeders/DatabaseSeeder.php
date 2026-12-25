<?php

namespace Database\Seeders;

use App\Enum\RoleEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        if (! app()->environment('local', 'testing')) {
            return;
        }

        $this->call(InventorySeeder::class);

        foreach (RoleEnum::cases() as $role) {
            $count = match ($role) {
                RoleEnum::Admin => 1,
                RoleEnum::Staff => 3,
                RoleEnum::Member => 6,
            };

            for ($number = 1; $number <= $count; $number++) {
                $username = strtolower($role->value).($number === 1 ? '' : $number);
                $email = "{$username}@example.com";
                if (! User::where('email', $email)->exists()) {
                    User::factory()->create(['email' => $email])->assignRole($role->value);
                }
            }
        }
    }
}
