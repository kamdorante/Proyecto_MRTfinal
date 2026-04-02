@extends('layouts.app')

@section('title', 'Reporte de Servicios por Cliente')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Reporte de Servicios por Cliente</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Reporte de Servicios por Cliente</li>
    </ol>

    <div class="mb-3">
        {{-- Formulario de búsqueda por nombre de cliente y número de documento --}}
        <form action="{{ route('reportes.clienteServicios.index') }}" method="GET">
            <div class="row gy-2">
                <div class="col-sm-6 d-flex align-items-center"> {{-- Ajustado a col-sm-6 --}}
                    <label for="client_name" class="col-form-label text-center me-2">Nombre Cliente:</label>
                    <input type="text" class="form-control" id="client_name" name="client_name" value="{{ $clientName ?? '' }}" placeholder="Nombre o Razón Social">
                </div>
                <div class="col-sm-6 d-flex align-items-center"> {{-- Ajustado a col-sm-6 --}}
                    <label for="numero_documento" class="col-form-label text-center me-2">Nº Documento:</label>
                    <input type="text" class="form-control" id="numero_documento" name="numero_documento" value="{{ $numeroDocumento ?? '' }}" placeholder="Número de Cédula/RUC">
                </div>
                {{-- Se ha eliminado el campo de selección de Tipo de Documento aquí --}}
                <div class="col-12 d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-dark me-2">Buscar</button>

                   

                    {{-- Botón para generar el reporte PDF --}}
                    @if($busquedaRealizada)
                        <a type="button" class="btn btn-secondary"
                            href="{{ route('reportes.clienteServicios.pdf', ['client_name' => $clientName ?? '', 'numero_documento' => $numeroDocumento ?? '']) }}" target="_blank"> {{-- Eliminado documento_id --}}
                            Reporte 
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <br>

    {{-- Mensajes de error de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>¡Error!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabla de resultados del reporte --}}
    @if ($busquedaRealizada)
        @if ($serviciosPorCliente->isEmpty())
            <p class="text-center my-5">No se encontraron clientes o servicios para los criterios de búsqueda.</p>
        @else
            @foreach($serviciosPorCliente as $clienteData)
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            Cliente: {{ $clienteData['razon_social'] }}
                            @if($clienteData['numero_documento'] !== 'N/A')
                                ({{ $clienteData['tipo_documento'] ?? 'Documento' }}: {{ $clienteData['numero_documento'] }})
                            @endif
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered fs-6">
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
                    </div>
                </div>
            @endforeach
        @endif
    @else
        <p class="text-center my-5">Ingrese el nombre o número de documento de un cliente y haga clic en "Buscar" para ver sus servicios realizados.</p> {{-- Mensaje actualizado --}}
    @endif

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
@endpush
