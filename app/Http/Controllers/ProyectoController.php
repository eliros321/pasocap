<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        return view('admin.proyectos.index');   // solo la vista
    }

    // Data para DataTables
    public function list()
    {
        return response()->json([
            'data' => Proyecto::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'      => ['required','string','max:150'],
            'codigo'      => ['nullable','string','max:50','unique:proyectos,codigo'],
            'descripcion' => ['nullable','string','max:255'],
        ]);

        $p = Proyecto::create($data);

        return response()->json([
            'message' => 'Proyecto creado con éxito',
            'data'    => $p
        ], 201);
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $data = $request->validate([
            'nombre'      => ['required','string','max:150'],
            'codigo'      => ['nullable','string','max:50', Rule::unique('proyectos','codigo')->ignore($proyecto->id)],
            'descripcion' => ['nullable','string','max:255'],
        ]);

        $proyecto->update($data);

        return response()->json([
            'message' => 'Proyecto actualizado con éxito',
            'data'    => $proyecto
        ]);
    }

    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();

        return response()->json(['message' => 'Proyecto eliminado con éxito']);
    }
}
