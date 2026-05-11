@extends('layouts.app')

@section('content')
<style>
    .card-edit {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    .form-label {
        font-weight: 700;
        color: #475569;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }
    .form-control {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1.5px solid #e2e8f0;
        transition: all 0.3s;
    }
    .form-control:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
    }
    .current-photo-container {
        position: relative;
        width: 120px;
        height: 120px;
        border-radius: 15px;
        overflow: hidden;
        border: 3px solid #f1f5f9;
    }
    .current-photo-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .input-group-text {
        background-color: #f8fafc;
        border-color: #e2e8f0;
        border-radius: 12px 0 0 12px;
        color: #64748b;
    }
    .btn-update {
        background: #4361ee;
        border: none;
        padding: 12px 30px;
        font-weight: 700;
        border-radius: 12px;
        transition: transform 0.2s;
    }
    .btn-update:hover {
        background: #3751d4;
        transform: translateY(-2px);
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <div class="user-avatar shadow-sm me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                    {{ strtoupper(substr($persona->nombre, 0, 1)) }}
                </div>
                <div>
                    <h2 class="fw-bold mb-0">Editar Información</h2>
                    <p class="text-muted mb-0 small">Modificando perfil de {{ $persona->nombre }} {{ $persona->apellido }}</p>
                </div>
            </div>

            <div class="card card-edit">
                <div class="card-body p-4 p-md-5">
                    @if (session('status'))
                        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('operador.actualizar-personal', $persona->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="nombre" class="form-label">Nombre</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $persona->nombre }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="apellido" class="form-label">Apellido</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="apellido" name="apellido" value="{{ $persona->apellido }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="cedula" class="form-label">Cédula de Identidad</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                    <input type="number" class="form-control" id="cedula" name="cedula" value="{{ $persona->cedula }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="cargo" class="form-label">Cargo / Función</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                    <input type="text" class="form-control" id="cargo" name="cargo" value="{{ $persona->cargo }}" required>
                                </div>
                            </div>

                            <div class="col-12 mb-4">
                                <label for="foto" class="form-label">Fotografía de Identificación</label>
                                <div class="d-flex align-items-start gap-4">
                                    @if($persona->foto)
                                        <div class="current-photo-container shadow-sm">
                                            <img src="{{ asset('storage/' . $persona->foto) }}" alt="Foto actual">
                                        </div>
                                    @endif
                                    <div class="flex-grow-1">
                                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                        <p class="text-muted mt-2 small">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Formatos recomendados: JPG o PNG. Tamaño máximo: 2MB.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('operador.listado-personal') }}" class="btn btn-light rounded-pill px-4">
                                <i class="fas fa-times me-2"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-update btn-primary text-white shadow-sm">
                                <i class="fas fa-save me-2"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
