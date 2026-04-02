@extends('layouts.app')

@section('title', 'Asignación de Servicio a Vehículo')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Estilos generales para un mejor aspecto */
    .card-header {
        background-color: #343a40;
        /* Dark background for header */
        color: #fff;
        /* White text for header */
        font-weight: bold;
    }

    .form-label {
        font-weight: 600;
        color: #343a40;
    }

    .select2-container .select2-selection--single {
        height: calc(2.25rem + 2px);
        /* Bootstrap's form-control height */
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
        background-color: #0d6efd !important;
        /* Primary color for highlighted options */
        color: white;
    }

    .select2-container--default .select2-results__option--selected {
        background-color: #e9ecef;
        /* Light gray for selected options */
        color: #212529;
    }

    /* Estilos para el modal de diagnóstico */
    #diagnosticoModal .card-header {
        background-color: #0d6efd;
        /* Un color distinto para el modal de diagnóstico si quieres */
    }

    #diagnosticoModal .form-label-static {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.25rem;
    }

    #diagnosticoModal .info-value,
    #diagnosticoModal .info-textarea {
        background-color: #f8f9fa;
        padding: 0.5rem 0.75rem;
        border-radius: 0.25rem;
        border: 1px solid #dee2e6;
        margin-bottom: 1rem;
        color: #212529;
        white-space: pre-wrap;
        word-wrap: break-word;
        min-height: auto;
        /* Ajusta la altura automáticamente */
    }

    #diagnosticoModal .info-textarea {
        min-height: 80px;
        overflow-y: auto;
    }

    #diagnosticoModal .list-group-item {
        background-color: #f1f1f1;
        border-color: #e9ecef;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Asignación de Servicio a Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('asignacionVehiculos.index')}}">Asignaciones</a></li>
        <li class="breadcrumb-item active">Nueva Asignación</li>
    </ol>

    <div class="card text-bg-light mb-4">
        <div class="card-header">
            Datos de la Asignación
        </div>
        <form action="{{ route('asignacionVehiculos.store') }}" method="post" id="asignacionForm">
            @csrf
            <div class="card-body">
                <div class="row g-3">

                    {{-- Recepción del Vehículo --}}
                    <div class="col-md-6">
                        <label for="recepcion_vehiculo_id" class="form-label">Vehículo en Recepción:</label>
                        <div class="input-group">
                            <select class="form-select select2" name="recepcion_vehiculo_id" id="recepcion_vehiculo_id">
                                <option value="" selected disabled>Seleccione una recepción</option>
                                @foreach ($recepcionesPendientes as $recepcion)
                                <option value="{{ $recepcion->id }}" data-diagnostico-id="{{ $recepcion->diagnostico->id ?? '' }}" {{ old('recepcion_vehiculo_id') == $recepcion->id ? 'selected' : '' }}>
                                    {{ $recepcion->vehiculo->marca->caracteristica->nombre }} {{ $recepcion->vehiculo->modelo->caracteristica->nombre }} (Placa: {{ $recepcion->vehiculo->placa }}) - Cliente: {{ $recepcion->cliente->persona->razon_social }}
                                </option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary" type="button" id="view_diagnostico_btn" data-bs-toggle="modal" data-bs-target="#diagnosticoModal">Ver Diagnóstico</button>
                        </div>
                        @error('recepcion_vehiculo_id')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                    {{-- Código de Asignación (Auto-generado o manual) --}}
                    <div class="col-md-4">
                        <label for="codigo" class="form-label">Código de Asignación:</label>
                        <input type="text" name="codigo" id="codigo" class="form-control" value="{{ old('codigo', $nextCodigo) }}" readonly>
                        @error('codigo')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="empleado_id" class="form-label">Empleado a Cargo:</label>
                        <select class="form-select select2" name="empleado_id" id="empleado_id">
                            <option value="" selected disabled>Seleccione un empleado</option>
                            @foreach ($empleados as $empleado)
                            <option value="{{ $empleado->id }}" {{ old('empleado_id') == $empleado->id ? 'selected' : '' }}>
                                {{ $empleado->razon_social }} ({{ $empleado->cargo }})
                            </option>
                            @endforeach
                        </select>
                        @error('empleado_id')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                    {{-- Fecha de Asignación (por defecto, la fecha actual) --}}
                    <div class="col-md-4">
                        <label for="fecha_asignacion" class="form-label">Fecha de Asignación:</label>
                        <input type="datetime-local" name="fecha_asignacion" id="fecha_asignacion" class="form-control" value="{{ old('fecha_asignacion', \Carbon\Carbon::now()->format('Y-m-d\TH:i')) }}">
                        @error('fecha_asignacion')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Costo Total (se calculará con JS o se llenará al final) --}}
                    <div class="col-md-4">
                        <label for="costo_total" class="form-label">Costo Total:</label>
                        <input type="number" step="0.01" name="costo_total" id="costo_total" class="form-control" value="{{ old('costo_total', 0.00) }}" readonly>
                        @error('costo_total')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Descripción del Servicio General --}}
                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción del Servicio General:</label>
                        <textarea name="descripcion" id="descripcion" rows="3" class="form-control">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Servicios a Realizar --}}
                    <div class="col-12 mt-4">
                        <h4 class="mb-3">Servicios a Realizar</h4>
                        <div class="input-group mb-3">
                            <select class="form-select select2" id="servicio_select">
                                <option value="" selected disabled>Seleccione un servicio</option>
                                @foreach ($servicios as $servicio)
                                <option value="{{ $servicio->id }}" data-precio="{{ $servicio->precio_estimado }}">{{ $servicio->nombre }} - ${{ number_format($servicio->precio_estimado, 2) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-outline-secondary" type="button" id="add_servicio_btn">Agregar Servicio</button>
                        </div>
                        <div id="servicios_list">
                            {{-- Aquí se agregarán dinámicamente los servicios en una tabla --}}
                        </div>
                        @error('servicios_ids')
                        <small class="text-danger d-block">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Productos a Utilizar --}}
                    <div class="col-12 mt-4">
                        <h4 class="mb-3">Productos a Utilizar</h4>
                        <div class="input-group mb-3">
                            <select class="form-select select2" id="producto_select">
                                <option value="" selected disabled>Seleccione un producto</option>
                                @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}" data-precio="{{ $producto->precio }}">{{ $producto->nombre }} - ${{ number_format($producto->precio, 2) }}</option>
                                @endforeach
                            </select>
                            <input type="number" id="producto_cantidad" class="form-control" placeholder="Cantidad" min="1" value="1" style="max-width: 120px;">
                            <button class="btn btn-outline-secondary" type="button" id="add_producto_btn">Agregar Producto</button>
                        </div>
                        <div id="productos_list">
                            {{-- Aquí se agregarán dinámicamente los productos en una tabla --}}
                        </div>
                        @error('productos_ids')
                        <small class="text-danger d-block">{{'*'.$message}}</small>
                        @enderror
                        @error('productos_cantidades')
                        <small class="text-danger d-block">{{'*'.$message}}</small>
                        @enderror
                    </div>

                </div>
            </div>
            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Guardar Asignación</button>
            </div>
        </form>
    </div>

    {{-- Modal de Diagnóstico (el que quieres mostrar) --}}
    <div class="modal fade" id="diagnosticoModal" tabindex="-1" aria-labelledby="diagnosticoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="diagnosticoModalLabel">Detalle del Diagnóstico</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="diagnosticoModalBody">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de Ayuda --}}
    <div class="contenedor-boton-derecha">
        <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            Ayuda
        </button>
    </div>

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda en línea: Asignación de Vehículos</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Este formulario te permite registrar la asignación de un servicio a un vehículo que ha sido recepcionado en el taller.
                    <br><br>
                    * **Vehículo en Recepción:** Selecciona el vehículo que ha llegado al taller para el servicio. Esta lista muestra las recepciones pendientes.
                    * **Ver Diagnóstico:** Si la recepción seleccionada tiene un diagnóstico asociado, aparecerá un botón "Ver Diagnóstico" para revisar los detalles del mismo.
                    * **Empleado a Cargo:** Asigna el empleado responsable de realizar o supervisar el servicio.
                    * **Código de Asignación:** Este código se genera automáticamente para identificar la asignación.
                    * **Fecha de Asignación:** Se prellena con la fecha y hora actual, pero puedes ajustarla si es necesario.
                    * **Costo Total:** Este campo se actualizará automáticamente a medida que agregues servicios y productos.
                    * **Descripción del Servicio General:** Un espacio para añadir notas generales sobre el trabajo a realizar.
                    * **Servicios a Realizar:** Utiliza el buscador para añadir los servicios específicos que se le harán al vehículo. Puedes añadir varios.
                    * **Productos a Utilizar:** Añade los repuestos o productos necesarios para el servicio, especificando la cantidad. También puedes añadir varios.
                    <br><br>
                    Una vez que hayas completado todos los detalles, haz clic en **"Guardar Asignación"**. Si hay algún error, se te indicará debajo del campo correspondiente.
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
{{-- SweetAlert2 para notificaciones bonitas --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- Select2 para selectores con búsqueda --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    const diagnosticoShowInModalTemplateUrl = "<?php echo e(route('diagnosticos.showInModal', ['diagnostico' => ':id'])); ?>";


    $(document).ready(function() {
        // Inicializar Select2 en los selectores con el tema de Bootstrap 5
        $('.select2').select2({
            theme: 'bootstrap-5'
        });

        // Inicializar arrays para guardar IDs y cantidades de servicios/productos
        let selectedServices = [];
        let selectedProducts = [];
        let totalCost = parseFloat($('#costo_total').val()) || 0;

        // Función para actualizar el costo total (tu lógica existente)
        function updateTotalCost() {
            let currentTotal = 0;
            selectedServices.forEach(function(service) {
                currentTotal += parseFloat(service.precio);
            });
            selectedProducts.forEach(function(product) {
                currentTotal += parseFloat(product.precio) * parseInt(product.cantidad);
            });
            totalCost = currentTotal;
            $('#costo_total').val(totalCost.toFixed(2));
        }

        // Lógica para agregar Servicios (tu lógica existente)
        $('#add_servicio_btn').on('click', function() {
            const servicioSelect = $('#servicio_select');
            const servicioId = servicioSelect.val();
            const servicioText = servicioSelect.find('option:selected').text();
            const servicioPrecio = parseFloat(servicioSelect.find('option:selected').data('precio'));

            if (!servicioId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Por favor, selecciona un servicio para agregar.',
                    showConfirmButton: false,
                    timer: 2000
                });
                return;
            }

            if (selectedServices.some(s => s.id == servicioId)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Servicio ya agregado',
                    text: 'Este servicio ya ha sido añadido a la lista.',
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
            updateTotalCost();
            servicioSelect.val('').trigger('change');
        });

        // Función para renderizar los servicios (tu lógica existente)
        function renderServices() {
            const serviciosList = $('#servicios_list');
            serviciosList.empty();

            if (selectedServices.length > 0) {
                let tableHtml = `<table class="table table-bordered table-striped mt-3"><thead class="table-dark"><tr><th>Servicio</th><th>Precio</th><th>Acciones</th></tr></thead><tbody>`;
                selectedServices.forEach(function(service, index) {
                    tableHtml += `<tr class="service-item"><td class="service-name">${service.nombre}</td><td>$${service.precio.toFixed(2)}</td><td><input type="hidden" name="servicios_ids[]" value="${service.id}"><button type="button" class="btn btn-sm btn-danger remove-btn" data-index="${index}" data-type="service">Eliminar</button></td></tr>`;
                });
                tableHtml += `</tbody></table>`;
                serviciosList.append(tableHtml);
            } else {
                serviciosList.append('<p class="text-muted">No hay servicios agregados.</p>');
            }
        }

        // Lógica para agregar Productos (tu lógica existente)
        $('#add_producto_btn').on('click', function() {
            const productoSelect = $('#producto_select');
            const productoId = productoSelect.val();
            const productoText = productoSelect.find('option:selected').text();
            const productoPrecio = parseFloat(productoSelect.find('option:selected').data('precio'));
            const productoCantidad = parseInt($('#producto_cantidad').val());

            if (!productoId || isNaN(productoCantidad) || productoCantidad < 1) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Selecciona un producto y una cantidad válida.',
                    showConfirmButton: false,
                    timer: 2000
                });
                return;
            }

            const existingProductIndex = selectedProducts.findIndex(p => p.id == productoId);
            if (existingProductIndex !== -1) {
                selectedProducts[existingProductIndex].cantidad += productoCantidad;
            } else {
                selectedProducts.push({
                    id: productoId,
                    nombre: productoText.split(' - ')[0],
                    precio: productoPrecio,
                    cantidad: productoCantidad
                });
            }

            renderProducts();
            updateTotalCost();
            productoSelect.val('').trigger('change');
            $('#producto_cantidad').val(1);
        });

        // Función para renderizar los productos (tu lógica existente)
        function renderProducts() {
            const productosList = $('#productos_list');
            productosList.empty();

            if (selectedProducts.length > 0) {
                let tableHtml = `<table class="table table-bordered table-striped mt-3"><thead class="table-dark"><tr><th>Producto</th><th>Cantidad</th><th>Precio Unitario</th><th>Subtotal</th><th>Acciones</th></tr></thead><tbody>`;
                selectedProducts.forEach(function(product, index) {
                    const subtotal = product.precio * product.cantidad;
                    tableHtml += `<tr class="product-item"><td class="product-name">${product.nombre}</td><td>${product.cantidad}</td><td>$${product.precio.toFixed(2)}</td><td>$${subtotal.toFixed(2)}</td><td><input type="hidden" name="productos_ids[]" value="${product.id}"><input type="hidden" name="productos_cantidades[]" value="${product.cantidad}"><button type="button" class="btn btn-sm btn-danger remove-btn" data-index="${index}" data-type="product">Eliminar</button></td></tr>`;
                });
                tableHtml += `</tbody></table>`;
                productosList.append(tableHtml);
            } else {
                productosList.append('<p class="text-muted">No hay productos agregados.</p>');
            }
        }

        // Lógica para eliminar elementos (tu lógica existente)
        $(document).on('click', '.remove-btn', function() {
            const index = $(this).data('index');
            const type = $(this).data('type');

            if (type === 'service') {
                selectedServices.splice(index, 1);
                renderServices();
            } else if (type === 'product') {
                selectedProducts.splice(index, 1);
                renderProducts();
            }
            updateTotalCost();
        });

        // Validar el formulario antes de enviar (tu lógica existente)
        $('#asignacionForm').on('submit', function(e) {
            if (selectedServices.length === 0 && selectedProducts.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debes añadir al menos un servicio o un producto a la asignación.',
                });
                e.preventDefault();
            }
        });

        // --- Lógica para el botón "Ver Diagnóstico" y el modal ---
        $('#recepcion_vehiculo_id').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const diagnosticoId = selectedOption.data('diagnostico-id');
            const viewDiagnosticoBtn = $('#view_diagnostico_btn');

            viewDiagnosticoBtn.data('diagnostico-id', diagnosticoId);

            if (diagnosticoId) {
                viewDiagnosticoBtn.prop('disabled', false);
                viewDiagnosticoBtn.removeClass('btn-secondary').addClass('btn-info');
            } else {
                viewDiagnosticoBtn.prop('disabled', true);
                viewDiagnosticoBtn.removeClass('btn-info').addClass('btn-secondary');
            }

            console.log('Opción de Recepción seleccionada:', selectedOption.text());
            console.log('ID de Diagnóstico asociado al botón:', diagnosticoId);
        }).trigger('change');

        // --- Lógica para cuando el modal de diagnóstico se abre ---
        $('#diagnosticoModal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            const diagnosticoId = button.data('diagnostico-id');
            const modalBody = $('#diagnosticoModalBody');

            modalBody.empty();

            if (diagnosticoId) {
                // Construye la URL usando la variable generada por Blade
                const url = diagnosticoShowInModalTemplateUrl.replace(':id', diagnosticoId);

                $.ajax({
                    url: url, // ¡Aquí está el cambio clave!
                    method: 'GET',
                    beforeSend: function() {
                        modalBody.html('<div class="text-center p-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div><p class="mt-2">Cargando detalles del diagnóstico...</p></div>');
                    },
                    success: function(response) {
                        modalBody.html(response);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error al cargar el diagnóstico:", error, xhr.responseText);
                        let errorMessage = '<p class="text-danger">Hubo un error al cargar el diagnóstico. Por favor, intente de nuevo.</p>';
                        // Verifica si el error es un 404 de Laravel (no de Apache) o un 500
                        if (xhr.status === 404) {
                            errorMessage += '<p class="text-danger">Error 404 (Laravel): La ruta no fue encontrada dentro de la aplicación. Verifique la definición de la ruta y el prefijo.</p>';
                        } else if (xhr.status === 500) {
                            errorMessage += '<p class="text-danger">Error 500: Error interno del servidor. Consulte los logs de Laravel para más detalles.</p>';
                        }
                        modalBody.html('<div class="alert alert-danger text-center" role="alert">' + errorMessage + '</div>');
                    }
                });
            } else {
                modalBody.html('<div class="alert alert-info text-center" role="alert">Esta recepción de vehículo no tiene un diagnóstico asociado.</div>');
            }
        });

    });
</script>
@endpush