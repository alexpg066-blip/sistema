<h1>{{ $modo }} categoría</h1>
<div class="mb-3">
    <label for="Nombre" class="form-label">Nombre de la categoría</label>
    <input
        type="text"
        value="{{ old('Nombre', $categoria->Nombre ?? '') }}"
        name="Nombre"
        id="Nombre"
        class="form-control"
        placeholder="Nombre de la categoría"
        maxlength="100"
        required
    >
    @error('Nombre')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
<button type="submit" class="btn btn-primary">{{ $modo }}</button>
