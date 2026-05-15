@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <!-- Encabezado Estético -->
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white shadow-sm mb-3"
                     style="width: 80px; height: 80px; border-radius: 25px; font-size: 2rem; font-weight: bold;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h2 class="fw-bold mb-0">Mi Perfil</h2>
                <p class="text-muted">Gestiona tu información personal y seguridad.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success border-0 shadow-sm mb-4 text-center" style="border-radius: 15px;">
                    <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
                </div>
            @endif

            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Nombre -->
                            <div class="col-12 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Nombre Completo</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user text-primary"></i></span>
                                    <input type="text" name="name" class="form-control bg-light border-0 @error('name') is-invalid @enderror"
                                           value="{{ old('name', $user->name) }}" required>
                                </div>
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-12 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-primary"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror"
                                           value="{{ old('email', $user->email) }}" required>
                                </div>
                                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <hr class="my-4 opacity-5">

                            <!-- Cambio de Contraseña -->
                            <div class="col-12 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Nueva Contraseña (Opcional)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-key text-primary"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-0 @error('password') is-invalid @enderror">
                                </div>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Confirmar Nueva Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-primary"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control bg-light border-0">
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary shadow-sm py-2 fw-bold" style="border-radius: 12px;">
                                <i class="fas fa-save me-2"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>

    <div class="text-center mt-4">
    @if(auth()->user()->hasRole('Administrador'))
        <a href="{{ route('admin.dashboard') }}" class="text-muted text-decoration-none small">
            <i class="fas fa-chevron-left me-1"></i> Volver al Panel de Administrador
        </a>
    @elseif(auth()->user()->hasRole('Operador'))
        <a href="{{ route('operador.dashboard') }}" class="text-muted text-decoration-none small">
            <i class="fas fa-chevron-left me-1"></i> Volver al Panel de Operador
        </a>
    @elseif(auth()->user()->hasRole('Auditor'))
        <a href="{{ route('auditor.dashboard') }}" class="text-muted text-decoration-none small">
            <i class="fas fa-chevron-left me-1"></i> Volver al Panel de Auditoría
        </a>
    @endif
</div>
        </div>
    </div>
</div>
@endsection
