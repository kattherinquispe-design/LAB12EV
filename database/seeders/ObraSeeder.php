<?php

namespace Database\Seeders;

use App\Models\Obra;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ObraSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('obras');

        Obra::create([
            'titulo' => 'Guernica',
            'tecnica' => 'Óleo',
            'anio' => 1937,
            'precio' => 5000.00,
            'imagen' => $this->crearImagen('guernica.jpg', 90, 45, 45),
            'artista_id' => 1,
        ]);

        Obra::create([
            'titulo' => 'La Noche Estrellada',
            'tecnica' => 'Óleo',
            'anio' => 1889,
            'precio' => 4500.00,
            'imagen' => $this->crearImagen('monalisa.jpg', 30, 45, 95),
            'artista_id' => 2,
        ]);

        Obra::create([
            'titulo' => 'Mona Lisa',
            'tecnica' => 'Óleo',
            'anio' => 1503,
            'precio' => 10000.00,
            'imagen' => $this->crearImagen('senoritas.jpg', 30, 45, 95),
            'artista_id' => 3,
        ]);

        Obra::create([
            'titulo' => 'Las Señoritas de Aviñón',
            'tecnica' => 'Óleo',
            'anio' => 1907,
            'precio' => 6000.00,
            'imagen' => $this->crearImagen('girasoles.jpg', 30, 45, 95),
            'artista_id' => 1,
        ]);

        Obra::create([
            'titulo' => 'Los Girasoles',
            'tecnica' => 'Óleo',
            'anio' => 1888,
            'precio' => 3500.00,
            'imagen' => $this->crearImagen('girasoles.jpg', 30, 45, 95),
            'artista_id' => 2,
        ]);
    }

    private function crearImagen(string $nombre, int $r, int $g, int $b): string
    {
        $ruta = 'obras/'.$nombre;

        if (extension_loaded('gd')) {
            $imagen = imagecreatetruecolor(480, 360);
            $fondo = imagecolorallocate($imagen, $r, $g, $b);
            imagefill($imagen, 0, 0, $fondo);

            $marco = imagecolorallocate($imagen, 201, 162, 39);
            imagerectangle($imagen, 10, 10, 470, 350, $marco);

            $texto = imagecolorallocate($imagen, 255, 255, 255);
            imagestring($imagen, 5, 150, 170, 'Obra de arte', $texto);

            ob_start();
            imagepng($imagen);
            $contenido = ob_get_clean();
            imagedestroy($imagen);

            Storage::disk('public')->put($ruta, $contenido);
        } else {
            Storage::disk('public')->put(
                $ruta,
                file_get_contents(public_path('images/noche.jpg'))
            );
        }

        return $ruta;
    }
}
