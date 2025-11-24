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
        Schema::create('users', function (Blueprint $table) {
            $table->id(); 
            $table->string('name'); 
            $table->string('email')->unique(); 
            $table->timestamp('email_verified_at')->nullable(); 
            $table->string('password'); 
            $table->enum('tipo', ['superadmin', 'admin','coordinador','tecnico','gestion','contabilidad']); 
            $table->string('firstname')->nullable(); 
            $table->string('lastname')->nullable(); 
            $table->enum('tipo_doc', ['ci','ci_extranjero','pasaporte'])->default('ci'); 
            $table->string('ci'); 
            $table->string('direccion')->nullable(); 
            $table->string('telefono'); 
            $table->enum('exp', ['PT','LP','OR','CH','CBBA','PD','TJA','BE','SCZ']); 
            $table->enum('nacionalidad', ['Bolivia','Ex']); 
            $table->enum('genero', ['F','M']); 
            $table->string('descrip_nac')->nullable(); 
            $table->string('fecha_nacimiento'); 
            $table->integer('edad'); 
            $table->enum('jubilado', ['1','0'])->default('0');
            $table->enum('discapacidad', ['1','0'])->nullable();
            $table->string('desc_discapacidad')->nullable();
            $table->enum('tutor_discapacidad', ['1','0']);
            $table->enum('aporta_afp', ['1','0'])->nullable();
            $table->enum('afp_aporte', ['1','2'])->default('1');
            $table->string('nua_cua')->nullable();
            $table->enum('caja_salud', ['1','2','3','4','5','6','7','8','9']); 
            $table->rememberToken(); 
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
