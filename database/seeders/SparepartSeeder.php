<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sparepart;

class SparepartSeeder extends Seeder
{
    public function run(): void
    {
        $spareparts = [
            ['name' => 'Layar LCD 14 Inch', 'price' => 500000, 'stock' => 10],
            ['name' => 'Baterai Laptop Standard', 'price' => 350000, 'stock' => 15],
            ['name' => 'Keyboard Universal', 'price' => 150000, 'stock' => 20],
            ['name' => 'SSD 512GB SATA', 'price' => 450000, 'stock' => 30],
            ['name' => 'RAM 8GB DDR4', 'price' => 300000, 'stock' => 25],
        ];

        foreach ($spareparts as $sparepart) {
            Sparepart::create($sparepart);
        }
    }
}
