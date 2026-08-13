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
    Schema::create('historial_puestos', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('puesto_id');
        $table->unsignedBigInteger('comerciante_id')->nullable();

        $table->date('fecha_inicio');
        $table->date('fecha_fin')->nullable();

        $table->string('accion'); // Asignado, Liberado, Clausurado, etc.

        $table->timestamps();

        $table->foreign('puesto_id')->references('id')->on('puestos')->onDelete('cascade');
        $table->foreign('comerciante_id')->references('id')->on('comerciantes')->onDelete('set null');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_puestos');
    }
};
