@extends('layouts.app')

@section('content')
<style>
    .preview-workspace {
        background-color: #f0f2f5;
        border-radius: 20px;
        padding: 30px 10px;
        border: 2px dashed #d1d5db;
        display: flex;
        justify-content: center;
    }

    .id-card-visual {
        width: 360px;
        height: 560px;
        position: relative;
        background-color: #ffffff;
        background-size: 100% 100%;
        background-repeat: no-repeat;
        border-radius: 12px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        overflow: hidden;
    }

    /* Estilos Frontales */
    .photo-preview-frame {
        position: absolute;
        top: 117px;
        left: 50%;
        transform: translateX(-50%);
        width: 140px;
        height: 175px;
        border: 2px solid #1d3a72;
        background: #fff;
        z-index: 5;
    }

    .photo-preview-frame img { width: 100%; height: 100%; object-fit: cover; }

    .name-container {
        position: absolute;
        top: 300px;
        width: 100%;
        text-align: center;
        padding: 0 15px;
        z-index: 10;
    }

    .name-text {
        font-size: 16px;
        font-weight: 900;
        color: #000;
        text-transform: uppercase;
        line-height: 1.1;
    }

    .cargo-banner-preview {
        position: absolute;
        top: 351px;
        width: 100%;
        background: #0080ff;
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        text-align: center;
        padding: 8px 0;
        z-index: 10;
    }

    .info-footer-preview {
        position: absolute;
        top: 397px;
        left: 40px;
        text-align: left;
        z-index: 10;
    }

    .label-preview { font-size: 9px; font-weight: 900; color: #000; text-transform: uppercase; }
    .value-preview { font-size: 19px; font-weight: 900; color: #000; margin-bottom: 5px; }
    .code-preview { font-size: 15px; font-weight: 900; color: #000; }

    /* Estilos Reverso */
    .data-nino-box {
        position: absolute;
        top: 110px;
        left: 35px;
        right: 35px;
        background: rgba(255, 255, 255, 0.95);
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #1d3a72;
        z-index: 10;
    }

    .item-nino { margin-bottom: 8px; border-bottom: 1px solid #eee; padding-bottom: 4px; }
    .item-label { font-size: 9px; font-weight: 900; color: #1d3a72; text-transform: uppercase; }
    .item-value { font-size: 12px; font-weight: 700; color: #000; }
    .alergia-badge { background: #dc3545; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px; display: inline-block; }
    .firma-box-nino { position: absolute; bottom: 60px; width: 100%; text-align: center; z-index: 10; }
</style>

<div class="container py-4">
    {{-- BLOQUE DE DEPURACIÓN: Solo para desarrollo, bórralo luego --}}
    

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1 text-primary">Vista Previa: Plan Vacacional</h2>
            <p class="text-muted mb-0 small fw-semibold">
                PARTICIPANTE: {{ $persona->nombre }} {{ $persona->apellido }}
            </p>
        </div>
        <a href="{{ route('operador.listado-vacacional') }}" class="btn btn-light rounded-pill shadow-sm border px-4">
            <i class="fas fa-arrow-left me-2"></i> Volver
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
            <div class="row g-5">

                {{-- CARA FRONTAL --}}
                <div class="col-md-6 text-center">
                    <h5 class="fw-bold mb-3"><i class="fas fa-id-card text-primary"></i> Frontal</h5>
                    <div class="preview-workspace">
                        @php
                            $imgFrontal = ($configuracion && $configuracion->frontal)
                                ? asset('storage/' . $configuracion->frontal)
                                : asset('img/default-frontal.png');
                        @endphp
                        <div class="id-card-visual" style="background-image: url('{{ $imgFrontal }}');">
                            <div class="photo-preview-frame">
                                @if($persona->foto)
                                    <img src="{{ asset('storage/' . $persona->foto) }}" alt="Foto">
                                @else
                                    <div class="h-100 d-flex align-items-center justify-content-center text-muted small px-2 bg-light">SIN FOTO</div>
                                @endif
                            </div>
                            <div class="name-container">
                                <div class="name-text">{{ $persona->nombre }}<br>{{ $persona->apellido }}</div>
                            </div>
                            <div class="cargo-banner-preview">PLAN VACACIONAL 2026</div>
                            <div class="info-footer-preview">
                                <div class="label-preview">GRUPO SANGUÍNEO</div>
                                <div class="value-preview">{{ $persona->grupo_sanguineo ?? 'N/A' }}</div>
                                <div class="label-preview">CÓDIGO</div>
                                <div class="code-preview">PV-{{ str_pad($persona->id, 5, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARA REVERSO --}}
                <div class="col-md-6 text-center">
                    <h5 class="fw-bold mb-3"><i class="fas fa-sync text-danger"></i> Reverso</h5>
                    <div class="preview-workspace">
                        @php
                            $imgReverso = ($configuracion && $configuracion->reverso)
                                ? asset('storage/' . $configuracion->reverso)
                                : asset('img/default-reverso.png');
                        @endphp
                        <div class="id-card-visual" style="background-image: url('{{ $imgReverso }}');">
                            <div class="data-nino-box shadow-sm">
                                <div class="item-nino">
                                    <div class="item-label">Representante</div>
                                    <div class="item-value">{{ $persona->representante_nombre }}</div>
                                </div>
                                <div class="item-nino">
                                    <div class="item-label">Emergencia</div>
                                    <div class="item-value">{{ $persona->telefono_emergencia }}</div>
                                </div>
                                <div class="item-nino">
                                    <div class="item-label">Alergias</div>
                                    <div class="item-value">
                                        @if($persona->alergias && strtolower($persona->alergias) !== 'ninguna')
                                            <span class="alergia-badge">{{ $persona->alergias }}</span>
                                        @else
                                            <span class="text-muted">Ninguna</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

           <div class="mt-5 pt-4 border-top d-flex justify-content-center gap-3">

    {{-- Botón Editar Reutilizando la ruta de personal --}}
    <a href="{{ route('operador.editar-vacacional', $persona->id) }}" class="btn btn-outline-primary btn-lg rounded-pill px-4 shadow-sm">
    <i class="fas fa-edit me-2"></i> Editar Datos
</a>

    {{-- Botón Imprimir --}}
    <a href="{{ route('operador.imprimir-carnet', $persona->id) }}" class="btn btn-dark btn-lg rounded-pill px-5 shadow" target="_blank">
        <i class="fas fa-print me-2"></i> Imprimir Carnet
    </a>

</div>
        </div>
    </div>
</div>
@endsection
