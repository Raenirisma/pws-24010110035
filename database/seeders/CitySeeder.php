<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Province;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'PPT')->firstOrFail();

        City::create([
            'province_id' => $province->id,
            'code' => '94.01',
            'name' => 'Kabupaten Nabire'
        ]);

        City::create([
            'province_id' => $province->id,
            'code' => '94.02',
            'name' => 'Kabupaten Puncak Jaya'
        ]);

        City::create([
            'province_id' => $province->id,
            'code' => '94.03',
            'name' => 'Kabupaten Paniai'
        ]);

        City::create([
            'province_id' => $province->id,
            'code' => '94.04',
            'name' => 'Kabupaten Mimika'
        ]);
    }
}
