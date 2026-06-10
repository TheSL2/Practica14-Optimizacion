<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriaProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = ['Electrónica', 'Ropa', 'Hogar', 'Deportes'];

        foreach ($categorias as $nombre) {        
            $cat = Categoria::create([
                'nombre' => $nombre,
                'slug'   => Str::slug($nombre),
            ]);   

            for ($i = 1; $i <= 15; $i++) {
                Producto::create([
                    'nombre'       => $nombre . ' Premium - ' . $i,
                    'descripcion'  => 'Descripción detallada para el artículo de prueba número ' . $i . ' de la sección ' . $nombre,
                    'precio'       => rand(100, 3000),
                    'stock'        => rand(5, 50),
                    'categoria_id' => $cat->id,
                    'imagen_url'   => null
                ]); 
            }
        }
    }
}