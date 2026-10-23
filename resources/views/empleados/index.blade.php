@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Empleados</h1>
    <a href="{{ route('empleado.create') }}" class="btn btn-primary mb-3">Registrar nuevo empleado</a>

    @if (session('mensaje'))
        <div class="alert alert-success">{{ session('mensaje') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nombre</th>
                <th>P. Apellido</th>
                <th>S. Apellido</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($empleados as $datos)
                <tr>
                    <td>{{ $datos->id }}</td>
                    <td>
                        @if ($datos->Foto)
                            <img src="{{ asset('storage/' . $datos->Foto) }}" alt="Foto de {{ $datos->Nombres }}" width="100" height="100">
                        @endif
                    </td>
                    <td>{{ $datos->Nombres }}</td>
                    <td>{{ $datos->PrimerApel }}</td>
                    <td>{{ $datos->SegundoApel }}</td>
                    <td>{{ $datos->Correo }}</td>
                    <td>
                        <a href="{{ route('empleado.edit', $datos) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('empleado.destroy', $datos) }}" method="post" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Quieres borrar?')" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $empleados->links() }}
</div>
@endsection