<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Kardex</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px; /* Tamaño de fuente general para el cuerpo */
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
            display: flex; /* Para alinear el logo y el texto del encabezado */
            align-items: center; /* Centrar verticalmente los elementos */
            justify-content: space-between; /* Espacio entre el bloque de logo/empresa y la fecha */
            margin-bottom: 20px; /* Ajustado para consistencia */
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
            margin-right: 15px; /* Ajustado para consistencia */
            border-radius: 5px; /* Bordes ligeramente redondeados para el logo */
            overflow: hidden; /* Asegura que la imagen se ajuste */
        }
        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* Asegura que la imagen se ajuste dentro del contenedor sin recortarse */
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

        .report-title {
            text-align: center;
            margin-bottom: 15px; /* Ajustado para consistencia */
            font-size: 18px;
            color: #333;
            font-weight: bold;
        }

        .product-info {
            margin-bottom: 20px;
            border: 1px solid #eee;
            padding: 10px;
            background-color: #f9f9f9;
            font-size: 10px; /* Ajustado para consistencia */
        }
        .product-info h3 {
            margin-top: 0;
            margin-bottom: 5px;
            font-size: 12px;
            color: #333;
        }
        .product-info p {
            margin: 2px 0;
            font-size: 10px;
        }

        .table-container {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px; /* Ajustado para consistencia */
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-radius: 5px;
            overflow: hidden;
            border: 1px solid #ddd;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 5px; /* Ajustado para consistencia */
            text-align: left;
            vertical-align: top; /* Alineación vertical para el contenido de la celda */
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
        /* Estos estilos no se usarán en este reporte, pero los mantengo por si acaso */
        .img-product-container {
            width: 50px;
            height: 50px;
            overflow: hidden;
            border-radius: 3px;
            display: inline-block;
            vertical-align: middle;
            margin: auto;
        }
        .img-product-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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
                    <img src="{{ public_path('assets/img/logo_multirepuestos_rt_png.png') }}" alt="Logo Empresa">
                </div>
                <div class="company-info">
                    <h1>MULTIREPUESTOS RT 2021 C.A.</h1> {{-- ¡NOMBRE DE TU EMPRESA AQUI! --}}
                    @if ($empresa)
                        <div>RUC Nº: {{ $empresa->ruc }}</div>
                        <div>{{ strtoupper($empresa->direccion) }} - {{ strtoupper($empresa->ubicacion) }}</div>
                    @else
                        <p>Información de la empresa no disponible</p>
                    @endif
                </div>
            </div>
            <div class="header-right">
                <p>Fecha: {{ date('d-m-Y') }}</p>
                <p>Hora: {{ \Carbon\Carbon::now()->format('H:i:s') }}</p>
                <p>Generado por: {{ auth()->user()->name ?? 'Sistema' }}</p>
            </div>
        </div>

        <div class="report-title">
            Reporte de Kardex
        </div>

        @if($producto)
            <div class="product-info">
                <h3>Producto: {{ $producto->nombre }}</h3>
                <p>Código: {{ $producto->codigo }}</p>
                <p>Descripción: {{ $producto->descripcion }}</p>
            </div>
        @endif

        <div class="table-container">
            @if($kardex->count())
                <table>
                    <thead>
                        <tr>
                            <th>Fecha y Hora</th>
                            <th>Transacción</th>
                            <th>Descripción</th>
                            <th>Entrada</th>
                            <th>Salida</th>
                            <th>Stock</th>
                            <th>Costo Unitario</th>
                            <th>Costo Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kardex as $item)
                            <tr>
                                <td>{{ $item->created_at->format('Y-m-d H:i:s') }}</td>
                                <td>{{ $item->tipo_transaccion }}</td>
                                <td>{{ $item->descripcion_transaccion }}</td>
                                <td>{{ $item->entrada }}</td>
                                <td>{{ $item->salida }}</td>
                                <td>{{ $item->saldo }}</td>
                                <td>{{ $item->costo_unitario }}</td>
                                <td>{{ $item->costo_total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="text-align: center;">No hay movimientos de kardex para este producto.</p>
            @endif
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