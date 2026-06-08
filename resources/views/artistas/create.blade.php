@extends('layouts.app')

@section('title', 'Nuevo artista')

@section('content')
<div class="page-header">
    <h1 class="page-title">Nuevo artista</h1>
</div>

<div class="gallery-card">
    <div class="gallery-card-body">
        @include('partials.errores-formulario')

        <form action="{{ route('artistas.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                       value="{{ old('nombre') }}" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nacionalidad</label>
                <input type="text" name="nacionalidad" class="form-control @error('nacionalidad') is-invalid @enderror"
                       value="{{ old('nacionalidad') }}" required>
                @error('nacionalidad')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Biografía</label>
                <textarea name="bio" class="form-control @error('bio') is-invalid @enderror" rows="4" required>{{ old('bio') }}</textarea>
                @error('bio')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-accent btn-gallery">
                    <i class="bi bi-check-lg me-1"></i>Guardar
                </button>
                <a href="{{ route('artistas.index') }}" class="btn btn-outline-secondary btn-gallery">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
