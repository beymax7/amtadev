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
        Schema::create('consultas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('consulta')->nullable();
            $table->boolean('repetida')->nullable();
            $table->string('descripcion')->nullable()->nullable();
            $table->string('tipo_consulta')->nullable();
            $table->string('sintomas')->nullable();
            $table->string('diagnostico')->nullable();
            $table->string('tratamiento')->nullable();
            $table->string('receta')->nullable();
            $table->boolean('estado')->nullable();
            $table->string('registrado')->nullable();
            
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
        Schema::dropIfExists('consultas');
    }
};
