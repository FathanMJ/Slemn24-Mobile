<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\M_PanjangLengan;

class PanjangLenganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $panjangLengan = [
            [
                'nama' => 'Pendek',
                'harga_tambahan_panjang_lengan' => 0.00
            ],
            [
                'nama' => 'Panjang',
                'harga_tambahan_panjang_lengan' => 5000.00
            ],
        ];

        foreach ($panjangLengan as $item) {
            M_PanjangLengan::create($item);
        }
    }
}
