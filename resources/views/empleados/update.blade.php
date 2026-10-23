@extends('layouts.app')
@section('content')
<div class="container">
    <a href="{{url('empleado/')}}" class="btn btn-secondary">Regresar</a> 
    <form action="{{url('/empleado/'.$empleado->id)}}" method="post" enctype="multipart/form-data">
        @csrf
        {{ method_field('PATCH') }}
        @include('empleados.form',['modo'=>'Actualizar'])
    </form>
</div>
@endsection