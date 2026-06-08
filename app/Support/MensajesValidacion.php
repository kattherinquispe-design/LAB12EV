<?php

namespace App\Support;

class MensajesValidacion
{
    public static function artista(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto válido.',
            'nombre.min' => 'El nombre debe tener al menos 2 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
            'nacionalidad.required' => 'La nacionalidad es obligatoria.',
            'nacionalidad.string' => 'La nacionalidad debe ser texto válido.',
            'nacionalidad.min' => 'La nacionalidad debe tener al menos 2 caracteres.',
            'nacionalidad.max' => 'La nacionalidad no puede superar los 100 caracteres.',
            'bio.required' => 'La biografía es obligatoria.',
            'bio.string' => 'La biografía debe ser texto válido.',
            'bio.min' => 'La biografía debe tener al menos 10 caracteres.',
            'bio.max' => 'La biografía no puede superar los 1000 caracteres.',
        ];
    }

    public static function obra(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'titulo.string' => 'El título debe ser texto válido.',
            'titulo.min' => 'El título debe tener al menos 2 caracteres.',
            'titulo.max' => 'El título no puede superar los 200 caracteres.',
            'tecnica.required' => 'La técnica es obligatoria.',
            'tecnica.string' => 'La técnica debe ser texto válido.',
            'tecnica.min' => 'La técnica debe tener al menos 2 caracteres.',
            'tecnica.max' => 'La técnica no puede superar los 100 caracteres.',
            'anio.required' => 'El año es obligatorio.',
            'anio.integer' => 'El año debe ser un número entero.',
            'anio.min' => 'El año debe ser mayor o igual a 1000.',
            'anio.max' => 'El año no puede ser posterior al año actual.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un valor numérico.',
            'precio.min' => 'El precio no puede ser negativo.',
            'artista_id.required' => 'Debe seleccionar un artista.',
            'artista_id.exists' => 'El artista seleccionado no es válido.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'imagen.mimes' => 'Solo se permiten imágenes JPG, JPEG, PNG o GIF.',
            'imagen.max' => 'La imagen no puede superar los 2 MB.',
        ];
    }

    public static function perfil(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.string' => 'El nombre debe ser texto válido.',
            'name.min' => 'El nombre debe tener al menos 2 caracteres.',
            'name.max' => 'El nombre no puede superar los 100 caracteres.',
            'current_password.required' => 'Debe ingresar su contraseña actual.',
            'password.required' => 'La nueva contraseña es obligatoria.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ];
    }

    public static function login(): array
    {
        return [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingrese un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ];
    }
}
