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
    Schema::table('personas', function (Blueprint $table) {
        // Campo clave para saber qué tipo de persona es
        $table->string('tipo_registro')->default('empleado')->after('id');

        // Hacer la cédula nullable (algunos niños no tienen o se usa la del padre)
        $table->string('cedula')->nullable()->change();

        // Campos para Empleados (ya tenías cargo, añadimos departamento)
        $table->string('departamento')->nullable()->after('cargo');

        // Campos específicos para Plan Vacacional (Niños)
        $table->string('edad')->nullable()->after('departamento');
        $table->string('representante_nombre')->nullable()->after('edad');
        $table->string('telefono_emergencia')->nullable()->after('representante_nombre');
        $table->string('alergias')->nullable()->after('telefono_emergencia');
        $table->string('grupo_sanguineo')->nullable()->after('alergias');
    });
}

public function down(): void
{
    Schema::table('personas', function (Blueprint $table) {
        $table->dropColumn([
            'tipo_registro', 'departamento', 'edad',
            'representante_nombre', 'telefono_emergencia',
            'alergias', 'grupo_sanguineo'
        ]);
    });
}
};
