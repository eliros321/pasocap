<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GestionProyecto extends Model
{
    protected $fillable = [
        'proyecto_id',
        'fecha_inicio',
        'fecha_fin',
        'presupuesto_inicial',
        'presupuesto_actual',
        'presupuesto_restante',
    ];

    protected $casts = [
        'fecha_inicio'          => 'date',
        'fecha_fin'             => 'date',
        'presupuesto_inicial'   => 'decimal:2',
        'presupuesto_actual'    => 'decimal:2',
        'presupuesto_restante'  => 'decimal:2',
    ];

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }

    public function contratos()
    {
        return $this->hasMany(Contrato::class, 'gproyecto_id');
    }
}
