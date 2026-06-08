@extends('layouts.app')

@section('title', 'Artistas')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Artistas</h1>
        <p class="page-subtitle">Registro de artistas de la galería</p>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('artistas.create') }}" class="btn btn-accent btn-gallery">
            <i class="bi bi-plus-lg me-1"></i>Nuevo artista
        </a>
    @endif
</div>

<div class="gallery-table">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Nacionalidad</th>
                <th>Biografía</th>
                <th width="200">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($artistas as $artista)
                <tr>
                    <td>{{ $artista->id }}</td>
                    <td><strong>{{ $artista->nombre }}</strong></td>
                    <td>{{ $artista->nacionalidad }}</td>
                    <td>{{ Str::limit($artista->bio, 80) }}</td>
                    <td>
                        <a href="{{ route('artistas.show', $artista) }}" class="btn btn-outline-secondary btn-sm btn-gallery">
                            <i class="bi bi-eye"></i>
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('artistas.edit', $artista) }}" class="btn btn-outline-warning btn-sm btn-gallery">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('artistas.destroy', $artista) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm btn-gallery"
                                        onclick="return confirm('¿Está seguro de eliminar este artista?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-people d-block"></i>
                            No hay artistas registrados
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
