<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::truncate();

        $categorias = [
            'Motores y Componentes',
            'Suspensión y Dirección',
            'Frenos',
            'Sistema Eléctrico',
            'Transmisión',
            'Carrocería y Accesorios',
            'Neumáticos y Llantas',
            'Aceites y Lubricantes',
            'Filtros',
            'Sistema de Escape',
            'Refrigeración',
            'Climatización',
        ];

        foreach ($categorias as $nombre) {
            Categoria::create(compact('nombre'));
        }
    }
}
