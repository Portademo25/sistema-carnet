@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Botón Regresar -->
            <div class="mb-3">
                <a href="{{ route('admin.gestionar-usuarios') }}" class="btn btn-link text-decoration-none text-muted p-0">
                    <i class="fas fa-arrow-left me-1"></i> Volver a la lista
                </a>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="h3 mb-0 fw-bold text-dark">Crear Nuevo Usuario</h1>
                        <i class="fas fa-user-shield fa-2x text-primary opacity-25"></i>
                    </div>

                    <!-- Mostrar errores de validación -->
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 10px;">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li class="small">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.usuarios.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- Nombre -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-uppercase text-muted">Nombre Completo</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Ej. Juan Rodriguez" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-uppercase text-muted">Correo Electrónico</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="usuario@fona.gob.ve" required>
                            </div>
                        </div>

                        <!-- Rol del Sistema -->
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Asignar Nivel de Acceso (Rol)</label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="" selected disabled>Seleccione un rol...</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <hr class="text-muted opacity-25 mb-4">

                        <div class="row">
                            <!-- Contraseña -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-uppercase text-muted">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control border-start-0 @error('password') is-invalid @enderror" placeholder="Mínimo 8 caracteres" required>
                                </div>
                            </div>

                            <!-- Confirmar Contraseña (ESTO FALTABA) -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-uppercase text-muted">Confirmar Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-check-double text-muted"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control border-start-0" placeholder="Repita la contraseña" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid pt-2">
                            <button type="submit" class="btn btn-primary fw-bold p-2 shadow-sm" style="border-radius: 10px; background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%); border: none;">
                                <i class="fas fa-save me-2"></i> Guardar y Asignar Permisos
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
