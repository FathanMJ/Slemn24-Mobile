<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\M_Warna;

class WarnaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warnas = [
            ['nama' => 'Hitam', 'harga_tambahan_warna' => 0.00],
            ['nama' => 'Putih', 'harga_tambahan_warna' => 0.00],
            ['nama' => 'Merah', 'harga_tambahan_warna' => 2000.00],
            ['nama' => 'Biru', 'harga_tambahan_warna' => 2000.00],
            ['nama' => 'Hijau', 'harga_tambahan_warna' => 2000.00],
            ['nama' => 'Kuning', 'harga_tambahan_warna' => 2000.00],
        ];

        foreach ($warnas as $warna) {
            M_Warna::create($warna);
        }
    }
}
