@extends('layouts.guest')

@section('title', 'Iniciar sesión')

@section('content')
<div class="login-card">
    @if(session('error'))
        <div class="alert alert-danger py-2 mb-3 gallery-alert">
            <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success py-2 mb-3 gallery-alert">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
        </div>
    @endif

    <form action="{{ route('login.authenticate') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required autofocus placeholder="correo@ejemplo.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   required placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-accent w-100 btn-gallery py-2">
            Iniciar sesión
        </button>
    </form>

    <div class="login-credentials text-center">
        <div class="mb-1"><strong>Demo administrador:</strong> <code>admin@admin.com</code> / <code>12345678</code></div>
        <div><strong>Demo usuario:</strong> <code>user@user.com</code> / <code>12345678</code></div>
    </div>
</div>
@endsection
