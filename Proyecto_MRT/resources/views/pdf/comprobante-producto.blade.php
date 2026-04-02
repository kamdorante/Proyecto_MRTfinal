<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Productos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px; /* ¡AJUSTADO: Consistente con otros reportes! */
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
            width: 80px; /* Ya estaba correcto */
            height: 80px; /* Ya estaba correcto */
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
            font-size: 16px; /* ¡AJUSTADO: Consistente con otros reportes! */
            color: #333;
        }
        .company-info p, .company-info div {
            margin: 2px 0; /* Ajustado para consistencia */
            font-size: 10px; /* ¡AJUSTADO: Consistente con otros reportes! */
            color: black;
        }
        .header-right {
            text-align: right;
            font-size: 10px; /* ¡AJUSTADO: Consistente con otros reportes! */
            color: black;
        }
        .header-right p {
            margin: 2px 0; /* Ajustado el margen de los párrafos en el header-right */
        }

        .report-title {
            text-align: center;
            margin-bottom: 15px; /* Ajustado para consistencia */
            font-size: 18px; /* Mantenido para títulos de reporte */
            color: #333;
            font-weight: bold;
        }

        .table-container {
            margin-top: 15px; /* Ajustado para consistencia */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px; /* ¡AJUSTADO: Consistente con otros reportes! */
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-radius: 5px;
            overflow: hidden; /* Asegura que los bordes redondeados se apliquen */
            border: 1px solid #ddd;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 5px; /* ¡AJUSTADO: Consistente con otros reportes! */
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
            text-align: right; /* Añadido por si se necesita para precios/cantidades */
        }
        .img-product-container {
            width: 50px; /* Tamaño del thumbnail del producto */
            height: 50px;
            overflow: hidden;
            border-radius: 3px;
            display: inline-block; /* Para centrar si es necesario */
            vertical-align: middle;
            margin: auto; /* Para centrar la imagen dentro de la celda */
        }
        .img-product-container img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Recorta la imagen para que llene el contenedor */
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
                    <img src="{{ public_path('assets/img/logo_multirepuestos_rt_png.png') }}" alt="Logo Empresa">
                </div>
                <div class="company-info">
                    <h1>MULTIREPUESTOS RT 2021 C.A.</h1> {{-- ¡NOMBRE DE TU EMPRESA AQUI! --}}
                    @if ($empresa)
                        <div>RUC Nº: {{ $empresa->ruc }}</div>
                        <div>{{ strtoupper($empresa->direccion) }} - {{ strtoupper($empresa->ubicacion) }}</div>
                        <div>Teléfono: {{ $empresa->telefono ?? 'N/A' }} | Email: {{ $empresa->correo ?? 'N/A' }}</div> {{-- Añadido si aplica --}}
                        <div>Impuesto: {{ $empresa->porcentaje_impuesto ?? 'N/A' }}% ({{ $empresa->abreviatura_impuesto ?? 'N/A' }})</div> {{-- Añadido si aplica --}}
                    @else
                        <p>Información de la empresa no disponible</p>
                    @endif
                </div>
            </div>
            <div class="header-right">
                <p>Fecha de Generación: {{ date('d-m-Y') }}</p>
                <p>Hora de Generación: {{ \Carbon\Carbon::now()->format('H:i:s') }}</p>
                <p>Generado por: {{ auth()->user()->name ?? 'Sistema' }}</p>
            </div>
        </div>

        <div class="report-title">
            Reporte de Productos
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Marca</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Imagen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $item)
                        <tr>
                            <td>{{ $item->codigo }}</td>
                            <td>{{ $item->nombre }}</td>
                            <td>{{ $item->descripcion ?? 'No posee descripción' }}</td>
                            <td>{{ $item->precio ?? 'No aperturado' }}</td>
                            <td>{{ $item->marca->caracteristica->nombre ?? 'N/A' }}</td>
                            <td>{{ $item->categoria->caracteristica->nombre ?? 'N/A' }}</td>
                            <td>
                                @if ($item->estado == 1)
                                    Activo
                                @else
                                    Desactivado
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($item->img_path)
                                    <div class="img-product-container">
                                        {{-- Asegúrate de que $item->img_path sea la ruta relativa a public --}}
                                        <img src="{{ public_path($item->img_path) }}" alt="{{ $item->nombre }}">
                                    </div>
                                @else
                                    Sin imagen
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No hay productos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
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