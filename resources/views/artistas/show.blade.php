@extends('layouts.app')

@section('title', $artista->nombre)

@section('content')
<div class="page-header">
    <h1 class="page-title">{{ $artista->nombre }}</h1>
    <a href="{{ route('artistas.index') }}" class="btn btn-outline-secondary btn-gallery">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="gallery-card">
    <div class="gallery-card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="detail-label">Nacionalidad</div>
                <div class="detail-value">{{ $artista->nacionalidad }}</div>
            </div>
            <div class="col-md-6">
                <div class="detail-label">ID</div>
                <div class="detail-value">#{{ $artista->id }}</div>
            </div>
            <div class="col-12">
                <div class="detail-label">Biografía</div>
                <div class="detail-value">{{ $artista->bio }}</div>
            </div>
        </div>

        @if(auth()->user()->isAdmin())
            <div class="d-flex gap-2 mt-3 pt-3 border-top">
                <a href="{{ route('artistas.edit', $artista) }}" class="btn btn-outline-warning btn-gallery">
                    <i class="bi bi-pencil me-1"></i>Editar
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
