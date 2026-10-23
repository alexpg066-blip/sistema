<div class="form-group">
    <input class="form-control" type="text" value="{{ old('Nombre', $producto->Nombre ?? '') }}" name="Nombre" id="Nombre" placeholder="Nombre del producto"><br>
</div>
<div class="form-group">
    <input class="form-control" type="text" value="{{ old('Detalle', $producto->Detalle ?? '') }}" name="Detalle" id="Detalle" placeholder="Detalle del producto"><br>
</div>
<div class="form-group">
    <input class="form-control" type="number" min="0" value="{{ old('Cantidad', $producto->Cantidad ?? '') }}" name="Cantidad" id="Cantidad" placeholder="Cantidad del producto"><br>
</div>
<div class="form-group">
    <input class="form-control" type="number" min="0" step="50" value="{{ old('Valor', $producto->Valor ?? '') }}" name="Valor" id="Valor" placeholder="Valor del producto"><br>
</div>
<div class="form-group">
    <label for="categoria_id">Categoría</label>
    <select class="form-control" name="categoria_id" id="categoria_id" required>
        <option value="">Selecciona una categoría</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}" {{ (string) old('categoria_id', $producto->categoria_id ?? '') === (string) $categoria->id ? 'selected' : '' }}>
                {{ $categoria->Nombre }}
            </option>
        @endforeach
    </select>
    @error('categoria_id')
        <div class="text-danger">{{ $message }}</div>
    @enderror
    @if ($categorias->isEmpty())
        <small class="text-danger">No hay categorías registradas. <a href="{{ route('categorias.create') }}">Crea una categoría</a> antes de guardar el producto.</small>
    @endif
    <br>
</div>
<div class="form-group">
    <input class="form-control" type="file" name="Foto" id="Foto" accept="image/*"><br>
    @if (isset($producto->Foto) && $producto->Foto)
        <img src="{{ asset('storage') . '/' . $producto->Foto }}" alt="Foto del producto" width="100" height="100"><br>
    @endif
</div>
<div class="form-group">
    <select class="form-control" name="Estado" id="Estado">
        <option value="Activo" {{ old('Estado', $producto->Estado ?? '') == 'Activo' ? 'selected' : '' }}>Activo</option>
        <option value="Inactivo" {{ old('Estado', $producto->Estado ?? '') == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
    </select><br>
</div>
<input type="submit" value="Guardar">