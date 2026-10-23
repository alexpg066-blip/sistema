@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Categorías</h1>
    <a href="{{ route('categorias.create') }}" class="btn btn-primary mb-3">Crear categoría</a>

    @if (session('mensaje'))
        <div class="alert alert-success">{{ session('mensaje') }}</div>
    @endif

<table class="table table-light">
    <thead class="thead-light">
        <tr>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categorias as $categoria)
            <tr>
                <td>{{ $categoria->Nombre }}</td>
                <td>
                    <a href="{{ url('/categorias/' . $categoria->id . '/edit') }}" class="btn btn-warning">
                        Editar
                    </a>

                    <form action="{{ url('/categorias/' . $categoria->id) }}" class="d-inline" method="post">
                        @csrf
                        {{ method_field('DELETE') }}
                        <input type="submit" onclick="return confirm('¿Quieres borrar?')" value="Borrar" class="btn btn-danger">
                    </form>

                </td>
            </tr>
        @endforeach
    </tbody>
</table>
{{ $categorias->links() }}
</div>
@endsection
