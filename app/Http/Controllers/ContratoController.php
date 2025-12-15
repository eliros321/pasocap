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
use Carbon\Carbon;

class ContratoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  
    public function index()
    {
        $empleados = User::with('contratos.gproyecto.proyecto')->get();

        $proyectos = GestionProyecto::with('proyecto')
            ->orderBy('id', 'asc')
            ->get();

        return view('personal.contrato.index', compact('empleados', 'proyectos'));
    }

    // user = id encriptado
    public function create(string $user)
    {
        $userId   = Crypt::decryptString($user);
        $empleado = User::findOrFail($userId);

        $proyectos = GestionProyecto::with('proyecto')->get();

        return view('personal.contrato.createcontrato', compact('empleado', 'proyectos'));
    }

    public function store(Request $request)
    {
        // 1) VALIDAR
        $data = $request->validate([
            'user_token'           => ['required'],
            'gproyecto_id'         => ['required', 'exists:gestion_proyectos,id'],
            'fecha_ingreso'        => ['required', 'date'],
            'fecha_retiro'         => ['nullable', 'date', 'after_or_equal:fecha_ingreso'],
            'motivo_retiro'        => ['nullable','in:0,1,2,3,4,5,6,7,8,9,10'],
            'sucursal'             => ['required','in:1,2'],
            'clasificacion_laboral'=> ['required','in:1,2,3,4,5,6,7,8,9,10'],
            'modalidad_contrato'   => ['required','in:1,2,3,4,5'],
            'tipo_contrato'        => ['required','in:1,2'],
            'dias_pagados'         => ['nullable','integer','min:0'],
            'horas_pagados'        => ['required','in:4,8'],
            'sueldo_basico'        => ['required','numeric','min:0'],
            'bono'                 => ['nullable','numeric','min:0'],
            'turno'                => ['required','in:continuo,oficina'],
            'estado'               => ['required','in:activo,finalizado'],
        ]);

        // 2) OBTENER ID DE USUARIO
        $userId = Crypt::decryptString($data['user_token']);
        $user   = User::findOrFail($userId);

        // 3) CALCULAR AÑOS DE ANTIGÜEDAD (desde fecha_ingreso hasta hoy)
        $anios = Carbon::parse($data['fecha_ingreso'])->diffInYears(Carbon::now());

        // 4) CÁLCULO DE BONO DE ANTIGÜEDAD
        $sueldo = (float) $data['sueldo_basico'];
        $bono   = isset($data['bono']) ? (float) $data['bono'] : 0.0;

        $data['bono_antiguedad'] = $this->calcularBonoAntiguedad($anios, $sueldo);

        // 5) HABER BÁSICO = sueldo + bono + bono_antigüedad
        $data['haber_basico'] = $sueldo + $bono + $data['bono_antiguedad'];

        // 6) ASIGNAR USER_ID Y LIMPIAR TOKEN
        $data['user_id'] = $userId;
        unset($data['user_token']);

        // 7) GUARDAR CONTRATO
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

    public function pdf(Contrato $contrato)
    {
        $contrato->load('user', 'gproyecto.proyecto');

        $pdf = Pdf::loadView('personal.contrato.pdf', [
            'contrato' => $contrato,
        ])->setPaper('A4', 'portrait');

        $nombreArchivo = 'Contrato_'.$contrato->id.'.pdf';

        return $pdf->download($nombreArchivo);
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
            'fecha_retiro'         => ['nullable','date','after_or_equal:fecha_ingreso'],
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

        // recalcular haber_basico y bono_antiguedad si cambió sueldo o fechas
        $sueldo = (float) $data['sueldo_basico'];
        $bono   = isset($data['bono']) ? (float) $data['bono'] : 0.0;
        $anios  = Carbon::parse($data['fecha_ingreso'])->diffInYears(Carbon::now());

        $data['bono_antiguedad'] = $this->calcularBonoAntiguedad($anios, $sueldo);
        $data['haber_basico']    = $sueldo + $bono + $data['bono_antiguedad'];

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

    /**
     * Calcula el bono de antigüedad según los años trabajados y el sueldo básico.
     */
    private function calcularBonoAntiguedad(int $anios, float $sueldo): float
    {
        if ($anios < 2) {
            return 0.0;
        } elseif ($anios <= 4) {
            $porcentaje = 0.05;
        } elseif ($anios <= 7) {
            $porcentaje = 0.11;
        } elseif ($anios <= 10) {
            $porcentaje = 0.18;
        } elseif ($anios <= 14) {
            $porcentaje = 0.26;
        } elseif ($anios <= 19) {
            $porcentaje = 0.34;
        } elseif ($anios <= 24) {
            $porcentaje = 0.42;
        } else { // 25 en adelante
            $porcentaje = 0.50;
        }

        return round($sueldo * $porcentaje, 2);
    }
}
