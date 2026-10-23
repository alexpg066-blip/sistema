@extends('layouts.app')
@section('content')
<div class="container">
    <a href="{{url('empleado/')}}" class="btn btn-secondary">Lista de Empleados</a> 
    @if ($errors->any())
        <div role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{url('/empleado')}}" method="post" enctype="multipart/form-data">
        @csrf
        @include('empleados.form',['modo'=>'Crear'])
    </form>
</div>
@endsection