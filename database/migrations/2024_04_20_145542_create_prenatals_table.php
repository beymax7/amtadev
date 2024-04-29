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
        Schema::create('prenatals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('control_prenatal')->nullable();
            $table->boolean('parto_establecimiento')->nullable();
            $table->boolean('parto_domicilio')->nullable();
            $table->boolean('control_nacido')->nullable();
            $table->boolean('control_madre')->nullable();
            $table->boolean('deceso_nacido')->nullable();
            $table->boolean('deceso_madre')->nullable();
            $table->boolean('ref_cont')->nullable();
            $table->boolean('prevencion')->nullable();
            $table->date('fecha_consulta')->nullable();
            $table->text('observaciones')->nullable();
            $table->boolean('estado')->nullable();
            $table->string('registro')->nullable();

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
        Schema::dropIfExists('prenatals');
    }
};
