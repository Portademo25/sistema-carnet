@extends('layouts.app')

@section('content')
<style>
    /* Área de trabajo con estilo de escritorio de diseño */
    .preview-workspace {
        background-color: #f0f2f5;
        border-radius: 20px;
        padding: 30px 10px;
        border: 2px dashed #d1d5db;
        display: flex;
        justify-content: center;
    }

    /* Contenedor del Carnet: Proporciones exactas al fondo (Escala de 54x86 a px) */
    .id-card-visual {
        width: 360px;
        height: 560px;
        position: relative;
        background-color: #fff;
        background-size: 100% 100%;
        background-repeat: no-repeat;
        border-radius: 12px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        overflow: hidden;
    }

    /* --- ESTILOS VISTA PREVIA FRONTAL --- */
    .photo-preview-frame {
        position: absolute;
        top: 117px; /* Equivalente a 18mm */
        left: 50%;
        transform: translateX(-50%);
        width: 140px; /* Equivalente a 21mm */
        height: 175px; /* Equivalente a 27mm */
        border: 2px solid #1d3a72;
        background: #fff;
        z-index: 5;
    }

    .photo-preview-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .name-container {
        position: absolute;
        top: 300px; /* Equivalente a 46mm */
        width: 100%;
        text-align: center;
        padding: 0 15px;
        z-index: 10;
    }

    .name-text {
        font-size: 16px;
        font-weight: 900;
        color: #000; /* Ajustado a negro */
        text-transform: uppercase;
        line-height: 1.1;
    }

    .cargo-banner-preview {
        position: absolute;
        top: 351px; /* Equivalente a 54mm */
        width: 100%;
        background: #1d3a72; /* Franja azul reflejada en el preview */
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        text-align: center;
        padding: 8px 0;
        z-index: 10;
    }

    .info-footer-preview {
        position: absolute;
        top: 397px; /* Equivalente a 61mm */
        left: 40px; /* Equivalente a 6mm */
        text-align: left;
        z-index: 10;
    }

    .label-preview {
        font-size: 9px;
        font-weight: 900; /* Todo el bloque de identidad en negrita */
        color: #000;
        text-transform: uppercase;
    }

    .value-preview {
        font-size: 19px;
        font-weight: 900;
        color: #000;
        margin-bottom: 10px;
    }

    .code-preview {
        font-size: 15px;
        font-weight: 900;
        color: #000;
    }

    /* --- ESTILOS VISTA PREVIA REVERSO --- */
    .reverso-text-container {
        position: absolute;
        top: 118px; /* Equivalente a 17mm */
        left: 30px; /* Equivalente a 4.5mm */
        right: 30px;
        text-align: justify;
    }

    .reverso-p {
        font-size: 11.5px;
        line-height: 1.15;
        margin-bottom: 10px;
        color: #000;
        font-weight: bold; /* Todo en negrita como en el PDF */
    }

    .no-armas {
        text-align: center;
        font-weight: 900;
        font-size: 11.5px;
        margin: 13px 0;
        text-transform: uppercase;
        white-space: nowrap;
        width: 100%;
    }

    .firma-box {
        position: absolute;
        bottom: 84px; /* Equivalente a 13mm */
        width: 100%;
        text-align: center;
    }

    .sello-preview {
        position: absolute;
        top: -140px; /* Equivalente a -20mm */
        left: 60%;
        transform: translateX(-50%);
        width: 145px; /* Equivalente a 40mm */
        opacity: 0.85;
        z-index: 3;
    }

    .firma-text {
        position: relative;
        z-index: 4;
        line-height: 1.1;
        color: #000;
    }

    .section-title {
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
</style>

<div class="container py-4">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Vista Previa del Carnet</h2>
            <p class="text-muted mb-0 small fw-semibold">
                TIPO: <span class="badge bg-primary">{{ strtoupper($persona->tipo_registro ?? 'Personal') }}</span> |
                TRABAJADOR: {{ $persona->nombre }} {{ $persona->apellido }}
            </p>
        </div>
        <a href="{{ route('operador.listado-personal') }}" class="btn btn-light rounded-pill shadow-sm border px-4">
            <i class="fas fa-arrow-left me-2"></i> Volver al Listado
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
            <div class="row g-5">
                <!-- CARA FRONTAL -->
                <div class="col-md-6">
                    <h5 class="section-title"><i class="fas fa-id-card text-primary"></i> Frontal</h5>
                    <div class="preview-workspace">
                        <div class="id-card-visual" style="background-image: url('{{ $configuracion && $configuracion->frontal ? asset('storage/' . $configuracion->frontal) : asset('img/default-frontal.png') }}');">

                            <div class="photo-preview-frame">
                                @if($persona->foto)
                                    <img src="{{ asset('storage/' . $persona->foto) }}" alt="Foto">
                                @else
                                    <div class="h-100 d-flex align-items-center justify-content-center text-muted small text-center px-2" style="background: #eee;">SIN FOTOGRAFÍA</div>
                                @endif
                            </div>

                            <div class="name-container">
                                <div class="name-text">{{ $persona->nombre }}<br>{{ $persona->apellido }}</div>
                            </div>

                            <div class="cargo-banner-preview">
                                {{ $persona->cargo ?? 'SIN CARGO' }}
                            </div>

                            <div class="info-footer-preview">
                                <div class="label-preview">CÉDULA DE IDENTIDAD</div>
                                <div class="value-preview">V{{ number_format($persona->cedula, 0, '', '.') }}</div>

                                <div class="label-preview">CÓDIGO DE CARNET</div>
                                <div class="code-preview">ID-{{ str_pad($persona->id, 6, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARA REVERSO -->
                <div class="col-md-6">
                    <h5 class="section-title"><i class="fas fa-sync text-secondary"></i> Reverso</h5>
                    <div class="preview-workspace">
                        @if($configuracion && $configuracion->reverso)
                            <div class="id-card-visual" style="background-image: url('{{ asset('storage/' . $configuracion->reverso) }}');">

                                <div class="reverso-text-container">
                                    <p class="reverso-p">
                                        Este carnet es propiedad de la Oficina Nacional Contra la Delincuencia Organizada y Financiamiento al Terrorismo. En caso de extravío, comunicarlo a través del correo electrónico <strong>rrhhoncdoft@gmail.com</strong>.
                                    </p>
                                    <p class="reverso-p">
                                        Este carnet se deberá portar en un lugar visible durante su permanencia en las instalaciones de esta oficina y se mostrará al personal de seguridad cuando sea requerido.
                                    </p>
                                    <p class="reverso-p">
                                        Se agradece a todas las autoridades civiles y militares las consideraciones debidas a este servidor público dentro de las normas legales.
                                    </p>
                                    <p class="no-armas">ESTE CARNET NO AUTORIZA EL PORTE DE ARMAS</p>
                                </div>

                                <div class="firma-box">
                                    <img src="{{ asset('images/Firma.png') }}" class="sello-preview" alt="Sello Institucional">
                                    <div class="firma-text">
                                        <div style="font-size: 12.5px; font-weight: 900; text-transform: uppercase;">GD SANTIAGO LEÓN SANDOVAL BASTARDO</div>
                                        <div style="font-size: 9.5px; font-weight: 900;">Jefe de la Oficina Nacional Contra la Delincuencia Organizada y Financiamiento al Terrorismo.</div>
                                        <div style="font-size: 8.5px; margin-top: 4px; font-weight: 900;">
                                            Resolución N.° 0115 de fecha 07/10/2024,<br>
                                            publicada en la Gaceta Oficial N.° 42.979 de fecha 07/10/2024.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        @else
                            <div class="id-card-visual d-flex align-items-center justify-content-center border" style="background: #e9ecef;">
                                <div class="text-center text-muted">
                                    <i class="fas fa-image fa-3x mb-3"></i>
                                    <p class="small">Reverso no configurado para este tipo</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-4 border-top d-flex justify-content-center gap-3">
                <a href="{{ route('operador.imprimir-carnet', $persona->id) }}" class="btn btn-success btn-lg rounded-pill px-5 shadow" target="_blank">
                    <i class="fas fa-print me-2"></i> Imprimir Carnet (PDF)
                </a>

                <a href="{{ route('operador.editar-personal', $persona->id) }}" class="btn btn-outline-primary btn-lg rounded-pill px-4">
                    <i class="fas fa-edit me-2"></i> Editar Datos
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
