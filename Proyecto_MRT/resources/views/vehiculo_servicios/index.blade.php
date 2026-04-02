@extends('layouts.app')

@section('title', 'Reporte de Servicios por Vehículo')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Reporte de Servicios por Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Reporte de Servicios por Vehículo</li>
    </ol>

    <div class="mb-3">
        {{-- Formulario de búsqueda por placa del vehículo --}}
        <form action="{{ route('reportes.vehiculoServicios.index') }}" method="GET">
            <div class="row gy-2">
                <div class="col-sm-8 d-flex align-items-center">
                    <label for="vehicle_plate" class="col-form-label text-center me-2">Placa del Vehículo:</label>
                    <input type="text" class="form-control" id="vehicle_plate" name="vehicle_plate" value="{{ $vehiclePlate ?? '' }}" placeholder="Ingrese la placa del vehículo">
                </div>
                <div class="col-sm-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-dark me-2">Buscar</button>

        

                    {{-- Botón para generar el reporte PDF --}}
                    @if($busquedaRealizada)
                        <a type="button" class="btn btn-secondary"
                            href="{{ route('reportes.vehiculoServicios.pdf', ['vehicle_plate' => $vehiclePlate ?? '']) }}" target="_blank">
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
        @if ($serviciosPorVehiculo->isEmpty())
            <p class="text-center my-5">No se encontraron vehículos o servicios para la placa "{{ $vehiclePlate }}" en el sistema.</p>
        @else
            @foreach($serviciosPorVehiculo as $vehiculoData)
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            Vehículo: {{ $vehiculoData['placa'] }} (Modelo: {{ $vehiculoData['modelo_nombre'] }})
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
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($vehiculoData['servicios_asociados'] as $servicio)
                                        <tr>
                                            <td>{{ $servicio['id'] }}</td>
                                            <td>{{ $servicio['nombre_servicio'] }}</td>
                                            <td>{{ \Carbon\Carbon::parse($servicio['fecha_asignacion'])->format('d/m/Y') }}</td>
                                            <td>{{ $servicio['descripcion_asignacion'] ?? 'N/A' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">No se encontraron servicios asociados a este vehículo.</td>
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
        <p class="text-center my-5">Ingrese la placa de un vehículo y haga clic en "Buscar" para ver los servicios que se le han realizado.</p>
    @endif

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
@endpush
