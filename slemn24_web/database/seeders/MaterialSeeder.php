<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\M_Material;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $materials = [
            [
                'nama' => 'Combed 30s',
                'deskripsi' => 'Bahan kaos premium dengan kualitas tinggi',
                'harga_tambahan_material' => 0.00
            ],
            [
                'nama' => 'Combed 24s',
                'deskripsi' => 'Bahan kaos standar dengan kualitas baik',
                'harga_tambahan_material' => 0.00
            ],
            [
                'nama' => 'Milano',
                'deskripsi' => 'Bahan jersey dengan tekstur halus',
                'harga_tambahan_material' => 5000.00
            ],
            [
                'nama' => 'Pique',
                'deskripsi' => 'Bahan jersey dengan tekstur bertekstur',
                'harga_tambahan_material' => 3000.00
            ],
        ];

        foreach ($materials as $material) {
            M_Material::create($material);
        }
    }
}
