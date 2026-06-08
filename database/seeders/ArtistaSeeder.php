<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artista;

class ArtistaSeeder extends Seeder
{
    public function run(): void
    {
        Artista::create([
            'nombre' => 'Pablo Picasso',
            'nacionalidad' => 'España',
            'bio' => 'Pintor cubista'
        ]);

        Artista::create([
            'nombre' => 'Vincent Van Gogh',
            'nacionalidad' => 'Países Bajos',
            'bio' => 'Pintor postimpresionista'
        ]);

        Artista::create([
            'nombre' => 'Leonardo Da Vinci',
            'nacionalidad' => 'Italia',
            'bio' => 'Artista del Renacimiento'
        ]);
    }
}