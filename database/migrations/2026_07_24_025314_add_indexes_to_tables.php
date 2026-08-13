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
        Schema::table('pagos', function (Blueprint $table) {
            $table->index('fecha_pago');
            $table->index('nro_boleta');
        });
        
        Schema::table('historial_puestos', function (Blueprint $table) {
            $table->index('fecha_inicio');
            $table->index('fecha_fin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->dropIndex(['fecha_pago']);
            $table->dropIndex(['nro_boleta']);
        });
        
        Schema::table('historial_puestos', function (Blueprint $table) {
            $table->dropIndex(['fecha_inicio']);
            $table->dropIndex(['fecha_fin']);
        });
    }
};
