@extends('layouts.app')

@section('content')
<style>
    .template-card {
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .template-active {
        border-color: #7209b7;
        box-shadow: 0 10px 20px rgba(114, 9, 183, 0.15);
    }

    .img-container {
        height: 220px;
        overflow: hidden;
        background: #f1f3f5;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .img-container img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 10px;
    }

    /* Indicador de reverso en la miniatura */
    .reverso-badge {
        position: absolute;
        bottom: 8px;
        right: 8px;
        background: rgba(33, 37, 41, 0.8);
        color: white;
        font-size: 0.65rem;
        padding: 3px 8px;
        border-radius: 6px;
        backdrop-filter: blur(2px);
    }

    .btn-action {
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    /* Estilos para el Modal de Vista Previa */
    .preview-modal-img {
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border: 1px solid #dee2e6;
        width: 100%;
        aspect-ratio: 1.58 / 1;
        object-fit: contain;
        background: #fff;
    }
</style>

<div class="container py-4">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Galería de Diseños</h2>
            <p class="text-muted mb-0">Gestiona las plantillas visuales para los carnets PVC.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Dashboard
        </a>
    </div>

    <!-- Grid de Plantillas -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($templates as $template)
            <div class="col">
                <div class="card h-100 template-card {{ $template->activo ? 'template-active' : 'shadow-sm' }}">

                    <div class="img-container">
                        @if($template->activo)
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2 shadow-sm">
                                <i class="fas fa-check-circle me-1"></i> EN USO
                            </span>
                        @endif

                        <img src="{{ asset('storage/' . $template->frontal) }}" alt="Frontal">

                        <div class="reverso-badge">
                            <i class="fas {{ $template->reverso ? 'fa-copy' : 'fa-file' }} me-1"></i>
                            {{ $template->reverso ? 'Frontal + Reverso' : 'Solo Frontal' }}
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $template->nombre }}</h6>
                        <p class="text-muted small mb-3">Subido el {{ $template->created_at->format('d/m/Y') }}</p>

                        <div class="d-grid gap-2">
                            <!-- Botón de Inspección (Modal) -->
                            <button type="button" class="btn btn-light btn-action border text-muted"
                                    onclick="abrirVistaPrevia('{{ $template->nombre }}', '{{ asset('storage/'.$template->frontal) }}', '{{ $template->reverso ? asset('storage/'.$template->reverso) : '' }}')">
                                <i class="fas fa-eye me-2"></i> Ver detalles
                            </button>

                            <div class="d-flex gap-2">
                                @if(!$template->activo)
                                    <form action="{{ route('admin.templates.activar', $template->id) }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-action w-100 shadow-sm">
                                            <i class="fas fa-play me-2"></i> Activar
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.templates.destroy', $template->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este diseño de forma permanente?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-action px-3" title="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-success btn-action w-100" disabled>
                                        <i class="fas fa-award me-2"></i> Diseño Actual
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">No hay plantillas guardadas.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- MODAL DE VISTA PREVIA -->
<div class="modal fade" id="modalPreview" tabindex="-1" aria-labelledby="modalPreviewLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="modalTitle">Nombre del Diseño</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <!-- Frontal -->
                    <div class="col-md-6">
                        <label class="d-block small fw-bold text-muted mb-2 text-center">VISTA FRONTAL</label>
                        <img id="modalImgFrontal" src="" class="preview-modal-img" alt="Frontal">
                    </div>
                    <!-- Reverso -->
                    <div class="col-md-6" id="modalColReverso">
                        <label class="d-block small fw-bold text-muted mb-2 text-center">VISTA POSTERIOR</label>
                        <img id="modalImgReverso" src="" class="preview-modal-img" alt="Reverso">
                    </div>
                    <!-- Caso sin reverso -->
                    <div class="col-md-6 d-none" id="modalNoReverso">
                        <div class="preview-modal-img d-flex flex-column align-items-center justify-content-center text-muted border-dashed bg-light">
                            <i class="fas fa-image-slash fa-2x mb-2 opacity-25"></i>
                            <p class="small mb-0">Sin reverso configurado</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    function abrirVistaPrevia(nombre, frontal, reverso) {
        // 1. Llenar los datos del modal
        document.getElementById('modalTitle').innerText = nombre;
        document.getElementById('modalImgFrontal').src = frontal;

        const colReverso = document.getElementById('modalColReverso');
        const imgReverso = document.getElementById('modalImgReverso');
        const noReverso = document.getElementById('modalNoReverso');

        if (reverso && reverso !== '') {
            imgReverso.src = reverso;
            colReverso.classList.remove('d-none');
            noReverso.classList.add('d-none');
        } else {
            colReverso.classList.add('d-none');
            noReverso.classList.remove('d-none');
        }

        // 2. Verificar si bootstrap existe antes de usarlo
        if (typeof bootstrap !== 'undefined') {
            const modalElement = document.getElementById('modalPreview');
            const myModal = new bootstrap.Modal(modalElement);
            myModal.show();
        } else {
            console.error("Bootstrap JS no está cargado. Asegúrate de incluir el script de Bootstrap.");
            alert("Error: No se pudo abrir la vista previa porque falta la librería Bootstrap.");
        }
    }
</script>
@endsection

