<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            KategoriProdukSeeder::class,
            JenisUkuranSeeder::class,
            UkuranDetailSeeder::class,
            MaterialSeeder::class,
            PanjangLenganSeeder::class,
            CollarTypeSeeder::class,
            WarnaSeeder::class,
            OngkirSeeder::class,
            UserSeeder::class,
        ]);
    }
}