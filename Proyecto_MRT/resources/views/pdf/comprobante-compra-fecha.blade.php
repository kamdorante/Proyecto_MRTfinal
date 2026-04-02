<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Compras por Fecha</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px; /* Reducido un poco para tablas más grandes */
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
            margin-bottom: 20px; /* Ajustado el margen */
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
            margin-right: 15px; /* Ajustado el margen */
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
            font-size: 16px; /* Ajustado el tamaño del título (para consistencia con otros reportes) */
            color: #333;
        }
        .company-info p, .company-info div {
            margin: 2px 0; /* Ajustado el margen */
            font-size: 10px; /* Ajustado el tamaño de la fuente */
            color: black;
        }
        .header-right {
            text-align: right;
            font-size: 10px; /* Ajustado el tamaño de la fuente */
            color: black;
        }

        .report-title {
            text-align: center;
            margin-bottom: 15px; /* Ajustado el margen */
            font-size: 18px; /* Ajustado el tamaño del título principal del reporte */
            color: #333;
            font-weight: bold;
        }

        .table-container {
            margin-top: 15px; /* Ajustado el margen */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px; /* Ajustado para más columnas */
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
            list-style: none;
        }
        li {
            margin-bottom: 1px;
        }

        /* Footer styles - COPIADOS DEL REPORTE DE PRODUCTOS */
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
         /* Para que el número de página funcione con DomPDF */
       
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="logo-container">
                    {{-- Asegúrate de que la ruta de tu logo sea accesible para Dompdf --}}
                    {{-- Usar public_path() para rutas absolutas en PDFs --}}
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
                <p>Fecha de Generación: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</p>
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
                        <th>Fecha Compra</th>
                        <th>Nº Comp.</th>
                        <th>Proveedor</th>
                        <th>Usuario</th>
                        <th>Tipo Comp.</th>
                        <th>Pago</th>
                        <th>Productos Comprados</th>
                        <th>Subtotal</th>
                        <th>Impuesto</th>
                        <th>Total Compra</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($compras as $compra)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($compra->fecha_hora)->format('d/m/Y H:i') }}</td>
                            <td>{{ $compra->numero_comprobante }}</td>
                            {{-- Acceso al nombre del proveedor, ajusta según tu modelo --}}
                            <td>{{ $compra->proveedore->persona->razon_social ?? $compra->proveedore->razon_social ?? 'Proveedor Genérico' }}</td>
                            <td>{{ $compra->user->name ?? 'N/A' }}</td>
                            <td>{{ $compra->comprobante->tipo_comprobante ?? 'N/A' }}</td>
                            <td>{{ $compra->metodo_pago->name ?? 'N/A' }}</td> {{-- Asumiendo que metodo_pago es una relación a un modelo con 'name' --}}
                            <td>
                                <ul>
                                    @if($compra->productos->isNotEmpty())
                                        @foreach($compra->productos as $productoCompra)
                                            <li>
                                                {{ $productoCompra->nombre ?? 'Prod. Desconocido' }}
                                                (Cant: {{ $productoCompra->pivot->cantidad ?? 'N/A' }},
                                                Precio Ud.: ${{ number_format($productoCompra->pivot->precio_compra ?? 0, 2) }},
                                                **Gasto: ${{ number_format(($productoCompra->pivot->cantidad ?? 0) * ($productoCompra->pivot->precio_compra ?? 0), 2) }},**
                                                Venc: {{ \Carbon\Carbon::parse($productoCompra->pivot->fecha_vencimiento)->format('d/m/Y') ?? 'N/A' }})
                                            </li>
                                        @endforeach
                                    @else
                                        <li>No hay productos asociados.</li>
                                    @endif
                                </ul>
                            </td>
                            <td class="text-right">${{ number_format($compra->subtotal, 2) }}</td>
                            <td class="text-right">${{ number_format($compra->impuesto, 2) }}</td>
                            <td class="text-right">${{ number_format($compra->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No se encontraron compras para el período seleccionado.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <th colspan="7" class="text-right">TOTALES DEL PERÍODO:</th>
                        <th class="text-right">${{ number_format($totalSubtotal, 2) }}</th>
                        <th class="text-right">${{ number_format($totalImpuesto, 2) }}</th>
                        <th class="text-right">${{ number_format($totalCompras, 2) }}</th>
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