<?php

namespace App\Http\Controllers;

use App\Models\producto;
use App\Models\categorias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listado['productos'] = producto::with('categoria')->paginate(5);

        return view('productos.index', $listado);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('productos.create', [
            'producto' => new producto(),
            'categorias' => categorias::orderBy('Nombre')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosProducto = $request->validate([
            'Nombre' => ['required', 'string', 'max:255'],
            'Detalle' => ['required', 'string', 'max:255'],
            'Cantidad' => ['required', 'integer', 'min:0'],
            'Valor' => ['required', 'numeric', 'min:0'],
            'Foto' => ['nullable', 'image', 'max:2048'],
            'Estado' => ['required', 'string', 'max:50'],
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        if ($request->hasFile('Foto')) {
            $datosProducto['Foto'] = $request->file('Foto')->store('uploads', 'public');
        }

        producto::create($datosProducto);

        return redirect()->route('producto.index')->with('mensaje', 'Producto guardado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(producto $producto)
    {
        return view('productos.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(producto $producto)
    {
        return view('productos.edit', [
            'producto' => $producto,
            'categorias' => categorias::orderBy('Nombre')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, producto $producto)
    {
        $datosProducto = $request->validate([
            'Nombre' => ['required', 'string', 'max:255'],
            'Detalle' => ['required', 'string', 'max:255'],
            'Cantidad' => ['required', 'integer', 'min:0'],
            'Valor' => ['required', 'numeric', 'min:0'],
            'Foto' => ['nullable', 'image', 'max:2048'],
            'Estado' => ['required', 'string', 'max:50'],
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        if ($request->hasFile('Foto')) {
            if ($producto->Foto && Storage::disk('public')->exists($producto->Foto)) {
                Storage::disk('public')->delete($producto->Foto);
            }

            $datosProducto['Foto'] = $request->file('Foto')->store('uploads', 'public');
        }

        $producto->update($datosProducto);

        return redirect()->route('producto.index')->with('mensaje', 'Producto actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(producto $producto)
    {
        if ($producto->Foto && Storage::disk('public')->exists($producto->Foto)) {
            Storage::disk('public')->delete($producto->Foto);
        }

        $producto->delete();

        return redirect()->route('producto.index')->with('mensaje', 'Producto eliminado exitosamente');
    }
}
