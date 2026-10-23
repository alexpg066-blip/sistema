@extends('layouts.app')
@section('content')
<div class="container">
    <a href="{{ url('producto') }}" class="btn btn-secondary" style="margin-bottom: 10px;">Lista de Productos</a>
    @if ($errors->any())
        <div role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('producto.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('productos.form', ['producto' => $producto])
    </form>
</div>
@endsection
