@extends('layouts.app')

@section('title', 'Detalle de Diagnóstico de Vehículo')

@push('css')
<style>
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
    .badge-primary-custom {
        background-color: #0d6efd; /* Color primario de Bootstrap */
        color: white;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Detalle de Diagnóstico de Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('diagnosticos.index') }}">Diagnósticos</a></li>
        <li class="breadcrumb-item active">Detalle</li>
    </ol>

    <div class="card text-bg-light mb-4">
        <div class="card-header">
            Información del Diagnóstico #{{ $diagnostico->id }}
        </div>
        <div class="card-body">
            <div class="row g-3">

                {{-- Información General del Diagnóstico --}}
                <div class="col-md-4">
                    <label class="form-label-static">Numero de Recepción:</label>
                    <div class="info-value">{{ $diagnostico->recepcion_vehiculo_id }}</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label-static">Mecánico a Cargo:</label>
                    <div class="info-value">{{ $diagnostico->empleado->razon_social ?? 'N/A' }} ({{ $diagnostico->empleado->cargo ?? 'N/A' }})</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label-static">Fecha y Hora de Diagnóstico:</label>
                    <div class="info-value">{{ \Carbon\Carbon::parse($diagnostico->fecha_diagnostico)->format('d/m/Y H:i') }}</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label-static">Kilometraje Actual:</label>
                    <div class="info-value">{{ number_format($diagnostico->kilometraje_actual) }} km</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label-static">Estado del Diagnóstico:</label>
                    <div class="info-value">
                        @if ($diagnostico->estado == 1)
                            Pendiente
                        @elseif ($diagnostico->estado == 2)
                            Completado
                        @elseif ($diagnostico->estado == 0)
                            Cancelado
                        @else
                            Desconocido
                        @endif
                    </div>
                </div>
                {{-- Nuevo Campo: Respuesta del Cliente --}}
                <div class="col-md-3">
                    <label class="form-label-static">Respuesta del Cliente:</label>
                    <div class="info-value">
                        {{ $diagnostico->respuesta_cliente ?? 'No hay respuesta registrada.' }}
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label-static">Fecha de Creación:</label>
                    <div class="info-value">{{ \Carbon\Carbon::parse($diagnostico->created_at)->format('d/m/Y H:i') }}</div>
                </div>

                {{-- Observaciones del Mecánico --}}
                <div class="col-12 mt-3">
                    <label class="form-label-static">Observaciones del Mecánico:</label>
                    <div class="info-textarea">{{ $diagnostico->observaciones_mecanico ?? 'Sin observaciones.' }}</div>
                </div>

                {{-- Diagnóstico Detallado --}}
                <div class="col-12 mt-3">
                    <label class="form-label-static">Diagnóstico Detallado:</label>
                    <div class="info-textarea">{{ $diagnostico->diagnostico_detallado ?? 'Sin diagnóstico detallado.' }}</div>
                </div>

                {{-- Acciones Propuestas --}}
                <div class="col-12 mt-3">
                    <label class="form-label-static">Acciones o Servicios Propuestos:</label>
                    <div class="info-textarea">{{ $diagnostico->acciones_propuestas ?? 'No se propusieron acciones o servicios.' }}</div>
                </div>

                {{-- Sección de Información de la Recepción --}}
                <div class="col-12 mt-4">
                    <h4 class="mb-3 border-bottom pb-2">Detalles de la Recepción de Vehículo Asociada</h4>
                    <div class="row g-3 bg-light p-3 rounded border">
                        <div class="col-md-6">
                            <label class="form-label-static text-muted">Cliente:</label>
                            <div class="info-value">{{ $diagnostico->recepcionVehiculo->cliente->persona->razon_social ?? 'N/A' }} - {{ $diagnostico->recepcionVehiculo->cliente->persona->numero_documento ?? '' }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-static text-muted">Vehículo:</label>
                            <div class="info-value">{{ $diagnostico->recepcionVehiculo->vehiculo->placa }} - {{ $diagnostico->recepcionVehiculo->vehiculo->modelo->caracteristica->nombre ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-static text-muted">Fecha de Recepción:</label>
                            <div class="info-value">{{ \Carbon\Carbon::parse($diagnostico->recepcionVehiculo->fecha_recepcion)->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-static text-muted">Observaciones Iniciales de Recepción:</label>
                            <div class="info-textarea">{{ $diagnostico->recepcionVehiculo->observaciones ?? 'Sin observaciones iniciales.' }}</div>
                        </div>

                        {{-- Servicios Solicitados en la Recepción --}}
                        <div class="col-12 mt-3">
                            <label class="form-label-static text-muted">Servicios Solicitados en Recepción:</label>
                            <div class="bg-white p-2 rounded border">
                                @if ($diagnostico->recepcionVehiculo->servicios->isNotEmpty())
                                    <ul class="list-group list-group-flush">
                                        @foreach ($diagnostico->recepcionVehiculo->servicios as $servicio)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                {{ $servicio->nombre }}
                                                <span class="btn btn-outline-danger btn-sm">${{ number_format($servicio->precio_estimado, 2) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted">No se registraron servicios solicitados en esta recepción.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sección de Servicios Recomendados por el Diagnóstico --}}
                <div class="col-12 mt-4">
                    <h4 class="mb-3 border-bottom pb-2">Servicios Recomendados por el Mecánico</h4>
                    <div class="bg-light p-3 rounded border">
                        @if ($diagnostico->serviciosRecomendados->isNotEmpty())
                            <ul class="list-group list-group-flush">
                                @foreach ($diagnostico->serviciosRecomendados as $servicioRecomendado)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $servicioRecomendado->nombre }}
                                        <span class="btn btn-outline-danger btn-sm">${{ number_format($servicioRecomendado->precio_estimado, 2) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">No se propusieron servicios específicos en este diagnóstico.</p>
                        @endif
                    </div>
                </div>

            </div> {{-- Cierre de row g-3 principal --}}
        </div> {{-- Cierre de card-body --}}

        <div class="card-footer text-center">
            <a href="{{ route('diagnosticos.index') }}" class="btn btn-dark">Volver a Diagnósticos</a>
            {{-- Botón para editar el diagnóstico --}}
            <a href="{{ route('diagnosticos.edit', $diagnostico->id) }}" class="btn btn-primary ms-2">
                <i class="fas fa-edit"></i> Editar Diagnóstico
            </a>
        </div>
    </div> {{-- Cierre de card --}}
</div> {{-- Cierre de container-fluid --}}
@endsection