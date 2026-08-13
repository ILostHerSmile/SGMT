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
    Schema::create('puestos', function (Blueprint $table) {
        $table->id();
        $table->string('codigo'); // Ejm: A-10
        $table->string('sector')->nullable(); // Ejm: Sector Carnes

        $table->unsignedBigInteger('categoria_puesto_id')->nullable();

        $table->enum('estado', ['DISPONIBLE', 'OCUPADO', 'CLAUSURADO'])
              ->default('DISPONIBLE');

        $table->timestamps();

        $table->foreign('categoria_puesto_id')
              ->references('id')
              ->on('categorias_puestos')
              ->onDelete('set null');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('puestos');
    }
};
