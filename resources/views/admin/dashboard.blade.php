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
    /* Gradientes actualizados */
    .gradient-primary { background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%); }
    .gradient-success { background: linear-gradient(135deg, #2ec4b6 0%, #0891b2 100%); }
    .gradient-info { background: linear-gradient(135deg, #ff9f1c 0%, #ffbf69 100%); }
    .gradient-warning { background: linear-gradient(135deg, #f72585 0%, #b5179e 100%); }
    .gradient-purple { background: linear-gradient(135deg, #7209b7 0%, #4cc9f0 100%); } /* Nuevo para Plantillas */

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
            <p class="text-muted fs-5">Bienvenido, Administrador. Gestiona los usuarios y los diseños institucionales.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-light text-dark shadow-sm p-3" style="border-radius: 10px;">
                <i class="fas fa-calendar-alt me-2 text-primary"></i> {{ date('d M, Y') }}
            </span>
        </div>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="row g-4 mb-5">
        <!-- Usuarios -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-dashboard shadow-sm gradient-primary text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="small fw-bold text-uppercase opacity-75">Usuarios</div>
                        <div class="display-6 fw-bold">24</div>
                    </div>
                    <div class="icon-circle-bg">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Impresiones -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-dashboard shadow-sm gradient-success text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="small fw-bold text-uppercase opacity-75">Impresiones</div>
                        <div class="display-6 fw-bold">1,250</div>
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
                        <div class="display-6 fw-bold">8</div> <!-- Aquí iría count($templates) -->
                    </div>
                    <div class="icon-circle-bg">
                        <i class="fas fa-layer-group fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alertas Insumos -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-dashboard shadow-sm gradient-warning text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="small fw-bold text-uppercase opacity-75">Alertas</div>
                        <div class="display-6 fw-bold">3</div>
                    </div>
                    <div class="icon-circle-bg">
                        <i class="fas fa-exclamation-triangle fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="row">
        <!-- Gestión de Usuarios -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm card-dashboard p-2 mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-user-shield text-primary"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Accesos</h5>
                    </div>
                    <p class="text-muted">Administra privilegios y asigna roles a nuevos empleados.</p>
                    <a href="{{ route('admin.gestionar-usuarios') }}" class="btn btn-primary btn-modern shadow-sm w-100">
                        <i class="fas fa-user-cog me-2"></i> Usuarios
                    </a>
                </div>
            </div>
        </div>

        <!-- Galería de Plantillas (NUEVA ACCIÓN) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm card-dashboard p-2 mb-4">
                <div class="card-body border-primary border-2">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-soft-purple p-3 rounded-circle me-3" style="background-color: rgba(114,9,183,0.1)">
                            <i class="fas fa-images text-purple" style="color: #7209b7"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Galería de Diseños</h5>
                    </div>
                    <p class="text-muted">Elige el frontal y reverso activo para las nuevas impresiones.</p>
                    <a href="{{ route('admin.templates.index') }}" class="btn btn-modern shadow-sm w-100 text-white" style="background-color: #7209b7">
                        <i class="fas fa-th me-2"></i> Seleccionar Activo
                    </a>
                </div>
            </div>
        </div>

        <!-- Subir Nuevo Diseño -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm card-dashboard p-2 mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-upload text-success"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Subir Plantilla</h5>
                    </div>
                    <p class="text-muted">Agrega nuevos archivos de frontal y reverso a la base de datos.</p>
                    <a href="{{ route('admin.configurar-carnet') }}" class="btn btn-success btn-modern shadow-sm w-100">
                        <i class="fas fa-plus-circle me-2"></i> Nuevo Diseño
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
