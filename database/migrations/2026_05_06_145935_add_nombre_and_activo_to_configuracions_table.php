<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuracions', function (Blueprint $table) {
            // Agregamos el nombre después del ID
            $table->string('nombre')->after('id')->nullable();

            // Agregamos el estado activo después del reverso
            $table->boolean('activo')->default(false)->after('reverso');
        });
    }

    public function down(): void
    {
        Schema::table('configuracions', function (Blueprint $table) {
            // El camino de vuelta: eliminamos las columnas si hacemos rollback
            $table->dropColumn(['nombre', 'activo']);
        });
    }
};
