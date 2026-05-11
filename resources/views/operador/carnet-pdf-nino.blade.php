<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carnet Plan Vacacional - {{ $persona->nombre }}</title>
    <style>
        /* Configuración para tamaño de carnet estándar vertical */
        @page {
            size: 54mm 86mm;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            width: 54mm;
            height: 86mm;
            font-family: 'Helvetica', 'Arial', sans-serif;
            text-transform: uppercase;
        }

        .carnet-container {
            width: 54mm;
            height: 86mm;
            position: relative;
            overflow: hidden;
            page-break-after: always; /* Salto de página estándar */
        }

        /* EVITA LA TERCERA HOJA EN BLANCO */
        .carnet-container:last-of-type {
            page-break-after: auto;
        }

        .bg-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        /* --- FRONT --- */
        .photo-frame {
            position: absolute;
            top: 18mm;
            left: 50%;
            transform: translateX(-50%);
            width: 21mm;
            height: 26mm;
            border: 1px solid #000;
            z-index: 10;
            background: #fff;
        }
        .photo-frame img { width: 100%; height: 100%; object-fit: cover; }

        .name-box {
            position: absolute;
            top: 46mm;
            width: 100%;
            text-align: center;
            z-index: 10;
        }
        .name-text {
            font-size: 8.5pt;
            font-weight: 900;
            color: #000;
            line-height: 1;
        }

        .plan-banner {
            position: absolute;
            top: 53.5mm;
            width: 100%;
            background: #0080ff;
            color: #fff;
            font-size: 7pt;
            font-weight: bold;
            text-align: center;
            padding: 2px 0;
            z-index: 10;
        }

        .footer-info {
            position: absolute;
            top: 60mm;
            left: 6mm;
            z-index: 10;
        }
        .label-sm { font-size: 5pt; font-weight: bold; color: #000; margin-bottom: -2px; }
        .value-lg { font-size: 11pt; font-weight: 900; color: #000; margin-bottom: 2px; }
        .code-text { font-size: 9pt; font-weight: 900; color: #000; }

        /* --- BACK --- */
        .data-box {
            position: absolute;
            top: 18mm;
            left: 50%;
            transform: translateX(-50%);
            width: 42mm;
            background: rgba(255, 255, 255, 0.9);
            border: 0.5pt solid #1d3a72;
            border-radius: 2mm;
            padding: 2mm;
            z-index: 10;
        }
        .item { text-align: center; margin-bottom: 3px; border-bottom: 0.2pt solid #eee; }
        .item-label { font-size: 5pt; font-weight: bold; color: #1d3a72; }
        .item-value { font-size: 7pt; font-weight: bold; color: #000; }

        .alergia-badge {
            background: #dc3545;
            color: #fff;
            font-size: 6pt;
            padding: 1px 4px;
            border-radius: 1mm;
            display: inline-block;
        }

        .firma-box {
            position: absolute;
            bottom: 12mm;
            width: 100%;
            text-align: center;
            z-index: 10;
        }
    </style>
</head>
<body>

    <div class="carnet-container">
        @if($frontalImage) <img src="{{ $frontalImage }}" class="bg-image"> @endif

        <div class="photo-frame">
            @if($fotoImage) <img src="{{ $fotoImage }}"> @else <div style="font-size: 6pt; padding-top: 10mm; text-align: center;">SIN FOTO</div> @endif
        </div>

        <div class="name-box">
            <div class="name-text">{{ $persona->nombre }}<br>{{ $persona->apellido }}</div>
        </div>

        <div class="plan-banner">PLAN VACACIONAL 2026</div>

        <div class="footer-info">
            <div class="label-sm">GRUPO SANGUÍNEO</div>
            <div class="value-lg">{{ $persona->grupo_sanguineo ?? 'N/A' }}</div>
            <div class="label-sm">CÓDIGO</div>
            <div class="code-text">PV-{{ str_pad($persona->id, 5, '0', STR_PAD_LEFT) }}</div>
        </div>
    </div>

    <div class="carnet-container">
        @if($reversoImage) <img src="{{ $reversoImage }}" class="bg-image"> @endif

        <div class="data-box">
            <div class="item">
                <div class="item-label">REPRESENTANTE</div>
                <div class="item-value">{{ $persona->representante_nombre }}</div>
            </div>
            <div class="item">
                <div class="item-label">EMERGENCIA</div>
                <div class="item-value">{{ $persona->telefono_emergencia }}</div>
            </div>
            <div class="item" style="border: none;">
                <div class="item-label">ALERGIAS</div>
                <div class="item-value">
                    @if($persona->alergias && strtolower($persona->alergias) !== 'ninguna')
                        <span class="alergia-badge">{{ $persona->alergias }}</span>
                    @else
                        <span style="color: #666;">NINGUNA</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="firma-box">
            </div>
    </div>

</body>
</html>
