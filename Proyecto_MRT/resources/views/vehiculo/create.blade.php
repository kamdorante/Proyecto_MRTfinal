@extends('layouts.app')

@section('title', 'Registrar Vehículo')

@push('css')
<style>
    #descripcion {
        resize: none;
    }

    body {
        font-family: 'Inter', sans-serif;
    }

    /* Custom styles for demonstration, using Tailwind where possible */
    .form-control.is-valid {
        border-color: #198754 !important;
        /* Bootstrap's success green */
    }

    .form-control.is-invalid {
        border-color: #dc3545 !important;
        /* Bootstrap's danger red */
    }

    /* Override Bootstrap's default button focus outline to be more subtle */
    .btn:focus {
        box-shadow: none !important;
    }

    /* Ensure modal content is scrollable if it gets too long */
    .modal-dialog-scrollable .modal-body {
        overflow-y: auto;
    }

    /* Custom red color for the button (Ya definido, pero para claridad) */
    .btn-custom-red {
        background-color: #ad2422;
    }

    .btn-custom-red:hover {
        background-color: #921f1d;
        /* Slightly darker shade for hover effect */
    }

    .btn-custom-red:focus {
        box-shadow: 0 0 0 0.25rem rgba(173, 36, 34, 0.5);
        /* Focus ring based on custom red */
    }
/* Estilos para el botón de ayuda circular */
    .contenedor-boton-derecha {
        position: fixed;
        bottom: 20px; /* Ajusta según sea necesario */
        right: 20px; /* Ajusta según sea necesario */
        z-index: 1030; /* Asegura que esté por encima de otros elementos */
    }

    .btn-help-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 1.2rem; /* Ajusta el tamaño del ícono */
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); /* Sombra para que destaque */
    }

</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.min.css">
{{-- Font Awesome para los iconos --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush


@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('vehiculos.index') }}">Vehículos</a></li>
        <li class="breadcrumb-item active">Registrar Vehículo</li>
    </ol>

     <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>

    <div class="card">
        <form action="{{ route('vehiculos.store') }}" method="post">
            @csrf
            <div class="card-body text-bg-light">

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="cliente_id" class="form-label"><span class="text-danger">*</span>Cliente:</label>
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

                    <div class="col-md-3">
                        <label for="marca_id" class="form-label"><span class="text-danger">*</span>Marca:</label>
                        <div class="input-group">
                            <select data-size="4" title="Seleccione una marca" data-live-search="true" name="marca_id" id="marca_id" class="form-control selectpicker show-tick">
                                <option value="">No tiene marca</option>
                                @foreach ($marcas as $marca)
                                <option value="{{$marca->id}}" {{ old('marca_id') == $marca->id ? 'selected' : '' }}>{{$marca->nombre}}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-mrt btn-add-modal" data-bs-toggle="modal" data-bs-target="#createBrandModal">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        @error('marca_id')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror

                    </div>


                    {{-- INICIO: NUEVO CAMPO DE MODELO --}}
                    <div class="col-md-3 ">
                        <label for="modelo_id" class="form-label"><span class="text-danger">*</span>Modelo:</label>
                        <div class="input-group">
                        <select data-size="4" title="Seleccione un modelo" data-live-search="true" name="modelo_id" id="modelo_id" class="form-control selectpicker show-tick" disabled>
                            <option value="">Seleccione una marca primero</option>
                        </select>
                        <button type="button" class="btn btn-mrt btn-add-modal" data-bs-toggle="modal" data-bs-target="#createBrandModal">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    @error('modelo_id')
                    <small class="text-danger">{{'*'.$message}}</small>
                    @enderror
                </div>


                {{-- FIN: NUEVO CAMPO DE MODELO --}}

                <div class="col-md-4">
                    <label for="año" class="form-label"><span class="text-danger">*</span>Año:</label>
                    <input type="text" name="año" id="año" class="form-control" value="{{ old('año') }}">
                    @error('año')
                    <small class="text-danger">{{ '*'.$message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="placa" class="form-label"><span class="text-danger">*</span>Placa:</label>
                    <input type="text" name="placa" id="placa" class="form-control" value="{{ old('placa') }}">
                    @error('placa')
                    <small class="text-danger">{{ '*'.$message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="color" class="form-label"><span class="text-danger">*</span>Color:</label>
                    <input type="text" name="color" id="color" class="form-control" value="{{ old('color') }}">
                    @error('color')
                    <small class="text-danger">{{ '*'.$message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <textarea name="descripcion" id="descripcion" rows="3" class="form-control">{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                    <small class="text-danger">{{ '*'.$message }}</small>
                    @enderror
                </div>
            </div>

    </div>
    <div class="card-footer text-center">
        <button type="submit" class="btn btn-dark">Guardar</button>
    </div>
    </form>

    <div class="modal fade" id="createClientModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createClientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content rounded-lg shadow-xl">
                <div class="modal-header bg-dark text-white rounded-t-lg p-4 flex justify-between items-center">
                    <h1 class="modal-title text-xl font-semibold" id="createClientModalLabel">Agregar Nuevo Cliente</h1>
                    <button type="button" class="btn-close text-white opacity-70 hover:opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-6 bg-white">
                    <form action="{{ route('clientes.store') }}" method="post" id="clientForm" class="row g-3">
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

    {{-- Modal de Marca --}}
    <div class="modal fade" id="createBrandModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createBrandModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content rounded-lg shadow-xl">
                <div class="modal-header bg-gray-800 text-white rounded-t-lg p-4 flex justify-between items-center">
                    <h1 class="modal-title text-xl font-semibold" id="createBrandModalLabel">Agregar Marca</h1>
                    <button type="button" class="btn-close text-white opacity-70 hover:opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-6 bg-white">
                    <form action="{{ route('marcas.store') }}" method="post" id="BrandForm">
                        @csrf
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="col-span-1">
                                    <label for="nombreMarcaModal" class="block text-sm font-medium text-gray-700 mb-1">Nombre:</label>
                                    <input type="text" name="nombre" id="nombreMarcaModal" class="form-control block w-full ..." placeholder="Nombre de la marca">
                                    <small id="nombreMarcaModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                    @error('nombre')
                                    <small class="text-danger">{{'*'.$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-span-full">
                                <label for="descripcionMarcaModal" class="block text-sm font-medium text-gray-700 mb-1">Descripción:</label>
                                <textarea name="descripcion" id="descripcionMarcaModal" rows="3" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm resize-none" placeholder="Descripción de la marca"></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-lg">
                    <button type="button" class="px-4 py-2 bg-gray-600 text-white font-semibold rounded-md shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-75" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" form="BrandForm" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- INICIO: NUEVO MODAL PARA AGREGAR MODELOS --}}
    <div class="modal fade" id="createModeloModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createModeloModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content rounded-lg shadow-xl">
                <div class="modal-header bg-gray-800 text-white rounded-t-lg p-4 flex justify-between items-center">
                    <h1 class="modal-title text-xl font-semibold" id="createModeloModalLabel">Agregar Modelo</h1>
                    <button type="button" class="btn-close text-white opacity-70 hover:opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-6 bg-white">
                    <form action="{{ route('modelos.store') }}" method="post" id="createModeloForm">
                        @csrf
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="col-span-1">
                                    <label for="nombreModeloModal" class="block text-sm font-medium text-gray-700 mb-1">Nombre:</label>
                                    <input type="text" name="nombre" id="nombreModeloModal" class="form-control block w-full ..." placeholder="Nombre del modelo">
                                    <small id="nombreModeloModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                </div>
                                <div class="col-span-1">
                                    <label for="marcaModeloModal" class="block text-sm font-medium text-gray-700 mb-1">Marca:</label>
                                    <select data-size="4" title="Seleccione una marca para el modelo" data-live-search="true" name="marca_id" id="marcaModeloModal" class="form-control selectpicker show-tick">
                                        <option value="">Seleccione una marca</option>
                                        @foreach ($marcas as $item)
                                        <option value="{{$item->id}}">{{$item->nombre}}</option>
                                        @endforeach
                                    </select>
                                    <small id="marcaModeloModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                </div>
                            </div>
                            <div class="col-span-full">
                                <label for="descripcionModeloModal" class="block text-sm font-medium text-gray-700 mb-1">Descripción:</label>
                                <textarea name="descripcion" id="descripcionModeloModal" rows="3" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm resize-none" placeholder="Descripción del modelo"></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-lg">
                    <button type="button" class="px-4 py-2 bg-gray-600 text-white font-semibold rounded-md shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-75" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" form="createModeloForm" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75">Guardar</button>
                </div>
            </div>
        </div>
    </div>

   <div class="contenedor-boton-derecha">
            <button type="button" class="btn btn-dark btn-help-circle" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                <i class="fas fa-question"></i>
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
                        Este formulario es para registrar un vehículo en el sistema. <br><br>
                        Todos los campos marcados con * son obligatorios. Debes seleccionar un cliente, una marca, y completar los datos del vehículo como modelo, año, placa, etc. <br><br>
                        Al finalizar, presiona "Guardar" para registrar el vehículo.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('js')
{{-- Asegúrate de que jQuery esté incluido ANTES de este script --}}
{{-- Ejemplo: <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script> --}}

{{-- SweetAlert2 (Solo una versión, la .all.min.js es la más completa) --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.all.min.js"></script>
{{-- Script de Select2 --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- Script de Bootstrap-select (necesario para .selectpicker()) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
{{-- Script de Bootstrap (necesario para bootstrap.Modal) --}}
{{-- Ejemplo: <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script> --}}


<script>
    $(document).ready(function() {
        // Inicializar Selectpicker (para clientes y vehículos)
        $('.selectpicker').selectpicker();



        // Lógica para filtrar vehículos al seleccionar un cliente
        $('#cliente_id').change(function() {
            var clienteId = $(this).val();
            var vehiculoSelect = $('#vehiculo_id');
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
                        vehiculoSelect.selectpicker('refresh');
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
                        url: "{{ route('clientes.checkDocumento') }}",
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

                        // Añadir el nuevo cliente al selectpicker principal (RECEPCIÓN DEL VEHÍCULO)
                        let clienteSelect = $('#cliente_id');
                        let newOption = new Option(
                            response.cliente.razon_social + ' - ' + response.cliente.numero_documento,
                            response.cliente.id,
                            true, // Seleccionar por defecto
                            true // Marcar como seleccionado
                        );
                        clienteSelect.append(newOption);
                        clienteSelect.selectpicker('refresh'); // Refrescar Bootstrap Select
                        // Disparar el evento change para cargar los vehículos del nuevo cliente
                        clienteSelect.trigger('change');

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
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Ocurrió un error inesperado al guardar el cliente.'
                        });
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        for (const field in errors) {
                            const errorMessage = errors[field][0];
                            const inputElement = $('#' + field + '_modal');
                            const errorElement = $('#' + field + '_modal-error');

                            if (inputElement.length) {
                                inputElement.addClass('is-invalid');
                            }
                            if (errorElement.length) {
                                errorElement.text(errorMessage);
                            }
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

        // Evento para limpiar el formulario del modal al cerrarse
        $('#createClientModal').on('hidden.bs.modal', function() {
            let form = $('#clientForm');
            form[0].reset();
            $('#tipo_cliente_modal').selectpicker('val', '');
            $('#documento_id_modal').val('');

            form.find('small.text-danger').text('');
            form.find('.form-control').removeClass('is-invalid is-valid');
            form.find('.selectpicker').selectpicker('refresh');
        });

        // --- LÓGICA DE CARGA DINÁMICA DE MODELOS ---
        $('#marca_id').change(function() {
            var marcaId = $(this).val();
            var modeloSelect = $('#modelo_id');
            var modeloError = $('#modelo_id-error');

            modeloSelect.empty().selectpicker('refresh'); // Limpiar y refrescar el select de modelos

            if (marcaId) {
                // Habilitar el select de modelos
                modeloSelect.prop('disabled', false).selectpicker('refresh');

                // Realizar la petición AJAX para obtener modelos
                $.ajax({
                    url: '{{ route('vehiculos.get-modelos-por-marca') }}',
                    type: 'GET',
                    data: {
                        marca_id: marcaId
                    },
                    success: function(response) {
                        if (response.length > 0) {
                            $.each(response, function(key, value) {
                                modeloSelect.append($('<option>', {
                                    value: value.id,
                                    text: value.nombre
                                }));
                            });
                            modeloSelect.selectpicker('refresh');
                            modeloError.text(''); // Limpiar cualquier error previo
                        } else {
                            modeloSelect.append($('<option>', {
                                value: '',
                                text: 'No hay modelos para esta marca'
                            }));
                            modeloSelect.prop('disabled', true).selectpicker('refresh');
                            // No mostrar error aquí, es una condición normal
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error al cargar modelos:", error);
                        modeloSelect.empty().append($('<option>', {
                            value: '',
                            text: 'Error al cargar modelos'
                        }));
                        modeloSelect.prop('disabled', true).selectpicker('refresh');
                        modeloError.text('Error al cargar los modelos.');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de Conexión',
                            text: 'No se pudieron cargar los modelos para la marca seleccionada.',
                            confirmButtonText: 'Entendido'
                        });
                    }
                });
            } else {
                // Si no se selecciona ninguna marca, deshabilitar y vaciar el select de modelos
                modeloSelect.empty().append($('<option>', {
                    value: '',
                    text: 'Seleccione una marca primero'
                }));
                modeloSelect.prop('disabled', true).selectpicker('refresh');
                modeloError.text('');
            }
        });

        // Selectores específicos para los campos del modal de marca
        const nombreInputMarcaModal = document.querySelector('#createBrandModal #nombreMarcaModal');
        const descripcionInputMarcaModal = document.querySelector('#createBrandModal #descripcionMarcaModal');
        const nombreErrorMarcaModal = document.querySelector('#createBrandModal #nombreMarcaModal-error');
        const brandForm = document.querySelector('#createBrandModal form');

        // Listener para limpiar los campos del modal cuando se cierra
        $('#createBrandModal').on('hidden.bs.modal', function() {
            brandForm.reset();
            nombreErrorMarcaModal.text('');
            nombreInputMarcaModal.classList.remove('is-invalid', 'is-valid');
            descripcionInputMarcaModal.classList.remove('is-invalid', 'is-valid');
            // Si tuvieras un error para la descripción, también lo limpiarías
            // $('#createBrandModal #descripcion-error').text('');
        });


        // **CORRECCIÓN AQUÍ: Implementar la verificación AJAX para el nombre de la marca**
        nombreInputMarcaModal.addEventListener('input', function() {
            const nombre = this.value.trim();
            if (nombre.length >= 2) { // Puedes ajustar la longitud mínima para verificar
                $.ajax({
                    url: "{{ route('marcas.verificarNombre') }}", // RUTA CORRECTA para verificar nombre de marca
                    method: 'POST',
                    data: {
                        nombre: nombre,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.disponible) {
                            nombreErrorMarcaModal.text('');
                            nombreInputMarcaModal.classList.remove('is-invalid');
                            nombreInputMarcaModal.classList.add('is-valid');
                        } else {
                            nombreErrorMarcaModal.text('Este nombre de marca ya existe.');
                            nombreInputMarcaModal.classList.remove('is-valid');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error en la petición AJAX de verificación de nombre de marca:", error);
                        nombreErrorMarcaModal.text('Error al verificar el nombre de la marca.');
                        nombreInputMarcaModal.classList.remove('is-valid');
                        nombreInputMarcaModal.classList.add('is-invalid');
                    }
                });
            } else {
                nombreErrorMarcaModal.text('');
                nombreInputMarcaModal.classList.remove('is-valid');
                nombreInputMarcaModal.classList.remove('is-invalid');
            }
        });

        // Bloque de envío de formulario del modal de marca (donde aplicamos SweetAlert)
        brandForm.addEventListener('submit', function(event) {
            event.preventDefault();

            const formData = new FormData(this);

            $.ajax({
                url: "{{ route('marcas.store') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        // --- AQUÍ SE USA SweetAlert PARA EL ÉXITO ---
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: response.message,
                            showConfirmButton: false, // No mostrar botón de confirmación
                            timer: 1500 // Cerrar automáticamente después de 1.5 segundos
                        });
                        // --- FIN SweetAlert ÉXITO ---

                        const myModalEl = document.getElementById('createBrandModal');
                        const modal = bootstrap.Modal.getInstance(myModalEl);
                        if (modal) {
                            modal.hide(); // Ocultar el modal
                        }

                        // Agrega y selecciona la nueva marca
                        $('#marca_id').append($('<option>', {
                            value: response.brand.id,
                            text: response.brand.nombre,
                            selected: true
                        }));
                        $('#marca_id').selectpicker('refresh'); // Refresca el selectpicker

                        // Limpia los campos del formulario del modal (ahora también se hace al cerrar el modal)
                        brandForm.reset();
                        nombreErrorMarcaModal.text(''); // Limpia el mensaje de error del nombre
                        nombreInputMarcaModal.classList.remove('is-invalid', 'is-valid'); // Remueve clases de validación
                        descripcionInputMarcaModal.classList.remove('is-invalid', 'is-valid');

                    } else {
                        // --- AQUÍ SE USA SweetAlert PARA ERRORES GENERALES DEL BACKEND ---
                        Swal.fire({
                            icon: 'error',
                            title: '¡Error!',
                            text: 'Error al guardar la marca: ' + response.message,
                            showConfirmButton: true // Mostrar botón de confirmación para que el usuario cierre
                        });
                        // --- FIN SweetAlert ERROR GENERAL ---
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    if (errors) {
                        if (errors.nombre) {
                            nombreErrorMarcaModal.text(errors.nombre[0]); // Muestra el primer error de 'nombre'
                            nombreInputMarcaModal.classList.add('is-invalid');
                            nombreInputMarcaModal.classList.remove('is-valid'); // Asegurarse de quitar valid si hay error
                            // --- OPCIONAL: SweetAlert para errores de validación específicos ---
                            Swal.fire({
                                icon: 'warning', // O 'info'
                                title: 'Error de validación',
                                text: 'Por favor, revisa el campo de nombre de marca: ' + errors.nombre[0],
                                showConfirmButton: true
                            });
                            // --- FIN OPCIONAL SweetAlert VALIDACIÓN ---
                        } else {
                            nombreErrorMarcaModal.text('');
                            nombreInputMarcaModal.classList.remove('is-invalid');
                        }

                        if (errors.descripcion) { // Manejo de errores para la descripción
                            document.querySelector('#createBrandModal #descripcionMarcaModal-error').textContent = errors.descripcion[0];
                            descripcionInputMarcaModal.classList.add('is-invalid');
                            descripcionInputMarcaModal.classList.remove('is-valid');
                        } else {
                            document.querySelector('#createBrandModal #descripcionMarcaModal-error').textContent = '';
                            descripcionInputMarcaModal.classList.remove('is-invalid');
                        }
                    } else {
                        // --- AQUÍ SE USA SweetAlert PARA ERRORES INESPERADOS DE AJAX ---
                        Swal.fire({
                            icon: 'error',
                            title: '¡Error Inesperado!',
                            text: 'Ocurrió un error inesperado al guardar la marca. Por favor, inténtalo de nuevo.',
                            showConfirmButton: true
                        });
                        // --- FIN SweetAlert ERROR INESPERADO ---
                        console.error("Error en la petición AJAX:", xhr.responseText);
                    }
                }
            });
        });

        // Modelo Modal
        const createModeloForm = document.getElementById('createModeloForm');
        const nombreInputModeloModal = document.getElementById('nombreModeloModal');
        const nombreErrorModeloModal = $('#nombreModeloModal-error');
        const marcaInputModeloModal = document.getElementById('marcaModeloModal');
        const marcaErrorModeloModal = $('#marcaModeloModal-error');
        const descripcionInputModeloModal = document.getElementById('descripcionModeloModal');

        // Limpiar campos del modal de modelo al cerrarse
        $('#createModeloModal').on('hidden.bs.modal', function() {
            createModeloForm.reset();
            nombreErrorModeloModal.text('');
            nombreInputModeloModal.classList.remove('is-invalid', 'is-valid');
            marcaErrorModeloModal.text('');
            marcaInputModeloModal.classList.remove('is-invalid', 'is-valid');
            descripcionInputModeloModal.classList.remove('is-invalid', 'is-valid');
            $('#marcaModeloModal').selectpicker('val', ''); // Limpiar la selección de marca en el modal
        });

        // Verificación de nombre de modelo en tiempo real
        nombreInputModeloModal.addEventListener('input', function() {
            const nombre = this.value.trim();
            const marcaId = marcaInputModeloModal.value; // Obtener la marca seleccionada en el modal
            if (nombre.length >= 2 && marcaId) { // Solo verificar si hay nombre y marca
                $.ajax({
                    url: "{{ route('modelos.verificarNombre') }}", // Necesitas crear esta ruta y método en tu ModeloController
                    method: 'POST',
                    data: {
                        nombre: nombre,
                        marca_id: marcaId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.disponible) {
                            nombreErrorModeloModal.text('');
                            nombreInputModeloModal.classList.remove('is-invalid');
                            nombreInputModeloModal.classList.add('is-valid');
                        } else {
                            nombreErrorModeloModal.text('Este nombre de modelo ya existe para esta marca.');
                            nombreInputModeloModal.classList.remove('is-valid');
                            nombreInputModeloModal.classList.add('is-invalid');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error en la petición AJAX de verificación de nombre de modelo:", error);
                        nombreErrorModeloModal.text('Error al verificar el nombre del modelo.');
                        nombreInputModeloModal.classList.remove('is-valid');
                        nombreInputModeloModal.classList.add('is-invalid');
                    }
                });
            } else {
                nombreErrorModeloModal.text('');
                nombreInputModeloModal.classList.remove('is-valid');
                nombreInputModeloModal.classList.remove('is-invalid');
            }
        });

        // Envío del formulario del modal de modelo
        createModeloForm.addEventListener('submit', function(event) {
            event.preventDefault();
            const formData = new FormData(this);

            $.ajax({
                url: "{{ route('modelos.store') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                        const myModalEl = document.getElementById('createModeloModal');
                        const modal = bootstrap.Modal.getInstance(myModalEl);
                        if (modal) {
                            modal.hide();
                        }

                        // Agrega y selecciona el nuevo modelo en el select de producto
                        // Solo si la marca del nuevo modelo coincide con la marca seleccionada actualmente
                        const selectedMarcaId = $('#marca_id').val();
                        if (selectedMarcaId && selectedMarcaId == response.modelo.marca_id) {
                            $('#modelo_id').append($('<option>', {
                                value: response.modelo.id,
                                text: response.modelo.nombre,
                                selected: true
                            }));
                            $('#modelo_id').selectpicker('refresh');
                            $('#modelo_id').prop('disabled', false).selectpicker('refresh'); // Asegurarse de que esté habilitado
                        }

                        createModeloForm.reset();
                        nombreErrorModeloModal.text('');
                        nombreInputModeloModal.classList.remove('is-invalid', 'is-valid');
                        marcaErrorModeloModal.text('');
                        marcaInputModeloModal.classList.remove('is-invalid', 'is-valid');
                        descripcionInputModeloModal.classList.remove('is-invalid', 'is-valid');

                        // Refrescar el selectpicker del modal para la marca seleccionada
                        $('#marcaModeloModal').selectpicker('val', ''); // Limpiar la selección de marca en el modal

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Hubo un problema al guardar el modelo.',
                            confirmButtonText: 'Entendido'
                        });
                        if (response.errors) {
                            if (response.errors.nombre) {
                                nombreErrorModeloModal.text(response.errors.nombre[0]);
                                nombreInputModeloModal.classList.add('is-invalid');
                            } else {
                                nombreErrorModeloModal.text('');
                                nombreInputModeloModal.classList.remove('is-invalid');
                            }
                            if (response.errors.marca_id) {
                                marcaErrorModeloModal.text(response.errors.marca_id[0]);
                                marcaInputModeloModal.classList.add('is-invalid');
                            } else {
                                marcaErrorModeloModal.text('');
                                marcaInputModeloModal.classList.remove('is-invalid');
                            }
                        }
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de Conexión',
                        text: 'No se pudo conectar con el servidor. Inténtalo de nuevo más tarde.',
                        confirmButtonText: 'Entendido'
                    });
                    console.error("Error en la petición AJAX del modal de modelo:", error);
                    console.error("XHR responseText:", xhr.responseText);
                }
            });
        });

    });
</script>
@endpush