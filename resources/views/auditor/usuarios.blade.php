@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold"><i class="fas fa-users-cog text-warning me-2"></i>Actividad de Usuarios</h2>
            <p class="text-muted">Ranking de participación y última conexión operativa</p>
        </div>
        <a href="{{ route('auditor.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
    </div>

    <div class="row">
        @forelse($usuariosStats as $user)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar-lg bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">{{ $user->usuario_nombre }}</h5>
                            <span class="badge bg-light text-dark border">Usuario Registrado</span>
                        </div>
                    </div>

                    <div class="row text-center mb-4">
                        <div class="col-4 border-end">
                            <h4 class="fw-bold mb-0 text-success">{{ $user->creaciones }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">CREÓ</small>
                        </div>
                        <div class="col-4 border-end">
                            <h4 class="fw-bold mb-0 text-primary">{{ $user->ediciones }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">EDITÓ</small>
                        </div>
                        <div class="col-4">
                            <h4 class="fw-bold mb-0 text-danger">{{ $user->eliminaciones }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">ELIMINÓ</small>
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded-3 mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Total Acciones:</span>
                            <span class="fw-bold">{{ $user->total_acciones }}</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="text-muted">Última huella:</span>
                            <span class="text-dark">{{ \Carbon\Carbon::parse($user->ultima_actividad)->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-user-slash fa-4x mb-3 text-muted opacity-25"></i>
            <p class="text-muted">No hay registros de actividad de usuarios aún.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
