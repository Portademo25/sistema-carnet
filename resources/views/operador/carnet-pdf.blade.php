@php
    // Prevención de errores de variables nulas
    $frontalImage = $frontalImage ?? '';
    $reversoImage = $reversoImage ?? '';
    $fotoImage = $fotoImage ?? '';
    $selloImage = $selloImage ?? '';
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carnet Institucional - {{ $persona->nombre }} {{ $persona->apellido }}</title>

    <style>
        @page {
            margin: 0;
            size: 54mm 86mm; /* Tamaño estándar CR-80 */
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            width: 54mm;
            height: 86mm;
        }
        .page {
            position: relative;
            width: 54mm;
            height: 86mm;
            page-break-after: always;
            overflow: hidden;
        }

        /* Evita la generación de una tercera página vacía */
        .page:last-child {
            page-break-after: avoid;
        }

        .bg-img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }
        .content {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 2;
        }

        /* --- ESTILOS FRONTAL --- */
        .foto {
            position: absolute;
            top: 18mm;
            left: 50%;
            transform: translateX(-50%);
            width: 21mm;
            height: 27mm;
            border: 0.3mm solid #1d3a72;
        }
        .nombre {
            position: absolute;
            top: 46mm;
            width: 100%;
            text-align: center;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1;
        }
        .franja-cargo {
            position: absolute;
            top: 54mm;
            width: 100%;
            background: #1d3a72;
            color: #fff;
            text-align: center;
            font-size: 5.5pt;
            padding: 1.2mm 0;
            font-weight: bold;
            text-transform: uppercase;
        }
        .datos-id {
            position: absolute;
            top: 61mm;
            left: 6mm;
        }

        /* --- ESTILOS REVERSO --- */
        .reverso-container {
            position: absolute;
            top: 17mm;
            left: 4.5mm;
            right: 4.5mm;
            text-align: justify;
        }
        .reverso-p {
            font-size: 5.2pt;
            line-height: 1.1;
            margin-bottom: 1.5mm;
            color: #000;
            font-weight: bold;
        }
        .no-armas {
            text-align: center;
            font-weight: 900;
            font-size: 5.2pt;
            margin: 2mm 0;
            text-transform: uppercase;
            white-space: nowrap;
            width: 100%;
        }
        .firma-box {
            position: absolute;
            bottom: 13mm;
            width: 100%;
            text-align: center;
        }
        .sello {
            position: absolute;
            top: -19mm;
            left: 34mm;
            transform: translateX(-50%);
            width: 20mm;
            opacity: 0.85;
            z-index: 3;
        }
        .firma-text {
            position: relative;
            z-index: 4;
            line-height: 1.1;
            color: #000;
        }
    </style>
</head>
<body>
    <div class="page">
        <img src="{{ $frontalImage }}" class="bg-img">
        <div class="content">
            <div class="foto">
                <img src="{{ $fotoImage }}" width="100%" height="100%" style="object-fit: cover;">
            </div>
            <div class="nombre">{{ $persona->nombre }}<br>{{ $persona->apellido }}</div>
            <div class="franja-cargo">{{ $persona->cargo }}</div>

            <div class="datos-id">
                <div style="font-size: 4.8pt; font-weight: 900; color: #000;">CÉDULA DE IDENTIDAD</div>
                <div style="font-size: 7.5pt; font-weight: 900; color: #000;">V{{ number_format($persona->cedula, 0, '', '.') }}</div>

                <div style="font-size: 4.8pt; font-weight: 900; color: #000; margin-top: 1.5mm;">CÓDIGO DE CARNET</div>
                <div style="font-size: 6pt; font-weight: 900; color: #000;">ID-{{ str_pad($persona->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>
    </div>

    <div class="page">
        <img src="{{ $reversoImage }}" class="bg-img">
        <div class="content">
            <div class="reverso-container">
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
                <img src="{{ $selloImage }}" class="sello">
                <div class="firma-text">
                    <div style="font-size: 5.5pt; font-weight: 900; text-transform: uppercase;">GD SANTIAGO LEÓN SANDOVAL BASTARDO</div>
                    <div style="font-size: 4.2pt; font-weight: 900;">Jefe de la Oficina Nacional Contra la Delincuencia Organizada y Financiamiento al Terrorismo.</div>
                    <div style="font-size: 3.8pt; margin-top: 0.6mm; font-weight: 900;">
                        Resolución N.° 0115 de fecha 07/10/2024,<br>
                        publicada en la Gaceta Oficial N.° 42.979 de fecha 07/10/2024.
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
