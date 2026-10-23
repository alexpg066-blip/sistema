@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Productos</h1>
<a href="{{ route('producto.create') }}" class="btn btn-primary">Crear Producto</a>
    
    @if (session('mensaje'))
        <div class="alert alert-success">{{ session('mensaje') }}</div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Detalle</th>
                <th>Cantidad</th>
                <th>Valor</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
                <tr>
                    <td>{{ $producto->id }}</td>
                    <td>
                        @if (isset($producto->Foto) && $producto->Foto)
                            <img src="{{ asset('storage') . '/' . $producto->Foto }}" alt="Foto del producto" width="100" height="100">
                        @endif
                    </td>
                    <td>{{ $producto->Nombre }}</td>
                    <td>{{ $producto->categoria?->Nombre ?? 'Sin categoría' }}</td>
                    <td>{{ $producto->Detalle }}</td>
                    <td>{{ $producto->Cantidad }}</td>
                    <td>{{ $producto->Valor }}</td>
                    <td>{{ $producto->Estado }}</td>
                    <td>
                        <a href="{{ route('producto.edit', $producto) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('producto.destroy', $producto) }}" method="post" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $productos->links() }}
</div>
@endsection
