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
        Schema::create('consultas_enfermedades', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('con_id');
            $table->unsignedBigInteger('enf_id');
            
            $table->timestamps();

            $table->foreign('con_id')
                ->references('id')
                ->on('consultas')
                ->onDelete('cascade');

            $table->foreign('enf_id')
                ->references('id')
                ->on('enfermedades')
                ->onDelete('cascade');

            // $table->foreignId('consulta_id')
            // ->constrained()
            // ->onDelete('cascade');

            // $table->foreignId('enfermedad_id')
            // ->constrained()
            // ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultas_enfermedades');
    }
};
