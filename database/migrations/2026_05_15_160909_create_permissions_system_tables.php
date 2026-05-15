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
    // Tabla de definiciones de permisos
    Schema::create('permissions_system_tables', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique();
        $table->string('slug')->unique();
        $table->string('description')->nullable();
        $table->timestamps();
    });

    // Tabla intermedia (Pivote)
    Schema::create('permissions_user_system_tables', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        // Aquí especificamos manualmente la tabla de referencia
        $table->foreignId('permission_id')
              ->constrained('permissions_system_tables') // <--- IMPORTANTE
              ->onDelete('cascade');

        $table->timestamps();
    });
}

public function down(): void
{
    // El orden importa: primero la intermedia, luego la principal
    Schema::dropIfExists('permissions_user_system_tables');
    Schema::dropIfExists('permissions_system_tables');
}
};
