@extends('layouts.app')

@section('title', 'Obras')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ auth()->user()->isAdmin() ? 'Gestión de obras' : 'Catálogo de obras' }}</h1>
        <p class="page-subtitle">{{ auth()->user()->isAdmin() ? 'Administración del inventario artístico' : 'Explore y adquiera obras de arte' }}</p>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('obras.create') }}" class="btn btn-accent btn-gallery">
            <i class="bi bi-plus-lg me-1"></i>Nueva obra
        </a>
    @endif
</div>

<div class="gallery-table">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th width="80">Imagen</th>
                <th>Título</th>
                <th>Técnica</th>
                <th>Año</th>
                <th>Precio</th>
                <th>Artista</th>
                <th width="220">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obras as $obra)
                <tr>
                    <td>
                        <img src="{{ $obra->imagenUrl() }}" alt="{{ $obra->titulo }}" class="thumbnail">
                    </td>
                    <td><strong>{{ $obra->titulo }}</strong></td>
                    <td>{{ $obra->tecnica }}</td>
                    <td>{{ $obra->anio }}</td>
                    <td>S/ {{ number_format($obra->precio, 2) }}</td>
                    <td>{{ $obra->artista->nombre }}</td>
                    <td>
                        <a href="{{ route('obras.show', $obra) }}" class="btn btn-outline-secondary btn-sm btn-gallery">
                            <i class="bi bi-eye"></i>
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('obras.edit', $obra) }}" class="btn btn-outline-warning btn-sm btn-gallery">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('obras.destroy', $obra) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm btn-gallery"
                                        onclick="return confirm('¿Está seguro de eliminar esta obra?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @elseif(auth()->user()->isUsuario())
                            <form action="{{ route('carrito.agregar', $obra) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-accent btn-sm btn-gallery" title="Agregar al carrito">
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-image d-block"></i>
                            No hay obras registradas
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
