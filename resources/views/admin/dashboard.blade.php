@extends('layouts.app')

@section('content')
<style>
    .card-dashboard {
        border-radius: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
    }
    .card-dashboard:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.12) !important;
    }
    .icon-circle-bg {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    /* Gradientes */
    .gradient-primary { background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%); }
    .gradient-success { background: linear-gradient(135deg, #2ec4b6 0%, #0891b2 100%); }
    .gradient-info { background: linear-gradient(135deg, #ff9f1c 0%, #ffbf69 100%); }
    .gradient-warning { background: linear-gradient(135deg, #f72585 0%, #b5179e 100%); }
    .gradient-purple { background: linear-gradient(135deg, #7209b7 0%, #4cc9f0 100%); }

    .btn-modern {
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s;
    }
    .bg-soft-purple { background-color: rgba(114, 9, 183, 0.1); }
</style>

<div class="container-fluid py-5">
    <!-- Encabezado -->
    <div class="row mb-5 align-items-center">
        <div class="col-md-8">
            <h1 class="display-6 fw-bold text-dark">Panel de Control</h1>
            <p class="text-muted fs-5">Gestión de identidad corporativa e institucional.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-white text-dark shadow-sm p-3" style="border-radius: 10px; border: 1px solid #eee;">
                <i class="fas fa-calendar-alt me-2 text-primary"></i> {{ date('d M, Y') }}
            </span>
        </div>
    </div>

    <!-- Tarjetas de Estadísticas Dinámicas -->
    <div class="row g-4 mb-5">
        <!-- Usuarios -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-dashboard shadow-sm gradient-primary text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="small fw-bold text-uppercase opacity-75">Usuarios</div>
                        <div class="display-6 fw-bold">{{ number_format($totalUsers) }}</div>
                    </div>
                    <div class="icon-circle-bg">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Impresiones Realizadas -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-dashboard shadow-sm gradient-success text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="small fw-bold text-uppercase opacity-75">Impresiones</div>
                        <div class="display-6 fw-bold">{{ number_format($totalPrints) }}</div>
                    </div>
                    <div class="icon-circle-bg">
                        <i class="fas fa-id-card fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plantillas Disponibles -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-dashboard shadow-sm gradient-purple text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="small fw-bold text-uppercase opacity-75">Plantillas</div>
                        <div class="display-6 fw-bold">{{ $totalTemplates }}</div>
                    </div>
                    <div class="icon-circle-bg">
                        <i class="fas fa-layer-group fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alertas de Pendientes -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-dashboard shadow-sm gradient-warning text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="small fw-bold text-uppercase opacity-75">Pendientes</div>
                        <div class="display-6 fw-bold">{{ $totalAlerts }}</div>
                    </div>
                    <div class="icon-circle-bg">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="row">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm card-dashboard p-2 mb-4">
                <div class="card-body text-center py-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-user-shield fa-2x text-primary"></i>
                    </div>
                    <h5 class="fw-bold">Gestión de Usuarios</h5>
                    <p class="text-muted small">Control de roles y accesos al sistema.</p>
                    <a href="{{ route('admin.gestionar-usuarios') }}" class="btn btn-primary btn-modern w-100">Configurar</a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm card-dashboard p-2 mb-4">
                <div class="card-body text-center py-4">
                    <div class="bg-soft-purple p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-images fa-2x" style="color: #7209b7"></i>
                    </div>
                    <h5 class="fw-bold">Galería de Diseños</h5>
                    <p class="text-muted small">Seleccionar carnet activo (FONA/Vacacional).</p>
                    <a href="{{ route('admin.templates.index') }}" class="btn btn-modern w-100 text-white" style="background-color: #7209b7">Gestionar</a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm card-dashboard p-2 mb-4">
                <div class="card-body text-center py-4">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-upload fa-2x text-success"></i>
                    </div>
                    <h5 class="fw-bold">Subir Plantilla</h5>
                    <p class="text-muted small">Cargar nuevos archivos de frontal y reverso.</p>
                    <a href="{{ route('admin.configurar-carnet') }}" class="btn btn-success btn-modern w-100">Nueva Plantilla</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
