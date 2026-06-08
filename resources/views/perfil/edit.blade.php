@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
<div class="page-header">
    <h1 class="page-title">Mi perfil</h1>
</div>

<div class="row g-4">
    @include('partials.errores-formulario')

    <div class="col-md-6">
        <div class="gallery-card h-100">
            <div class="gallery-card-header">
                <i class="bi bi-person me-2"></i>Actualizar nombre
            </div>
            <div class="gallery-card-body">
                <form action="{{ route('perfil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled>
                        <small class="text-muted">El correo no se puede modificar.</small>
                    </div>

                    <button type="submit" class="btn btn-accent btn-gallery">
                        <i class="bi bi-check-lg me-1"></i>Actualizar nombre
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="gallery-card h-100">
            <div class="gallery-card-header">
                <i class="bi bi-shield-lock me-2"></i>Cambiar contraseña
            </div>
            <div class="gallery-card-body">
                <form action="{{ route('perfil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Contraseña actual</label>
                        <input type="password" name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Mínimo 8 caracteres.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirmar nueva contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-outline-warning btn-gallery">
                        <i class="bi bi-key me-1"></i>Cambiar contraseña
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
