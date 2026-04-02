<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Ventas por Fecha</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px; /* Consistente con otros reportes */
            margin: 20px;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
            font-size: 9px; /* Mantenido para más columnas */
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-radius: 5px;
            overflow: hidden;
            border: 1px solid #ddd;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 4px 6px; /* Ajustado el padding para celdas */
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
        ul {
            padding-left: 10px; /* Ajustado el padding */
            margin: 0;
            list-style: none; /* Quitamos los puntos de la lista */
        }
        li {
            margin-bottom: 1px;
        }

        /* Footer styles */
        .footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            width: 100%;
            text-align: center;
            font-size: 9px;
            color: #555;
            padding-top: 10px;
        }
        .signature-line {
            width: 250px;
            margin: 15px auto 5px auto;
            border-top: 1px solid #888;
            padding-top: 8px;
            font-size: 11px;
            color: #555;
        }
       
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="logo-container">
                    <img src="{{ public_path('assets/img/logo_multirepuestos_rt_png.png') }}" alt="Logo Empresa">
                </div>
                <div class="company-info">
                    <h1>MULTIREPUESTOS RT 2021 C.A.</h1> {{-- ¡NOMBRE DE TU EMPRESA AQUI! --}}
                    @if ($empresa)
                        <div>RUC Nº: {{ $empresa->ruc }}</div>
                        <div>{{ strtoupper($empresa->direccion) }} - {{ strtoupper($empresa->ubicacion) }}</div>
                        <div>Teléfono: {{ $empresa->telefono ?? 'N/A' }} | Email: {{ $empresa->correo ?? 'N/A' }}</div>
                        {{-- LÍNEA DE IMPUESTO ELIMINADA COMO SOLICITASTE --}}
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
                        <th>Fecha Venta</th>
                        <th>Nº Comp.</th>
                        <th>Vendedor</th>
                        <th>Cliente</th>
                        <th>Pago</th>
                        <th>Productos Vendidos</th>
                        <th class="text-right">Subtotal</th>
                        <th class="text-right">Impuesto</th>
                        <th class="text-right">Total Venta</th>
                        <th class="text-right">Recibido</th>
                        <th class="text-right">Vuelto</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($venta->fecha_hora)->format('d/m/Y H:i') }}</td>
                            <td>{{ $venta->numero_comprobante }}</td>
                            <td>{{ $venta->user->name ?? 'N/A' }}</td>
                            <td>{{ $venta->cliente->razon_social ?? 'Cliente Genérico' }}</td>
                            <td>{{ $venta->metodo_pago }}</td>
                            <td>
                                <ul>
                                    @if($venta->productos->isNotEmpty())
                                        @foreach($venta->productos as $productoVenta)
                                            <li>
                                                {{ $productoVenta->nombre ?? 'Prod. Desconocido' }}
                                                ({{ $productoVenta->pivot->cantidad ?? 'N/A' }} x ${{ number_format($productoVenta->pivot->precio_venta ?? 0, 2) }})
                                            </li>
                                        @endforeach
                                    @else
                                        <li>No hay productos asociados.</li>
                                    @endif
                                </ul>
                            </td>
                            <td class="text-right">${{ number_format($venta->subtotal, 2) }}</td>
                            <td class="text-right">${{ number_format($venta->impuesto, 2) }}</td>
                            <td class="text-right">${{ number_format($venta->total, 2) }}</td>
                            <td class="text-right">${{ number_format($venta->monto_recibido, 2) }}</td>
                            <td class="text-right">${{ number_format($venta->vuelto_entregado, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">No se encontraron ventas para el período seleccionado.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <th colspan="8" class="text-right">TOTALES DEL PERÍODO:</th>
                        <th class="text-right">${{ number_format($totalVentas, 2) }}</th>
                        <th class="text-right">${{ number_format($totalMontoRecibido, 2) }}</th>
                        <th class="text-right">${{ number_format($totalVueltoEntregado, 2) }}</th>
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