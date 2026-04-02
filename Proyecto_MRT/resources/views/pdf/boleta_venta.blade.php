<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta de Venta - {{ $venta->numero_comprobante }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px; /* Tamaño de fuente similar al reporte de compras */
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
            width: 80px; /* Tamaño del logo */
            height: 80px; /* Tamaño del logo */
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
            font-size: 16px; /* Tamaño del título de empresa */
            color: #333;
        }
        .company-info p, .company-info div {
            margin: 2px 0;
            font-size: 10px; /* Tamaño de fuente para info de empresa */
            color: black;
        }
        .header-right {
            text-align: right;
            font-size: 10px;
            color: black;
        }

        .report-title {
            text-align: center;
            margin-bottom: 15px;
            font-size: 18px; /* Título principal del reporte */
            color: #333;
            font-weight: bold;
        }

        .details-section {
            margin-bottom: 15px;
            font-size: 11px; /* Tamaño de fuente para detalles de la boleta */
            line-height: 1.4;
            display: flex;
            justify-content: space-between; /* Para alinear detalles a la izquierda y derecha */
        }
        .details-left, .details-right {
            width: 48%; /* Ajusta el ancho para dos columnas */
        }
        .details-section p {
            margin: 2px 0;
        }

        .table-container {
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px; /* Tamaño de fuente para la tabla de productos */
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
        ul {
            padding-left: 10px;
            margin: 0;
            list-style: none;
        }
        li {
            margin-bottom: 1px;
        }

        /* Footer styles - Removido el "position: fixed" para que no haya pie de página fijo si se desea eliminar paginación y firma */
        .footer {
            /* Eliminamos 'position: fixed', 'bottom', 'left', 'right', 'width' */
            text-align: center;
            font-size: 9px;
            color: #555;
            padding-top: 20px; /* Espacio para el contenido final */
            margin-top: 30px; /* Margen superior para el footer si es estático */
        }
        /* Ocultar elementos de firma y paginación si no se quieren */
        .signature-line, .page-info {
            display: none; /* Oculta completamente estos elementos */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="logo-container">
                    {{-- ASEGÚRATE DE QUE LA RUTA DEL LOGO SEA ACCESIBLE POR DOMPDF --}}
                    {{-- Usamos $empresa->logo si está disponible, si no, una ruta por defecto --}}
                    @if(isset($empresa) && $empresa->logo)
                        <img src="{{ public_path('storage/' . $empresa->logo) }}" alt="Logo Empresa">
                    @else
                        {{-- Ruta de logo por defecto si no hay logo en la DB o $empresa es null --}}
                        <img src="{{ public_path('assets/img/logo_multirepuestos_rt_png.png') }}" alt="Logo Empresa Por Defecto">
                    @endif
                </div>
                <div class="company-info">
                    {{-- Nombre de la empresa fijo según tu solicitud --}}
                    <h1>MULTIREPUESTOS RT 2021 C.A.</h1>
                    {{-- Información de la empresa (RUC, Dirección, etc.) sigue siendo dinámica si $empresa está disponible --}}
                    @if (isset($empresa))
                        <div>RUC Nº: {{ $empresa->ruc ?? 'N/A' }}</div>
                        <div>{{ strtoupper($empresa->direccion ?? 'N/A') }} - {{ strtoupper($empresa->ubicacion ?? 'N/A') }}</div>
                        <div>Teléfono: {{ $empresa->telefono ?? 'N/A' }} | Email: {{ $empresa->correo ?? 'N/A' }}</div>
                        {{-- La línea del impuesto se ha eliminado por tu solicitud --}}
                    @else
                        <p>Información detallada de la empresa no disponible.</p>
                    @endif
                </div>
            </div>
            <div class="header-right">
                <p>Fecha de Generación: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</p>
                <p>Generado por: {{ $venta->user->name ?? 'Sistema' }}</p> {{-- Muestra el usuario que generó la venta --}}
            </div>
        </div>

        <div class="report-title">
            BOLETA DE VENTA N°: {{ $venta->numero_comprobante }}
        </div>

        <div class="details-section">
            <div class="details-left">
                <p><strong>Cliente:</strong> {{ $venta->cliente->persona->nombre_apellido ?? $venta->cliente->razon_social ?? 'Consumidor Final' }}</p>
                <p><strong>Documento:</strong> {{ $venta->cliente->persona->documento->nombre ?? 'N/A' }}: {{ $venta->cliente->persona->numero_documento ?? 'N/A' }}</p>
                <p><strong>Dirección:</strong> {{ $venta->cliente->persona->direccion ?? 'N/A' }}</p>
            </div>
            <div class="details-right">
                <p><strong>Fecha Venta:</strong> {{ \Carbon\Carbon::parse($venta->fecha_hora)->format('d/m/Y') }}</p>
                <p><strong>Hora Venta:</strong> {{ \Carbon\Carbon::parse($venta->fecha_hora)->format('h:i A') }}</p>
                <p><strong>Cajero:</strong> {{ $venta->user->empleado->persona->nombre_apellido ?? $venta->user->name ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 10%;">Cant.</th>
                        <th style="width: 50%;">Descripción</th>
                        <th style="width: 15%;" class="text-right">P. Unit.</th>
                        <th style="width: 25%;" class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($venta->productos as $producto)
                        <tr>
                            <td class="text-center">{{ $producto->pivot->cantidad }}</td>
                            <td>
                                {{ $producto->nombre }}
                                @if($producto->presentacione) ({{ $producto->presentacione->sigla }}) @endif
                            </td>
                            <td class="text-right">${{ number_format($producto->pivot->precio_venta, 2) }}</td>
                            <td class="text-right">${{ number_format($producto->pivot->cantidad * $producto->pivot->precio_venta, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No hay productos en esta boleta.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Subtotal:</th>
                        <td class="text-right">${{ number_format($venta->subtotal, 2) }}</td>
                    </tr>
                    {{-- Eliminamos la fila de impuesto --}}
                    <tr class="total-row">
                        <th colspan="3" class="text-right">TOTAL A PAGAR:</th>
                        <td class="text-right">${{ number_format($venta->total, 2) }}</td>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-right">Método de Pago:</th>
                        <td class="text-right">{{ $venta->metodo_pago }}</td>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-right">Monto Recibido:</th>
                        <td class="text-right">${{ number_format($venta->monto_recibido, 2) }}</td>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-right">Vuelto Entregado:</th>
                        <td class="text-right">${{ number_format($venta->vuelto_entregado, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="footer">
            <p>¡Gracias por su compra!</p>
            {{-- La línea de firma y la paginación se han eliminado por tu solicitud --}}
        </div>
    </div>
</body>
</html>