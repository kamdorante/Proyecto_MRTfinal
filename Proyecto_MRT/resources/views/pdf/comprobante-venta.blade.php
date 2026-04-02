<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Venta</title>
    <style>
        body {
            font-family: Arial, sans-serif; /* Consistente con otros reportes */
            font-size: 10px; /* ¡AJUSTADO: Más compacto para un comprobante! */
            line-height: 1.2; /* Espaciado de línea más compacto */
            width: 80mm; /* Ancho típico de un recibo térmico, ajusta si necesitas un PDF A4 */
            max-width: 600px; /* Para visualización en pantalla si es PDF */
            margin: 0 auto; /* Centrar el comprobante */
            padding: 10px; /* Padding interno */
            /* border: 1px solid #ccc;  Normalmente un recibo no tiene borde físico */
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #ccc; /* Línea de guiones para separación */
        }
        .logo-container {
            width: 80px; /* Tamaño del logo */
            height: 80px;
            margin: 0 auto 5px auto; /* Centrar el logo y margen inferior */
            overflow: hidden;
        }
        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .company-name {
            font-size: 14px; /* Nombre de la empresa un poco más grande */
            font-weight: bold;
            margin-top: 5px;
            margin-bottom: 2px;
        }
        .company-info p, .company-info div {
            margin: 1px 0; /* Márgenes muy reducidos */
            font-size: 9px; /* Fuente más pequeña para info de la empresa */
            color: black;
        }

        .section-title {
            font-weight: bold;
            font-size: 11px;
            margin-top: 8px;
            margin-bottom: 4px;
            text-align: center;
        }

        .client-info, .sale-details {
            margin-bottom: 5px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #ccc;
        }
        .client-info div, .sale-details div {
            margin: 1px 0;
            font-size: 10px;
        }
        .client-info strong, .sale-details strong {
            display: inline-block;
            width: 80px; /* Alinea los dos puntos */
        }

        .Tabla {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .Tabla th, .Tabla td {
            /* border: 1px solid #ddd; Normal en tablas de reporte, pero no en recibos */
            padding: 3px 2px; /* Padding reducido para recibos */
            text-align: left;
            vertical-align: top;
            font-size: 9px; /* Tamaño de fuente para los items */
        }

        .Tabla th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .Tabla .text-right {
            text-align: right;
        }
        .Tabla .text-center {
            text-align: center;
        }

        .totals {
            margin-top: 10px;
            border-top: 1px dashed #ccc;
            padding-top: 5px;
            text-align: right; /* Alinea los totales a la derecha */
        }
        .totals div {
            margin: 1px 0;
            font-size: 10px;
        }
        .totals strong {
            display: inline-block;
            width: 100px; /* Alinea los dos puntos */
        }
        .totals .final-total {
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }

        .footer {
            font-size: 9px;
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dashed #ccc;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo-container">
            <img src="{{ public_path('assets/img/logo_multirepuestos_rt_png.png') }}" alt="Logo Empresa">
        </div>
        <div class="company-name">MULTIREPUESTOS RT 2021 C.A.</div>
        <div class="company-info">
            @if ($empresa)
                <div>RUC Nº: {{ $empresa->ruc }}</div>
                <div>{{ strtoupper($empresa->direccion) }} - {{ strtoupper($empresa->ubicacion) }}</div>
                <div>Teléfono: {{ $empresa->telefono ?? 'N/A' }}</div>
                <div>Correo: {{ $empresa->correo ?? 'N/A' }}</div>
                {{-- No hay línea de Impuesto en la info de la empresa para eliminar aquí --}}
            @else
                <p>Información de la empresa no disponible</p>
            @endif
        </div>
    </div>

    <div class="section-title">
        {{ strtoupper($venta->comprobante->nombre) }} DE VENTA ELECTRONICA
    </div>
    <div style="text-align: center; font-weight: bold; margin-bottom: 10px; font-size: 11px;">
        Nº: {{ $venta->numero_comprobante }}
    </div>

    <div class="client-info">
        <div><strong>Cliente:</strong> {{ strtoupper($venta->cliente->persona->razon_social ?? 'Consumidor Final') }}</div>
        <div><strong>Dirección:</strong> {{ strtoupper($venta->cliente->persona->direccion ?? 'N/A') }}</div>
        <div><strong>{{ strtoupper($venta->cliente->persona->documento->nombre ?? 'Documento') }}:</strong> {{ $venta->cliente->persona->numero_documento ?? 'N/A' }}</div>
    </div>

    <div class="sale-details">
        <div><strong>Fecha:</strong> {{ date("d/m/Y", strtotime($venta->fecha_hora)) }}</div>
        <div><strong>Hora:</strong> {{ date("H:i",strtotime($venta->fecha_hora)) }}</div>
        <div><strong>Cajero:</strong> {{ $venta->user->empleado->razon_social ?? $venta->user->name ?? 'Sistema' }}</div>
    </div>

    <table class="Tabla">
        <thead>
            <tr>
                <th class="text-center">Cant.</th>
                <th>Unidad</th>
                <th>Descripción</th>
                <th class="text-right">P/U</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venta->productos as $detalle)
            <tr>
                <td class="text-center">{{ $detalle->pivot->cantidad }}</td>
                <td>{{ $detalle->presentacione->sigla ?? 'UND' }}</td>
                <td>{{ $detalle->nombre ?? 'Producto Desconocido' }}</td>
                <td class="text-right">{{ number_format($detalle->pivot->precio_venta, 2) }}</td>
                <td class="text-right">{{ number_format($detalle->pivot->cantidad * $detalle->pivot->precio_venta, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div><strong>Subtotal:</strong> {{ number_format($venta->subtotal, 2) }} {{ $empresa->moneda->simbolo ?? '$' }}</div>
        <div><strong>{{ $empresa->abreviatura_impuesto ?? 'IMP' }}:</strong> {{ number_format($venta->impuesto, 2) }} {{ $empresa->moneda->simbolo ?? '$' }}</div>
        <div class="final-total"><strong>Total:</strong> {{ number_format($venta->total, 2) }} {{ $empresa->moneda->simbolo ?? '$' }}</div>
        <div style="margin-top: 5px;"><strong>Pago:</strong> {{ $venta->metodo_pago }}</div>
        <div><strong>Recibido:</strong> {{ number_format($venta->monto_recibido, 2) }} {{ $empresa->moneda->simbolo ?? '$' }}</div>
        <div><strong>Vuelto:</strong> {{ number_format($venta->vuelto_entregado, 2) }} {{ $empresa->moneda->simbolo ?? '$' }}</div>
    </div>

    <div class="footer">
        ¡Gracias por tu compra!
        <br>
        Te esperamos pronto.
    </div>

</body>
</html>