<?php

namespace App\Http\Controllers;

use App\Models\categorias;
use Illuminate\Http\Request;

class CategoriasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $listado['categorias'] = categorias::paginate(5);
        return view('categorias.index', $listado);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('categorias.create', ['categoria' => new categorias()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosCategoria = $request->validate([
            'Nombre' => ['required', 'string', 'max:100'],
        ]);

        categorias::create($datosCategoria);

        return redirect()->route('categorias.index')->with('mensaje', 'Categoría creada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(categorias $categoria)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(categorias $categoria)
    {
        //
        return view('categorias.update', compact('categoria'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, categorias $categoria)
    {
        $datosCategoria = $request->validate([
            'Nombre' => ['required', 'string', 'max:100'],
        ]);

        $categoria->update($datosCategoria);

        return redirect()->route('categorias.index')->with('mensaje', 'Categoría actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        categorias::destroy($id);
        return redirect('categorias');
    }
}
