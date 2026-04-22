<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\M_KategoriProduk;

class KategoriProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            ['nama' => 'Kaos'],
            ['nama' => 'Jersey'],
            ['nama' => 'Training'],
            ['nama' => 'Jaket'],
            ['nama' => 'Hoodie'],
        ];

        foreach ($kategoris as $kategori) {
            M_KategoriProduk::create($kategori);
        }
    }
}
