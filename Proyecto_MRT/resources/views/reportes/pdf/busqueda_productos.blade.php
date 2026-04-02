<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Búsqueda de Productos</title>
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
            margin-bottom: 20px; /* Ajustado */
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
            margin-right: 15px; /* Ajustado */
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
            font-size: 16px; /* Ajustado */
            color: #333;
        }
        .company-info p, .company-info div {
            margin: 2px 0; /* Ajustado */
            font-size: 10px; /* Ajustado */
            color: black;
        }
        .header-right {
            text-align: right;
            font-size: 10px; /* Ajustado */
            color: black;
        }

        .report-main-title { /* Nuevo estilo para el título principal del reporte */
            font-size: 18px;
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            color: #333;
        }

        .search-info { /* Para el término de búsqueda y la fecha de generación */
            font-size: 11px;
            text-align: center;
            margin-bottom: 5px;
            color: #555;
        }

        .table-container {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px; /* Fuente más pequeña para la tabla de productos */
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-radius: 5px;
            overflow: hidden;
            border: 1px solid #ddd;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 5px; /* Padding reducido para celdas */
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
            width: 250px; /* ¡AJUSTADO: Ancho de la línea de firma más grande! */
            margin: 15px auto 5px auto; /* ¡AJUSTADO: Más margen superior para separarla! */
            border-top: 1px solid #888; /* Línea para la firma */
            padding-top: 8px; /* ¡AJUSTADO: Espacio para el texto de la firma más grande! */
            font-size: 11px; /* ¡AJUSTADO: Fuente de la firma más grande! */
            color: #555;
        }
        /* Para que el número de página funcione con DomPDF */
        .page-number::after {
            content: counter(page);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="logo-container">
                    {{-- ASEGÚRATE DE QUE LA RUTA DEL LOGO SEA ACCESIBLE POR DOMPDF --}}
                    {{-- Si el logo está en public/assets/img/, esta ruta es correcta --}}
                    <img src="{{ public_path('assets/img/logo_multirepuestos_rt_png.png') }}" alt="Logo Empresa">
                </div>
                <div class="company-info">
                    <h1>MULTIREPUESTOS RT 2021 C.A.</h1> {{-- ¡NOMBRE DE TU EMPRESA AQUI! --}}
                    @if ($empresa)
                        <div>RUC Nº: {{$empresa->ruc}}</div>
                        <div>{{strtoupper($empresa->direccion)}} - {{strtoupper($empresa->ubicacion)}}</div>
                    @else
                        <p>Información de la empresa no disponible</p>
                    @endif
                </div>
            </div>
            <div class="header-right">
                <p>Fecha: {{ date('d-m-Y') }}</p>
            </div>
        </div>

        <div class="report-main-title">
            Reporte de Búsqueda General de Productos
        </div>

        <p class="search-info">Término de búsqueda: "{{ $query ?? 'Ninguno' }}"</p>
        <p class="search-info">Fecha de Generación: {{ now()->format('d/m/Y H:i:s') }}</p>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Categoría</th>
                        <th>Presentación</th>
                        <th>Stock</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $producto)
                        <tr>
                            <td>{{ $producto->codigo }}</td>
                            <td>{{ $producto->nombre }}</td>
                            <td>{{ Str::limit($producto->descripcion, 50) }}</td> {{-- Limita la descripción para no alargar la tabla --}}
                            <td>${{ number_format($producto->precio, 2) }}</td>
                            <td>{{ $producto->marca_nombre ?? 'N/A' }}</td>
                            <td>{{ $producto->modelo_nombre ?? 'N/A' }}</td>
                            <td>{{ $producto->categoria_nombre ?? 'N/A' }}</td>
                            <td>{{ $producto->presentacion_sigla ?? 'N/A' }}</td>
                            <td>{{ $producto->inventario->stock ?? '0' }}</td> {{-- Usar stock si está disponible --}}
                            <td>{{ $producto->inventario->ubicacione->nombre ?? 'Sin Ubicación' }}</td>
                            <td>{{ $producto->estado == 1 ? 'Activo' : 'Inactivo' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">No se encontraron productos con los criterios de búsqueda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pie de página con firma y paginación --}}
        <div class="footer">
            <div class="signature-line">
                Firma del Gerente
            </div>
            Página <span class="page-number"></span>
        </div>
    </div>
</body>
</html>