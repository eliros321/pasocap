<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\User;
use App\Models\Proyecto;
use App\Models\GestionProyecto;
use App\Models\EmpleadoProyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Barryvdh\DomPDF\Facade\Pdf;

class ContratoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  
    public function index()
    {
        //$contratos = Contrato::with('user', 'gproyecto')->latest()->paginate(15);

        //return view('personal.contratos.index', compact('contratos'));

        $empleados = User::with('contratos.gproyecto.proyecto')->get();

        // Proyectos disponibles para asignar en el modal
        $proyectos = GestionProyecto::with('proyecto')
            ->orderBy('id', 'asc')
            ->get();

        return view('personal.contrato.index', compact('empleados', 'proyectos'));
    }

    // user = id encriptado
    public function create(string $user)
    {
        $userId = Crypt::decryptString($user);
        $empleado = User::findOrFail($userId);

        $proyectos = GestionProyecto::with('proyecto')->get();

        return view('personal.contrato.createcontrato', compact('empleado', 'proyectos'));
    }

    public function store(Request $request)
    {
          $data = $request->validate([
            'user_token'       => ['required'],
            'gproyecto_id'     => ['required', 'exists:gestion_proyectos,id'],
            'fecha_ingreso'    => ['required', 'date'],
            'fecha_retiro'     => ['nullable', 'date', 'after_or_equal:fecha_ingreso'],
            'motivo_retiro'    => ['nullable','in:0,1,2,3,4,5,6,7,8,9,10'],
            'sucursal'         => ['required','in:1,2'],
            'clasificacion_laboral' => ['required','in:1,2,3,4,5,6,7,8,9,10'],
            'modalidad_contrato'    => ['required','in:1,2,3,4,5'],
            'tipo_contrato'    => ['required','in:1,2'],
            'dias_pagados'     => ['nullable','integer','min:0'],
            'horas_pagados'    => ['required','in:4,8'],
            'sueldo_basico'    => ['required','numeric','min:0'],
            'bono'             => ['nullable','numeric','min:0'],
            // lo demás que ya tenías (turno, estado, etc.)
        ]);

        $userId = Crypt::decryptString($data['user_token']);

        // Cálculo de haber_básico
        $sueldo = (float) $data['sueldo_basico'];
        $bono   = isset($data['bono']) ? (float) $data['bono'] : 0;
        $data['haber_basico'] = $sueldo + $bono;

        // Cálculo de bono_antiguedad con tu método helper
        $user = User::findOrFail($userId);
        $anios = $user->aniosAntiguedad(); // o tu lógica para años
        $data['bono_antiguedad'] = $this->calcularBonoAntiguedad($anios, $sueldo);

        // Asignar user_id al contrato
        $data['user_id'] = $userId;
        unset($data['user_token']);

        Contrato::create($data);

        return redirect()
            ->route('empleados.edit', $userId)
            ->with('ok', 'Contrato creado correctamente.');
    }

    public function show(Contrato $contrato)
    {
        $contrato->load('user', 'gproyecto.proyecto');
        return view('personal.contrato.show', compact('contrato'));
    }

    /////////////////IMPRIMIR CONTRATO//////////////////
    public function pdf(Contrato $contrato)
    {
        $contrato->load('user', 'gproyecto.proyecto');

        $pdf = Pdf::loadView('personal.contrato.pdf', [
            'contrato' => $contrato,
        ])->setPaper('A4', 'portrait');

        $nombreArchivo = 'Contrato_'.$contrato->id.'.pdf';

        return $pdf->download($nombreArchivo);
        // Si prefieres verlo en el navegador:
        // return $pdf->stream($nombreArchivo);
    }


    public function edit(string $id)
    {
        $idReal   = Crypt::decryptString($id);
        $contrato = Contrato::with('user', 'gproyecto.proyecto')->findOrFail($idReal);

        $proyectos = GestionProyecto::with('proyecto')
            ->get()
            ->mapWithKeys(function ($gp) {
                return [$gp->id => $gp->proyecto->nombre];
            });

        return view('personal.contrato.edit', compact('contrato', 'proyectos'));
    }

    public function update(Request $request, Contrato $contrato)
    {
        $data = $request->validate([
            'gproyecto_id'         => ['required','exists:gestion_proyectos,id'],
            'fecha_ingreso'        => ['required','date'],
            'fecha_retiro'         => ['nullable','date'],
            'motivo_retiro'        => ['required','in: ,1,2,3,4,5,6,7,8,9,10'],
            'sucursal'             => ['required','in:1,2'],
            'clasificacion_laboral'=> ['required','in:1,2,3,4,5,6,7,8,9,10'],
            'cargo'                => ['nullable','string','max:255'],
            'modalidad_contrato'   => ['required','in:1,2,3,4,5'],
            'tipo_contrato'        => ['required','in:1,2'],
            'dias_pagados'         => ['nullable','integer','min:0'],
            'horas_pagados'        => ['required','in:4,8'],
            'sueldo_basico'        => ['required','numeric','min:0'],
            'bono'                 => ['nullable','numeric','min:0'],
            'turno'                => ['required','in:continuo,oficina'],
            'estado'               => ['required','in:activo,finalizado'],
        ]);

        $contrato->update($data);

        return redirect()
            ->route('contratos.show', $contrato)
            ->with('ok', 'Contrato actualizado correctamente.');
    }

    public function destroy(Contrato $contrato)
    {
        $contrato->delete();

        return redirect()
            ->route('contratos.index')
            ->with('ok', 'Contrato eliminado.');
    }
}
