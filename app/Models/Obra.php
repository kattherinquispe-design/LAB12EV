<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Obra extends Model
{
    protected $fillable = [
        'titulo',
        'tecnica',
        'anio',
        'precio',
        'imagen',
        'artista_id'
    ];

    public function artista()
    {
        return $this->belongsTo(Artista::class);
    }

    public function imagenUrl(): string
    {
        if ($this->imagen && Storage::disk('public')->exists($this->imagen)) {
            return asset('storage/'.$this->imagen);
        }

        return asset('images/');
    }
}