<?php

namespace Database\Seeders;

use App\Models\Genero;
use Illuminate\Database\Seeder;

class GeneroSeeder extends Seeder
{
    public function run(): void
    {
        $generos = [
            'Ingeniería de Sistemas',
            'Agropecuaria',
            'Administración de Empresas',
            'Contabilidad',
            'Diseño e Integración Multimedia',
            'Literatura',
            'Ciencias de la Computación',
            'Matemáticas',
            'Historia',
            'Idiomas',
        ];

        foreach ($generos as $nombre) {
            Genero::create(['nombre' => $nombre]);
        }
    }
}
