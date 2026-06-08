<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artista extends Model
{
    protected $fillable = [
        'nombre',
        'nacionalidad',
        'bio'
    ];

    public function obras()
    {
        return $this->hasMany(Obra::class);
    }
}