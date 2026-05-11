@extends('layouts.app')

@section('content')
<style>
    .form-card { border-radius: 16px; border: none; }
    .form-control, .form-select {
        border-radius: 10px;
        padding: 0.75rem 1rem;
        border: 1px solid #e0e0e0;
        transition: all 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
    }
    .img-preview {
        width: 150px;
        height: 180px; /* Proporción más cercana a carnet */
        object-fit: cover;
        border-radius: 12px;
        border: 2px dashed #ccc;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        background-color: #f8f9fa;
        overflow: hidden;
    }
    .section-divider {
        border-left: 4px solid #0d6efd;
        padding-left: 15px;
        margin: 20px 0;
        font-weight: bold;
        color: #334155;
    }
</style>

<div class="container py-4">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('operador.dashboard') }}" class="btn btn-outline-secondary rounded-circle me-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold mb-0">Registro de Personas</h2>
            <p class="text-muted mb-0">Selecciona el tipo de registro para adaptar los campos.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="card shadow-sm form-card">
                <div class="card-body p-4 p-md-5">

                    <form method="POST" action="{{ route('operador.guardar-personal') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-primary">¿Qué tipo de carnet vas a generar?</label>
                                <select class="form-select form-select-lg shadow-sm" name="tipo_registro" id="tipo_registro" onchange="toggleFields()">
                                    <option value="empleado">Personal Institucional (Empleado)</option>
                                    <option value="nino">Plan Vacacional (Niño/a)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="section-divider">Datos Básicos</div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Nombre</label>
                                        <input type="text" class="form-control" name="nombre" placeholder="Ej. Juan" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Apellido</label>
                                        <input type="text" class="form-control" name="apellido" placeholder="Ej. Pérez" required>
                                    </div>
                                </div>

                                <div id="campos-empleado">
                                    <div class="section-divider">Información Laboral</div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Cédula / ID</label>
                                            <input type="text" class="form-control" name="cedula" id="cedula" placeholder="V-00.000.000">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Cargo</label>
                                            <input type="text" class="form-control" name="cargo" placeholder="Ej. Analista">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label fw-semibold">Departamento</label>
                                            <input type="text" class="form-control" name="departamento" placeholder="Ej. Recursos Humanos">
                                        </div>
                                    </div>
                                </div>

                                <div id="campos-nino" style="display: none;">
                                    <div class="section-divider">Información del Niño/a</div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label fw-semibold">Edad</label>
                                            <input type="number" class="form-control" name="edad" placeholder="Ej. 8">
                                        </div>
                                        <div class="col-md-8 mb-3">
                                            <label class="form-label fw-semibold">Grupo Sanguíneo</label>
                                            <input type="text" class="form-control" name="grupo_sanguineo" placeholder="Ej. ORH+">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label fw-semibold text-danger">Alergias / Observaciones</label>
                                            <input type="text" class="form-control" name="alergias" placeholder="Ej. Maní, Penicilina o Ninguna">
                                        </div>

                                        <div class="section-divider">Representante</div>
                                        <div class="col-md-7 mb-3">
                                            <label class="form-label fw-semibold">Nombre del Representante</label>
                                            <input type="text" class="form-control" name="representante_nombre" placeholder="Ej. María Pérez">
                                        </div>
                                        <div class="col-md-5 mb-3">
                                            <label class="form-label fw-semibold">Teléfono de Emergencia</label>
                                            <input type="text" class="form-control" name="telefono_emergencia" placeholder="04xx-0000000">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4 border-start d-flex flex-column align-items-center">
                                <label class="form-label fw-semibold w-100 text-center mb-3">Fotografía</label>

                                <div id="previewContainer" class="img-preview shadow-sm">
                                    <i class="fas fa-user-circle text-muted fa-4x" id="cameraIcon"></i>
                                    <img id="imageDisplay" src="#" alt="Preview" style="display:none; width: 100%; height: 100%; object-fit: cover;">
                                </div>

                                <div class="w-100 px-3">
                                    <input type="file" class="form-control form-control-sm" id="foto" name="foto" accept="image/*" onchange="previewImage(this)">
                                    <p class="text-muted small mt-2 text-center">Fondo blanco recomendado para mejor contraste.</p>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-muted">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('operador.dashboard') }}" class="btn btn-light rounded-pill px-4 border">Cancelar</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm fw-bold">
                                <i class="fas fa-save me-2"></i> Guardar y Continuar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Función para mostrar/ocultar campos según el tipo
    function toggleFields() {
        const tipo = document.getElementById('tipo_registro').value;
        const camposEmpleado = document.getElementById('campos-empleado');
        const camposNino = document.getElementById('campos-nino');
        const inputCedula = document.getElementById('cedula');

        if (tipo === 'empleado') {
            camposEmpleado.style.display = 'block';
            camposNino.style.display = 'none';
            inputCedula.required = true; // Cédula obligatoria para empleados
        } else {
            camposEmpleado.style.display = 'none';
            camposNino.style.display = 'block';
            inputCedula.required = false; // Cédula opcional para niños
        }
    }

    // Previsualización de imagen
    function previewImage(input) {
        const preview = document.getElementById('imageDisplay');
        const icon = document.getElementById('cameraIcon');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                icon.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
