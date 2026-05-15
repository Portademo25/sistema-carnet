@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Encabezado con Botón de Regreso --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-dark mb-0">Configuración del Sistema</h1>
            <p class="text-muted mb-0">Panel administrativo para la gestión de seguridad, mantenimiento y auditoría del FONA.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Regresar al Inicio
        </a>
    </div>

    {{-- Notificaciones de éxito --}}
    @if(session('status'))
        <div class="alert alert-success border-0 shadow-sm mb-4 animate__animated animate__fadeIn" style="border-radius: 10px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
        </div>
    @endif

    <div class="row g-4">
        {{-- 1. SEGURIDAD Y ACCESOS --}}
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="p-3 rounded-3 me-3" style="background-color: rgba(102, 16, 242, 0.1);">
                            <i class="fas fa-user-shield fa-lg" style="color: #6610f2;"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Seguridad y Accesos</h5>
                    </div>
                    <p class="text-muted small mb-4">Controla qué acciones puede realizar cada usuario (Operadores y Auditores) mediante la matriz de permisos ACL.</p>
                    <a href="{{ route('admin.permisos') }}" class="btn btn-primary btn-sm w-100 fw-bold py-2 shadow-sm" style="background-color: #6610f2; border-color: #6610f2;">
                        <i class="fas fa-key me-2"></i> Gestionar Permisos ACL
                    </a>
                </div>
            </div>
        </div>

        {{-- 2. BITÁCORA DE AUDITORÍA --}}
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4 text-dark">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="fas fa-history text-warning fa-lg"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Trazabilidad y Auditoría</h5>
                    </div>
                    <p class="text-muted small mb-4">Consulta el historial detallado de transacciones (INSERT, UPDATE, DELETE) y cambios en los registros del sistema.</p>
                    <a href="{{ route('admin.ajustes.logs') }}" class="btn btn-warning btn-sm w-100 fw-bold py-2 text-white shadow-sm">
                        <i class="fas fa-clipboard-list me-2"></i> Ver Bitácora de Auditoría
                    </a>
                </div>
            </div>
        </div>

        {{-- 3. ESTADO DEL SERVIDOR --}}
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="fas fa-server text-success fa-lg"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Estado del Servidor</h5>
                    </div>
                    <ul class="list-group list-group-flush mb-0">
                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                            <span class="text-muted">PostgreSQL Host:</span>
                            <span class="badge bg-light text-primary fw-bold border">
                                <i class="fas fa-network-wired me-1"></i> {{ $db_host }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                            <span class="text-muted">Total Registros (Personas):</span>
                            <span class="fw-bold text-dark">{{ number_format($total_personas) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                            <span class="text-muted">Versión DB:</span>
                            <small class="text-muted text-end" style="max-width: 60%;">
                                {{ Str::before($db_version, ' on') }}
                            </small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- 4. GESTIÓN DE PLANTILLAS --}}
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4 d-flex flex-column justify-content-between text-dark">
                    <div>
                        <div class="d-flex align-items-center mb-3 text-dark">
                            <div class="bg-info bg-opacity-10 p-3 rounded-3 me-3 text-dark">
                                <i class="fas fa-id-card text-info fa-lg"></i>
                            </div>
                            <h5 class="fw-bold mb-0 text-dark">Gestión de Plantillas</h5>
                        </div>
                        <p class="text-muted small mb-4">Administra los diseños frontales y reversos para la emisión de carnets en PVC.</p>
                    </div>
                    <a href="{{ route('admin.templates.index') }}" class="btn btn-info text-white w-100 fw-bold py-2 shadow-sm">
                        <i class="fas fa-images me-2"></i> Ver Galería de Diseños
                    </a>
                </div>
            </div>
        </div>

        {{-- 5. MANTENIMIENTO DE DATOS --}}
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="fas fa-tools text-danger fa-lg"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold text-danger">Mantenimiento y Optimización</h5>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <p class="text-muted small mb-0">
                                Esta herramienta reordena la tabla de personas para corregir saltos en la numeración de los IDs (Auto-increment).
                                <span class="text-danger fw-bold">Advertencia: Esta acción es crítica y afectará los registros históricos.</span>
                            </p>
                        </div>
                        <div class="col-lg-4 text-end">
                            <form action="{{ route('admin.ajustes.reordenar') }}" method="POST" onsubmit="return confirm('¿Está absolutamente seguro de reordenar los IDs?')">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-bold py-2">
                                    <i class="fas fa-sync-alt me-2"></i> Ejecutar Reordenamiento
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card { transition: all 0.3s ease; }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .text-indigo { color: #6610f2; }
    .list-group-item { background-color: transparent; }
</style>
@endsection
