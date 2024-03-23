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
        Schema::create('historial_clinico', function (Blueprint $table) {
            $table->bigIncrements('id');
           
            $table->text('personales')->nullable();
            $table->text('familiares')->nullable();
            $table->text('alergias')->nullable();
            $table->text('medicamentos_actuales')->nullable();
            $table->text('enfermedades_previas')->nullable();
            $table->text('examenes_realizados')->nullable();
            $table->text('resultados_examenes')->nullable();
            $table->text('notas_adicionales')->nullable();
            $table->timestamps();

            $table->foreignId('usuario_id')
                ->constrained()
                ->onDelete('cascade');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_clinico');
    }
};
