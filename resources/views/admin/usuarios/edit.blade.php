@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <!-- Encabezado con botón de Regresar -->
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('admin.gestionar-usuarios') }}" class="btn btn-light rounded-circle me-3 shadow-sm" title="Volver al listado">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="fw-bold mb-0">Editar Usuario</h2>
                    <p class="text-muted mb-0">Modifica los datos y roles de acceso.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px;">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.usuarios.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <!-- Nombre -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Nombre Completo</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-user text-primary"></i></span>
                                <input type="text" name="name" class="form-control bg-light border-0 @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                            </div>
                            @error('name')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Correo Electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-primary"></i></span>
                                <input type="email" name="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                            </div>
                            @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Rol -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Rol Asignado</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-shield-alt text-primary"></i></span>
                                <select name="role" class="form-select bg-light border-0 @error('role') is-invalid @enderror" required>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Nueva Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-primary"></i></span>
                                <input type="password" name="password" class="form-control bg-light border-0 @error('password') is-invalid @enderror"
                                       placeholder="Dejar en blanco para mantener actual">
                            </div>
                            <p class="text-muted" style="font-size: 0.75rem;">Mínimo 8 caracteres si decides cambiarla.</p>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary shadow-sm py-2" style="border-radius: 12px; font-weight: 600;">
                                <i class="fas fa-save me-2"></i> Actualizar Usuario
                            </button>
                            <a href="{{ route('admin.gestionar-usuarios') }}" class="btn btn-link text-muted text-decoration-none small">
                                Cancelar cambios
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
