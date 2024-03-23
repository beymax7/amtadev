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
        Schema::create('decesos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('prestador')->nullable();
            $table->text('motivo');
            $table->date('fecha_deceso');
            $table->string('registro')->nullable();
            $table->boolean('estado')->default(false);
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
        Schema::dropIfExists('decesos');
    }
};
