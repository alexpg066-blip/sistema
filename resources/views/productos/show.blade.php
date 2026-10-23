@extends('layouts.app')
@section('content')
<div class="container">
    <h1>{{ $producto->Nombre }}</h1>
    <p><strong>Detalle:</strong> {{ $producto->Detalle }}</p>
    <p><strong>Cantidad:</strong> {{ $producto->Cantidad }}</p>
    <p><strong>Valor:</strong> {{ $producto->Valor }}</p>
    <p><strong>Estado:</strong> {{ $producto->Estado }}</p>
    @if ($producto->Foto)
        <img src="{{ asset('storage') . '/' . $producto->Foto }}" alt="Foto del producto" width="200">
    @endif
    <br><br>
    <a href="{{ route('producto.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
