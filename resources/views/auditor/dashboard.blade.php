@extends('layouts.app')

@section('content')
<style>
    .stats-card { border: none; border-radius: 15px; transition: transform 0.3s; background: #fff; }
    .stats-card:hover { transform: translateY(-5px); }
    .icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    .btn-action { border-radius: 10px; padding: 12px; font-weight: 600; transition: all 0.2s; border: 1.5px solid #e2e8f0; text-decoration: none; color: #1e293b; display: block; }
    .btn-action:hover { background-color: #f8fafc; border-color: #4361ee; color: #4361ee; transform: scale(1.02); }
    .welcome-banner { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: white; border-radius: 20px; padding: 30px; margin-bottom: 30px; }
    .db-status-item { padding: 10px; border-radius: 10px; background: #fff; margin-bottom: 10px; border-left: 4px solid #10b981; }
</style>

<div class="container py-4">
    <div class="welcome-banner shadow-sm d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-bold mb-1">Centro de Control de Auditoría</h1>
            <p class="mb-0 opacity-75">Monitoreo de Integridad y Trazabilidad de Datos (SIGH2025)</p>
        </div>
        <div class="text-end d-none d-md-block">
            <span class="badge bg-primary px-3 py-2 mb-2" style="border-radius: 8px;">AUDITOR ACTIVO</span>
            <div class="small opacity-50">{{ now()->format('d/m/Y H:i') }}</div>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card stats-card shadow-sm h-100">
                <div class="card-body">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary mb-3">
                        <i class="fas fa-database"></i>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold">Registros Totales</h6>
                    <h3 class="fw-bold mb-0">{{ $registrosTotales ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card shadow-sm h-100">
                <div class="card-body">
                    <div class="icon-box bg-success bg-opacity-10 text-success mb-3">
                        <i class="fas fa-shield-virus"></i>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold">Integridad DB</h6>
                    <h3 class="fw-bold mb-0">100%</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card shadow-sm h-100">
                <div class="card-body">
                    <div class="icon-box bg-info bg-opacity-10 text-info mb-3">
                        <i class="fas fa-fingerprint"></i>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold">Logs de Hoy</h6>
                    <h3 class="fw-bold mb-0">{{ $logsHoy ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card shadow-sm h-100">
                <div class="card-body">
                    <div class="icon-box bg-danger bg-opacity-10 text-danger mb-3">
                        <i class="fas fa-user-lock"></i>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold">Accesos Fallidos</h6>
                    <h3 class="fw-bold mb-0">{{ $accesosFallidos ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Módulos de Supervisión</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                       <div class="col-md-6">
                            <a href="{{ route('auditor.logs') }}" class="btn btn-action w-100 text-start">
                                <i class="fas fa-stream me-2 text-primary"></i> Visor de Logs del Sistema
                            </a>
                        </div>
                        <div class="col-md-6">
    <a href="{{ route('auditor.tablas') }}" class="btn btn-action w-100 text-start">
        <i class="fas fa-table me-2 text-info"></i> Auditoría de Tablas
    </a>
</div>
                        <div class="col-md-6">
                            <a href="{{ route('auditor.usuarios') }}" class="btn btn-action w-100 text-start">
    <i class="fas fa-user-clock me-2 text-warning"></i> Actividad de Usuarios
</a>
                        </div>
                        <div class="col-md-6">
                           <a href="{{ route('auditor.exportar') }}" class="btn btn-action w-100 text-start">
    <i class="fas fa-file-export me-2 text-success"></i> Exportar Evidencias (PDF)
</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-clock me-2"></i>Actividad Reciente en DB</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th>Usuario</th>
                                    <th>Acción</th>
                                    <th>Tabla</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($actividadReciente as $log)
                                    <tr>
                                        <td><strong>{{ $log->usuario_nombre }}</strong></td>
                                        <td>
                                            @php
                                                $badgeClass = [
                                                    'INSERT' => 'bg-success-subtle text-success',
                                                    'UPDATE' => 'bg-primary-subtle text-primary',
                                                    'DELETE' => 'bg-danger-subtle text-danger',
                                                    'BACKUP' => 'bg-info-subtle text-info'
                                                ][$log->accion] ?? 'bg-secondary-subtle text-secondary';
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $log->accion }}</span>
                                        </td>
                                        <td><code class="text-dark">{{ $log->tabla }}</code></td>
                                        <td>{{ $log->created_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="fas fa-folder-open d-block mb-2 fa-2x"></i>
                                            No hay actividad registrada aún.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px; background: #f8fafc;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-uppercase small text-muted">Estado de Base de Datos</h6>

                    <div class="db-status-item shadow-sm">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="fw-bold">Conexión</small>
                            <span class="badge bg-success">ACTIVA</span>
                        </div>
                    </div>

                    <div class="db-status-item shadow-sm" style="border-left-color: #3b82f6;">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="fw-bold">Último Backup</small>
                            <small class="text-muted">{{ now()->format('d/m H:i') }}</small>
                        </div>
                    </div>

                    <div class="db-status-item shadow-sm" style="border-left-color: #f59e0b;">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="fw-bold">Almacenamiento</small>
                            <small class="text-muted">Local / Propia</small>
                        </div>
                    </div>

                    <div class="mt-4">
                        <form action="{{ route('auditor.backup') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm"
                                    onclick="return confirm('¿Desea iniciar el respaldo de la base de datos ahora?')">
                                <i class="fas fa-download me-2"></i> Generar Respaldo Ahora
                            </button>
                        </form>
                        <p class="text-center text-muted mt-2 mb-0" style="font-size: 0.7rem;">
                            Los respaldos se almacenan en la ruta de seguridad definida en el sistema.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


