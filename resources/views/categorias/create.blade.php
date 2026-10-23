@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('categorias.index') }}" class="btn btn-secondary mb-3">Lista de categorías</a>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categorias.store') }}" method="post">
        @csrf
        @include('categorias.form', ['modo' => 'Guardar'])
    </form>
</div>
@endsection