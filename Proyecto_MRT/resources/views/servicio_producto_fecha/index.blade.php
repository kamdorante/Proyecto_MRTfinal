@extends('layouts.app')

@section('title', 'Reporte de Servicios y Productos por Fecha')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Reporte de Venta de Servicio</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Reporte de Servicios y Productos por Fecha</li>
    </ol>

    <div class="mb-3">
        {{-- Formulario de búsqueda por rango de fechas --}}
        <form action="{{ route('reportes.servicioProductoFecha.index') }}" method="GET">
            <div class="row gy-2">
                <div class="col-sm-4 d-flex align-items-center">
                    <label for="fecha_inicio" class="col-form-label text-center me-2">Fecha Inicio:</label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="{{ $fechaInicio ?? '' }}">
                </div>
                <div class="col-sm-4 d-flex align-items-center">
                    <label for="fecha_fin" class="col-form-label text-center me-2">Fecha Fin:</label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="{{ $fechaFin ?? '' }}">
                </div>
                <div class="col-sm-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-dark me-2">Buscar</button>

                    

                    {{-- Botón para generar el reporte PDF --}}
                    @if($busquedaRealizada)
                        <a type="button" class="btn btn-secondary"
                            href="{{ route('reportes.servicioProductoFecha.pdf', ['fecha_inicio' => $fechaInicio ?? '', 'fecha_fin' => $fechaFin ?? '']) }}" target="_blank">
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
        @if ($asignacionesConDetalle->isEmpty())
            <p class="text-center my-5">No se encontraron servicios o productos para el rango de fechas especificado.</p>
        @else
            @foreach($asignacionesConDetalle as $detalle)
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            Asignación ID: {{ $detalle['id'] }} - Código: {{ $detalle['codigo'] }} - Fecha: {{ \Carbon\Carbon::parse($detalle['fecha_asignacion'])->format('d/m/Y') }}
                            <br>
                            Empleado: {{ $detalle['empleado_nombre'] }} - Vehículo: {{ $detalle['vehiculo_placa'] }} ({{ $detalle['vehiculo_modelo'] }})
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($detalle['descripcion_asignacion'] != 'N/A')
                            <p><strong>Descripción de Asignación:</strong> {{ $detalle['descripcion_asignacion'] }}</p>
                        @endif

                        @if($detalle['servicios_asociados']->isNotEmpty())
                            <h6>Servicios Realizados:</h6>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered fs-6 mb-3">
                                    <thead>
                                        <tr>
                                            <th>ID Servicio</th>
                                            <th>Nombre Servicio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($detalle['servicios_asociados'] as $servicio)
                                            <tr>
                                                <td>{{ $servicio['id'] }}</td>
                                                <td>{{ $servicio['nombre'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p>No hay servicios asociados a esta asignación.</p>
                        @endif

                        @if($detalle['productos_asociados']->isNotEmpty())
                            <h6>Productos Utilizados:</h6>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered fs-6">
                                    <thead>
                                        <tr>
                                            <th>ID Producto</th>
                                            <th>Nombre Producto</th>
                                            <th>Cantidad</th>
                                            <th>Precio Unitario</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($detalle['productos_asociados'] as $producto)
                                            <tr>
                                                <td>{{ $producto['id'] }}</td>
                                                <td>{{ $producto['nombre'] }}</td>
                                                <td>{{ $producto['cantidad'] }}</td>
                                                <td>{{ number_format((float)$producto['precio'], 2, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p>No hay productos asociados a esta asignación.</p>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    @else
        <p class="text-center my-5">Seleccione un rango de fechas y haga clic en "Buscar" para ver los servicios y productos realizados.</p>
    @endif

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fechaInicioInput = document.getElementById('fecha_inicio');
        const fechaFinInput = document.getElementById('fecha_fin');

        // Función para actualizar el atributo 'min' de fecha_fin
        function updateFechaFinMin() {
            if (fechaInicioInput.value) {
                fechaFinInput.min = fechaInicioInput.value;
                // Si la fecha de fin actual es anterior a la nueva fecha de inicio, resetearla
                if (fechaFinInput.value && fechaFinInput.value < fechaInicioInput.value) {
                    fechaFinInput.value = fechaInicioInput.value;
                }
            } else {
                // Si no hay fecha de inicio, no hay restricción mínima en fecha de fin
                fechaFinInput.min = '';
            }
        }

        // Ejecutar al cargar la página por si ya hay valores precargados
        updateFechaFinMin();

        // Escuchar cambios en la fecha de inicio
        fechaInicioInput.addEventListener('change', updateFechaFinMin);
    });
</script>
@endpush
