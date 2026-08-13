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
        Schema::table('comerciantes', function (Blueprint $table) {
            $table->string('documento_sanitario')->nullable()->after('direccion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comerciantes', function (Blueprint $table) {
            $table->dropColumn('documento_sanitario');
        });
    }
};
