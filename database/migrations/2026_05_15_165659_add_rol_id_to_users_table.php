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
    Schema::table('users', function (Blueprint $table) {
        // Creamos la columna rol_id
        $table->foreignId('rol_id')
              ->nullable() // Permite que sea nulo inicialmente para no romper usuarios existentes
              ->constrained('roles') // Se relaciona con la tabla 'roles'
              ->onDelete('set null'); // Si se borra un rol, el usuario queda sin rol pero no se borra
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['rol_id']);
        $table->dropColumn('rol_id');
    });
}
};
