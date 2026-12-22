<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsDemoData;
use Illuminate\Database\Seeder;

class DemoLocationSeeder extends Seeder
{
    use SeedsDemoData;

    /**
     * Seed demo provinces, districts, and municipalities across Nepal.
     */
    public function run(): void
    {
        $locations = [
            'Bagmati Province' => [
                'Kathmandu' => ['Kathmandu Metropolitan City', 'Kirtipur Municipality'],
                'Lalitpur' => ['Lalitpur Metropolitan City'],
                'Bhaktapur' => ['Bhaktapur Municipality'],
            ],
            'Gandaki Province' => [
                'Kaski' => ['Pokhara Metropolitan City'],
            ],
            'Lumbini Province' => [
                'Rupandehi' => ['Butwal Sub-Metropolitan City'],
            ],
            'Koshi Province' => [
                'Morang' => ['Biratnagar Metropolitan City'],
            ],
        ];

        foreach ($locations as $provinceName => $districts) {
            $provinceId = $this->firstOrCreateId(
                'provinces',
                ['province_name' => $provinceName]
            );

            foreach ($districts as $districtName => $municipals) {
                $districtId = $this->firstOrCreateId(
                    'districts',
                    ['district_name' => $districtName],
                    ['province_id' => $provinceId]
                );

                foreach ($municipals as $municipalName) {
                    $this->firstOrCreateId(
                        'municipals',
                        ['municipal_name' => $municipalName],
                        ['district_id' => $districtId]
                    );
                }
            }
        }
    }
}
