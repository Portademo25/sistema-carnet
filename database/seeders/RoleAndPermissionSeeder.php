<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {


        // 1. Definir Permisos
        $permissions = [
            // Gestión de Usuarios
            'usuarios.ver',
            'usuarios.crear',
            'usuarios.editar',

            // Gestión de Carnets
            'carnets.ver',
            'carnets.crear', // Registro de datos de la persona
            'carnets.editar',
            'carnets.eliminar',

            // Impresión y Diseño
            'carnets.imprimir', // Permiso crítico para gastar insumos PVC
            'configuracion.diseno', // Modificar el template del carnet
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Crear Roles y Asignar Permisos

        // Super Admin: Tiene todo
        $admin = Role::firstOrCreate(['name' => 'Administrador']);
        $admin->givePermissionTo(Permission::all());

        // Operador: Solo registra e imprime
        $operador = Role::firstOrCreate(['name' => 'Operador']);
        $operador->givePermissionTo([
            'carnets.ver',
            'carnets.crear',
            'carnets.imprimir',
        ]);

        // Visualizador: Solo puede ver listas (auditoría)
        $auditor = Role::firstOrCreate(['name' => 'Auditor']);
        $auditor->givePermissionTo(['carnets.ver', 'usuarios.ver']);

        // 3. Crear Usuario Administrador
        $adminUser = User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Administrador',
            'password' => bcrypt('password'), // Cambia la contraseña por una segura
        ]);

        $adminUser->assignRole('Administrador');

        // Crear Usuario Operador
        $operadorUser = User::firstOrCreate([
            'email' => 'operador@example.com',
        ], [
            'name' => 'Operador',
            'password' => bcrypt('password'), // Cambia la contraseña por una segura
        ]);

        $operadorUser->assignRole('Operador');

        // Crear Usuario Auditor
        $auditorUser = User::firstOrCreate([
            'email' => 'auditor@example.com',
        ], [
            'name' => 'Auditor',
            'password' => bcrypt('password'), // Cambia la contraseña por una segura
        ]);

        $auditorUser->assignRole('Auditor');
    }
}
