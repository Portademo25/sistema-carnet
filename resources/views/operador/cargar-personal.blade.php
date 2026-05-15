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
        height: 180px;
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
            <p class="text-muted mb-0">Sistema SIGH2025 - Gestión de Identificación</p>
        </div>
    </div>

    {{-- Manejo de Alertas --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-circle me-2"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="card shadow-sm form-card">
                <div class="card-body p-4 p-md-5">

                    <form method="POST" action="{{ route('operador.guardar-personal') }}" enctype="multipart/form-data" id="mainForm">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-primary">¿Qué tipo de carnet vas a generar?</label>
                                <select class="form-select form-select-lg shadow-sm" name="tipo_registro" id="tipo_registro" onchange="toggleFields()">
                                    <option value="empleado" {{ old('tipo_registro') == 'empleado' ? 'selected' : '' }}>Personal Institucional (Empleado)</option>
                                    <option value="nino" {{ old('tipo_registro') == 'nino' ? 'selected' : '' }}>Plan Vacacional (Niño/a)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="section-divider">Datos Básicos</div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Nombre</label>
                                        <input type="text" class="form-control" name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Juan" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Apellido</label>
                                        <input type="text" class="form-control" name="apellido" value="{{ old('apellido') }}" placeholder="Ej. Pérez" required>
                                    </div>
                                </div>

                                {{-- Sección Empleado --}}
                                <div id="campos-empleado">
                                    <div class="section-divider">Información Laboral</div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Cédula / ID</label>
                                            <input type="text" class="form-control" name="cedula" value="{{ old('cedula') }}" placeholder="V-00.000.000">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Cargo</label>
                                            <input type="text" class="form-control" name="cargo" value="{{ old('cargo') }}" placeholder="Ej. Analista">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label fw-semibold">Dirección / Departamento</label>
                                            <select class="form-select" name="departamento">
                                                <option value="" selected disabled>Seleccione una dirección...</option>
                                                <option value="DIRECCIÓN EJECUTIVA" {{ old('departamento') == 'DIRECCIÓN EJECUTIVA' ? 'selected' : '' }}>Dirección Ejecutiva</option>
                                                <option value="OFICINA DE TECNOLOGÍA DE LA INFORMACIÓN Y COMUNICACIONES" {{ old('departamento') == 'OFICINA DE TECNOLOGÍA DE LA INFORMACIÓN Y COMUNICACIONES' ? 'selected' : '' }}>Oficina de Tecnología de la Información y la Comunicación</option>
                                                <option value="OFICINA DE GESTIÓN HUMANA" {{ old('departamento') == 'OFICINA DE GESTIÓN HUMANA' ? 'selected' : '' }}>Oficina de Gestión Humana</option>
                                                <option value="OFICINA DE GESTIÓN ADMINISTRATIVA" {{ old('departamento') == 'OFICINA DE GESTIÓN ADMINISTRATIVA' ? 'selected' : '' }}>Oficina de Gestión Administrativa</option>
                                                <option value="ASESORÍA LEGAL" {{ old('departamento') == 'ASESORÍA LEGAL' ? 'selected' : '' }}>Asesoría Legal</option>
                                                <option value="OFICINA DE PLANIFICACIÓN, PRESUPUESTO Y CONTROL DE GESTIÓN" {{ old('departamento') == 'OFICINA DE PLANIFICACIÓN, PRESUPUESTO Y CONTROL DE GESTIÓN' ? 'selected' : '' }}>Oficina de Planificación, Presupuesto y Control de Gestión</option>
                                                <option value="DIRECCIÓN DE DESPACHO" {{ old('departamento') == 'DIRECCIÓN DE DESPACHO' ? 'selected' : '' }}>Dirección de Despacho</option>
                                                <option value="DIRECCIÓN DE RECAUDACIÓN Y ADMINISTRACIÓN FINANCIERA" {{ old('departamento') == 'DIRECCIÓN DE RECAUDACIÓN Y ADMINISTRACIÓN FINANCIERA' ? 'selected' : '' }}>Dirección de Recaudación y Administración Financiera</option>
                                                <option value="COMUNICACIONES Y RR.PP" {{ old('departamento') == 'DIRECCIÓN DE FISCALIZACIÓN DE LOS CONTRIBUYENTES' ? 'selected' : '' }}>Dirección de Fiscalización de los Contribuyentes</option>
                                                <option value="DIRECCIÓN DE GESTIÓN Y EVALUACIÓN DE PROYECTOS" {{ old('departamento') == 'DIRECCIÓN DE GESTIÓN Y EVALUACIÓN DE PROYECTOS' ? 'selected' : '' }}>Dirección de Gestión y Evaluación de Proyectos</option>
                                                <option value="DIRECCIÓN DE CAPACITACIÓN EN MATERIA DE PREVENCIÓN LABORAL" {{ old('departamento') == 'DIRECCIÓN DE CAPACITACIÓN EN MATERIA DE PREVENCIÓN LABORAL' ? 'selected' : '' }}>Dirección de Capacitación en Materia de Prevensión Laboral</option>
                                                <option value="DIRECCIÓN DE RED NACIONAL" {{ old('departamento') == 'DIRECCIÓN DE RED NACIONAL' ? 'selected' : '' }}>Dirección de Red Nacional</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{-- Sección Niño --}}
                                <div id="campos-nino" style="display: none;">
                                    <div class="section-divider">Información del Niño/a</div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label fw-semibold">Edad</label>
                                            <input type="number" class="form-control" name="edad" value="{{ old('edad') }}" placeholder="Ej. 8">
                                        </div>
                                        <div class="col-md-8 mb-3">
                                            <label class="form-label fw-semibold">Grupo Sanguíneo</label>
                                            <input type="text" class="form-control" name="grupo_sanguineo" value="{{ old('grupo_sanguineo') }}" placeholder="Ej. ORH+">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label fw-semibold text-danger">Alergias / Observaciones</label>
                                            <input type="text" class="form-control" name="alergias" value="{{ old('alergias') }}" placeholder="Ej. Maní o Ninguna">
                                        </div>

                                        <div class="section-divider">Representante</div>
                                        <div class="col-md-7 mb-3">
                                            <label class="form-label fw-semibold">Nombre del Representante</label>
                                            <input type="text" class="form-control" name="representante_nombre" value="{{ old('representante_nombre') }}" placeholder="Ej. María Pérez">
                                        </div>
                                        <div class="col-md-5 mb-3">
                                            <label class="form-label fw-semibold">Teléfono de Emergencia</label>
                                            <input type="text" class="form-control" name="telefono_emergencia" value="{{ old('telefono_emergencia') }}" placeholder="04xx-0000000">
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
                                    <input type="file" class="form-control form-control-sm" id="foto" name="foto" accept="image/*" capture="user" onchange="previewImage(this)">
                                    <p class="text-muted small mt-2 text-center">Formato recomendado: Vertical (3x4).</p>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-muted">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('operador.dashboard') }}" class="btn btn-light rounded-pill px-4 border">Cancelar</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm fw-bold">
                                <i class="fas fa-save me-2"></i> Guardar Registro
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleFields() {
        const tipo = document.getElementById('tipo_registro').value;
        const isEmpleado = (tipo === 'empleado');

        const camposEmpleado = document.getElementById('campos-empleado');
        const camposNino = document.getElementById('campos-nino');

        camposEmpleado.style.display = isEmpleado ? 'block' : 'none';
        camposNino.style.display = isEmpleado ? 'none' : 'block';

        const inputCedula = document.querySelector('input[name="cedula"]');
        const inputCargo = document.querySelector('input[name="cargo"]');
        const selectDepto = document.querySelector('select[name="departamento"]');
        const inputRepresentante = document.querySelector('input[name="representante_nombre"]');
        const inputTelefono = document.querySelector('input[name="telefono_emergencia"]');

        if (isEmpleado) {
            inputCedula.required = true;
            inputCargo.required = true;
            if(selectDepto) selectDepto.required = true;
            inputRepresentante.required = false;
            inputTelefono.required = false;
        } else {
            inputCedula.required = false;
            inputCargo.required = false;
            if(selectDepto) selectDepto.required = false;
            inputRepresentante.required = true;
            inputTelefono.required = true;
        }
    }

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

    window.onload = toggleFields;
</script>
@endsection
