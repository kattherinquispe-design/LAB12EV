@extends('layouts.app')

@section('title', 'Carrito')

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-cart3 me-2"></i>Carrito de compras</h1>
</div>

@if(count($carrito) > 0)
    <div class="gallery-table">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="80">Imagen</th>
                    <th>Obra</th>
                    <th>Precio unitario</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th width="100">Acción</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($carrito as $id => $item)
                    @php
                        $subtotal = $item['precio'] * $item['cantidad'];
                        $total += $subtotal;
                        $imagenUrl = !empty($item['imagen']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($item['imagen'])
                            ? asset('storage/'.$item['imagen'])
                            : asset('images/placeholder.svg');
                    @endphp
                    <tr>
                        <td>
                            <img src="{{ $imagenUrl }}" alt="{{ $item['nombre'] }}" class="thumbnail">
                        </td>
                        <td><strong>{{ $item['nombre'] }}</strong></td>
                        <td>S/ {{ number_format($item['precio'], 2) }}</td>
                        <td>{{ $item['cantidad'] }}</td>
                        <td>S/ {{ number_format($subtotal, 2) }}</td>
                        <td>
                            <form action="{{ route('carrito.eliminar', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm btn-gallery" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="4" class="text-end">Total general</th>
                    <th colspan="2">S/ {{ number_format($total, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="d-flex gap-2 mt-3">
        <a href="{{ route('obras.index') }}" class="btn btn-outline-secondary btn-gallery">
            <i class="bi bi-arrow-left me-1"></i>Seguir comprando
        </a>
        <form action="{{ route('carrito.vaciar') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-warning btn-gallery"
                    onclick="return confirm('¿Está seguro de vaciar el carrito?')">
                <i class="bi bi-x-circle me-1"></i>Vaciar carrito
            </button>
        </form>
    </div>
@else
    <div class="gallery-card">
        <div class="gallery-card-body empty-state">
            <i class="bi bi-cart-x d-block"></i>
            <p class="mb-3">Su carrito está vacío</p>
            <a href="{{ route('obras.index') }}" class="btn btn-accent btn-gallery">
                <i class="bi bi-grid me-1"></i>Ver catálogo
            </a>
        </div>
    </div>
@endif
@endsection
