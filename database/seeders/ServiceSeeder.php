<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Servis Kulkas',
                'icon' => 'kitchen',
                'description' => 'Perbaikan kompresor, penggantian freon, perbaikan sistem pendingin, dan perawatan rutin kulkas berbagai merk.',
                'icon_color' => 'blue',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Servis Mesin Cuci',
                'icon' => 'laundry',
                'description' => 'Perbaikan dinamo, penggantian gearbox, perawatan sistem pengering, dan servis mesin cuci front/top loading.',
                'icon_color' => 'green',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Servis Televisi',
                'icon' => 'tv',
                'description' => 'Perbaikan LCD/LED, penggantian panel, servis power supply, dan perawatan TV berbagai ukuran dan merk.',
                'icon_color' => 'purple',
                'is_active' => true,
                'order' => 3,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
