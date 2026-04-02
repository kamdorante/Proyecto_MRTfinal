@extends('layouts.app')

@section('title','Realizar venta')

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Tus estilos CSS existentes */
        #box-razon-social {
            display: none;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .is-valid {
            border-color: #198754 !important;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .contenedor-boton-derecha {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
        }

        .form-control.is-valid {
            border-color: #198754 !important;
        }

        .form-control.is-invalid {
            border-color: #dc3545 !important;
        }

        .btn:focus {
            box-shadow: none !important;
        }

        .modal-dialog-scrollable .modal-body {
            overflow-y: auto;
        }

        .btn-custom-red {
            background-color: #ad2422;
        }

        .btn-custom-red:hover {
            background-color: #921f1d;
        }

        .btn-custom-red:focus {
            box-shadow: 0 0 0 0.25rem rgba(173, 36, 34, 0.5);
        }
    /* Estilos para el botón de ayuda en línea (tipo ?) - Agregados desde el Canvas de Crear Producto */
        .help-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
            width: 40px; /* Ajusta el tamaño según necesites */
            height: 40px; /* Debe ser igual al ancho para que sea un círculo */
            border-radius: 50%; /* Lo convierte en un círculo */
            background-color: #343a40; /* Color de fondo oscuro */
            color: white; /* Color del signo de interrogación */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.5em; /* Tamaño del signo de interrogación */
            cursor: pointer;
            border: none;
            outline: none;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Sombra opcional para profundidad */
            transition: background-color 0.3s ease; /* Transición suave al pasar el ratón */
        }

        .help-button:hover {
            background-color: #555; /* Un poco más claro al pasar el ratón */
        }
    </style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Realizar Venta</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ventas.index')}}">Ventas</a></li>
        <li class="breadcrumb-item active">Realizar Venta</li>
    </ol>
    <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>
</div>

<form action="{{ route('ventas.store') }}" method="post">
    @csrf
    <div class="container-lg mt-4">
        <div class="row gy-4">

            <div class="col-12">
                <div class="text-white bg-success p-1 text-center">
                    Datos generales
                </div>
                <div class="p-3 border border-3 border-success">
                    <div class="row g-4">
                        <div class="form-group">
                            <label for="cliente_id"><span class="text-danger">*</span>Cliente</label>
                            <select name="cliente_id" id="cliente_id" class="form-control selectpicker" data-live-search="true" title="Selecciona un cliente">
                                @foreach($clientes as $cliente)
            <option value="{{ $cliente->id }}">{{ $cliente->persona->razon_social }} {{ $cliente->persona->apellido }} ({{ $cliente->persona->numero_documento }})</option>
        @endforeach
                            </select>
                            {{-- REMOVIDO: El botón "+ Nuevo Cliente" que duplicaba la funcionalidad del modal --}}
                        </div>
                        

                        <div class="col-2">
                            {{-- Este botón ahora usa data-bs-toggle y data-bs-target para Bootstrap 5 --}}
                            <button type="button" class="px-3 py-1 text-white font-semibold rounded-lg shadow-md focus:outline-none focus:ring-2
                            focus:ring-opacity-75 text-xl btn-custom-red" data-bs-toggle="modal" data-bs-target="#createClientModal">
                                +
                            </button>
                        </div>

                        <div class="col-md-5">
                            <label for="comprobante_id" class="form-label"><span class="text-danger">*</span>Comprobante:</label>
                            <select name="comprobante_id" id="comprobante_id" class="form-control selectpicker" title="Selecciona">
                                @foreach ($comprobantes as $item)
                                <option value="{{$item->id}}">{{$item->nombre}}</option>
                                @endforeach
                            </select>
                            @error('comprobante_id')
                            <small class="text-danger">{{ '*'.$message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="metodo_pago" class="form-label">
                                <span class="text-danger">*</span>Metodo de pago:</label>
                            <select required name="metodo_pago"
                                id="metodo_pago"
                                class="form-control selectpicker"
                                title="Selecciona">
                                @foreach ($optionsMetodoPago as $item)
                                <option value="{{$item->value}}">{{$item->name}}</option>
                                @endforeach
                            </select>
                            @error('metodo_pago')
                            <small class="text-danger">{{ '*'.$message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="text-white bg-primary p-1 text-center">
                    Detalles de la venta
                </div>
                <div class="p-3 border border-3 border-primary">
                    <div class="row gy-4">

                        <div class="form-group">
                            <label for="tipo_item"><span class="text-danger">*</span>Tipo de Ítem</label>
                            <select name="tipo_item" id="tipo_item" class="form-control selectpicker">
                                <option value="producto" selected>Producto</option>
                                <option value="servicio" selected>Servicio</option>
                            </select>
                        </div>

                        <div id="productos_container">
                            <div class="form-group">
                                <label for="producto_id"><span class="text-danger">*</span>Producto</label>
                                <select name="producto_id" id="producto_id" class="form-control selectpicker" data-live-search="true" title="Selecciona un producto">
                                    <option value="" selected disabled>Selecciona un producto</option> {{-- Añadido para mejor UX --}}
                                    @foreach($productos as $producto)
                                    <option value="{{ $producto->id }}-{{ $producto->cantidad }}-{{ $producto->precio }}-{{ $producto->nombre }}-{{ $producto->sigla }}">
                                        {{ $producto->nombre }} ({{ $producto->sigla }}) - Stock: {{ $producto->cantidad }} - Precio: {{ number_format($producto->precio, 2) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-flex justify-content-end">
                                <div class="col-12 col-sm-6">
                                    <div class="row">
                                        <label for="stock" class="col-form-label col-4">
                                            En Stock:</label>
                                        <div class="col-8">
                                            <input disabled id="stock"
                                                type="text" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <div class="col-12 col-sm-6">
                                    <div class="row">
                                        <label for="precio" class="col-form-label col-4">
                                            Precio:</label>
                                        <div class="col-8">
                                            <input disabled id="precio"
                                                type="number" class="form-control"
                                                step="any">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="cantidad" class="form-label">
                                    <span class="text-danger">*</span>Cantidad:</label>
                                <input type="number" id="cantidad"
                                    class="form-control" min="1" value="1"> {{-- Añadido min y value --}}
                            </div>
                        </div>

                        <div id="servicios_container" style="display: none;">
                            <div class="form-group">
                                <label for="asignacion_vehiculo_id"><span class="text-danger">*</span>Asignación de Vehículo (Servicio)</label>
                                <select name="asignacion_vehiculo_id" id="asignacion_vehiculo_id" class="form-control selectpicker" data-live-search="true" title="Selecciona una asignación">
                                    <option value="" selected disabled>Selecciona una asignación</option> {{-- Añadido para mejor UX --}}
                                    @foreach($asignaciones as $asignacion)
                                    <option value="{{ $asignacion->id }}" data-costo-total="{{ $asignacion->costo_total }}">
                                        {{ $asignacion->recepcionVehiculo->vehiculo->marca->caracteristica->nombre }} {{ $asignacion->recepcionVehiculo->vehiculo->modelo->caracteristica->nombre }} - Cliente: {{ $asignacion->recepcionVehiculo->cliente->persona->razon_social }} - Total: {{ number_format($asignacion->costo_total, 2) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="costo_asignacion"><span class="text-danger">*</span>Costo Total del Servicio</label>
                                <input type="text" id="costo_asignacion" class="form-control" readonly>
                            </div>
                        </div>


                        <div class="col-12 text-end">
                            <button id="btn_agregar" class="btn btn-primary" type="button">
                                Agregar</button>
                        </div>

                        <div class="col-12">
                            <div class="table-responsive">
                                <table id="tabla_detalle" class="table table-hover">
                                    <thead class="bg-primary">
                                        <tr>
                                            <th class="text-white">Tipo</th>
                                            <th class="text-white">Descripción</th>
                                            <th class="text-white">Cantidad</th>
                                            <th class="text-white">Precio Unit.</th>
                                            <th class="text-white">Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- Los detalles se añadirán aquí con JS --}}
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="4">Sumas</th>
                                            <th colspan="2">
                                                <input type="hidden" name="subtotal"
                                                    value="0"
                                                    id="inputSubtotal">
                                                <span id="sumas">0.00</span>
                                                <span>{{$empresa->moneda->simbolo}}</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="4">
                                                {{$empresa->abreviatura_impuesto}} ({{$empresa->porcentaje_impuesto}})%
                                            </th>
                                            <th colspan="2">
                                                <input type="hidden" name="impuesto"
                                                    id="inputImpuesto"
                                                    value="0">
                                                <span id="igv">0.00</span>
                                                <span>{{$empresa->moneda->simbolo}}</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="4">Total</th>
                                            <th colspan="2">
                                                <input type="hidden" name="total" value="0" id="inputTotal">
                                                <span id="total">0.00</span>
                                                <span>{{$empresa->moneda->simbolo}}</span>
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="col-12">
                            {{-- Este botón ahora usa data-bs-toggle y data-bs-target para Bootstrap 5 --}}
                            <button id="cancelar" type="button"
                                class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#exampleModal">
                                Cancelar venta
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="text-white bg-primary p-1 text-center">
                    Finalizar venta
                </div>

                <div class="p-3 border border-3 border-primary">

                    <div class="row gy-4">

                        <div class="col-md-6">
                            <label for="dinero_recibido" class="form-label">
                                Ingrese dinero recibido: </label>
                            <input type="number" id="dinero_recibido"
                                name="monto_recibido" class="form-control" step="0.01">
                        </div>

                        <div class="col-md-6">
                            <label for="vuelto" class="form-label">
                                Vuelto: </label>
                            <input readonly type="text" name="vuelto_entregado"
                                id="vuelto" class="form-control" value="0.00">
                        </div>

                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-success" id="guardar">
                                Realizar venta</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Modal de Cancelación (ya usa data-bs-toggle/target) --}}
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Advertencia</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                ¿Seguro que quieres cancelar la venta?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button id="btnCancelarVenta" type="button" class="btn btn-danger" data-bs-dismiss="modal">Confirmar</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal de creación de cliente (ya usa data-bs-toggle/target) --}}
<div class="modal fade" id="createClientModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createClientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-lg shadow-xl">
            <div class="modal-header bg-gray-800 text-white rounded-t-lg p-4 flex justify-between items-center">
                <h1 class="modal-title text-xl font-semibold" id="createClientModalLabel">Agregar Nuevo Cliente</h1>
                <button type="button" class="btn-close text-white opacity-70 hover:opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-6 bg-white">
                <form action="{{ route('clientes.storeAjax') }}" method="post" id="clientForm"> {{-- CAMBIADO a 'storeAjax' --}}
                    @csrf
                    <div class="row g-3">
                        {{-- Tipo de persona --}}
                        <div class="col-md-6">
                            <label for="tipo_modal" class="form-label">Tipo de cliente:</label>
                            <select class="form-control selectpicker" name="tipo" id="tipo_modal" title="Seleccione una opción"> {{-- ¡CAMBIADO a selectpicker! --}}
                                @foreach ($optionsTipoPersona as $item )
                                <option value="{{$item->value}}" @if(old('tipo', 'NATURAL') == $item->value) selected @endif>{{$item->name}}</option> {{-- Añadido valor por defecto 'NATURAL' --}}
                                @endforeach
                            </select>
                            <small id="tipo-error-modal" class="text-red-600 text-xs mt-1 block"></small>
                            @error('tipo')
                            <small class="text-danger">{{'*'.$message}}</small>
                            @enderror
                        </div>

                        {{-- Nombres/Razón Social --}}
                        <div class="col-12" id="box-razon-social-modal">
                            <label id="label-natural-modal" for="razon_social_modal" class="form-label">Nombres y apellidos:</label>
                            <label id="label-juridica-modal" for="razon_social_modal" class="form-label" style="display: none;">Nombre de la empresa:</label> {{-- Oculto por defecto --}}
                            <input required type="text" name="razon_social" id="razon_social_modal" class="form-control" value="{{old('razon_social')}}">
                            <small id="razon_social_modal-error" class="text-red-600 text-xs mt-1 block"></small>
                            @error('razon_social')
                            <small class="text-danger">{{'*'.$message}}</small>
                            @enderror
                        </div>

                        {{-- Dirección --}}
                        <div class="col-12">
                            <label for="direccion_modal" class="form-label">Dirección:</label>
                            <input type="text" name="direccion" id="direccion_modal" class="form-control" value="{{old('direccion')}}">
                            <small id="direccion_modal-error" class="text-red-600 text-xs mt-1 block"></small>
                            @error('direccion')
                            <small class="text-danger">{{'*'.$message}}</small>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="col-6">
                            <label for="email_modal" class="form-label">Correo electrónico:</label>
                            <input type="email" name="email" id="email_modal" class="form-control" value="{{old('email')}}">
                            <small id="email_modal-error" class="text-red-600 text-xs mt-1 block"></small>
                            @error('email')
                            <small class="text-danger">{{'*'.$message}}</small>
                            @enderror
                        </div>

                        {{-- Teléfono --}}
                        <div class="col-6">
                            <label for="telefono_modal" class="form-label">Teléfono:</label>
                            <input type="number" name="telefono" id="telefono_modal" class="form-control" value="{{old('telefono')}}">
                            <small id="telefono_modal-error" class="text-red-600 text-xs mt-1 block"></small>
                            @error('telefono')
                            <small class="text-danger">{{'*'.$message}}</small>
                            @enderror
                        </div>

                        {{-- Tipo de documento --}}
                        <div class="col-md-6">
                            <label for="documento_id_modal" class="form-label">Tipo de documento:</label>
                            <select class="form-control selectpicker" name="documento_id" id="documento_id_modal" title="Seleccione una opción"> {{-- ¡CAMBIADO a selectpicker! --}}
                                @foreach ($documentos as $item)
                                <option value="{{$item->id}}" {{ old('documento_id') == $item->id ? 'selected' : '' }}>{{$item->nombre}}</option>
                                @endforeach
                            </select>
                            <small id="documento_id_modal-error" class="text-red-600 text-xs mt-1 block"></small>
                            @error('documento_id')
                            <small class="text-danger">{{'*'.$message}}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="numero_documento_modal" class="form-label">Numero de documento:</label>
                            <input required type="text" name="numero_documento" id="numero_documento_modal" class="form-control" value="{{old('numero_documento')}}">
                            <div id="numero-documento-feedback-modal" class="invalid-feedback" style="display: none;"></div>
                            <small id="numero_documento_modal-error" class="text-red-600 text-xs mt-1 block"></small>
                            @error('numero_documento')
                            <small class="text-danger">{{'*'.$message}}</small>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-lg">
                <button type="button" class="px-4 py-2 bg-gray-600 text-white font-semibold rounded-md shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-75" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" form="clientForm" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75">Guardar</button>
            </div>
        </div>
    </div>
</div>

{{-- Contenedor del botón de ayuda --}}
<div class="contenedor-boton-derecha">
    <button type="button" class="help-button" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
        ?
    </button>
</div>

{{-- Modal de ayuda --}}
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda: Realizar Venta</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Este formulario te permite registrar una nueva **venta** en el sistema. Se divide en varias secciones principales:</p>

                <h4 class="mt-3">Datos Generales de la Venta:</h4>
                <ul>
                    <li><strong>Cliente:</strong> Selecciona el cliente de la lista desplegable. Si no encuentras el cliente, puedes agregarlo rápidamente usando el botón <span class="badge bg-danger">+</span>.</li>
                    <li><strong>Comprobante:</strong> Elige el tipo de documento de la venta (Factura, Boleta, etc.).</li>
                    <li><strong>Método de pago:</strong> Selecciona la forma en que se realiza el pago (Ej: Efectivo, Tarjeta, Pago Móvil).</li>
                </ul>

                <h4 class="mt-3">Detalles de la Venta (Productos o Servicios):</h4>
                <ul>
                    <li><strong>Tipo de Ítem:</strong> Selecciona si estás vendiendo un **Producto** o un **Servicio**. El formulario se adaptará para mostrar los campos correspondientes.</li>
                    <li>
                        Para **Productos**:
                        <ul>
                            <li><strong>Producto:</strong> Busca y selecciona el producto de la lista. Se mostrará automáticamente el stock disponible y el precio unitario.</li>
                            <li><strong>Cantidad:</strong> Especifica la cantidad de unidades del producto que se venden.</li>
                        </ul>
                    </li>
                    <li>
                        Para **Servicios**:
                        <ul>
                            <li><strong>Asignación de Vehículo (Servicio):</strong> Selecciona la asignación de vehículo correspondiente al servicio. Se mostrará el costo total del servicio.</li>
                        </ul>
                    </li>
                    <li>Haz clic en el botón **"Agregar"** para añadir el ítem con sus detalles a la tabla de venta.</li>
                </ul>

                <h4 class="mt-3">Resumen de la Venta:</h4>
                <ul>
                    <li>La tabla de detalles calculará automáticamente el **subtotal**, el **impuesto** (si aplica) y el **total** de la venta.</li>
                    <li>Si necesitas eliminar un ítem de la tabla, simplemente haz clic en el botón con el **icono de bote de basura** (<i class="fa-solid fa-trash"></i>) en la fila correspondiente.</li>
                    <li>El botón **"Cancelar venta"** te permite descartar toda la operación antes de guardarla.</li>
                </ul>

                <h4 class="mt-3">Finalizar Venta:</h4>
                <ul>
                    <li><strong>Ingrese dinero recibido:</strong> Ingresa la cantidad de dinero que el cliente te entrega.</li>
                    <li><strong>Vuelto:</strong> Se calculará automáticamente el cambio que debes dar al cliente.</li>
                    <li>Una vez que hayas verificado todos los datos, haz clic en **"Realizar venta"** para finalizar y guardar la venta en el sistema.</li>
                </ul>
                <p class="mt-3">Si ingresas un dato incorrecto o un campo obligatorio queda vacío, verás un mensaje de error en **color rojo** debajo del campo para ayudarte a corregirlo.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
   
   
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // !!! MUY IMPORTANTE: Inicializar TODOS los selectpicker UNA SOLA VEZ al inicio.
            $('.selectpicker').selectpicker();

            // Ocultar el contenedor de servicios al cargar la página (si no está ya oculto por CSS)
            // Y asegurarse de que el tipo de ítem por defecto sea 'producto'
            $('#servicios_container').hide();
            $('#tipo_item').selectpicker('val', 'producto').selectpicker('refresh');

            // Evento change del selector de tipo de item (Producto/Servicio)
            $('#tipo_item').on('change', function() {
                let selectedType = $(this).val();
                if (selectedType === 'producto') {
                    $('#productos_container').show();
                    $('#servicios_container').hide();

                    // Limpiar y refrescar el select de asignaciones al cambiar a producto
                    $('#asignacion_vehiculo_id').selectpicker('val', '').selectpicker('refresh');
                    $('#costo_asignacion').val('');
                } else if (selectedType === 'servicio') {
                    $('#productos_container').hide();
                    $('#servicios_container').show();

                    // Limpiar y refrescar los campos de producto al cambiar a servicio
                    $('#producto_id').selectpicker('val', '').selectpicker('refresh');
                    $('#stock').val('');
                    $('#precio').val('');
                    $('#cantidad').val('');
                }
                disableButtons();
            });

            // Evento change del producto_id (para cuando el tipo_item es 'producto')
            $('#producto_id').change(mostrarValoresProducto);

            // Evento change de asignacion_vehiculo_id (para cuando el tipo_item es 'servicio')
            $('#asignacion_vehiculo_id').on('change', function() {
                const selectedAsignacion = $(this).find('option:selected');
                if (selectedAsignacion.length > 0 && selectedAsignacion.val() !== '') {
                    const costoTotal = parseFloat(selectedAsignacion.data('costo-total'));
                    if (!isNaN(costoTotal)) {
                        $('#costo_asignacion').val(costoTotal.toFixed(2));
                    } else {
                        $('#costo_asignacion').val('');
                    }
                } else {
                    $('#costo_asignacion').val('');
                }
            });

            // Evento click del botón "Agregar"
            $('#btn_agregar').click(function() {
                agregarItem();
            });

            // Evento para calcular vuelto al ingresar dinero recibido
            $('#dinero_recibido').on('input', function() {
                let dineroRecibido = parseFloat($(this).val());
                let totalVenta = parseFloat($('#inputTotal').val());

                if (!isNaN(dineroRecibido) && !isNaN(totalVenta) && totalVenta > 0) {
                    let vuelto = dineroRecibido - totalVenta;
                    $('#vuelto').val(vuelto.toFixed(2));
                } else {
                    $('#vuelto').val('0.00');
                }
            });

            // Botón Cancelar venta
            $('#btnCancelarVenta').click(function() {
                cancelarVenta();
            });

            disableButtons();

            // ------------------- Lógica para el formulario de CLIENTES en el MODAL -------------------
            const inputRazonSocialModal = document.getElementById('razon_social_modal');
            const inputDireccionModal = document.getElementById('direccion_modal');
            const inputTelefonoModal = document.getElementById('telefono_modal');
            const inputNumeroDocumentoModal = document.getElementById('numero_documento_modal');
            const numeroDocumentoFeedbackModal = document.getElementById('numero-documento-feedback-modal');

            if (inputRazonSocialModal) {
                inputRazonSocialModal.addEventListener('input', function() {
                    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
                });
            }
            if (inputDireccionModal) {
                inputDireccionModal.addEventListener('input', function() {
                    this.value = this.value.replace(/[^a-zA-Z0-9\s\.\,\#\-\_]/g, '');
                });
            }
            if (inputTelefonoModal) {
                inputTelefonoModal.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    if (this.value.length > 11) {
                        this.value = this.value.slice(0, 11);
                    }
                });
            }
            if (inputNumeroDocumentoModal) {
                inputNumeroDocumentoModal.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    if (this.value.length > 0) {
                        fetch(`/clientes/check-documento?numero_documento=${encodeURIComponent(this.value.trim())}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.exists) {
                                    inputNumeroDocumentoModal.classList.remove('is-valid');
                                    inputNumeroDocumentoModal.classList.add('is-invalid');
                                    numeroDocumentoFeedbackModal.style.display = 'block';
                                    numeroDocumentoFeedbackModal.textContent = 'Este número de documento ya existe.';
                                } else {
                                    inputNumeroDocumentoModal.classList.remove('is-invalid');
                                    inputNumeroDocumentoModal.classList.add('is-valid');
                                    numeroDocumentoFeedbackModal.style.display = 'none';
                                    numeroDocumentoFeedbackModal.textContent = '';
                                }
                            })
                            .catch(error => {
                                console.error('Error al verificar el número de documento en modal:', error);
                            });
                    } else {
                        inputNumeroDocumentoModal.classList.remove('is-valid');
                        inputNumeroDocumentoModal.classList.remove('is-invalid');
                        numeroDocumentoFeedbackModal.style.display = 'none';
                        numeroDocumentoFeedbackModal.textContent = '';
                    }
                });
            }

            // Lógica para mostrar/ocultar campos según tipo de persona en el modal
            $('#tipo_modal').on('change', function() {
                let selectValue = $(this).val();
                if (selectValue == 'NATURAL') {
                    $('#label-juridica-modal').hide();
                    $('#label-natural-modal').show();
                } else if (selectValue == 'JURIDICA') {
                    $('#label-natural-modal').hide();
                    $('#label-juridica-modal').show();
                }
                $('#box-razon-social-modal').show(); // Asegurarse de que el contenedor de razón social/nombre esté visible
                $('#tipo_modal').selectpicker('refresh'); // Refrescar el selectpicker para aplicar los cambios visuales si los hay
            });

            // LÓGICA PARA EL ENVÍO AJAX DEL FORMULARIO DEL MODAL DE CLIENTES
            $('#clientForm').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let formData = form.serialize();

                // Limpiar mensajes de error previos
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.invalid-feedback').remove();
                form.find('.text-red-600.text-xs.mt-1.block').text('');

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showModal(response.message, 'success');
                            $('#createClientModal').modal('hide');

                            // 1. Añadir la nueva opción al select original
                            $('#cliente_id').append('<option value="' + response.client.id + '">' + response.client.nombre_completo + '</option>');

                            // 2. Refrescar el Selectpicker después de añadir la opción
                            $('#cliente_id').selectpicker('refresh');

                            // 3. Seleccionar el nuevo cliente
                            $('#cliente_id').selectpicker('val', response.client.id);

                            // Limpiar y resetear el formulario del modal
                            form[0].reset();
                            // Restablecer la visibilidad de las etiquetas del modal para la próxima vez
                            $('#label-natural-modal').show();
                            $('#label-juridica-modal').hide();
                            $('#box-razon-social-modal').show(); // Mostrarlo por defecto o según la lógica inicial
                            $('#tipo_modal').selectpicker('val', 'NATURAL').selectpicker('refresh'); // Poner en "NATURAL" y refrescar
                            $('#documento_id_modal').selectpicker('refresh');
                        } else {
                            showModal(response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Error al guardar el cliente.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        showModal(errorMessage, 'error');

                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                let fieldId = key + '_modal'; // Intenta construir el ID
                                if (key === 'razon_social') fieldId = 'razon_social_modal';
                                if (key === 'direccion') fieldId = 'direccion_modal';
                                if (key === 'email') fieldId = 'email_modal';
                                if (key === 'telefono') fieldId = 'telefono_modal';
                                if (key === 'documento_id') fieldId = 'documento_id_modal';
                                if (key === 'numero_documento') fieldId = 'numero_documento_modal';
                                if (key === 'tipo') fieldId = 'tipo_modal';

                                let inputField = $('#' + fieldId);
                                if (inputField.length) {
                                    inputField.addClass('is-invalid');
                                    let errorFeedbackElement = inputField.next('.text-red-600.text-xs.mt-1.block');
                                    if (errorFeedbackElement.length) {
                                        errorFeedbackElement.text(value[0]);
                                    } else {
                                        // En caso de que el small con error no exista, añadir un div.invalid-feedback
                                        inputField.after('<div class="invalid-feedback d-block">' + value[0] + '</div>');
                                    }
                                }
                            });
                        }
                    }
                });
            });

            // Evento para cuando el modal de cliente se oculta
            $('#createClientModal').on('hidden.bs.modal', function () {
                // Limpiar el formulario del modal al cerrarse para el siguiente uso
                $('#clientForm')[0].reset();
                // Asegurarse de que los selectpickers dentro del modal se refrescan a su estado inicial
                $('#tipo_modal').selectpicker('val', 'NATURAL').selectpicker('refresh'); // Restablecer a 'NATURAL' por defecto
                $('#documento_id_modal').selectpicker('refresh');
                // Restablecer la visibilidad de las etiquetas
                $('#label-natural-modal').show();
                $('#label-juridica-modal').hide();
                $('#box-razon-social-modal').show(); // Asegurarse de que el contenedor principal de razón social/nombre esté visible
                // Limpiar clases de validación y mensajes de error
                $('#clientForm').find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
                $('#clientForm').find('.invalid-feedback, .text-red-600').empty();
            });
        });

        //Variables globales
        let items = [];
        let sumas = 0;
        let igv = 0;
        let total = 0;

        //Constantes
        const impuesto_porcentaje = @json($empresa -> porcentaje_impuesto);

        function mostrarValoresProducto() {
            const selectedOption = $('#producto_id option:selected');
            if (selectedOption.length > 0 && selectedOption.val() !== '') {
                const dataParts = selectedOption.val().split('-');
                $('#stock').val(dataParts[1]);
                $('#precio').val(parseFloat(dataParts[2]).toFixed(2));
            } else {
                $('#stock').val('');
                $('#precio').val('');
            }
        }

        function agregarItem() {
            const tipoItem = $('#tipo_item').val();
            let isValid = true;
            let itemData = {};

            if (tipoItem === 'producto') {
                const producto_data_value = $('#producto_id').val();
                const cantidad = parseInt($('#cantidad').val());
                const stock = parseInt($('#stock').val());
                const precioVenta = parseFloat($('#precio').val());

                if (!producto_data_value || isNaN(cantidad) || cantidad <= 0 || !Number.isInteger(cantidad) || isNaN(precioVenta) || precioVenta <= 0) {
                    showModal('Asegúrate de seleccionar un producto, ingresar una cantidad entera positiva y un precio de venta válido.');
                    isValid = false;
                } else if (cantidad > stock) {
                    showModal('La cantidad no puede ser mayor al stock disponible.');
                    isValid = false;
                } else {
                    const parts = producto_data_value.split('-');
                    const idProducto = parts[0];
                    const nameProducto = parts[3];
                    const presentacionProducto = parts[4];

                    if (items.some(item => item.tipo === 'producto' && item.id === idProducto)) {
                        showModal('Este producto ya ha sido agregado a la venta.');
                        isValid = false;
                    } else {
                        itemData = {
                            id: idProducto,
                            tipo: 'producto',
                            descripcion: nameProducto + ' (' + presentacionProducto + ')',
                            cantidad: cantidad,
                            precio_unitario: precioVenta,
                            subtotal: round(cantidad * precioVenta)
                        };
                    }
                }
            } else if (tipoItem === 'servicio') {
                const asignacion_id = $('#asignacion_vehiculo_id').val();
                const costo_total_asignacion = parseFloat($('#costo_asignacion').val());
                const asignacion_text = $('#asignacion_vehiculo_id option:selected').text();

                if (!asignacion_id || isNaN(costo_total_asignacion) || costo_total_asignacion <= 0) {
                    showModal('Selecciona una asignación de vehículo válida con un costo total positivo.');
                    isValid = false;
                } else {
                    if (items.some(item => item.tipo === 'servicio' && item.id === asignacion_id)) {
                        showModal('Esta asignación de vehículo ya ha sido agregada a la venta.');
                        isValid = false;
                    } else {
                        itemData = {
                            id: asignacion_id,
                            tipo: 'servicio',
                            descripcion: asignacion_text,
                            cantidad: 1,
                            precio_unitario: costo_total_asignacion,
                            subtotal: round(costo_total_asignacion)
                        };
                    }
                }
            } else {
                showModal('Por favor, selecciona si deseas agregar un Producto o un Servicio.');
                isValid = false;
            }

            if (isValid && Object.keys(itemData).length > 0) {
                items.push(itemData);
                actualizarTabla();
                calcularTotales();
                limpiarCampos();
                disableButtons();
            }
        }

        function actualizarTabla() {
            $('#tabla_detalle tbody').empty();

            items.forEach((item, index) => {
                let row = `
                    <tr id="fila${index}">
                        <td>${item.tipo === 'producto' ? 'Producto' : 'Servicio'}</td>
                        <td>${item.descripcion}</td>
                        <td>${item.cantidad}</td>
                        <td>${item.precio_unitario.toFixed(2)}</td>
                        <td>${item.subtotal.toFixed(2)}</td>
                        <td>
                            <button class="btn btn-danger btn-sm" type="button" onClick="eliminarItem(${index})"><i class="fa-solid fa-trash"></i></button>
                            <input type="hidden" name="array_items[${index}][id]" value="${item.id}">
                            <input type="hidden" name="array_items[${index}][tipo]" value="${item.tipo}">
                            <input type="hidden" name="array_items[${index}][cantidad]" value="${item.cantidad}">
                            <input type="hidden" name="array_items[${index}][precio_unitario]" value="${item.precio_unitario}">
                        </td>
                    </tr>`;
                $('#tabla_detalle tbody').append(row);
            });
        }

        function eliminarItem(indice) {
            items.splice(indice, 1);
            actualizarTabla();
            calcularTotales();
            disableButtons();
        }

        function calcularTotales() {
            sumas = 0;
            items.forEach(item => {
                sumas += item.subtotal;
            });

            igv = round(sumas * (impuesto_porcentaje / 100));
            total = round(sumas + igv);

            $('#sumas').html(sumas.toFixed(2));
            $('#inputSubtotal').val(sumas.toFixed(2));
            $('#igv').html(igv.toFixed(2));
            $('#inputImpuesto').val(igv.toFixed(2));
            $('#total').html(total.toFixed(2));
            $('#inputTotal').val(total.toFixed(2));

            const dinero_recibido = parseFloat($('#dinero_recibido').val());
            if (!isNaN(dinero_recibido)) {
                $('#vuelto').val((dinero_recibido - total).toFixed(2));
            } else {
                $('#vuelto').val('0.00');
            }
        }

        function cancelarVenta() {
            $('#tabla_detalle tbody').empty();
            let filaVacia = '<tr><th></th><td></td><td></td><td></td><td></td><td></td></tr>';
            $('#tabla_detalle tbody').append(filaVacia);

            items = [];
            sumas = 0;
            igv = 0;
            total = 0;

            $('#sumas').html('0.00');
            $('#igv').html('0.00');
            $('#total').html('0.00');
            $('#inputImpuesto').val('0.00');
            $('#inputTotal').val('0.00');
            $('#inputSubtotal').val('0.00');

            limpiarCampos();
            $('#dinero_recibido').val('');
            $('#vuelto').val('0.00');

            $('#cliente_id').selectpicker('val', '').selectpicker('refresh');
            $('#comprobante_id').selectpicker('val', '').selectpicker('refresh');
            $('#metodo_pago').selectpicker('val', '').selectpicker('refresh');

            disableButtons();
            showModal('Venta cancelada exitosamente.', 'info');
        }

        function disableButtons() {
            if (total == 0 || items.length === 0) {
                $('#guardar').hide();
                $('#cancelar').hide(); // Usar el ID correcto aquí
            } else {
                $('#guardar').show();
                $('#cancelar').show(); // Usar el ID correcto aquí
            }
        }

        function limpiarCampos() {
            $('#producto_id').selectpicker('val', '').selectpicker('refresh');
            $('#cantidad').val('1'); // Resetear cantidad a 1
            $('#precio').val('');
            $('#stock').val('');

            $('#asignacion_vehiculo_id').selectpicker('val', '').selectpicker('refresh');
            $('#costo_asignacion').val('');

            $('#tipo_item').selectpicker('val', 'producto').selectpicker('refresh');
            $('#productos_container').show();
            $('#servicios_container').hide();
        }

        function showModal(message, icon = 'error') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            Toast.fire({
                icon: icon,
                title: message
            })
        }

        function round(num, decimales = 2) {
            var signo = (num >= 0 ? 1 : -1);
            num = num * signo;
            if (decimales === 0)
                return signo * Math.round(num);
            num = num.toString().split('e');
            num = Math.round(+(num[0] + 'e' + (num[1] ? (+num[1] + decimales) : decimales)));
            num = num.toString().split('e');
            return signo * (num[0] + 'e' + (num[1] ? (+num[1] - decimales) : -decimales));
        }
    </script>
@endpush