<?php

namespace App\Http\Controllers;

use App\Models\GestionProyecto;
use App\Models\Proyecto;
use Illuminate\Http\Request;

class GestionProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Proyecto::all();
        return view('admin.gestion_proyectos.index', compact('data')); // solo vista
    }

    public function list()
    {
        return response()->json([
            'data' => GestionProyecto::with('proyecto')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'proyecto_id'          => ['required','exists:proyectos,id','unique:gestion_proyectos,proyecto_id'],
            'fecha_inicio'         => ['required','date'],
            'fecha_fin'            => ['nullable','date','after_or_equal:fecha_inicio'],
            'presupuesto_inicial'  => ['nullable','numeric','min:0'],
            'presupuesto_actual'   => ['nullable','numeric','min:0'],
            'presupuesto_restante' => ['nullable','numeric','min:0'],
        ]);

        // si no mandan "restante", lo calculamos
        if (!isset($data['presupuesto_restante']) &&
            isset($data['presupuesto_inicial'], $data['presupuesto_actual'])) {
            $data['presupuesto_restante'] = $data['presupuesto_inicial'] - $data['presupuesto_actual'];
        }

        $g = GestionProyecto::create($data);

        return response()->json([
            'message' => 'Gestión creada con éxito',
            'data'    => $g->load('proyecto'),
        ], 201);
    }

    public function update(Request $request, GestionProyecto $gestion)
    {
        $data = $request->validate([
            'proyecto_id'          => [
                'required','exists:proyectos,id',
                Rule::unique('gestion_proyectos', 'proyecto_id')->ignore($gestion->id)
            ],
            'fecha_inicio'         => ['required','date'],
            'fecha_fin'            => ['nullable','date','after_or_equal:fecha_inicio'],
            'presupuesto_inicial'  => ['nullable','numeric','min:0'],
            'presupuesto_actual'   => ['nullable','numeric','min:0'],
            'presupuesto_restante' => ['nullable','numeric','min:0'],
        ]);

        if (!isset($data['presupuesto_restante']) &&
            isset($data['presupuesto_inicial'], $data['presupuesto_actual'])) {
            $data['presupuesto_restante'] = $data['presupuesto_inicial'] - $data['presupuesto_actual'];
        }

        $gestion->update($data);

        return response()->json([
            'message' => 'Gestión actualizada con éxito',
            'data'    => $gestion->load('proyecto'),
        ]);
    }

    public function destroy(GestionProyecto $gestion)
    {
        $gestion->delete();

        return response()->json(['message' => 'Gestión eliminada con éxito']);
    }
}
