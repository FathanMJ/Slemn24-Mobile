<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\M_Ongkir;

class OngkirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ongkirs = [
            [
                'kurir' => 'JNE',
                'layanan' => 'REG',
                'harga' => 15000.00,
                'estimasi' => '1-2 hari'
            ],
            [
                'kurir' => 'JNE',
                'layanan' => 'YES',
                'harga' => 25000.00,
                'estimasi' => '1 hari'
            ],
            [
                'kurir' => 'TIKI',
                'layanan' => 'REG',
                'harga' => 18000.00,
                'estimasi' => '2-3 hari'
            ],
            [
                'kurir' => 'POS',
                'layanan' => 'REG',
                'harga' => 12000.00,
                'estimasi' => '3-5 hari'
            ],
        ];

        foreach ($ongkirs as $ongkir) {
            M_Ongkir::create($ongkir);
        }
    }
}
