<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Configuracion;
use App\Models\Template;
use App\Models\User;
use App\Models\Persona;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Support\Facades\Storage;
use App\Models\AuditoriaLog; // <--- AGREGA ESTA LÍNEA
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalPrints = Persona::where('status', 'impreso')->count();
        $totalTemplates = Template::count();
        $totalAlerts = Persona::where('status', 'pendiente')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalPrints',
            'totalTemplates',
            'totalAlerts'
        ));
    }

    // --- GESTIÓN DE PLANTILLAS Y DISEÑO ---

    public function configurarCarnet()
    {
        return view('admin.configurar-carnet');
    }

    public function guardarConfiguracion(Request $request)
    {
        $request->validate([
            'nombre'  => 'required|string|max:255',
            'tipo'    => 'required|in:institucional,vacacional',
            'frontal' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'reverso' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nombre' => $request->nombre,
            'tipo'   => $request->tipo,
            'activo' => false,
        ];

        if ($request->hasFile('frontal')) {
            $data['frontal'] = $request->file('frontal')->store('carnet', 'public');
        }

        if ($request->hasFile('reverso')) {
            $data['reverso'] = $request->file('reverso')->store('carnet', 'public');
        }

        Template::create($data);

        return redirect()->route('admin.templates.index')
            ->with('status', 'Nuevo diseño agregado a la galería exitosamente.');
    }

    public function indexTemplates()
    {
        $templates = Template::orderBy('created_at', 'desc')->get();
        return view('admin.templates.index', compact('templates'));
    }

    public function activarTemplate($id)
    {
        try {
            DB::beginTransaction();

            $template = Template::findOrFail($id);

            // Desactivar todas las plantillas del mismo tipo
            Template::where('tipo', $template->tipo)->update(['activo' => false]);

            $template->activo = true;
            $template->save();

            // Sincronizar con la tabla de configuración activa
            Configuracion::updateOrCreate(
                ['tipo' => $template->tipo],
                [
                    'nombre'  => $template->nombre,
                    'frontal' => $template->frontal,
                    'reverso' => $template->reverso,
                    'activo'  => true,
                ]
            );

            DB::commit();
            return back()->with('status', "El diseño '{$template->nombre}' ha sido activado.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al activar el diseño: ' . $e->getMessage());
        }
    }

    public function destroyTemplate($id)
    {
        $template = Template::findOrFail($id);

        if ($template->activo) {
            return back()->with('error', 'No puedes eliminar un diseño activo.');
        }

        if ($template->frontal) Storage::disk('public')->delete($template->frontal);
        if ($template->reverso) Storage::disk('public')->delete($template->reverso);

        $template->delete();

        return back()->with('status', 'Diseño eliminado de la galería.');
    }

    // --- AJUSTES DE SISTEMA Y BASE DE DATOS ---

   public function ajustes()
{
    // Extrae el HOST configurado en tu .env (ej. 127.0.0.1 o una IP de red)
    $db_host = config('database.connections.pgsql.host');

    $db_version = DB::select('SELECT version()')[0]->version;
    $total_personas = Persona::count();

    return view('admin.ajustes.index', compact('db_version', 'total_personas', 'db_host'));
}

    public function reordenarSecuencia()
    {
        try {
            DB::transaction(function () {
                // Optimización para PostgreSQL: Reordenar IDs de la tabla personas
                DB::statement('CREATE TEMP TABLE personas_temp AS SELECT * FROM personas ORDER BY id');
                DB::table('personas')->truncate();

                DB::statement('
                    INSERT INTO personas (nombre, apellido, cedula, cargo, departamento, status, created_at, updated_at)
                    SELECT nombre, apellido, cedula, cargo, departamento, status, created_at, updated_at FROM personas_temp
                ');

                // Reiniciar el contador de la secuencia en Postgres
                DB::statement("SELECT setval(pg_get_serial_sequence('personas', 'id'), coalesce((SELECT MAX(id) FROM personas), 1))");
            });

            return back()->with('status', 'Secuencia de IDs corregida exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error en base de datos: ' . $e->getMessage());
        }
    }

    // --- GESTIÓN DE PERMISOS (MATRIZ DE SEGURIDAD) ---

    public function gestionarPermisos()
    {
        // Cargamos los permisos de cada rol de una vez (Eager Loading) para evitar muchas consultas a Postgres
        $roles = Role::with('permissions')->where('name', '!=', 'Administrador')->get();
        $permisos = Permission::all();

        return view('admin.ajustes.permisos', compact('roles', 'permisos'));
    }

    public function guardarPermisosTodo(Request $request)
    {
        // Validamos que lleguen datos para evitar errores de null
        $datos = $request->input('roles', []);

        try {
            DB::beginTransaction();

            // Obtenemos los roles que no son administradores
            $roles = Role::where('name', '!=', 'Administrador')->get();

            foreach ($roles as $role) {
                // Si el ID del rol viene en el request, sincronizamos sus permisos.
                // Si no viene nada, enviamos array vacío [] para limpiar sus accesos.
                $permisosSeleccionados = $datos[$role->id] ?? [];
                $role->permissions()->sync($permisosSeleccionados);
            }

            DB::commit();
            return back()->with('status', 'Matriz de seguridad actualizada correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Fallo al sincronizar permisos: ' . $e->getMessage());
        }
    }

   public function verLogs()
{
    // Al haber puesto el 'use' arriba, ya puedes llamarlo así:
    $logs = AuditoriaLog::orderBy('created_at', 'desc')->paginate(15);

    // O si no quieres poner el 'use' arriba, debes usar la ruta completa:
    // $logs = \App\Models\AuditoriaLog::orderBy('created_at', 'desc')->paginate(15);

    return view('admin.ajustes.logs', compact('logs'));
}
}
