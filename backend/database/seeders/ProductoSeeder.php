<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::create(['nombre' => 'Laptop', 'precio' => 1500.00, 'stock' => 10]);
        Producto::create(['nombre' => 'Mouse', 'precio' => 25.50, 'stock' => 50]);
    }
}