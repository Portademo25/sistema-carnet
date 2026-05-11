@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h4 class="fw-bold text-primary">Editar Participante: {{ $persona->nombre }}</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('operador.actualizar-vacacional', $persona->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Sección de Fotografía -->
                <div class="row mb-4 justify-content-center">
                    <div class="col-md-4 text-center">
                        <div class="mb-3">
                            @if($persona->foto)
                                <img src="{{ asset('storage/' . $persona->foto) }}"
                                     class="rounded-circle shadow-sm border border-3 border-primary"
                                     style="width: 150px; height: 150px; object-fit: cover;"
                                     alt="Foto de {{ $persona->nombre }}">
                            @else
                                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border shadow-sm mx-auto" style="width: 150px; height: 150px;">
                                    <i class="fas fa-user fa-4x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <label class="form-label fw-bold small text-muted">Actualizar Fotografía</label>
                        <input type="file" name="foto" class="form-control form-control-sm" accept="image/*">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $persona->nombre }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Apellido</label>
                        <input type="text" name="apellido" class="form-control" value="{{ $persona->apellido }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Grupo Sanguíneo</label>
                        <input type="text" name="grupo_sanguineo" class="form-control" value="{{ $persona->grupo_sanguineo }}">
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold">Nombre del Representante</label>
                        <input type="text" name="representante_nombre" class="form-control" value="{{ $persona->representante_nombre }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Teléfono de Emergencia</label>
                        <input type="text" name="telefono_emergencia" class="form-control" value="{{ $persona->telefono_emergencia }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Alergias</label>
                        <input type="text" name="alergias" class="form-control" value="{{ $persona->alergias }}">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Guardar Cambios</button>
                    <a href="{{ route('operador.listado-vacacional', $persona->id) }}" class="btn btn-light rounded-pill px-4">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
