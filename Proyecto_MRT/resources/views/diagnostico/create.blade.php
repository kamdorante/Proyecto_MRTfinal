@extends('layouts.app')

@section('title', 'Diagnóstico de Vehículo')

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

    /* Estilos para los campos de información de recepción, que serán de solo lectura */
    .form-control-plaintext {
        padding-top: calc(0.375rem + 1px);
        padding-bottom: calc(0.375rem + 1px);
        margin-bottom: 0;
        line-height: 1.5;
        background-color: #e9ecef; /* Un color de fondo para distinguirlos */
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        /* Estilos adicionales para mejorar la apariencia */
        padding-left: 0.75rem;
        padding-right: 0.75rem;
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
/* Estilos para el botón de ayuda circular con '?' */
    .contenedor-boton-derecha {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1050;
    }

    .help-button {
        width: 50px; /* Ancho del botón */
        height: 50px; /* Alto del botón */
        border-radius: 50%; /* Hace el botón circular */
        background-color: #1a202c; /* Color de fondo oscuro */
        color: #ffffff; /* Color de texto blanco */
        border: none;
        font-size: 1.8em; /* Tamaño del signo de interrogación */
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s ease; /* Transición suave al pasar el ratón */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Sombra sutil */
        cursor: pointer;
    }

    .help-button:hover {
        background-color: #2d3748; /* Color más claro al pasar el ratón */
    }

    .help-button:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.5); /* Anillo de enfoque azul sutil */
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Formulario de Diagnóstico de Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('diagnosticos.index') }}">Diagnósticos</a></li>
        <li class="breadcrumb-item active">Nuevo Diagnóstico</li>
    </ol>

    <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>


    <div class="card text-bg-light mb-4">
        <div class="card-header">
            Datos del Diagnóstico
        </div>
        <form action="{{ route('diagnosticos.store') }}" method="post" id="diagnosticoForm">
            @csrf
            <div class="card-body">
                <div class="row g-3">

                    {{-- Selección de Recepción de Vehículo --}}
                    <div class="col-md-6">
                        <label for="recepcion_vehiculo_id" class="form-label"><span class="text-danger">*</span>Seleccionar Recepción:</label>
                        <select class="form-select select2" name="recepcion_vehiculo_id" id="recepcion_vehiculo_id" data-placeholder="Seleccione una recepción">
                            <option></option> {{-- Opción vacía para el placeholder de Select2 --}}
                            @foreach ($recepciones as $recepcion)
                                <option value="{{ $recepcion->id }}"
                                    data-cliente="{{ $recepcion->cliente->persona->razon_social ?? 'N/A' }} - {{ $recepcion->cliente->persona->numero_documento ?? '' }}"
                                    data-vehiculo="{{ $recepcion->vehiculo->placa }} - {{ $recepcion->vehiculo->modelo->caracteristica->nombre ?? 'N/A' }}"
                                    data-fecha-recepcion="{{ \Carbon\Carbon::parse($recepcion->fecha_recepcion)->format('d/m/Y H:i') }}"
                                    data-observaciones-recepcion="{{ $recepcion->observaciones ?? 'Sin observaciones iniciales' }}"
                                    data-servicios="{{ $recepcion->servicios->toJson() }}"
                                    {{ (old('recepcion_vehiculo_id') == $recepcion->id || (isset($preselectedRecepcion) && $preselectedRecepcion->id == $recepcion->id)) ? 'selected' : '' }}>
                                    Placa: {{ $recepcion->vehiculo->placa }} - Cliente: {{ $recepcion->cliente->persona->razon_social ?? 'N/A' }} ({{ \Carbon\Carbon::parse($recepcion->fecha_recepcion)->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('recepcion_vehiculo_id')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Empleado que Realiza el Diagnóstico --}}
                    <div class="col-md-6">
                        <label for="empleado_id" class="form-label"><span class="text-danger">*</span>Mecánico/Empleado a Cargo:</label>
                        <select class="form-select select2" name="empleado_id" id="empleado_id" data-placeholder="Seleccione un empleado">
                            <option></option> {{-- Opción vacía para el placeholder de Select2 --}}
                            @foreach ($empleados as $empleado)
                                {{-- Se accede directamente a razon_social de Empleado --}}
                                <option value="{{ $empleado->id }}" {{ old('empleado_id') == $empleado->id ? 'selected' : '' }}>
                                    {{ $empleado->razon_social ?? 'N/A' }} ({{ $empleado->cargo ?? 'Sin cargo' }})
                                </option>
                            @endforeach
                        </select>
                        @error('empleado_id')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{--- Información de la Recepción (Dinámica y Solo Lectura) ---}}
                    <div class="col-12 mt-4">
                        <h4 class="mb-3">Información de la Recepción Seleccionada</h4>
                        <div class="row g-3 bg-light p-3 rounded border" id="recepcion_info_display">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Cliente:</label>
                                <p class="form-control-plaintext" id="info_cliente">N/A</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Vehículo:</label>
                                <p class="form-control-plaintext" id="info_vehiculo">N/A</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Fecha de Recepción:</label>
                                <p class="form-control-plaintext" id="info_fecha_recepcion">N/A</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Observaciones Iniciales:</label>
                                <p class="form-control-plaintext" id="info_observaciones_recepcion">N/A</p>
                            </div>
                            {{-- ¡NUEVA SECCIÓN PARA SERVICIOS SOLICITADOS! --}}
                            <div class="col-12 mt-3">
                                <label class="form-label text-muted">Servicios Solicitados en Recepción:</label>
                                <div id="info_servicios_solicitados" class="bg-white p-2 rounded border">
                                    <p class="text-muted" id="servicios_list_display">No hay servicios asociados a esta recepción.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Campo Fecha y Hora de Diagnóstico --}}
                    <div class="col-md-6 mt-4">
                        <label for="fecha_diagnostico" class="form-label">Fecha y Hora de Diagnóstico:</label>
                        <input type="datetime-local" name="fecha_diagnostico" id="fecha_diagnostico" class="form-control" value="{{ old('fecha_diagnostico', now()->format('Y-m-d\TH:i')) }}">
                        @error('fecha_diagnostico')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Kilometraje Actual --}}
                    <div class="col-md-6 mt-4">
                        <label for="kilometraje_actual" class="form-label"><span class="text-danger">*</span>Kilometraje Actual:</label>
                        <input type="number" name="kilometraje_actual" id="kilometraje_actual" class="form-control" value="{{ old('kilometraje_actual') }}" placeholder="Ingrese el kilometraje actual">
                        @error('kilometraje_actual')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Observaciones del Mecánico --}}
                    <div class="col-12">
                        <label for="observaciones_mecanico" class="form-label">Observaciones del Mecánico:</label>
                        <textarea name="observaciones_mecanico" id="observaciones_mecanico" rows="4" class="form-control" placeholder="Ingrese observaciones generales del mecánico">{{ old('observaciones_mecanico') }}</textarea>
                        @error('observaciones_mecanico')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Diagnóstico Detallado --}}
                    <div class="col-12">
                        <label for="diagnostico_detallado" class="form-label">Diagnóstico Detallado:</label>
                        <textarea name="diagnostico_detallado" id="diagnostico_detallado" rows="6" class="form-control" placeholder="Describa detalladamente el diagnóstico del vehículo">{{ old('diagnostico_detallado') }}</textarea>
                        @error('diagnostico_detallado')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Acciones Propuestas --}}
                    <div class="col-12">
                        <label for="acciones_propuestas" class="form-label">Acciones Propuestas:</label>
                        <textarea name="acciones_propuestas" id="acciones_propuestas" rows="4" class="form-control" placeholder="Escriba las acciones o servicios que el mecánico propone realizar">{{ old('acciones_propuestas') }}</textarea>
                        @error('acciones_propuestas')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Servicios a Realizar --}}
                    <div class="col-12 mt-4">
                        <h4 class="mb-3">Servicios Propuestos por el Mecánico</h4>
                        <div class="input-group mb-3">
                            {{-- Se añade una etiqueta explícita para servicio_select --}}
                            <label for="servicio_select" class="visually-hidden">Seleccionar Servicio</label>
                           <select class="form-select select2" id="servicio_select" data-placeholder="Seleccione un servicio" autocomplete="off">
                                <option></option> {{-- Opción vacía para el placeholder de Select2 --}}
                                @foreach ($servicios as $servicio)
                                    <option value="{{ $servicio->id }}" data-precio="{{ $servicio->precio_estimado }}">{{ $servicio->nombre }} - ${{ number_format($servicio->precio_estimado, 2) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-outline-dark" type="button" id="add_servicio_btn">Agregar Servicio</button>
                        </div>
                        <div id="servicios_list">
                            {{-- Aquí se agregarán dinámicamente los servicios en una tabla --}}
                            <p class="text-muted">No hay servicios agregados.</p>
                        </div>
                        @error('servicios_ids')
                            <small class="text-danger d-block">{{'*'.$message}}</small>
                        @enderror
                    </div>

                   
                    <div class="col-md-6 mt-4">
                        <label for="respuesta_cliente" class="form-label">Respuesta del Cliente:</label>
                        <select class="form-select" name="respuesta_cliente" id="respuesta_cliente">
                            <option value="Pendiente" {{ old('respuesta_cliente', 'Pendiente') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="Aprobado" {{ old('respuesta_cliente') == 'Aprobado' ? 'selected' : '' }}>Aprobado</option>
                            <option value="Rechazado" {{ old('respuesta_cliente') == 'Rechazado' ? 'selected' : '' }}>Rechazado</option>
                        </select>
                        @error('respuesta_cliente')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Estado del Diagnóstico --}}
                    <div class="col-md-6 mt-4">
                        <label for="estado" class="form-label"><span class="text-danger">*</span>Estado del Diagnóstico:</label>
                        <select class="form-select" name="estado" id="estado">
                            <option value="1" {{ old('estado', 1) == 1 ? 'selected' : '' }}>Pendiente</option>
                            <option value="2" {{ old('estado') == 2 ? 'selected' : '' }}>Completado</option>
                            <option value="0" {{ old('estado') == 0 ? 'selected' : '' }}>Cancelado</option>
                            {{-- Puedes añadir más estados según tu lógica de negocio --}}
                        </select>
                        @error('estado')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                </div> {{-- Cierre de row g-3 --}}
            </div> {{-- Cierre de card-body --}}

            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Guardar Diagnóstico</button>
            </div>
        </form>
    </div> {{-- Cierre de card --}}

    {{-- Modal de Ayuda --}}
    <div class="contenedor-boton-derecha">
        <button type="button" class="help-button" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            ?
        </button>
    </div>

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda en línea: Diagnóstico de Vehículo</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Este formulario permite al mecánico registrar un diagnóstico detallado de un vehículo que ha sido recepcionado en el taller.
                    <br><br>
                    * **Seleccionar Recepción:** Elija la recepción de vehículo a la que corresponde este diagnóstico. Una vez seleccionada, se cargarán los datos de la recepción (cliente, vehículo, observaciones iniciales) automáticamente para referencia.
                    * **Mecánico/Empleado a Cargo:** Seleccione al empleado responsable de realizar este diagnóstico.
                    * **Fecha y Hora de Diagnóstico:** Se prellena con la fecha y hora actual, pero puede ajustarla.
                    * **Kilometraje Actual:** Registre el kilometraje actual del vehículo al momento del diagnóstico.
                    * **Observaciones del Mecánico:** Anote cualquier observación general relevante del mecánico.
                    * **Diagnóstico Detallado:** Describa en profundidad los problemas encontrados o el estado actual del vehículo.
                    * **Acciones o Servicios Propuestos:** Sugiera los servicios o reparaciones que se deben realizar basándose en el diagnóstico.
                    * **Estado del Diagnóstico:** Indique el estado actual del diagnóstico (Ej: Pendiente, Completado).
                    <br><br>
                    Una vez completado, haga clic en **"Guardar Diagnóstico"**.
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
        // Inicializar Select2 para la selección de Recepción y Empleado
        $('#recepcion_vehiculo_id, #empleado_id').select2({
            theme: 'bootstrap-5',
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true // Permite limpiar la selección
        });

        $('#servicio_select').select2({
            theme: 'bootstrap-5', // Usa el tema de Bootstrap 5 si lo has incluido
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true // Permite limpiar la selección
        });

        // Lógica para cargar la información de la recepción seleccionada
        $('#recepcion_vehiculo_id').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            if (selectedOption.val()) {
                // Obtener los datos almacenados en los atributos data-
                const cliente = selectedOption.data('cliente');
                const vehiculo = selectedOption.data('vehiculo');
                const fechaRecepcion = selectedOption.data('fecha-recepcion');
                const observacionesRecepcion = selectedOption.data('observaciones-recepcion');
                const serviciosJson = selectedOption.data('servicios');

                // Rellenar los campos de solo lectura
                $('#info_cliente').text(cliente);
                $('#info_vehiculo').text(vehiculo);
                $('#info_fecha_recepcion').text(fechaRecepcion);
                $('#info_observaciones_recepcion').text(observacionesRecepcion);

                const serviciosListDisplay = $('#servicios_list_display');
                serviciosListDisplay.empty(); // Limpiar contenido previo

                if (serviciosJson && serviciosJson.length > 0) {
                    let servicesHtml = '<ul class="list-group list-group-flush">';
                    serviciosJson.forEach(function(servicio) {
                        servicesHtml += `<li class="list-group-item d-flex justify-content-between align-items-center">
                                            ${servicio.nombre}
                                            <span class="badge bg-primary rounded-pill">$${parseFloat(servicio.precio_estimado).toFixed(2)}</span>
                                        </li>`;
                    });
                    servicesHtml += '</ul>';
                    serviciosListDisplay.append(servicesHtml);
                } else {
                    serviciosListDisplay.append('<p class="text-muted">No hay servicios asociados a esta recepción.</p>');
                }

            } else {
                // Limpiar los campos si no hay ninguna recepción seleccionada
                $('#info_cliente').text('N/A');
                $('#info_vehiculo').text('N/A');
                $('#info_fecha_recepcion').text('N/A');
                $('#info_observaciones_recepcion').text('N/A');
                $('#servicios_list_display').empty().append('<p class="text-muted">No hay servicios asociados a esta recepción.</p>');
            }
        }).trigger('change'); // Disparar el evento change al cargar para inicializar si hay un old('recepcion_vehiculo_id')

        // Validar que se haya seleccionado una recepción y un empleado antes de enviar
        $('#diagnosticoForm').on('submit', function(e) {
            const recepcionId = $('#recepcion_vehiculo_id').val();
            const empleadoId = $('#empleado_id').val();

            if (!recepcionId || !empleadoId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe seleccionar una Recepción de Vehículo y un Empleado a Cargo.',
                });
                e.preventDefault(); // Detener el envío del formulario
            }
        });

          // --- Lógica para agregar Servicios a la Recepción ---
        let selectedServices = []; // Array para almacenar los servicios seleccionados

        $('#add_servicio_btn').on('click', function() {
            const servicioSelect = $('#servicio_select');
            const servicioId = servicioSelect.val();
            const servicioText = servicioSelect.find('option:selected').text();
            const servicioPrecio = parseFloat(servicioSelect.find('option:selected').data('precio'));

            if (servicioId) {
                // Verificar si el servicio ya fue agregado
                if (selectedServices.some(s => s.id == servicioId)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Servicio ya agregado',
                        text: 'Este servicio ya ha sido añadido a la lista de servicios solicitados.',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    return;
                }

                selectedServices.push({
                    id: servicioId,
                    nombre: servicioText.split(' - ')[0], // Solo el nombre del servicio
                    precio: servicioPrecio
                });
                renderServices(); // Vuelve a renderizar la lista de servicios
                servicioSelect.val(null).trigger('change'); // Limpiar el selector de Select2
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
                                <th>Servicio Solicitado</th>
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

        // --- Lógica para eliminar servicios de la lista ---
        $(document).on('click', '.remove-servicio-btn', function() {
            const index = $(this).data('index');
            selectedServices.splice(index, 1); // Elimina el servicio del array
            renderServices(); // Vuelve a renderizar la lista
        });
    });
</script>
@endpush