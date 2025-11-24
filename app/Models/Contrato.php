<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Contrato extends Model
{
    protected $table = 'contratos';

    protected $fillable = [
        'user_id',
        'gproyecto_id',
        'fecha_ingreso',
        'fecha_retiro',
        'motivo_retiro',
        'sucursal',
        'clasificacion_laboral',
        'cargo',
        'modalidad_contrato',
        'tipo_contrato',
        'dias_pagados',
        'horas_pagados',
        'sueldo_basico',
        'bono',
        // 'bono_antiguedad', // se calculan
        // 'haber_basico',
        'turno',
        'estado',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'fecha_retiro'  => 'date',
    ];

    protected static function booted()
    {
        // Al CREAR contrato: se fija haber_basico inicial + bono antigüedad
        static::creating(function (Contrato $contrato) {
            $contrato->bono_antiguedad = $contrato->calcularBonoAntiguedad();
            $contrato->haber_basico    = $contrato->calcularHaberBasico();
        });

        // Al ACTUALIZAR: solo se recalcula bono_antiguedad
        static::updating(function (Contrato $contrato) {
            $contrato->bono_antiguedad = $contrato->calcularBonoAntiguedad();
        });
    }

    public function calcularHaberBasico(): float
    {
        $sueldo = (float) ($this->sueldo_basico ?? 0);
        $bono   = (float) ($this->bono ?? 0);

        // Haber básico al inicio del contrato = sueldo + bono
        return round($sueldo + $bono, 2);
    }

    public function calcularBonoAntiguedad(): float
    {
        if (!$this->fecha_ingreso || !$this->sueldo_basico) {
            return 0.0;
        }

        $años = $this->fecha_ingreso->diffInYears(Carbon::now());

        if ($años < 2) {
            return 0.0;
        }

        if ($años >= 25) {
            $porcentaje = 0.50;
        } elseif ($años >= 20) {
            $porcentaje = 0.42;
        } elseif ($años >= 15) {
            $porcentaje = 0.34;
        } elseif ($años >= 11) {
            $porcentaje = 0.26;
        } elseif ($años >= 8) {
            $porcentaje = 0.18;
        } elseif ($años >= 5) {
            $porcentaje = 0.11;
        } else { // 2 a 4
            $porcentaje = 0.05;
        }

        return round((float)$this->sueldo_basico * $porcentaje, 2);
    }

    // Relaciones (por si las usas)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function gproyecto()
    {
        return $this->belongsTo(GestionProyecto::class, 'gproyecto_id');
    }
}
