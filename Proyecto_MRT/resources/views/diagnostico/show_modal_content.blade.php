{{-- Este archivo será cargado por AJAX. La variable $diagnostico estará disponible aquí. --}}
<div class="card text-bg-light mb-4 border-0 shadow-none">
    <div class="card-header bg-primary text-white">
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
                <label class="form-label-static">Acciones o Servicios Propuestas:</label>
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

        </div>
    </div>
</div>