<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = [
            [
                'name' => 'Toyota Avanza',
                'brand' => 'Toyota',
                'year' => 2022,
                'plate_number' => 'B 1234 ABC',
                'seats' => 7,
                'transmission' => 'Manual',
                'price_per_day' => 350000,
                'status' => 'Tersedia',
                'description' => 'Mobil keluarga yang nyaman dan irit bahan bakar. Cocok untuk perjalanan jauh maupun dalam kota.',
                'image' => null
            ],
            [
                'name' => 'Honda Civic',
                'brand' => 'Honda',
                'year' => 2023,
                'plate_number' => 'B 5678 DEF',
                'seats' => 5,
                'transmission' => 'Automatic',
                'price_per_day' => 500000,
                'status' => 'Tersedia',
                'description' => 'Mobil sedan sporty dengan performa tinggi. Desain modern dan elegan.',
                'image' => null
            ],
            [
                'name' => 'Suzuki Ertiga',
                'brand' => 'Suzuki',
                'year' => 2021,
                'plate_number' => 'B 9012 GHI',
                'seats' => 7,
                'transmission' => 'Manual',
                'price_per_day' => 300000,
                'status' => 'Tersedia',
                'description' => 'MPV keluarga dengan kabin luas dan nyaman. Ideal untuk perjalanan bersama keluarga.',
                'image' => null
            ],
            [
                'name' => 'Daihatsu Xenia',
                'brand' => 'Daihatsu',
                'year' => 2022,
                'plate_number' => 'B 3456 JKL',
                'seats' => 7,
                'transmission' => 'Manual',
                'price_per_day' => 280000,
                'status' => 'Tersedia',
                'description' => 'Mobil keluarga dengan harga terjangkau. Perawatan mudah dan irit bahan bakar.',
                'image' => null
            ],
            [
                'name' => 'Mitsubishi Xpander',
                'brand' => 'Mitsubishi',
                'year' => 2023,
                'plate_number' => 'B 7890 MNO',
                'seats' => 7,
                'transmission' => 'Automatic',
                'price_per_day' => 400000,
                'status' => 'Tersedia',
                'description' => 'SUV modern dengan desain sporty dan kabin luas. Nyaman untuk perjalanan jarak jauh.',
                'image' => null
            ],
            [
                'name' => 'Toyota Innova',
                'brand' => 'Toyota',
                'year' => 2022,
                'plate_number' => 'B 2345 PQR',
                'seats' => 8,
                'transmission' => 'Automatic',
                'price_per_day' => 450000,
                'status' => 'Tersedia',
                'description' => 'MPV premium dengan kenyamanan maksimal. Cocok untuk perjalanan bisnis maupun keluarga.',
                'image' => null
            ],
            [
                'name' => 'Honda HR-V',
                'brand' => 'Honda',
                'year' => 2023,
                'plate_number' => 'B 6789 STU',
                'seats' => 5,
                'transmission' => 'Automatic',
                'price_per_day' => 550000,
                'status' => 'Tersedia',
                'description' => 'SUV kompak dengan desain sporty dan fitur canggih. Nyaman untuk perjalanan kota.',
                'image' => null
            ],
            [
                'name' => 'Suzuki Carry',
                'brand' => 'Suzuki',
                'year' => 2021,
                'plate_number' => 'B 0123 VWX',
                'seats' => 2,
                'transmission' => 'Manual',
                'price_per_day' => 200000,
                'status' => 'Tersedia',
                'description' => 'Mobil pick-up andal untuk kebutuhan bisnis dan angkut barang.',
                'image' => null
            ],
            [
                'name' => 'Toyota Fortuner',
                'brand' => 'Toyota',
                'year' => 2023,
                'plate_number' => 'B 4567 YZA',
                'seats' => 7,
                'transmission' => 'Automatic',
                'price_per_day' => 650000,
                'status' => 'Tersedia',
                'description' => 'SUV tangguh untuk segala medan. Nyaman dan bergaya untuk perjalanan petualangan.',
                'image' => null
            ]
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
