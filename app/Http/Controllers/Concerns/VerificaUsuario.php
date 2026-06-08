<?php

namespace App\Http\Controllers\Concerns;

trait VerificaUsuario
{
    protected function verificarUsuario(): void
    {
        if (! auth()->check() || ! auth()->user()->isUsuario()) {
            abort(403, 'Acceso denegado');
        }
    }
}
