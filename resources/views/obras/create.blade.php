@extends('layouts.app')

@section('title', 'Nueva obra')

@section('content')
<div class="page-header">
    <h1 class="page-title">Nueva obra</h1>
</div>

<div class="gallery-card">
    <div class="gallery-card-body">
        @include('partials.errores-formulario')

        <form action="{{ route('obras.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo') }}" required>
                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Técnica</label>
                    <input type="text" name="tecnica" class="form-control @error('tecnica') is-invalid @enderror"
                           value="{{ old('tecnica') }}" required>
                    @error('tecnica')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Año</label>
                    <input type="number" name="anio" class="form-control @error('anio') is-invalid @enderror"
                           value="{{ old('anio') }}" min="1000" max="{{ date('Y') }}" required>
                    @error('anio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio (S/)</label>
                    <input type="number" step="0.01" name="precio" class="form-control @error('precio') is-invalid @enderror"
                           value="{{ old('precio') }}" min="0" required>
                    @error('precio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Artista</label>
                    <select name="artista_id" class="form-select @error('artista_id') is-invalid @enderror" required>
                        <option value="">Seleccione un artista</option>
                        @foreach($artistas as $artista)
                            <option value="{{ $artista->id }}" {{ old('artista_id') == $artista->id ? 'selected' : '' }}>
                                {{ $artista->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('artista_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Imagen <small class="text-muted">(opcional)</small></label>
                    <input type="file" name="imagen" class="form-control @error('imagen') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.gif">
                    <small class="text-muted">Formatos permitidos: JPG, JPEG, PNG, GIF</small>
                    @error('imagen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-accent btn-gallery">
                    <i class="bi bi-check-lg me-1"></i>Guardar
                </button>
                <a href="{{ route('obras.index') }}" class="btn btn-outline-secondary btn-gallery">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
