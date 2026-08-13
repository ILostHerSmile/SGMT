<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('comerciante_id')->constrained()->onDelete('cascade');
            $table->foreignId('puesto_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // CAJERO

            $table->integer('anio');
            $table->decimal('monto', 8, 2);
            $table->string('nro_boleta')->unique();
            $table->timestamp('fecha_pago');

            $table->timestamps();

            //  evita doble pago del mismo año por puesto
            $table->unique(['puesto_id', 'anio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};

