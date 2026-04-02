@extends('layouts.app')

@section('title', 'Detalle de Recepción de Vehículo')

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
        margin-bottom: 0.25rem;
    }

    .info-value {
        background-color: #e9ecef;
        padding: 0.5rem 0.75rem;
        border-radius: 0.25rem;
        border: 1px solid #ced4da;
        margin-bottom: 1rem;
        color: #212529;
    }

    .info-textarea {
        background-color: #e9ecef;
        padding: 0.75rem;
        border-radius: 0.25rem;
        border: 1px solid #ced4da;
        margin-bottom: 1rem;
        white-space: pre-wrap;
        word-wrap: break-word;
        min-height: 80px;
        overflow-y: auto;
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
        background-color: #000;
        color: white;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Detalle de Recepción de Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('recepcionVehiculos.index') }}">Recepción de Vehículos</a></li>
        <li class="breadcrumb-item active">Detalle</li>
    </ol>

    <div class="card text-bg-light mb-4">
        <div class="card-header">
            Información de la Recepción #{{ $recepcionVehiculo->id }}
        </div>
        <div class="card-body">
            <div class="row g-3">

                {{-- Datos del Cliente --}}
                <div class="col-md-3">
                    <label class="form-label-static">Cliente:</label>
                    <div class="info-value">{{ $recepcionVehiculo->cliente->persona->razon_social ?? 'N/A' }} - {{ $recepcionVehiculo->cliente->persona->numero_documento ?? '' }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label-static">Vehículo:</label>
                    <div class="info-value">
                        Placa: {{ $recepcionVehiculo->vehiculo->placa }} -
                        Marca: {{ $recepcionVehiculo->vehiculo->marca->caracteristica->nombre ?? 'N/A' }} -
                        Modelo: {{ $recepcionVehiculo->vehiculo->modelo->caracteristica->nombre ?? 'N/A' }}
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label-static">Empleado que Recepciona:</label>
                    <div class="info-value">{{ $recepcionVehiculo->empleado->razon_social ?? 'N/A' }} - {{ $recepcionVehiculo->empleado->cargo ?? 'N/A' }}</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label-static">Usuario del Sistema (Receptor):</label>
                    <div class="info-value">{{ $recepcionVehiculo->usuario->name ?? 'N/A' }}</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label-static">Fecha y Hora de Recepción:</label>
                    <div class="info-value">{{ \Carbon\Carbon::parse($recepcionVehiculo->fecha_recepcion)->format('d/m/Y H:i') }}</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label-static">Estado de la Recepción:</label>
                    <div class="info-value">
                        @if ($recepcionVehiculo->estado == 1)
                            Activo
                        @elseif ($recepcionVehiculo->estado == 0)
                            Inactivo
                        @else
                            Desconocido
                        @endif
                    </div>
                </div>            

                 {{-- Estado del Video (NUEVO) --}}
                <div class="col-3 mt-3">
                    <label class="form-label-static">Estado del Video de Recepción:</label>
                    <div class="info-value">
                        @if (!empty($recepcionVehiculo->video))
                            Video enviado al cliente.
                        @else
                            Video no enviado al cliente.
                        @endif
                    </div>
                </div>

                {{-- Campo Observaciones --}}
                <div class="col-12 mt-3">
                    <label class="form-label-static">Observaciones Iniciales:</label>
                    <div class="info-textarea">{{ $recepcionVehiculo->observaciones ?? 'Sin observaciones.' }}</div>
                </div>

                {{-- Servicios Solicitados --}}
                <div class="col-12 mt-4">
                    <h4 class="mb-3 border-bottom pb-2">Servicios Solicitados por el Cliente</h4>
                    <div class="bg-light p-3 rounded border">
                        @if ($recepcionVehiculo->servicios->isNotEmpty())
                            <ul class="list-group list-group-flush">
                                @foreach ($recepcionVehiculo->servicios as $servicio)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $servicio->nombre }}
                                        <span class="btn btn-outline-danger btn-sm">${{ number_format($servicio->precio_estimado, 2) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">No se registraron servicios solicitados para esta recepción.</p>
                        @endif
                    </div>
                </div>

                {{-- Diagnósticos Asociados --}}
                <div class="col-12 mt-4">
                    <h4 class="mb-3 border-bottom pb-2">Diagnósticos Realizados a este Vehículo</h4>
                    <div class="bg-light p-3 rounded border">
                        @if ($recepcionVehiculo->diagnosticos->isNotEmpty())
                            <ul class="list-group list-group-flush">
                                @foreach ($recepcionVehiculo->diagnosticos as $diagnostico)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Diagnóstico #{{ $diagnostico->id }} ({{ \Carbon\Carbon::parse($diagnostico->fecha_diagnostico)->format('d/m/Y') }})
                                        <a href="{{ route('diagnosticos.show', $diagnostico->id) }}" class="btn btn-sm btn-mrt">Ver Detalle</a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">No hay diagnósticos asociados a esta recepción.</p>
                        @endif
                    </div>
                </div>

            </div> {{-- Cierre de row g-3 principal --}}
        </div> {{-- Cierre de card-body --}}

        <div class="card-footer text-center">
            <a href="{{ route('recepcionVehiculos.index') }}" class="btn btn-dark">Volver a Recepciones</a>
        </div>
    </div> {{-- Cierre de card --}}
</div> {{-- Cierre de container-fluid --}}
@endsection
