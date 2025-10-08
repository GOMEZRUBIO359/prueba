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
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_documento_id')->constrained('tipo_documentos');
            $table->string('numero_documento')->nullable(false)->unique();
            $table->string('nombre1', 100)->nullable(false);
            $table->string('nombre2', 100)->nullable();
            $table->string('apellido1', 100)->nullable(false);
            $table->string('apellido2', 100)->nullable();   
            $table->foreignId('genero_id')->constrained('generos');
            $table->foreignId('departamento_id')->constrained('departamentos');
            $table->foreignId('municipio_id')->constrained('municipios');
            $table->string('correo')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
