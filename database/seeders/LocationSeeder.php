<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Port of Singapore',
                'code' => 'SGSIN',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.2902700,
                'longitude' => 103.8519590,
                'type' => 'PORT',
                'is_active' => true,
            ],
            [
                'name' => 'Port of Rotterdam',
                'code' => 'NLRTM',
                'city' => 'Rotterdam',
                'country' => 'Netherlands',
                'latitude' => 51.9545000,
                'longitude' => 4.1432000,
                'type' => 'PORT',
                'is_active' => true,
            ],
            [
                'name' => 'Port of Shanghai (Yangshan)',
                'code' => 'CNSHA',
                'city' => 'Shanghai',
                'country' => 'China',
                'latitude' => 30.6277000,
                'longitude' => 122.0620000,
                'type' => 'PORT',
                'is_active' => true,
            ],
            [
                'name' => 'Port of Los Angeles',
                'code' => 'USLAX',
                'city' => 'Los Angeles',
                'country' => 'United States',
                'latitude' => 33.7431840,
                'longitude' => -118.2672580,
                'type' => 'PORT',
                'is_active' => true,
            ],
            [
                'name' => 'Port of Tanjung Priok',
                'code' => 'IDTPP',
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'latitude' => -6.1011000,
                'longitude' => 106.8833000,
                'type' => 'PORT',
                'is_active' => true,
            ],
            [
                'name' => 'Port of Hamburg',
                'code' => 'DEHAM',
                'city' => 'Hamburg',
                'country' => 'Germany',
                'latitude' => 53.5320000,
                'longitude' => 9.9800000,
                'type' => 'PORT',
                'is_active' => true,
            ],
            [
                'name' => 'Port of Jebel Ali',
                'code' => 'AEJEA',
                'city' => 'Dubai',
                'country' => 'United Arab Emirates',
                'latitude' => 25.0061000,
                'longitude' => 55.0619000,
                'type' => 'PORT',
                'is_active' => true,
            ],
            [
                'name' => 'Singapore Changi Air Hub',
                'code' => 'SIN',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.3644000,
                'longitude' => 103.9915000,
                'type' => 'AIRPORT',
                'is_active' => true,
            ],
            [
                'name' => 'Frankfurt CargoCity Hub',
                'code' => 'FRA',
                'city' => 'Frankfurt',
                'country' => 'Germany',
                'latitude' => 50.0379000,
                'longitude' => 8.5622000,
                'type' => 'AIRPORT',
                'is_active' => true,
            ],
            [
                'name' => 'Soekarno-Hatta Cargo Terminal',
                'code' => 'CGK',
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'latitude' => -6.1256000,
                'longitude' => 106.6559000,
                'type' => 'AIRPORT',
                'is_active' => true,
            ],
        ];

        foreach ($locations as $data) {
            Location::firstOrCreate(['code' => $data['code']], $data);
        }
    }
}
