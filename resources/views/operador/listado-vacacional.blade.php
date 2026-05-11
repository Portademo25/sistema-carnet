@extends('layouts.app')

@section('content')
<style>
    .table-card { border-radius: 16px; border: none; overflow: hidden; }
    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        font-weight: 700;
        color: #6c757d;
        border-bottom-width: 1px;
    }
    .align-middle img {
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .btn-action {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
    }
    /* Reutilizamos badge-cargo para mantener el estilo en la edad/grupo */
    .badge-info-custom {
        background-color: #e9ecef;
        color: #495057;
        font-weight: 500;
        border-radius: 6px;
        padding: 0.4em 0.8em;
    }
</style>

<div class="container py-4">
    <!-- Cabecera idéntica a Personal -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">Listado Plan Vacacional</h2>
            <p class="text-muted mb-0">Gestiona y visualiza los niños registrados en la temporada 2026.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('operador.dashboard') }}" class="btn btn-light rounded-pill px-4 shadow-sm">
                <i class="fas fa-chevron-left me-2"></i> Dashboard
            </a>
            <a href="{{ route('operador.cargar-personal') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="fas fa-plus me-2"></i> Nuevo Registro
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm table-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Niño/a</th>
                        <th>Representante</th>
                        <th>Edad / Sangre</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($participantes as $nino)
                    <tr class="align-middle">
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                @if($nino->foto)
                                    <img src="{{ asset('storage/' . $nino->foto) }}" class="rounded-circle me-3" width="45" height="45">
                                @else
                                    <div class="rounded-circle me-3 bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 45px; height: 45px; font-size: 0.8rem;">
                                        N/F
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-bold text-dark">{{ $nino->nombre }} {{ $nino->apellido }}</div>
                                    <small class="text-danger fw-bold" style="font-size: 0.7rem;">
                                        <i class="fas fa-notes-medical"></i> {{ $nino->alergias ?? 'Sin Alergias' }}
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-medium text-dark">{{ $nino->representante_nombre }}</div>
                            <small class="text-muted">{{ $nino->telefono_emergencia }}</small>
                        </td>
                        <td>
                            <span class="badge badge-cargo">{{ $nino->edad }} Años</span>
                            <span class="badge bg-info-subtle text-info border border-info-subtle">{{ $nino->grupo_sanguineo }}</span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('operador.ver-carnet-nino', $nino->id) }}" class="btn btn-outline-info btn-action" title="Ver Carnet">
                                    <i class="fas fa-id-card"></i>
                                </a>
                                <a href="{{ route('operador.editar-vacacional', $nino->id) }}" class="btn btn-outline-warning btn-action" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('operador.borrar-personal', $nino->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-action" title="Eliminar" onclick="return confirm('¿Estás seguro de borrar este registro?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if($participantes->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fas fa-child fa-3x mb-3 d-block opacity-25"></i>
                            No hay niños registrados en el Plan Vacacional.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
