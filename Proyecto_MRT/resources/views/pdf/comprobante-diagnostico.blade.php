<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Diagnóstico #{{ $diagnostico->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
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
            width: 80px;
            height: 80px;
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
            font-size: 16px;
            color: #333;
        }
        .company-info p, .company-info div {
            margin: 2px 0;
            font-size: 10px;
            color: black;
        }
        .header-right {
            text-align: right;
            font-size: 10px;
            color: black;
        }
        .header-right p {
            margin: 2px 0;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 8px;
            color: #0056b3;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }

        /* Nuevos estilos para las tablas de detalles */
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .detail-table th, .detail-table td {
            padding: 3px 5px;
            vertical-align: top;
            line-height: 1.4;
            border-bottom: 1px solid #eee; /* Solo borde inferior para mantener un estilo limpio */
        }
        .detail-table th {
            font-weight: bold;
            width: 30%; /* Ajusta el ancho de las etiquetas */
            color: #555;
            text-align: left;
            background-color: #f9f9f9; /* Fondo suave para las etiquetas */
        }
        .detail-table td {
            width: 70%; /* Ajusta el ancho de los valores */
            /* Aplicar para que el texto largo se ajuste y respete saltos de línea */
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .detail-table tr:last-child th, .detail-table tr:last-child td {
            border-bottom: none; /* Eliminar el borde inferior de la última fila */
        }


        table { /* Estilos para tablas de datos como la de servicios sugeridos */
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            margin-top: 10px;
            margin-bottom: 15px;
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

        /* Estilos específicos para la sección de recepción en el PDF (añadidos para esta vista) */
        .reception-details-section {
            background-color: #f8f9fa; /* Un fondo ligeramente diferente */
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #e9ecef;
            margin-top: 15px;
            margin-bottom: 15px;
        }
        .reception-details-section .section-subtitle {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #6c757d;
        }
        .list-group-pdf {
            padding-left: 0;
            list-style: none;
        }
        .list-group-item-pdf {
            border: 1px solid #e0e0e0;
            padding: 5px;
            margin-bottom: 3px;
            border-radius: 3px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .list-group-item-pdf:nth-child(odd) {
            background-color: #fdfdfd;
        }
        .list-group-item-pdf span {
            font-weight: bold;
            color: #dc3545; /* Color rojo para precios */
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
                    {{-- Asegúrate de que la ruta a tu logo es correcta --}}
                    <img src="{{ public_path('assets/img/logo_multirepuestos_rt_png.png') }}" alt="Logo Empresa">
                </div>
                <div class="company-info">
                    <h1>MULTIREPUESTOS RT 2021 C.A.</h1>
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

        <h2 class="section-title text-center">Detalle de Diagnóstico #{{ $diagnostico->id }}</h2>

        <table class="detail-table">
            <tbody>
                <tr>
                    <th>Fecha y Hora de Diagnóstico:</th>
                    <td>{{ \Carbon\Carbon::parse($diagnostico->fecha_diagnostico)->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Empleado Responsable:</th>
                    <td>{{ $diagnostico->empleado->user->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Kilometraje Actual:</th>
                    <td>{{ number_format($diagnostico->kilometraje_actual) }} km</td>
                </tr>
                <tr>
                    <th>Estado del Diagnóstico:</th>
                    <td>
                        @if ($diagnostico->estado == 1)
                            Pendiente
                        @elseif ($diagnostico->estado == 2)
                            Completado
                        @elseif ($diagnostico->estado == 0)
                            Cancelado
                        @else
                            Desconocido
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Aprobación del Cliente:</th>
                    <td>{{ $diagnostico->respuesta_cliente ?? 'No especificado' }}</td>
                </tr>
                <tr>
                    <th>Fecha de Creación (Registro):</th>
                    <td>{{ \Carbon\Carbon::parse($diagnostico->created_at)->format('d/m/Y H:i') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="section-title">Observaciones y Diagnóstico</div>
        <table class="detail-table">
            <tbody>
                <tr>
                    <th>Observaciones del Mecánico:</th>
                    <td>{{ $diagnostico->observaciones_mecanico ?? 'Sin observaciones.' }}</td>
                </tr>
                <tr>
                    <th>Diagnóstico Detallado:</th>
                    <td>{{ $diagnostico->diagnostico_detallado ?? 'Sin diagnóstico detallado.' }}</td>
                </tr>
                <tr>
                    <th>Acciones o Servicios Propuestos:</th>
                    <td>{{ $diagnostico->acciones_propuestas ?? 'No se propusieron acciones o servicios.' }}</td>
                </tr>
            </tbody>
        </table>

        <h3 class="section-title">Información del Vehículo y Cliente</h3>
        <table class="detail-table">
            <tbody>
                <tr>
                    <th>Placa del Vehículo:</th>
                    <td>{{ $diagnostico->recepcionVehiculo->vehiculo->placa ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Modelo del Vehículo:</th>
                    <td>{{ $diagnostico->recepcionVehiculo->vehiculo->modelo->nombre ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Marca del Vehículo:</th>
                    <td>{{ $diagnostico->recepcionVehiculo->vehiculo->marca->caracteristica->nombre ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Cliente:</th>
                    <td>{{ $diagnostico->recepcionVehiculo->cliente->persona->razon_social ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Documento Cliente:</th>
                    <td>
                        @if($diagnostico->recepcionVehiculo->cliente->persona->documento)
                            {{ $diagnostico->recepcionVehiculo->cliente->persona->documento->nombre ?? 'N/A' }}: {{ $diagnostico->recepcionVehiculo->cliente->persona->numero_documento ?? 'N/A' }}
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- Sección de Detalles de la Recepción del Vehículo (incluye servicios solicitados) --}}
        <h3 class="section-title">Detalles de la Recepción de Vehículo</h3>
        <div class="reception-details-section">
            <table class="detail-table">
                <tbody>
                    <tr>
                        <th>Fecha de Recepción:</th>
                        <td>{{ \Carbon\Carbon::parse($diagnostico->recepcionVehiculo->fecha_recepcion)->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Observaciones Iniciales:</th>
                        <td>{{ $diagnostico->recepcionVehiculo->observaciones ?? 'Sin observaciones iniciales.' }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="section-subtitle">Servicios Solicitados en Recepción:</div>
            @if ($diagnostico->recepcionVehiculo->servicios->isNotEmpty())
                <ul class="list-group-pdf">
                    @foreach ($diagnostico->recepcionVehiculo->servicios as $servicioRecepcion)
                        <li class="list-group-item-pdf">
                            {{ $servicioRecepcion->nombre }}
                            <span>${{ number_format($servicioRecepcion->precio_estimado, 2, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>No se registraron servicios solicitados en esta recepción.</p>
            @endif
        </div>

        <h3 class="section-title">Servicios Sugeridos por el Diagnóstico</h3>
        @if($diagnostico->serviciosRecomendados->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>ID Servicio</th>
                        <th>Nombre del Servicio</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($diagnostico->serviciosRecomendados as $servicio)
                        <tr>
                            <td>{{ $servicio->id }}</td>
                            <td>{{ $servicio->nombre }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No se sugirieron servicios en este diagnóstico.</p>
        @endif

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
