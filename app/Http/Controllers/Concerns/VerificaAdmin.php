<?php

namespace App\Http\Controllers\Concerns;

trait VerificaAdmin
{
    protected function verificarAdmin(): void
    {
        if (! auth()->check() || ! auth()->user()->isAdmin()) {
            abort(403, 'Acceso denegado');
        }
    }
}
