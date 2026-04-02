<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Marcas Más Vendidas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px; /* Consistente con otros reportes */
            margin: 20px;
            background-color: #f4f4f4; /* Añadido para consistencia */
            color: #333;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Añadido para consistencia */
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .header-left {
            display: flex;
            align-items: center;
        }
        .logo-container {
            width: 80px; /* ¡AJUSTADO: Tamaño del logo más grande! */
            height: 80px; /* ¡AJUSTADO: Tamaño del logo más grande! */
            margin-right: 15px;
            border-radius: 5px;
            overflow: hidden;
        }
        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .company-info {
            text-align: left;
        }
        .company-info h1 {
            margin: 0;
            font-size: 16px; /* Ajustado para consistencia */
            color: #333;
        }
        .company-info p, .company-info div {
            margin: 2px 0; /* Ajustado para consistencia */
            font-size: 10px; /* Ajustado para consistencia */
            color: black;
        }
        .header-right {
            text-align: right;
            font-size: 10px; /* Ajustado para consistencia */
            color: black;
        }
        .header-right p {
            margin: 2px 0; /* Ajustado el margen de los párrafos en el header-right */
        }

        .report-title {
            text-align: center;
            margin-bottom: 15px;
            font-size: 18px; /* Ajustado para consistencia */
            color: #333;
            font-weight: bold;
        }

        .table-container {
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px; /* Mantenido para que la tabla quepa bien */
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-radius: 5px;
            overflow: hidden;
            border: 1px solid #ddd;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 4px 6px;
            text-align: left;
            vertical-align: top;
        }
        table th {
            background-color: #f2f2f2;
            font-weight: bold;
            color: #555;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .total-row th, .total-row td {
            background-color: #e6f7ff;
            font-weight: bold;
            font-size: 10px;
        }

        /* Footer styles - COPIADOS Y AJUSTADOS PARA CONSISTENCIA */
        .footer {
            position: fixed;
            bottom: 20px; /* Ajuste para un poco más de margen */
            left: 0;
            right: 0;
            width: 100%;
            text-align: center;
            font-size: 9px;
            color: #555;
            padding-top: 10px; /* Espacio entre el contenido y el pie de página */
        }
        .signature-line {
            width: 250px; /* Ancho de la línea de firma más grande */
            margin: 15px auto 5px auto; /* Más margen superior para separarla */
            border-top: 1px solid #888; /* Línea para la firma */
            padding-top: 8px; /* Espacio para el texto de la firma más grande */
            font-size: 11px; /* Fuente de la firma más grande */
            color: #555;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="logo-container">
                    {{-- Ajusta la ruta de tu logo si es necesario --}}
                    <img src="{{ public_path('assets/img/logo_multirepuestos_rt_png.png') }}" alt="Logo Empresa">
                </div>
                <div class="company-info">
                    <h1>MULTIREPUESTOS RT 2021 C.A.</h1> {{-- ¡NOMBRE DE TU EMPRESA AQUI! --}}
                    @if ($empresa)
                        <div>RUC Nº: {{ $empresa->ruc }}</div>
                        <div>{{ strtoupper($empresa->direccion) }} - {{ strtoupper($empresa->ubicacion) }}</div>
                        <div>Teléfono: {{ $empresa->telefono ?? 'N/A' }} | Email: {{ $empresa->correo ?? 'N/A' }}</div>
                        <div>Impuesto: {{ $empresa->porcentaje_impuesto }}% ({{ $empresa->abreviatura_impuesto }})</div>
                    @else
                        <p>Información de la empresa no disponible</p>
                    @endif
                </div>
            </div>
            <div class="header-right">
                <p>Fecha de Generación: {{ \Carbon\Carbon::now()->format('d-m-Y') }}</p>
                <p>Hora de Generación: {{ \Carbon\Carbon::now()->format('H:i:s') }}</p>
                <p>Generado por: {{ auth()->user()->name ?? 'Sistema' }}</p>
            </div>
        </div>

        <div class="report-title">
            @if($fechaInicio && $fechaFin)
                Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
            @elseif($fechaInicio)
                Desde: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }}
            @elseif($fechaFin)
                Hasta: {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
            @else
                Todas las Fechas
            @endif
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Marca</th>
                        <th class="text-center">Cantidad Total Vendida</th>
                        <th class="text-right">Ingreso Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($marcasVendidas as $index => $marca)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $marca['nombre'] }}</td>
                            <td class="text-center">{{ $marca['cantidad_total'] }}</td>
                            <td class="text-right">${{ number_format($marca['ingreso_total'], 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No se encontraron ventas para las marcas en el período seleccionado.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <th colspan="2" class="text-right">TOTAL ACUMULADO:</th>
                        <th class="text-center">{{ $marcasVendidas->sum('cantidad_total') }}</th>
                        <th class="text-right">${{ number_format($marcasVendidas->sum('ingreso_total'), 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Pie de página con firma y paginación --}}
        <div class="footer">
            <div class="signature-line">
                Firma y sello del Gerente
            </div>
            Página 1-1 <span class="page-number"></span>
        </div>
    </div>
</body>
</html>