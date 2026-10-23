Formulario que tendra los datos para crear o actualizar los empleados
<br>
<h1>{{ $modo }} Empleado|</h1>
<div class="form-group">
    <input class="form-control" type="text" value="{{isset($empleado->Nombres) ? $empleado->Nombres:old('Nombres')}}" 
    name="Nombres" id="Nombres" placeholder="Introduzca los nombres"><br>
</div>
<div class="form-group">    
    <input class="form-control" type="text" value="{{isset($empleado->PrimerApel) ? $empleado->PrimerApel:old('PrimerApel')}}" 
    name="PrimerApel" id="PrimerApel" placeholder="Introduzca el primer apellido"><br>
</div>
<div class="form-group">
    <input class="form-control" type="text" value="{{isset($empleado->SegundoApel) ? $empleado->SegundoApel:old('SegundoApel')}}" 
    name="SegundoApel" id="SegundoApel" placeholder="Introduzca el segundo apellido"><br>
</div>
<div class="form-group">
    <input class="form-control" type="email" value="{{isset($empleado->Correo) ? $empleado->Correo:old('Correo')}}" 
    name="Correo" id="Correo" placeholder="Introduzca el correo"><br>
</div>
<div class="form-group">
    <input class="form-control" type="file" name="Foto" id="Foto" accept="image/*" @required($modo === 'Crear')><br>
    @if (isset($empleado->Foto))
        <img src="{{asset('storage').'/'.$empleado->Foto}}" alt="" width="100" height="100"><br>
    @endif
    @if(count($errors) > 0)
        <div class="alert alert-danger" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <br><br>
    <input type="submit" value="Enviar">
</div>