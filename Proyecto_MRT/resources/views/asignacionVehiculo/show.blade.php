@extends('layouts.app')

@section('title', 'Detalle de Asignación de Servicio a Vehículo')

@push('css')
<style>
    /* Estilos generales para un mejor aspecto */
    .card-header {
        background-color: #343a40;
        color: #fff;
        font-weight: bold;
    }

    .form-label-static {
        font-weight: 600;
        color: #343a40;
        margin-bottom: 0.25rem; /* Pequeño margen para separar de los valores */
    }

    .info-value {
        background-color: #e9ecef;
        padding: 0.5rem 0.75rem;
        border-radius: 0.25rem;
        border: 1px solid #ced4da;
        margin-bottom: 1rem; /* Espacio entre cada par etiqueta-valor */
        color: #212529; /* Color de texto estándar */
    }

    .info-textarea {
        background-color: #e9ecef;
        padding: 0.75rem;
        border-radius: 0.25rem;
        border: 1px solid #ced4da;
        margin-bottom: 1rem;
        white-space: pre-wrap; /* Mantiene saltos de línea y espacios */
        word-wrap: break-word; /* Rompe palabras largas para evitar desbordamiento */
        min-height: 80px; /* Altura mínima para textareas */
        overflow-y: auto; /* Permite scroll si el contenido es largo */
    }

    .list-group-item {
        background-color: transparent;
        border-color: #dee2e6;
    }
    .list-group-item:last-child {
        border-bottom-left-radius: .25rem;
        border-bottom-right-radius: .25rem;
    }
    .badge-custom {
        background-color: #0d6efd; /* Color primario de Bootstrap */
        color: white;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Detalle de Asignación de Servicio a Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('asignacionVehiculos.index') }}">Asignaciones</a></li>
        <li class="breadcrumb-item active">Detalle</li>
    </ol>

    <div class="card text-bg-light mb-4">
        <div class="card-header">
            Información de la Asignación #{{ $asignacionVehiculo->codigo }}
        </div>
        <div class="card-body">
            <div class="row g-3">

                {{-- Información General de la Asignación --}}
                <div class="col-md-4">
                    <label class="form-label-static">Código de Asignación:</label>
                    <div class="info-value">{{ $asignacionVehiculo->codigo }}</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label-static">Fecha de Asignación:</label>
                    <div class="info-value">{{ \Carbon\Carbon::parse($asignacionVehiculo->fecha_asignacion)->format('d/m/Y H:i') }}</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label-static">Costo Total Estimado:</label>
                    <div class="info-value">${{ number_format($asignacionVehiculo->costo_total, 2) }}</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label-static">Estado:</label>
                    <div class="info-value">
                        @if ($asignacionVehiculo->estado == 1)
                            Activa
                        @elseif ($asignacionVehiculo->estado == 0)
                            Finalizada/Anulada
                        @else
                            Desconocido
                        @endif
                    </div>
                </div>
                <div class="col-md-8">
                    <label class="form-label-static">Descripción General:</label>
                    <div class="info-textarea">{{ $asignacionVehiculo->descripcion ?? 'Sin descripción.' }}</div>
                </div>

                {{-- Sección de Detalles de Recepción y Empleado --}}
                <div class="col-12 mt-4">
                    <h4 class="mb-3 border-bottom pb-2">Detalles de Recepción y Empleado</h4>
                    <div class="row g-3 bg-light p-3 rounded border">
                        <div class="col-md-6">
                            <label class="form-label-static text-muted">Vehículo en Recepción:</label>
                            <div class="info-value">
                                {{ $asignacionVehiculo->recepcionVehiculo->vehiculo->marca->caracteristica->nombre ?? 'N/A' }}
                                {{ $asignacionVehiculo->recepcionVehiculo->vehiculo->modelo->caracteristica->nombre ?? 'N/A' }}
                                (Placa: {{ $asignacionVehiculo->recepcionVehiculo->vehiculo->placa ?? 'N/A' }})
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-static text-muted">Cliente Asociado:</label>
                            <div class="info-value">
                                {{ $asignacionVehiculo->recepcionVehiculo->cliente->persona->razon_social ?? 'N/A' }}
                                ({{ $asignacionVehiculo->recepcionVehiculo->cliente->persona->numero_documento ?? 'N/A' }})
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-static text-muted">Empleado a Cargo:</label>
                            <div class="info-value">
                                {{ $asignacionVehiculo->empleado->razon_social ?? 'N/A' }}
                                ({{ $asignacionVehiculo->empleado->cargo ?? 'N/A' }})
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-static text-muted">Fecha de Recepción:</label>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($asignacionVehiculo->recepcionVehiculo->fecha_recepcion)->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sección de Servicios Asignados --}}
                <div class="col-12 mt-4">
                    <h4 class="mb-3 border-bottom pb-2">Servicios Asignados</h4>
                    <div class="bg-light p-3 rounded border">
                        @if ($asignacionVehiculo->servicios->isNotEmpty())
                            <table class="table table-bordered table-striped mt-3">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Servicio</th>
                                        <th>Precio Estimado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($asignacionVehiculo->servicios as $servicio)
                                        <tr>
                                            <td>{{ $servicio->nombre }}</td>
                                            <td>${{ number_format($servicio->precio_estimado, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted">No se asignaron servicios a este vehículo.</p>
                        @endif
                    </div>
                </div>

                {{-- Sección de Productos Utilizados --}}
                <div class="col-12 mt-4">
                    <h4 class="mb-3 border-bottom pb-2">Productos Utilizados</h4>
                    <div class="bg-light p-3 rounded border">
                        @if ($asignacionVehiculo->productos->isNotEmpty())
                            <table class="table table-bordered table-striped mt-3">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Precio Unitario</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($asignacionVehiculo->productos as $producto)
                                        <tr>
                                            <td>{{ $producto->nombre }}</td>
                                            <td>{{ $producto->pivot->cantidad }}</td>
                                            <td>${{ number_format($producto->precio, 2) }}</td>
                                            <td>${{ number_format($producto->precio * $producto->pivot->cantidad, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted">No se utilizaron productos en esta asignación.</p>
                        @endif
                    </div>
                </div>

            </div> {{-- Cierre de row g-3 principal --}}
        </div> {{-- Cierre de card-body --}}

        <div class="card-footer text-center">
            <a href="{{ route('asignacionVehiculos.index') }}" class="btn btn-dark">Volver a Asignaciones</a>
            {{-- Puedes añadir un botón de editar aquí si implementas el método edit para AsignacionVehiculo --}}
            {{-- <a href="{{ route('asignacionVehiculos.edit', $asignacionVehiculo->id) }}" class="btn btn-primary ms-2">Editar Asignación</a> --}}
        </div>
    </div> {{-- Cierre de card --}}
</div> {{-- Cierre de container-fluid --}}
@endsection