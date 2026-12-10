<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'city_code' => '94.01',
                'districts' => [
                    ['code' => '94.01.01', 'name' => 'Nabire'],
                    ['code' => '94.01.02', 'name' => 'Napan'],
                ],
            ],
            [
                'city_code' => '94.02',
                'districts' => [
                    ['code' => '94.02.01', 'name' => 'Mulia'],
                    ['code' => '94.02.02', 'name' => 'Ilu'],
                ],
            ],
            [
                'city_code' => '94.03',
                'districts' => [
                    ['code' => '94.03.01', 'name' => 'Paniai Timur'],
                    ['code' => '94.03.02', 'name' => 'Paniai Barat'],
                ],
            ],
            [
                'city_code' => '94.04',
                'districts' => [
                    ['code' => '94.04.01', 'name' => 'Mimika Baru'],
                    ['code' => '94.04.02', 'name' => 'Agimuga'],
                ],
            ],
        ];

        foreach ($data as $item) {
            $city = City::where('code', $item['city_code'])->firstOrFail();

            foreach ($item['districts'] as $district) {
                District::updateOrCreate(
                    ['code' => $district['code']],
                    [
                        'city_id' => $city->id,
                        'name' => $district['name'],
                    ]
                );
            }
        }
    }
}