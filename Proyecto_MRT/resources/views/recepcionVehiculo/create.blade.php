@extends('layouts.app')

@section('title', 'Recepción de Vehículo en Taller')

@push('css')
<style>
    #observaciones {
        resize: none;
    }

    .is-valid {
        border-color: #198754 !important;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    /* Estilos para el botón '+' al lado del selectpicker, si usas Bootstrap 5 */
    .btn-add-modal {
        height: calc(2.25rem + 2px);
        /* Alinea con la altura del input/select de Bootstrap */
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
{{-- CSS de Select2 (se mantiene aquí si no está en el layout y usas el tema de Bootstrap 5) --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Recepción de Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('recepcionVehiculos.index') }}">Recepción de Vehículos</a></li>
        <li class="breadcrumb-item active">Nueva Recepción</li>
    </ol>

    <div class="card">
        <form action="{{ route('recepcionVehiculos.store') }}" method="post">
            @csrf
            <div class="card-body text-bg-light">

                {{-- Mensajes de éxito o error (usando las sesiones flash del controlador) --}}
                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="row g-4">

                    <div class="col-md-6">
                        <label for="cliente_id" class="form-label">Cliente:</label>
                        <div class="input-group">
                            <select name="cliente_id" id="cliente_id" class="form-control selectpicker show-tick" data-live-search="true" title="Seleccione un cliente" data-size='7' autocomplete="organization">
                                <option value="" selected disabled>Seleccione un cliente</option>
                                @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->persona->razon_social ?? 'Cliente sin nombre' }} - {{ $cliente->persona->numero_documento ?? '' }}
                                </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-mrt btn-add-modal" data-bs-toggle="modal" data-bs-target="#createClientModal">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        @error('cliente_id')
                        <small class="text-danger">{{ '*'.$message }}</small>
                        @enderror
                    </div>


                    {{-- Campo Vehículo --}}
                    <div class="col-md-6">
                        <label for="vehiculo_id" class="form-label">Vehículo (Placa - Modelo):</label>
                        <select name="vehiculo_id" id="vehiculo_id" class="form-control selectpicker show-tick" data-live-search="true" title="Seleccione un vehículo" data-size='7' autocomplete="off">
                            <option value="" selected disabled>Seleccione un vehículo</option>
                            @foreach ($vehiculos as $vehiculo)
                            <option value="{{ $vehiculo->id }}" {{ old('vehiculo_id') == $vehiculo->id ? 'selected' : '' }}>
                                {{ $vehiculo->placa }} - {{ $vehiculo->modelo->caracteristica->nombre }} ({{ $vehiculo->cliente->persona->razon_social ?? 'N/A' }})
                            </option>
                            @endforeach
                        </select>
                        @error('vehiculo_id')
                        <small class="text-danger">{{ '*'.$message }}</small>
                        @enderror
                    </div>

                    {{-- Campo Empleado (para la recepción) --}}
                    <div class="col-md-4">
                        <label for="empleado_id" class="form-label">Empleado que Recepciona:</label>
                        <select name="empleado_id" id="empleado_id" class="form-control selectpicker show-tick" data-live-search="true" title="Seleccione un empleado" data-size='7' autocomplete="off">
                            <option value="" selected disabled>Seleccione un empleado</option>
                            @foreach ($empleados as $empleado)
                                <option value="{{ $empleado->id }}" {{ old('empleado_id') == $empleado->id ? 'selected' : '' }}>
                                    {{ $empleado->razon_social }} - {{ $empleado->cargo }}
                                </option>
                            @endforeach
                        </select>
                        @error('empleado_id')
                        <small class="text-danger">{{ '*'.$message }}</small>
                        @enderror
                    </div>

                    {{-- Campo Fecha de Recepción --}}
                    <div class="col-md-4">
                        <label for="fecha_recepcion" class="form-label">Fecha y Hora de Recepción:</label>
                        <input type="datetime-local" name="fecha_recepcion" id="fecha_recepcion" class="form-control" value="{{ old('fecha_recepcion', now()->format('Y-m-d\TH:i')) }}" autocomplete="off">
                        @error('fecha_recepcion')
                        <small class="text-danger">{{ '*'.$message }}</small>
                        @enderror
                    </div>
                    {{-- Campo Video Enviado al Cliente --}}
<div class="col-md-4">
    <label class="form-label d-block">¿Se envió video del vehículo al cliente?</label>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="video" id="video_si" value="1" {{ old('video') == '1' ? 'checked' : '' }}>
        <label class="form-check-label" for="video_si">Sí</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="video" id="video_no" value="0" {{ old('video') == '0' ? 'checked' : '' }}>
        <label class="form-check-label" for="video_no">No</label>
    </div>
    @error('video_enviado')
        <small class="text-danger d-block">{{ '*'.$message }}</small>
    @enderror
</div>


                    
                    {{-- Campo Usuario (receptor, se puede precargar con el usuario autenticado) --}}
                    <div class="col-md-4">
                        <label for="usuario_id" class="form-label">Usuario del Sistema:</label>
                        {{-- El input visible (no enviado) --}}
                        <input type="text" id="usuario_nombre" class="form-control" value="{{ Auth::user()->name ?? 'Usuario no logueado' }}" readonly autocomplete="off">
                        {{-- El input oculto (enviado con el formulario) --}}
                        <input type="hidden" name="usuario_id" id="usuario_id" value="{{ Auth::id() }}" autocomplete="off">
                        @error('usuario_id')
                        <small class="text-danger">{{ '*'.$message }}</small>
                        @enderror
                    </div>


                    {{-- Campo Observaciones --}}
                    <div class="col-12">
                        <label for="observaciones" class="form-label">Observaciones:</label>
                        <textarea name="observaciones" id="observaciones" rows="4" class="form-control" autocomplete="off">{{ old('observaciones') }}</textarea>
                        @error('observaciones')
                        <small class="text-danger">{{ '*'.$message }}</small>
                        @enderror
                    </div>

                    {{-- Servicios a Realizar --}}
                    <div class="col-12 mt-4">
                        <h4 class="mb-3">Servicios Solicitados por el Cliente</h4>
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

                </div> {{-- Cierre de row g-4 --}}

            </div> {{-- Cierre de card-body --}}

            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Registrar Recepción</button>
            </div>
        </form>

        {{-- Ayuda --}}
        <div class="contenedor-boton-derecha">
            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                Ayuda
            </button>
        </div>

        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda en línea</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        Este formulario es para registrar la recepción de un vehículo en el taller. <br><br>
                        Debes seleccionar el cliente y el vehículo que ingresa. La fecha y hora de recepción se precargarán, pero puedes ajustarlas. El campo "Usuario del Sistema" mostrará tu usuario actual. Añade el "Empleado que Recepciona" el vehículo y cualquier observación relevante sobre el estado del vehículo al momento de la recepción. <br><br>
                        En la sección "Servicios Solicitados por el Cliente", puedes agregar los servicios que el cliente ha pedido que se realicen. Selecciona un servicio de la lista y haz clic en "Agregar Servicio". Puedes eliminar servicios de la lista si te equivocas. <br><br>
                        Al finalizar, presiona "Registrar Recepción" para guardar los datos.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

    </div> {{-- Cierre de card --}}
</div> {{-- Cierre de container-fluid --}}

<div class="modal fade" id="createClientModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createClientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content rounded-lg shadow-xl">
            <div class="modal-header bg-dark text-white rounded-t-lg p-4 flex justify-between items-center">
                <h1 class="modal-title text-xl font-semibold" id="createClientModalLabel">Agregar Nuevo Cliente</h1>
                <button type="button" class="btn-close text-white opacity-70 hover:opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-6 bg-white">
                <form action="{{ route('clientes.store') }}" method="post"id="clientForm" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label for="tipo_cliente_modal" class="form-label">Tipo de Cliente:</label>
                        <select class="form-control selectpicker" id="tipo_cliente_modal" name="tipo" data-live-search="true" title="Seleccione Tipo Cliente" autocomplete="off">
                            <option value="">Seleccione...</option>
                            <option value="NATURAL">NATURAL</option>
                            <option value="JURIDICA">JURIDICA</option>
                        </select>
                        <small id="tipo_cliente_modal-error" class="text-danger"></small>
                    </div>

                    {{-- Este div ahora está dentro de una columna y NO tiene display: none; --}}
                    <div class="col-md-6 mb-3" id="box-razon-social-modal">
                        <label for="razon_social_modal" class="form-label">Nombre / Razón Social:</label>
                        <input type="text" name="razon_social" id="razon_social_modal" class="form-control" placeholder="Ingrese nombre o razón social" autocomplete="organization">
                        <small id="razon_social_modal-error" class="text-danger"></small>
                    </div>

                    <div class="col-12">
                        <label for="direccion_modal" class="form-label">Dirección:</label>
                        <input type="text" name="direccion" id="direccion_modal" class="form-control" autocomplete="street-address">
                        <small id="direccion_modal-error" class="text-danger"></small>
                    </div>

                    <div class="col-6">
                        <label for="email_modal" class="form-label">Correo electrónico:</label>
                        <input type="email" name="email" id="email_modal" class="form-control" autocomplete="email">
                        <small id="email_modal-error" class="text-danger"></small>
                    </div>

                    <div class="col-6">
                        <label for="telefono_modal" class="form-label">Teléfono:</label>
                        <input type="number" name="telefono" id="telefono_modal" class="form-control" autocomplete="tel">
                        <small id="telefono_modal-error" class="text-danger"></small>
                    </div>

                    <div class="col-md-6">
                        <label for="documento_id_modal" class="form-label">Tipo de documento:</label>
                        <select class="form-select" name="documento_id" id="documento_id_modal" autocomplete="off">
                            <option value="" selected disabled>Seleccione una opción</option>
                            @foreach ($documentos as $documento)
                            <option value="{{ $documento->id }}">{{ $documento->nombre }}</option>
                            @endforeach
                        </select>
                        <small id="documento_id_modal-error" class="text-danger"></small>
                    </div>

                    <div class="col-md-6">
                        <label for="numero_documento_modal" class="form-label">Número de documento:</label>
                        <input type="text" name="numero_documento" id="numero_documento_modal" class="form-control" autocomplete="off">
                        <small id="numero_documento_modal-error" class="text-danger"></small>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-lg">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" form="clientForm" id="saveClientModalBtn" class="btn btn-dark">Guardar Cliente</button>
            
            </div> 
        </div>
    </div>
</div>

@endsection

@push('js')
{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- Script de Select2 --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Inicializar Selectpicker (para clientes y vehículos)
        $('.selectpicker').selectpicker();

        // Inicializar Select2 para el selector de servicios
        $('#servicio_select').select2({
            theme: 'bootstrap-5',
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true
        });

        // Lógica para filtrar vehículos al seleccionar un cliente
        $('#cliente_id').change(function() {
            var clienteId = $(this).val();
            var vehiculoSelect = $('#vehiculo_id');
            vehiculosSelect.selectpicker('destroy'); // Destruir el selectpicker para evitar problemas de actualización
            vehiculoSelect.empty().append('<option value="" selected disabled>Cargando vehículos...</option>').selectpicker('refresh');

            if (clienteId) {
                $.ajax({
                    url: '/api/clientes/' + clienteId + '/vehiculos',
                    method: 'GET',
                    success: function(response) {
                        vehiculoSelect.empty().append('<option value="" selected disabled>Seleccione un vehículo</option>');
                        $.each(response.vehiculos, function(index, vehiculo) {
                            var modeloNombre = vehiculo.modelo && vehiculo.modelo.caracteristica ? vehiculo.modelo.caracteristica.nombre : 'N/A';
                            vehiculoSelect.append(new Option(vehiculo.placa + ' - ' + modeloNombre, vehiculo.id));
                        });
                        vehiculoSelect.selectpicker();
                    },
                    error: function(xhr) {
                        console.error('Error al cargar vehículos:', xhr.responseText);
                        vehiculoSelect.empty().append('<option value="" selected disabled>Error al cargar vehículos</option>').selectpicker('refresh');
                    }
                });
            } else {
                vehiculoSelect.empty().append('<option value="" selected disabled>Seleccione un vehículo</option>').selectpicker('refresh');
            }
        });

        // --- Lógica para el Modal de Creación de Cliente ---

        // Listener para la verificación de número de documento en el modal
        $('#numero_documento_modal').on('input', function() {
            let input = $(this);
            let feedback = $('#numero_documento_modal-error');
            let numeroDocumento = input.val().trim();

            // Limpia clases y mensajes previos
            input.removeClass('is-valid is-invalid');
            feedback.text('');

            if (numeroDocumento.length > 0) {
                // Añadimos un pequeño retraso para no hacer peticiones en cada tecla
                clearTimeout(input.data('timer'));
                input.data('timer', setTimeout(function() {
                    $.ajax({
                        url: "{{ route('clientes.checkDocumento') }}", // Usar directamente la función route de Laravel
                        method: 'GET',
                        data: {
                            numero_documento: numeroDocumento
                        },
                        success: function(response) {
                            if (response.exists) {
                                input.addClass('is-invalid');
                                feedback.text('Este número de documento ya existe.');
                            } else {
                                input.addClass('is-valid');
                                feedback.text('Número de documento disponible.');
                            }
                        },
                        error: function(xhr) {
                            console.error('Error al verificar documento:', xhr.responseText);
                            input.addClass('is-invalid');
                            feedback.text('Error al verificar el documento.');
                        }
                    });
                }, 300)); // Espera 300ms antes de enviar la petición
            }
        });

        // Evento `submit` del formulario del modal (más robusto que un `click` en el botón)
        $('#clientForm').on('submit', function(e) {
            e.preventDefault(); // ¡IMPORTANTE! Previene el envío normal del formulario

            const form = $(this);
            const formData = form.serialize();
            const url = form.attr('action');

            // Limpiar mensajes de error previos
            form.find('small.text-danger').text('');
            form.find('.form-control').removeClass('is-invalid is-valid');
            form.find('.selectpicker').removeClass('is-invalid'); // Para los selectpicker del modal

            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Cerrar el modal
                        const createClientModal = bootstrap.Modal.getInstance(document.getElementById('createClientModal'));
                        createClientModal.hide();

                        // Añadir el nuevo cliente al selectpicker principal
                        let clienteSelect = $('#cliente_id');
                        let newOption = new Option(
                            response.cliente.razon_social + ' - ' + response.cliente.numero_documento,
                            response.cliente.id,
                            true, // Seleccionar por defecto
                            true  // Marcar como seleccionado
                        );
                        clienteSelect.append(newOption);
                        clienteSelect.selectpicker('refresh'); // Refrescar Bootstrap Select

                        // Mostrar SweetAlert de éxito
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // El formulario del modal ya se limpiará con el evento 'hidden.bs.modal'
                    } else {
                        // Aunque Laravel 422 suele ser el error, si 'success: false' viene en 200, manejamos aquí
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Ocurrió un error inesperado al guardar el cliente.'
                        });
                    }
                },
                error: function(xhr) {
                    // Manejar errores de validación (código 422) o errores generales
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        for (const field in errors) {
                            const errorMessage = errors[field][0];
                            // Usamos el ID completo del input en el modal (e.g., razon_social_modal)
                            const inputElement = $('#' + field + '_modal'); 
                            const errorElement = $('#' + field + '_modal-error');

                            if (inputElement.length) {
                                inputElement.addClass('is-invalid');
                            }
                            if (errorElement.length) {
                                errorElement.text(errorMessage);
                            }
                            // Caso especial para selectpickers, si no tienen un input directo
                            if (field === 'tipo') {
                                $('#tipo_cliente_modal').addClass('is-invalid');
                                $('#tipo_cliente_modal-error').text(errorMessage);
                            }
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de Validación',
                            text: 'Por favor, corrija los errores en el formulario del cliente.'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON.message || 'Ocurrió un error inesperado. Intente de nuevo.'
                        });
                        console.error('Error AJAX:', xhr.responseText);
                    }
                }
            });
        });

        // Evento para limpiar el formulario del modal al cerrarse (si no se guardó o si se guardó)
        $('#createClientModal').on('hidden.bs.modal', function() {
            let form = $('#clientForm');
            form[0].reset(); // Restablece los campos del formulario
            // Para selectpickers que no se resetean automáticamente con form.reset()
            $('#tipo_cliente_modal').selectpicker('val', ''); // Limpiar la selección del tipo de cliente
            $('#documento_id_modal').val(''); // Asegura que el select de documento se limpie
            
            form.find('small.text-danger').text(''); // Limpia mensajes de error
            form.find('.form-control').removeClass('is-invalid is-valid'); // Limpia clases de validación
            form.find('.selectpicker').selectpicker('refresh'); // Refresca todos los selectpickers del modal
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
            serviciosList.empty(); // Limpia el contenedor actual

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
                            <td>$${service.precio.toFixed(2)}</td>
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