@extends('layouts.app')

@section('content')
<div class="container">
    <form action="{{ route('categorias.update', $categoria) }}" method="post">
        @csrf
        @method('PUT')
        @include('categorias.form', ['modo' => 'Actualizar'])
    </form>
</div>
@endsection