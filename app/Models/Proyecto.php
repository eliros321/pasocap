<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
     protected $fillable = [
        'nombre', 
        'codigo', 
        'descripcion'
    ];

    public function gestion()
    {
        return $this->hasMany(\App\Models\GestionProyecto::class);        
    }
}
