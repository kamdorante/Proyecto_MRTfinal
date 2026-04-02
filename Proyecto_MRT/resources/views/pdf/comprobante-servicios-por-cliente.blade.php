<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Servicios por Cliente</title>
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

        .report-title {
            text-align: center;
            margin-bottom: 15px;
            font-size: 18px;
            color: #333;
            font-weight: bold;
        }

        .filter-info {
            text-align: center;
            font-size: 11px;
            margin-bottom: 10px;
            color: #555;
        }

        .table-container {
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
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
        .client-section {
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            background-color: #f8f8f8;
        }
        .client-header {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #0056b3;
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

        <div class="report-title">
            Reporte de Servicios por Cliente
        </div>

        <div class="filter-info">
            @if($clientName || $numeroDocumento || (isset($tipoDocumentoSeleccionadoNombre) && $tipoDocumentoSeleccionadoNombre))
                <strong>Filtros Aplicados:</strong>
                @if($clientName)
                    Nombre: "{{ $clientName }}"
                @endif
                @if($numeroDocumento)
                    @if($clientName), @endif Nº Doc.: "{{ $numeroDocumento }}"
                @endif
                @if(isset($tipoDocumentoSeleccionadoNombre) && $tipoDocumentoSeleccionadoNombre)
                    @if($clientName || $numeroDocumento), @endif Tipo Doc.: "{{ $tipoDocumentoSeleccionadoNombre }}"
                @endif
            @else
                Mostrando todos los servicios por cliente.
            @endif
        </div>

        <div class="table-container">
            @if($serviciosPorCliente->isEmpty())
                <p class="text-center">No se encontraron clientes o servicios para los criterios de búsqueda.</p>
            @else
                @foreach($serviciosPorCliente as $clienteData)
                    <div class="client-section">
                        <div class="client-header">
                            Cliente: {{ $clienteData['razon_social'] }}
                            @if($clienteData['numero_documento'] !== 'N/A')
                                ({{ $clienteData['tipo_documento'] ?? 'Documento' }}: {{ $clienteData['numero_documento'] }})
                            @endif
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID Servicio</th>
                                    <th>Nombre Servicio</th>
                                    <th>Fecha Asignación</th>
                                    <th>Descripción Asignación</th>
                                    <th>Vehículo (Placa)</th>
                                    <th>Vehículo (Modelo)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clienteData['servicios'] as $servicio)
                                    <tr>
                                        <td>{{ $servicio['id'] }}</td>
                                        <td>{{ $servicio['nombre'] }}</td>
                                        <td>{{ \Carbon\Carbon::parse($servicio['fecha_asignacion'])->format('d/m/Y') }}</td>
                                        <td>{{ $servicio['descripcion_asignacion'] ?? 'N/A' }}</td>
                                        <td>{{ $servicio['vehiculo']['placa'] ?? 'N/A' }}</td>
                                        <td>{{ $servicio['vehiculo']['modelo'] ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No se encontraron servicios asignados a este cliente.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endforeach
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
