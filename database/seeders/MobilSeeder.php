<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mobil;

class MobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mobils = [
            [
                'nama_mobil' => 'Toyota Avanza',
                'merk' => 'Toyota',
                'tahun' => 2020,
                'harga' => 200000000,
                'warna' => 'Hitam',
                'transmisi' => 'Manual',
                'bahan_bakar' => 'Bensin',
                'kilometer' => 50000,
                'status' => 'tersedia',
                'gambar' => 'images/avanza.jpg',
            ],
            [
                'nama_mobil' => 'Honda Civic',
                'merk' => 'Honda',
                'tahun' => 2019,
                'harga' => 300000000,
                'warna' => 'Putih',
                'transmisi' => 'Otomatis',
                'bahan_bakar' => 'Bensin',
                'kilometer' => 30000,
                'status' => 'tersedia',
                'gambar' => 'images/civic.jpg',
            ],
            [
                'nama_mobil' => 'Suzuki Ertiga',
                'merk' => 'Suzuki',
                'tahun' => 2021,
                'harga' => 250000000,
                'warna' => 'Silver',
                'transmisi' => 'Manual',
                'bahan_bakar' => 'Bensin',
                'kilometer' => 20000,
                'status' => 'tersedia',
                'gambar' => 'images/ertiga.jpg',
            ],
            [
                'nama_mobil' => 'Mitsubishi Pajero Sport',
                'merk' => 'Mitsubishi',
                'tahun' => 2022,
                'harga' => 500000000,
                'warna' => 'Hitam',
                'transmisi' => 'Otomatis',
                'bahan_bakar' => 'Diesel',
                'kilometer' => 10000,
                'status' => 'tersedia',
                'gambar' => 'images/pajero_sport.jpg',
            ],
            [
                'nama_mobil' => 'Daihatsu Xenia',
                'merk' => 'Daihatsu',
                'tahun' => 2018,
                'harga' => 180000000,
                'warna' => 'Merah',
                'transmisi' => 'Manual',
                'bahan_bakar' => 'Bensin',
                'kilometer' => 60000,
                'status' => 'tersedia',
                'gambar' => 'images/xenia.jpg',
            ],
            [
                'nama_mobil' => 'mazda cx-5',
                'merk' => 'mazda',
                'tahun' => 2020,
                'harga' => 400000000,  
                'warna' => 'Merah',
                'transmisi' => 'Otomatis',
                'bahan_bakar' => 'Bensin',
                'kilometer' => 25000,
                'status' => 'tersedia',
                'gambar' => 'images/mazda_cx5.jpg',
            ],
            [
                'nama_mobil' => 'Nissan X-Trail',
                'merk' => 'Nissan',
                'tahun' => 2021,
                'harga' => 450000000,
                'warna' => 'Putih',
                'transmisi' => 'Otomatis',
                'bahan_bakar' => 'Bensin',
                'kilometer' => 15000,
                'status' => 'tersedia',
                'gambar' => 'images/nissan_xtrail.jpg',
            ],
            [
                'nama_mobil' => 'Hyundai Creta',
                'merk' => 'Hyundai',
                'tahun' => 2022,
                'harga' => 350000000,
                'warna' => 'Silver',
                'transmisi' => 'Otomatis',
                'bahan_bakar' => 'Bensin',
                'kilometer' => 5000,
                'status' => 'tersedia',
                'gambar' => 'images/hyundai_creta.jpg',
            ],
            [
                'nama_mobil' => 'hr-v SE',
                'merk' => 'Honda',
                'tahun' => 2020,
                'harga' => 380000000,
                'warna' => 'Hitam',
                'transmisi' => 'Otomatis',
                'bahan_bakar' => 'Bensin',
                'kilometer' => 20000,
                'status' => 'tersedia',
                'gambar' => 'images/hrv_se.jpg',
            ],
            [
                'nama_mobil' => 'Toyota Fortuner',
                'merk' => 'Toyota',
                'tahun' => 2021,
                'harga' => 600000000,
                'warna' => 'Putih',
                'transmisi' => 'Otomatis',
                'bahan_bakar' => 'Diesel',
                'kilometer' => 10000,
                'status' => 'tersedia',
                'gambar' => 'images/fortuner.jpg',
            ],    
        ];

        foreach ($mobils as $mobil) {
            Mobil::create($mobil);
        }
    }
}
