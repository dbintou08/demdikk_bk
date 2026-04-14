<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\City;
use Illuminate\Database\Seeder;

class CityAgencySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Dakar' => [
                'Agence Centrale Dakar',
                'Agence Petersen',
                'Agence Liberté',
            ],
            'Thiès' => [
                'Agence Thiès Centre',
                'Agence Thiès Nord',
            ],
            'Saint-Louis' => [
                'Agence Saint-Louis Centre',
            ],
            'Ziguinchor' => [
                'Agence Ziguinchor',
            ],
            'Kaolack' => [
                'Agence Kaolack Centre',
                'Agence Kaolack Nord',
            ],
            'Mbour' => [
                'Agence Mbour',
            ],
            'Touba' => [
                'Agence Touba',
            ],
            'Diourbel' => [
                'Agence Diourbel',
            ],
            'Tambacounda' => [
                'Agence Tambacounda',
            ],
            'Louga' => [
                'Agence Louga',
            ],
        ];

        foreach ($data as $cityName => $agencies) {
            $city = City::create(['name' => $cityName]);
            foreach ($agencies as $agencyName) {
                Agency::create([
                    'city_id' => $city->id,
                    'name'    => $agencyName,
                ]);
            }
        }
    }
}