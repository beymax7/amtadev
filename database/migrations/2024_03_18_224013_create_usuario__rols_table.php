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
        Schema::create('usuario_rols', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('usuario')->nullable();
            $table->string('password')->nullable();
            $table->string('cargo')->nullable();

            $table->string('registro')->nullable();
            $table->boolean('estado')->default(false);

            $table->foreignId('usuarios_id')
            ->constrained()
            ->onDelete('cascade');

            $table->foreignId('roles_id')->nullable()
            ->constrained()
            ->onDelete('cascade');

            $table->foreignId('institucions_id')->nullable()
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
        Schema::dropIfExists('usuario__rols');
    }
};
