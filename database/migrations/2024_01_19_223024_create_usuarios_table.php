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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nombre')->nullable();
            $table->string('ap_paterno')->nullable();
            $table->string('ap_materno')->nullable();
            $table->integer('ci')->nullable();
            $table->string('complemento')->nullable();
            $table->string('emitido')->nullable();
            $table->date('nacimiento')->nullable();
            $table->integer('celular')->nullable();
            $table->boolean('genero')->nullable();
            $table->string('profesion')->nullable();
            $table->string('procedencia')->nullable();
            $table->boolean('estado')->default(false);
            $table->string('registro')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
