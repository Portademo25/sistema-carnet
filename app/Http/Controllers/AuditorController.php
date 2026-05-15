<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaLog;
use App\Models\User; // Asegúrate de tener este modelo importado
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // Importar al inicio

class AuditorController extends Controller
{
    public function index()
    {
        // 1. Logs de hoy: Contamos cuántos registros se guardaron el día de hoy
        $logsHoy = AuditoriaLog::whereDate('created_at', Carbon::today())->count();

        // 2. Registros Totales: Contamos los usuarios (puedes sumar más modelos luego, como Personal)
        $registrosTotales = User::count();

        // 3. Actividad Reciente: Traemos los últimos 5 movimientos ordenados por fecha
        $actividadReciente = AuditoriaLog::orderBy('created_at', 'desc')
                                         ->take(5)
                                         ->get();

        // 4. Accesos Fallidos: Lo dejamos en 0 por ahora hasta que auditemos el Login
        $accesosFallidos = 0;

        // Retornamos la vista inyectando todas estas variables usando compact()
        return view('auditor.dashboard', compact(
            'logsHoy',
            'registrosTotales',
            'actividadReciente',
            'accesosFallidos'
        ));
    }


    public function descargarBackup()
{
    $dbName = env('DB_DATABASE');
    $dbUser = env('DB_USERNAME');
    $dbPass = env('DB_PASSWORD');
    $dbHost = env('DB_HOST');

    $fecha = now()->format('Y-m-d_H-i-s');
    $fileName = "backup_{$dbName}_{$fecha}.sql";
    $path = env('BACKUP_PATH');

    // Crear la carpeta si no existe
    if (!file_exists($path)) {
        mkdir($path, 0755, true);
    }

    $fullPath = "{$path}/{$fileName}";

    // Comando mysqldump
    $command = "mysqldump -h {$dbHost} -u {$dbUser} -p'{$dbPass}' {$dbName} > {$fullPath}";

    try {
        // Ejecutar el comando
        exec($command, $output, $resultCode);

        if ($resultCode === 0) {
            return back()->with('status', "Respaldo generado con éxito: {$fileName}");
        } else {
            return back()->with('error', "Error al generar el respaldo. Verifique permisos.");
        }
    } catch (\Exception $e) {
        return back()->with('error', "Excepción: " . $e->getMessage());
    }
}

public function visorLogs()
{
    // Obtenemos los logs paginados de 15 en 15, del más reciente al más antiguo
    $logs = AuditoriaLog::orderBy('created_at', 'desc')->paginate(15);

    return view('auditor.logs', compact('logs'));
}


public function auditoriaTablas()
{
    // Obtenemos estadísticas agrupadas por tabla
    $tablasStats = AuditoriaLog::select('tabla',
        DB::raw('count(*) as total_cambios'),
        DB::raw('max(created_at) as ultima_modificacion'),
        DB::raw("sum(case when accion = 'INSERT' then 1 else 0 end) as inserts"),
        DB::raw("sum(case when accion = 'UPDATE' then 1 else 0 end) as updates"),
        DB::raw("sum(case when accion = 'DELETE' then 1 else 0 end) as deletes")
    )
    ->groupBy('tabla')
    ->get();

    return view('auditor.tablas', compact('tablasStats'));
}

public function actividadUsuarios()
{
    // Agrupamos por usuario para ver quién es el más activo
    $usuariosStats = AuditoriaLog::select('usuario_nombre',
        DB::raw('count(*) as total_acciones'),
        DB::raw('max(created_at) as ultima_actividad'),
        DB::raw("sum(case when accion = 'INSERT' then 1 else 0 end) as creaciones"),
        DB::raw("sum(case when accion = 'UPDATE' then 1 else 0 end) as ediciones"),
        DB::raw("sum(case when accion = 'DELETE' then 1 else 0 end) as eliminaciones")
    )
    ->groupBy('usuario_nombre')
    ->orderBy('total_acciones', 'desc')
    ->get();

    return view('auditor.usuarios', compact('usuariosStats'));
}


public function exportarEvidencias(Request $request)
{
    // Obtenemos los logs con filtros opcionales (por si quieres ampliarlo luego)
    $logs = AuditoriaLog::orderBy('created_at', 'desc')->get();

    // Datos adicionales para el encabezado del reporte
    $data = [
        'titulo' => 'REPORTE DE TRAZABILIDAD Y AUDITORÍA DE DATOS',
        'fecha' => now()->format('d/m/Y H:i:s'),
        'usuario_auditor' => auth()->user()->name,
        'logs' => $logs
    ];

    // Cargar la vista específica para el PDF
    $pdf = Pdf::loadView('auditor.reporte_pdf', $data);

    // Descargar el archivo
    return $pdf->download('evidencia_auditoria_'.now()->format('Ymd_His').'.pdf');
}
}
