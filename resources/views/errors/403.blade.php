@extends('layouts.app')

@section('title', 'Acceso denegado')

@section('content')
<div class="error-page">
    <div class="error-code">403</div>
    <h2 class="page-title">Acceso denegado</h2>
    <p class="error-message">{{ $exception->getMessage() ?: 'No tiene permisos para acceder a esta sección.' }}</p>

    @if(auth()->user()->isAdmin())
        <a href="{{ route('artistas.index') }}" class="btn btn-accent btn-gallery">
            <i class="bi bi-house me-1"></i>Volver al inicio
        </a>
    @else
        <a href="{{ route('obras.index') }}" class="btn btn-accent btn-gallery">
            <i class="bi bi-house me-1"></i>Volver al catálogo
        </a>
    @endif
</div>
@endsection
