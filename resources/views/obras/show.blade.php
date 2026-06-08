@extends('layouts.app')

@section('title', $obra->titulo)

@section('content')
<div class="page-header">
    <h1 class="page-title">{{ $obra->titulo }}</h1>
    <a href="{{ route('obras.index') }}" class="btn btn-outline-secondary btn-gallery">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="gallery-card">
    <div class="gallery-card-body">
        <div class="detail-grid">
            <div>
                <img src="{{ $obra->imagenUrl() }}" alt="{{ $obra->titulo }}" class="thumbnail-lg w-100">
            </div>
            <div>
                <div class="detail-label">Técnica</div>
                <div class="detail-value">{{ $obra->tecnica }}</div>

                <div class="detail-label">Año</div>
                <div class="detail-value">{{ $obra->anio }}</div>

                <div class="detail-label">Artista</div>
                <div class="detail-value">
                    <a href="{{ route('artistas.show', $obra->artista) }}">{{ $obra->artista->nombre }}</a>
                </div>

                <div class="detail-label">Precio</div>
                <div class="detail-price">S/ {{ number_format($obra->precio, 2) }}</div>

                <div class="d-flex gap-2 mt-4">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('obras.edit', $obra) }}" class="btn btn-outline-warning btn-gallery">
                            <i class="bi bi-pencil me-1"></i>Editar
                        </a>
                    @elseif(auth()->user()->isUsuario())
                        <form action="{{ route('carrito.agregar', $obra) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-accent btn-gallery">
                                <i class="bi bi-cart-plus me-1"></i>Agregar al carrito
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
