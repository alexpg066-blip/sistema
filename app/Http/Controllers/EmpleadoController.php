<?php

namespace App\Http\Controllers;

use App\Models\empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $listado['empleados'] = empleado::paginate(5);
        return view('empleados.index', $listado);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Acceder a create.blade,php de la vista para crear los empleados
        return view('empleados.create', ['empleado' => new empleado()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validacion = [
            'Nombres' => ['required', 'string', 'max:255'],
            'PrimerApel' => ['required', 'string', 'max:255'],
            'SegundoApel' => ['required', 'string', 'max:255'],
            'Correo' => ['required', 'email', 'max:255'],
            'Foto' => ['nullable', 'image', 'max:2048'],
        ];

        $msj = [
            'required' => 'El campo :attribute es requerido.',
            'Foto.image' => 'El archivo debe ser una imagen.',
            'Foto.max' => 'La foto no debe superar los 2 MB.',
        ];

        $atributos = [
            'Nombres' => 'nombre',
            'PrimerApel' => 'primer apellido',
            'SegundoApel' => 'segundo apellido',
            'Correo' => 'correo',
            'Foto' => 'foto',
        ];

        $datosEmpleado = $request->validate($validacion, $msj, $atributos);

        if ($request->hasFile('Foto')) {
            $datosEmpleado['Foto'] = $request->file('Foto')->store('uploads', 'public');
        } else {
            $datosEmpleado['Foto'] = null;
        }

        $datosEmpleado['Role'] = 'user';

        empleado::create($datosEmpleado);

        $response = response()->json($datosEmpleado);
        $response->header('Content-Disposition', 'attachment; filename="empleado.json"');

        return $response;
    }

    /**
     * Display the specified resource.
     */
    public function show(empleado $empleado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(empleado $empleado)
    {
        return view('empleados.update', compact('empleado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validacion = [
            'Nombres' => ['required', 'string', 'max:255'],
            'PrimerApel' => ['required', 'string', 'max:255'],
            'SegundoApel' => ['required', 'string', 'max:255'],
            'Correo' => ['required', 'email', 'max:255'],
            'Foto' => ['image', 'max:2048'],
        ];

        $msj = ['required' => 'El campo :attribute es requerido.'];
        
        if ($request->hasfile('Foto')){
            $validacion['Foto'] = 'required|max:2048|mimes:jpeg,png,jpg';
            $msj['Foto.required'] = 'La foto es requerida.'; 
        }

        $request->validate($validacion, $msj);

        $datos = request()->except(['_token', '_method']);

        //verificar si el usuario ha seleccionado una nueva foto, en caso afirmativo, eliminar la foto anterior y almacenar la nueva
        if ($request->hasFile('Foto')) {
            $datos['Foto'] = $request->file('Foto')->store('uploads', 'public');
        }

        //sino selecciono una nueva foto sigue con la que ya tenia anteriormete
        empleado::where('id', '=', $id)->update($datos);

        $empleado = empleado::findOrFail($id);
        return view('empleados.update', compact('empleado'));

        return redirect('empleado')->with('mensaje', 'Empleado eliminado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $empleado = empleado::findOrFail($id);

        if ($empleado->Foto && Storage::disk('public')->exists($empleado->Foto)) {
            Storage::disk('public')->delete($empleado->Foto);
        }

        $empleado->delete();

        return redirect('empleado')->with('mensaje', 'Empleado eliminado');
    }
}
