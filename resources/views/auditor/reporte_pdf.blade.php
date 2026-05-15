<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Auditoría</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4361ee; padding-bottom: 10px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #f2f2f2; padding: 10px; border: 1px solid #ddd; text-align: left; }
        td { padding: 8px; border: 1px solid #ddd; }
        .badge { padding: 3px 8px; border-radius: 10px; font-size: 10px; color: white; }
        .bg-insert { background-color: #28a745; }
        .bg-update { background-color: #007bff; }
        .bg-delete { background-color: #dc3545; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $titulo }}</h1>
        <p>Sistema: SmartCard | Generado por: {{ $usuario_auditor }} | Fecha: {{ $fecha }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Usuario</th>
                <th>Acción</th>
                <th>Tabla</th>
                <th>ID Reg.</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $log->usuario_nombre }}</td>
                <td>{{ $log->accion }}</td>
                <td>{{ $log->tabla }}</td>
                <td>#{{ $log->registro_id }}</td>
                <td>{{ $log->ip_address }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Página <script type="text/php">echo $PAGE_NUM;</script> de <script type="text/php">echo $PAGE_COUNT;</script>
    </div>
</body>
</html>
