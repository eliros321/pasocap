<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')  // Relación con la tabla users (empleados)
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('gproyecto_id')  // Relación con la tabla gestion_proyectos (proyectos gestionados)
                ->constrained('gestion_proyectos')
                ->cascadeOnDelete();
            $table->date('fecha_ingreso');
            $table->date('fecha_retiro')->nullable();
            $table->enum('motivo_retiro', [' ','1','2','3','4','5','6','7','8','9','10']);
            $table->enum('sucursal', ['1','2'])->default('1');
            $table->enum('clasificacion_laboral', ['1','2','3','4','5','6','7','8','9','10']);
            $table->string('cargo')->nullable();
            $table->enum('modalidad_contrato', ['1','2','3','4','5']);
            $table->enum('tipo_contrato', ['Escrito','Verbal'])->default('Escrito');
            $table->integer('dias_pagados')->nullable();
            $table->enum('horas_pagados', ['4','8']);
            $table->decimal('sueldo_basico', 15, 2)->nullable();
            $table->decimal('bono', 15, 2)->nullable();
            $table->decimal('bono_antiguedad', 15, 2)->nullable();
            $table->decimal('haber_basico', 15, 2)->nullable();
            $table->enum('turno', ['continuo','oficina']);
            $table->enum('estado', ['activo','finalizado']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contratos');
    }
};
