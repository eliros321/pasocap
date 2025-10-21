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
        Schema::create('gestion_proyectos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')
              ->constrained('proyectos')
              ->cascadeOnDelete(); // si borras un proyecto, se borran sus gestiones
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->decimal('presupuesto_inicial', 15, 2)->nullable();
            $table->decimal('presupuesto_actual', 15, 2)->nullable();
            $table->decimal('presupuesto_restante', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gestion_proyectos');
    }
};
