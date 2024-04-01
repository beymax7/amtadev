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
        Schema::create('medicamentos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nombre')->nullable();
            $table->date('fecha_ingreso')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->integer('cantidad_inicial')->nullable();
            $table->string('lote')->nullable();
            $table->string('fabricante')->nullable();
            $table->string('registro')->nullable();
            $table->boolean('estado')->default(false)->nullable();

            $table->foreignId('tipo_medicamento_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('usuario_id')
                ->constrained()
                ->onDelete('cascade');    

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicamentos');
    }
};
