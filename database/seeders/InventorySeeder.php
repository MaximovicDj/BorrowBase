<?php

namespace Database\Seeders;

use App\Enum\EquipmentUnitStatus;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\EquipmentUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $catalog = [
            'Laptops' => ['Dell Latitude 5440', 'Business laptop with USB-C charging.', ['ram' => '16 GB', 'storage' => '512 GB SSD']],
            'Tablets' => ['Apple iPad Air', 'Tablet with protective case.', ['storage' => '128 GB', 'screen_size' => '11 inches']],
            'Monitors' => ['Dell UltraSharp U2723QE', 'Desktop display with USB hub.', ['resolution' => '3840 × 2160', 'screen_size' => '27 inches']],
            'Cameras' => ['Sony Alpha 6400', 'Mirrorless camera with kit lens.', ['lens' => '16–50 mm', 'resolution' => '24 MP']],
            'Tripods' => ['Manfrotto Befree', 'Compact travel tripod.', ['material' => 'Aluminium', 'legs' => 3]],
            'Microphones' => ['Rode PodMic', 'Dynamic microphone for recording speech.', ['connector' => 'XLR', 'pattern' => 'Cardioid']],
            'Headphones' => ['Sony MDR-7506', 'Closed-back monitoring headphones.', ['connector' => '3.5 mm', 'wireless' => false]],
            'Projectors' => ['Epson EB-FH52', 'Portable projector for presentations.', ['resolution' => '1920 × 1080', 'remote_included' => true]],
            'Speakers' => ['JBL Flip 6', 'Portable Bluetooth speaker.', ['color' => 'Blue', 'waterproof' => true]],
            'Keyboards' => ['Logitech MX Keys S', 'Wireless backlit keyboard.', ['layout' => 'US', 'backlit' => true]],
            'Power Tools' => ['Bosch GSR 18V-55', 'Cordless drill with carrying case.', ['voltage' => '18 V', 'batteries' => 2]],
            'Networking' => ['TP-Link Archer AX55', 'Dual-band wireless router.', ['wifi' => 'Wi-Fi 6', 'lan_ports' => 4]],
        ];

        $otherCategories = [
            'Printers', 'Scanners', 'Webcams', 'Lighting', 'Audio Interfaces',
            'External Storage', 'Adapters', 'Cables', 'Docking Stations',
            'Mice', 'Smartphones', 'Hand Tools', 'Measuring Instruments',
        ];

        foreach ([...array_keys($catalog), ...$otherCategories] as $name) {
            $category = Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);

            if (! isset($catalog[$name])) {
                continue;
            }

            [$model, $description, $attributes] = $catalog[$name];
            $equipment = Equipment::firstOrCreate(['slug' => Str::slug($model)], [
                'category_id' => $category->id,
                'name' => $model,
                'description' => $description,
                'status' => true,
            ]);

            $this->seedUnits($equipment, $attributes);
        }
    }

    /** @param array<string, string|int|bool> $attributes */
    private function seedUnits(Equipment $equipment, array $attributes): void
    {
        for ($number = 1; $number <= 3; $number++) {
            $code = sprintf('%03d-%02d', $equipment->id, $number);
            $status = match (true) {
                $number === 3 && $equipment->id % 4 === 0 => EquipmentUnitStatus::Retired,
                $number === 3 => EquipmentUnitStatus::Maintenance,
                default => EquipmentUnitStatus::Available,
            };

            EquipmentUnit::firstOrCreate(['asset_tag' => "EQ-{$code}"], [
                'equipment_id' => $equipment->id,
                'serial_number' => "SN-{$code}",
                'attributes' => $attributes,
                'status' => $status,
                'condition_notes' => match ($status) {
                    EquipmentUnitStatus::Available => $number === 1 ? null : 'Minor cosmetic wear.',
                    EquipmentUnitStatus::Maintenance => 'Scheduled for inspection.',
                    EquipmentUnitStatus::Retired => 'Removed from service.',
                },
            ]);
        }
    }
}
