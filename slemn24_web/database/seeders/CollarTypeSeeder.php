<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\M_CollarType;

class CollarTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $collarTypes = [
            [
                'nama' => 'O-neck',
                'harga_tambahan_collar' => 0.00
            ],
            [
                'nama' => 'V-neck',
                'harga_tambahan_collar' => 3000.00
            ],
            [
                'nama' => 'Polo',
                'harga_tambahan_collar' => 5000.00
            ],
        ];

        foreach ($collarTypes as $collarType) {
            M_CollarType::create($collarType);
        }
    }
}
