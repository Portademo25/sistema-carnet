@extends('layouts.app')

@section('content')
<style>
    .card-custom { border-radius: 20px; border: none; background: #ffffff; transition: all 0.3s ease; }
    .upload-zone { border: 2px dashed #dee2e6; border-radius: 15px; padding: 20px; text-align: center; transition: all 0.3s; cursor: pointer; background: #f8fafc; position: relative; }
    .upload-zone:hover { border-color: #4361ee; background: #f0f3ff; }
    .preview-container { border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); aspect-ratio: 1.58 / 1; background: #e9ecef; display: flex; align-items: center; justify-content: center; }
    .preview-img { width: 100%; height: 100%; object-fit: cover; }
    .btn-modern { border-radius: 12px; padding: 12px 25px; font-weight: 600; }
    .section-title { font-weight: 700; color: #334155; margin-bottom: 1.5rem; }
    .form-control-modern { border-radius: 12px; padding: 12px 20px; border: 2px solid #e2e8f0; }
    .form-control-modern:focus { border-color: #4361ee; box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1); }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light rounded-circle me-3 shadow-sm">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="h4 mb-0 fw-bold">Subir Nueva Plantilla</h2>
                    <p class="text-muted mb-0">Crea un nuevo diseño para la galería del SIGH.</p>
                </div>
            </div>

            @if (session('status'))
                <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.guardar-configuracion') }}" enctype="multipart/form-data">
                @csrf

                <!-- Información General -->
                <div class="card card-custom shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="section-title h6 mb-3"><i class="fas fa-tag text-primary me-2"></i>Información General</h5>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="nombre" class="form-label small fw-bold text-muted">NOMBRE DEL DISEÑO</label>
                                <input type="text" name="nombre" id="nombre" class="form-control form-control-modern @error('nombre') is-invalid @enderror" placeholder="Ej: Carnet Plan Vacacional 2026" value="{{ old('nombre') }}" required>
                                @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="tipo" class="form-label small fw-bold text-muted">TIPO DE CARNET</label>
                                <select name="tipo" id="tipo" class="form-select form-control-modern @error('tipo') is-invalid @enderror" required>
                                    <option value="" selected disabled>Seleccione...</option>
                                    <option value="institucional" {{ old('tipo') == 'institucional' ? 'selected' : '' }}>Institucional (Trabajadores)</option>
                                    <option value="vacacional" {{ old('tipo') == 'vacacional' ? 'selected' : '' }}>Vacacional (Niños)</option>
                                </select>
                                @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Frontal -->
                    <div class="col-md-6">
                        <div class="card card-custom shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="section-title h6"><i class="fas fa-id-badge text-primary me-2"></i>Vista Frontal</h5>
                                <div class="preview-container mb-3" id="container-frontal">
                                    <div id="placeholder-frontal" class="text-muted text-center p-4">
                                        <i class="fas fa-image fa-3x mb-2 opacity-25"></i>
                                        <p class="small mb-0">Vista previa frontal</p>
                                    </div>
                                    <img src="" class="preview-img d-none" id="img-frontal">
                                </div>
                                <div class="upload-zone">
                                    <input type="file" class="form-control btn-check" id="frontal" name="frontal" accept="image/*" onchange="previewImage(this, 'img-frontal', 'placeholder-frontal')" required>
                                    <label for="frontal" class="mb-0 w-100">
                                        <i class="fas fa-cloud-upload-alt text-primary mb-2"></i>
                                        <span class="d-block fw-bold small">Subir frontal</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reverso -->
                    <div class="col-md-6">
                        <div class="card card-custom shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="section-title h6"><i class="fas fa-undo text-success me-2"></i>Vista Posterior</h5>
                                <div class="preview-container mb-3" id="container-reverso">
                                    <div id="placeholder-reverso" class="text-muted text-center p-4">
                                        <i class="fas fa-image fa-3x mb-2 opacity-25"></i>
                                        <p class="small mb-0">Vista previa reverso</p>
                                    </div>
                                    <img src="" class="preview-img d-none" id="img-reverso">
                                </div>
                                <div class="upload-zone">
                                    <input type="file" class="form-control btn-check" id="reverso" name="reverso" accept="image/*" onchange="previewImage(this, 'img-reverso', 'placeholder-reverso')">
                                    <label for="reverso" class="mb-0 w-100">
                                        <i class="fas fa-cloud-upload-alt text-success mb-2"></i>
                                        <span class="d-block fw-bold small">Subir reverso (Opcional)</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 d-flex justify-content-end gap-3">
                    <a href="{{ route('admin.templates.index') }}" class="btn btn-light btn-modern border px-4">Cancelar</a>
                    <button type="submit" class="btn btn-primary btn-modern shadow-sm px-5">Subir a Galería</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input, imgId, placeholderId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const imgElement = document.getElementById(imgId);
                const placeholder = document.getElementById(placeholderId);
                imgElement.src = e.target.result;
                imgElement.classList.remove('d-none');
                placeholder.classList.add('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
