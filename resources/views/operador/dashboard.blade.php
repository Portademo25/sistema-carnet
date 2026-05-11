@extends('layouts.app')

@section('content')
<style>
    /* Efectos hover más suaves y modernos */
    .dashboard-card {
        transition: all 0.3s ease;
        border-radius: 16px;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    /* Círculos para resaltar los iconos */
    .icon-circle {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
    }

    /* Colores pastel/suaves para los fondos de iconos */
    .bg-soft-primary { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
    .bg-soft-info { background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
    .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .bg-soft-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; }

    /* Reseteo de enlaces */
    .text-decoration-none-custom { text-decoration: none !important; color: inherit; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-end mb-5 border-bottom pb-3">
        <div>
            <h2 class="fw-bold mb-1">Panel de Operador</h2>
            <p class="text-muted mb-0">Gestión de carnets institucionales y recreativos.</p>
        </div>
        <div class="text-end">
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                <i class="far fa-calendar-alt me-1"></i> {{ date('d/m/Y') }}
            </span>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card bg-dark text-white h-100 border-0 rounded-4 shadow dashboard-card overflow-hidden" style="background: linear-gradient(45deg, #1e293b, #334155);">
                <div class="card-body p-4">
                    <h6 class="text-white-50 text-uppercase fw-semibold mb-4 small">Resumen de Registros</h6>

                    <div class="mb-4">
                        <div class="display-5 fw-bold">{{ $totalPersonas }}</div>
                        <p class="text-white-50 small">Total cargados</p>
                    </div>

                    <div class="d-flex justify-content-between border-top border-secondary pt-3">
                        <div>
                            <div class="h5 mb-0 fw-bold">{{ $totalEmpleados ?? 0 }}</div>
                            <small class="text-white-50">Empleados</small>
                        </div>
                        <div class="text-end">
                            <div class="h5 mb-0 fw-bold">{{ $totalNinos ?? 0 }}</div>
                            <small class="text-white-50">Niños PV</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row g-4">
                <div class="col-12">
                    <a href="{{ route('operador.cargar-personal') }}" class="text-decoration-none-custom">
                        <div class="card border-0 shadow-sm dashboard-card p-2" style="background: #f8fafc; border: 1px dashed #cbd5e1 !important;">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white shadow-sm me-4">
                                    <i class="fas fa-plus"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">Nuevo Registro de Persona</h5>
                                    <p class="text-muted small mb-0">Haz clic aquí para cargar un nuevo Empleado o Niño al sistema.</p>
                                </div>
                                <i class="fas fa-chevron-right ms-auto text-muted"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('operador.listado-personal') }}" class="text-decoration-none-custom">
                        <div class="card border-0 shadow-sm h-100 dashboard-card p-2">
                            <div class="card-body text-center">
                                <div class="icon-circle bg-soft-primary mx-auto mb-4">
                                    <i class="fas fa-building"></i>
                                </div>
                                <h5 class="fw-bold text-dark">Listado Institucional</h5>
                                <p class="text-muted small mb-0">Gestión de empleados y personal fijo de la institución.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('operador.listado-vacacional') }}" class="text-decoration-none-custom">
                        <div class="card border-0 shadow-sm h-100 dashboard-card p-2">
                            <div class="card-body text-center">
                                <div class="icon-circle bg-soft-warning mx-auto mb-4">
                                    <i class="fas fa-umbrella-beach"></i>
                                </div>
                                <h5 class="fw-bold text-dark">Plan Vacacional</h5>
                                <p class="text-muted small mb-0">Gestión de carnets para niños y actividades recreativas.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
