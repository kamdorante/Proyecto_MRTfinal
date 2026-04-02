@extends('layouts.app')

@section('title', 'Editar Diagnóstico de Vehículo')

@push('css')
{{-- CSS para Select2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    /* Estilos generales para un mejor aspecto */
    .card-header {
        background-color: #343a40; /* Dark background for header */
        color: #fff; /* White text for header */
        font-weight: bold;
    }

    .form-label {
        font-weight: 600;
        color: #343a40;
    }

    /* Estilos para Select2 para que se vea como los form-control de Bootstrap */
    .select2-container .select2-selection--single {
        height: calc(2.25rem + 2px); /* Bootstrap's form-control height */
        border-radius: 0.25rem;
        border: 1px solid #ced4da;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(2.25rem + 2px);
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: calc(2.25rem + 2px);
    }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #0d6efd !important; /* Primary color for highlighted options */
        color: white;
    }
    .select2-container--default .select2-results__option--selected {
        background-color: #e9ecef; /* Light gray for selected options */
        color: #212529;
    }

    /* Ajustes para textareas */
    textarea {
        resize: vertical; /* Permite redimensionar solo verticalmente */
    }

    /* Estilos para los campos de información, que serán de solo lectura o deshabilitados */
    .form-control-plaintext, .form-control[readonly], .form-select[disabled] {
        padding-top: calc(0.375rem + 1px);
        padding-bottom: calc(0.375rem + 1px);
        margin-bottom: 0;
        line-height: 1.5;
        background-color: #e9ecef; /* Un color de fondo para distinguirlos */
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        padding-left: 0.75rem;
        padding-right: 0.75rem;
        cursor: not-allowed; /* Indica que no es editable */
    }
    .form-select[disabled] + .select2-container .select2-selection--single {
        background-color: #e9ecef !important;
        cursor: not-allowed;
    }
    /* Estilo para la lista de servicios */
    .list-group-item {
        background-color: transparent;
        border-color: #dee2e6;
    }
    .list-group-item:last-child {
        border-bottom-left-radius: .25rem;
        border-bottom-right-radius: .25rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Editar Diagnóstico de Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('diagnosticos.index') }}">Diagnósticos</a></li>
        <li class="breadcrumb-item active">Editar Diagnóstico</li>
    </ol>

    <div class="card text-bg-light mb-4">
        <div class="card-header">
            Datos del Diagnóstico #{{ $diagnostico->id }}
        </div>
        {{-- Formulario de edición: apunta a la ruta 'update' con el ID del diagnóstico --}}
        <form action="{{ route('diagnosticos.update', $diagnostico->id) }}" method="post" id="diagnosticoEditForm">
            @method('PATCH') 
            @csrf
            <div class="card-body">
                <div class="row g-3">

                    {{-- Selección de Recepción de Vehículo (Solo Lectura) --}}
                    <div class="col-md-6">
                        <label for="recepcion_vehiculo_id" class="form-label">Recepción Asociada:</label>
                        {{-- Muestra la opción seleccionada y deshabilita el select --}}
                        <select class="form-select" id="recepcion_vehiculo_id" disabled>
                            <option value="{{ $diagnostico->recepcionVehiculo->id }}" selected>
                                Placa: {{ $diagnostico->recepcionVehiculo->vehiculo->placa }} - Cliente: {{ $diagnostico->recepcionVehiculo->cliente->persona->razon_social ?? 'N/A' }} ({{ \Carbon\Carbon::parse($diagnostico->recepcionVehiculo->fecha_recepcion)->format('d/m/Y') }})
                            </option>
                        </select>
                        {{-- Campo oculto para enviar el ID de la recepción al backend --}}
                        <input type="hidden" name="recepcion_vehiculo_id" value="{{ $diagnostico->recepcionVehiculo->id }}">
                    </div>

                    {{-- Empleado que Realiza el Diagnóstico (Solo Lectura) --}}
                    <div class="col-md-6">
                        <label for="empleado_id" class="form-label">Mecánico/Empleado a Cargo:</label>
                        <select class="form-select" id="empleado_id" disabled>
                            <option value="{{ $diagnostico->empleado->id }}" selected>
                                {{ $diagnostico->empleado->razon_social ?? 'N/A' }} ({{ $diagnostico->empleado->cargo ?? 'Sin cargo' }})
                            </option>
                        </select>
                        {{-- Campo oculto para enviar el ID del empleado al backend --}}
                        <input type="hidden" name="empleado_id" value="{{ $diagnostico->empleado->id }}">
                    </div>

                    {{--- Información de la Recepción (Dinámica y Solo Lectura) ---}}
                    <div class="col-12 mt-4">
                        <h4 class="mb-3">Información de la Recepción Seleccionada</h4>
                        <div class="row g-3 bg-light p-3 rounded border" id="recepcion_info_display">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Cliente:</label>
                                <p class="form-control-plaintext" id="info_cliente">
                                    {{ $recepcion->cliente->persona->razon_social ?? 'N/A' }} - {{ $recepcion->cliente->persona->numero_documento ?? '' }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Vehículo:</label>
                                <p class="form-control-plaintext" id="info_vehiculo">
                                    {{ $recepcion->vehiculo->placa }} - {{ $recepcion->vehiculo->modelo->caracteristica->nombre ?? 'N/A' }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Fecha de Recepción:</label>
                                <p class="form-control-plaintext" id="info_fecha_recepcion">
                                    {{ \Carbon\Carbon::parse($recepcion->fecha_recepcion)->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Observaciones Iniciales:</label>
                                <p class="form-control-plaintext" id="info_observaciones_recepcion">
                                    {{ $recepcion->observaciones ?? 'Sin observaciones iniciales' }}
                                </p>
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label text-muted">Servicios Solicitados en Recepción:</label>
                                <div id="info_servicios_solicitados" class="bg-white p-2 rounded border">
                                    @if ($recepcion->servicios->isNotEmpty())
                                        <ul class="list-group list-group-flush">
                                            @foreach ($recepcion->servicios as $servicio)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    {{ $servicio->nombre }}
                                                    <span class="badge bg-primary rounded-pill">${{ number_format($servicio->precio_estimado, 2) }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-muted">No hay servicios asociados a esta recepción.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Campo Fecha y Hora de Diagnóstico (Solo Lectura) --}}
                    <div class="col-md-6 mt-4">
                        <label for="fecha_diagnostico" class="form-label">Fecha y Hora de Diagnóstico:</label>
                        <input type="datetime-local" name="fecha_diagnostico" id="fecha_diagnostico" class="form-control" value="{{ old('fecha_diagnostico', \Carbon\Carbon::parse($diagnostico->fecha_diagnostico)->format('Y-m-d\TH:i')) }}" readonly>
                    </div>

                    {{-- Kilometraje Actual (Solo Lectura) --}}
                    <div class="col-md-6 mt-4">
                        <label for="kilometraje_actual" class="form-label">Kilometraje Actual:</label>
                        <input type="number" name="kilometraje_actual" id="kilometraje_actual" class="form-control" value="{{ old('kilometraje_actual', $diagnostico->kilometraje_actual) }}" placeholder="Ingrese el kilometraje actual" readonly>
                    </div>

                    {{-- Observaciones del Mecánico (Solo Lectura) --}}
                    <div class="col-12">
                        <label for="observaciones_mecanico" class="form-label">Observaciones del Mecánico:</label>
                        <textarea name="observaciones_mecanico" id="observaciones_mecanico" rows="4" class="form-control" placeholder="Ingrese observaciones generales del mecánico" readonly>{{ old('observaciones_mecanico', $diagnostico->observaciones_mecanico) }}</textarea>
                    </div>

                    {{-- Diagnóstico Detallado (Solo Lectura) --}}
                    <div class="col-12">
                        <label for="diagnostico_detallado" class="form-label">Diagnóstico Detallado:</label>
                        <textarea name="diagnostico_detallado" id="diagnostico_detallado" rows="6" class="form-control" placeholder="Describa detalladamente el diagnóstico del vehículo" readonly>{{ old('diagnostico_detallado', $diagnostico->diagnostico_detallado) }}</textarea>
                    </div>

                    {{-- Acciones Propuestas (Editable) --}}
                    <div class="col-12">
                        <label for="acciones_propuestas" class="form-label">Acciones o Servicios Propuestos:</label>
                        <textarea name="acciones_propuestas" id="acciones_propuestas" rows="4" class="form-control" placeholder="Escriba las acciones o servicios que el mecánico propone realizar">{{ old('acciones_propuestas', $diagnostico->acciones_propuestas) }}</textarea>
                        @error('acciones_propuestas')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Servicios Propuestos por el Mecánico (Editable con JS) --}}
                    <div class="col-12 mt-4">
                        <h4 class="mb-3">Servicios Propuestos por el Mecánico</h4>
                        <div class="input-group mb-3">
                            <label for="servicio_select" class="visually-hidden">Seleccionar Servicio</label>
                           <select class="form-select select2" id="servicio_select" data-placeholder="Seleccione un servicio" autocomplete="off">
                                <option></option>
                                @foreach ($servicios as $servicio)
                                    <option value="{{ $servicio->id }}" data-precio="{{ $servicio->precio_estimado }}">{{ $servicio->nombre }} - ${{ number_format($servicio->precio_estimado, 2) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-outline-dark" type="button" id="add_servicio_btn">Agregar Servicio</button>
                        </div>
                        <div id="servicios_list">
                            {{-- Los servicios se cargarán aquí dinámicamente con JavaScript --}}
                            <p class="text-muted">No hay servicios agregados.</p>
                        </div>
                        @error('servicios_solicitados_ids') {{-- El nombre del error debe coincidir con el del request --}}
                            <small class="text-danger d-block">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{--Respuesta del Cliente (Editable) --}}
                    <div class="col-md-6 mt-4">
                        <label for="respuesta_cliente" class="form-label">Respuesta del Cliente:</label>
                        <select class="form-select" name="respuesta_cliente" id="respuesta_cliente">
                            <option value="Pendiente" {{ old('respuesta_cliente', $diagnostico->respuesta_cliente) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="Aprobado" {{ old('respuesta_cliente', $diagnostico->respuesta_cliente) == 'Aprobado' ? 'selected' : '' }}>Aprobado</option>
                            <option value="Rechazado" {{ old('respuesta_cliente', $diagnostico->respuesta_cliente) == 'Rechazado' ? 'selected' : '' }}>Rechazado</option>
                        </select>
                        @error('respuesta_cliente')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Estado del Diagnóstico (Editable, si es necesario, o readonly) --}}
                    <div class="col-md-6 mt-4">
                        <label for="estado" class="form-label">Estado del Diagnóstico:</label>
                        <select class="form-select" name="estado" id="estado">
                            <option value="1" {{ old('estado', $diagnostico->estado) == 1 ? 'selected' : '' }}>Pendiente</option>
                            <option value="2" {{ old('estado', $diagnostico->estado) == 2 ? 'selected' : '' }}>Completado</option>
                            <option value="0" {{ old('estado', $diagnostico->estado) == 0 ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        @error('estado')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                </div> {{-- Cierre de row g-3 --}}
            </div> {{-- Cierre de card-body --}}

            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Actualizar Diagnóstico</button>
                <a href="{{ route('diagnosticos.show', $diagnostico->id) }}" class="btn btn-secondary ms-2">Cancelar</a>
            </div>
        </form>
    </div> {{-- Cierre de card --}}

    {{-- Modal de Ayuda (se mantiene) --}}
    <div class="contenedor-boton-derecha">
        <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            Ayuda
        </button>
    </div>

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda en línea: Editar Diagnóstico de Vehículo</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Este formulario permite editar el diagnóstico de un vehículo. Solo algunos campos son editables:
                    <br><br>
                    * **Acciones o Servicios Propuestos:** Modifique las acciones o servicios que el mecánico propone realizar.
                    * **Servicios Propuestos por el Mecánico:** Agregue o elimine servicios de la lista que se proponen como parte de este diagnóstico.
                    * **Respuesta del Cliente:** Indique si el cliente ha aprobado, rechazado o si la respuesta aún está pendiente.
                    * **Estado del Diagnóstico:** Actualice el estado general del diagnóstico.
                    <br><br>
                    Los demás campos son de solo lectura y reflejan la información inicial de la recepción y el diagnóstico original.
                    <br><br>
                    Una vez realizados los cambios, haga clic en **"Actualizar Diagnóstico"**.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
{{-- Asegúrate de que jQuery se cargue PRIMERO --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
{{-- Luego SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- Script de Select2 --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Inicializar Select2 para el selector de servicios
        $('#servicio_select').select2({
            theme: 'bootstrap-5',
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true
        });

        // Inicializar el array de servicios seleccionados con los servicios existentes del diagnóstico
        // Esto es CRUCIAL para que los servicios ya asociados al diagnóstico se muestren al cargar el formulario
        // Ahora usamos la variable JSON pre-procesada del controlador
        let selectedServices = JSON.parse('{!! $diagnosticoServiciosJson !!}');


        // Renderizar los servicios iniciales
        renderServices();

        // Lógica para agregar Servicios al Diagnóstico (Servicios Propuestos por el Mecánico)
        $('#add_servicio_btn').on('click', function() {
            const servicioSelect = $('#servicio_select');
            const servicioId = servicioSelect.val();
            const servicioText = servicioSelect.find('option:selected').text();
            // Asegurarse de que data('precio') es un número
            const servicioPrecio = parseFloat(servicioSelect.find('option:selected').data('precio')) || 0;

            if (servicioId) {
                if (selectedServices.some(s => s.id == servicioId)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Servicio ya agregado',
                        text: 'Este servicio ya ha sido añadido a la lista de servicios propuestos.',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    return;
                }

                selectedServices.push({
                    id: servicioId,
                    nombre: servicioText.split(' - ')[0],
                    precio: servicioPrecio
                });
                renderServices();
                servicioSelect.val(null).trigger('change');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Por favor, seleccione un servicio para agregar.',
                    showConfirmButton: false,
                    timer: 1500
                });
            }
        });

        // Función para renderizar los servicios agregados en una tabla
        function renderServices() {
            const serviciosList = $('#servicios_list');
            serviciosList.empty();

            if (selectedServices.length > 0) {
                let tableHtml = `
                    <table class="table table-bordered table-striped mt-3">
                        <thead class="table-dark">
                            <tr>
                                <th>Servicio Propuesto</th>
                                <th>Precio Estimado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                selectedServices.forEach(function(service, index) {
                    tableHtml += `
                        <tr class="service-item">
                            <td class="service-name">${service.nombre}</td>
                            <td>$${(parseFloat(service.precio) || 0).toFixed(2)}</td>
                            <td>
                                {{-- Campo oculto para enviar los IDs de los servicios al backend --}}
                                <input type="hidden" name="servicios_solicitados_ids[]" value="${service.id}">
                                <button type="button" class="btn btn-sm btn-danger remove-servicio-btn" data-index="${index}">Eliminar</button>
                            </td>
                        </tr>
                    `;
                });
                tableHtml += `
                        </tbody>
                    </table>
                `;
                serviciosList.append(tableHtml);
            } else {
                serviciosList.append('<p class="text-muted">No hay servicios agregados.</p>');
            }
        }

        // Lógica para eliminar servicios de la lista
        $(document).on('click', '.remove-servicio-btn', function() {
            const index = $(this).data('index');
            selectedServices.splice(index, 1);
            renderServices();
        });

        // NOTA: La validación de selección de Recepción y Empleado no es necesaria aquí
        // porque esos campos están deshabilitados y sus IDs se envían como hidden inputs.
        // La validación en el backend (UpdateDiagnosticoRequest) manejará lo que sea necesario.
    });
</script>
@endpush