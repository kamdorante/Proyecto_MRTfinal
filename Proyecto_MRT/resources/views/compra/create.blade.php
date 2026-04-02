create de la compra @extends('layouts.app')

@section('title','Realizar compra')

@push('css')
<style>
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
        /* Ajusta la distancia desde la parte inferior */
        right: 20px;
        /* Ajusta la distancia desde la derecha */
        z-index: 1050;
        /* Asegura que esté por encima de otros elementos */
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

    /* Custom red color for the button */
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
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Sombra sutil */
        transition: background-color 0.3s ease; /* Transición suave al pasar el ratón */
    }

    .help-button:hover {
        background-color: #555; /* Un poco más claro al pasar el ratón */
    }
    
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush


@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Compra</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('compras.index')}}">Compras</a></li>
        <li class="breadcrumb-item active">Crear Compra</li>
    </ol>

     <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>
</div>



<form action="{{ route('compras.store') }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="container-lg mt-4">
        <div class="row gy-4">

            <!-----Compra---->
            <div class="col-12">
                <div class="text-white bg-success p-1 text-center">
                    Datos generales
                </div>
                <div class="p-3 border border-3 border-success">
                    <div class="row g-3">
                        <!--Proveedor-->
                        <div class="col-10 mb-2">
                            <label for="proveedore_id" class="form-label"><span class="text-danger">*</span>Proveedor:</label>
                            <select name="proveedore_id" id="proveedore_id" class="form-control selectpicker show-tick" data-live-search="true" title="Selecciona" data-size='2'>
                                @foreach ($proveedores as $item)
                                <option value="{{$item->id}}">{{$item->nombre_documento}}</option>
                                @endforeach
                            </select>
                            @error('proveedore_id')
                            <small class="text-danger">{{ '*'.$message }}</small>
                            @enderror
                        </div>

                        <div class="col-2">
                            <button type="button" class="px-3 py-1  text-white font-semibold rounded-lg shadow-md focus:outline-none focus:ring-2 
                            focus:ring-opacity-75 text-xl btn-custom-red" data-bs-toggle="modal" data-bs-target="#createProveedorModal">
                                +
                            </button>
                        </div>

                        <!--Tipo de comprobante-->
                        <div class="col-md 4 mb-2">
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

                        <!--Numero de comprobante-->
                        <div class="col-md 4 mb-2">
                            <label for="numero_comprobante" class="form-label"><span class="text-danger">*</span>Numero de comprobante:</label>
                            <input required type="text" name="numero_comprobante" id="numero_comprobante" class="form-control">
                            @error('numero_comprobante')
                            <small class="text-danger">{{ '*'.$message }}</small>
                            @enderror
                        </div>

                        <!--comprobante path--->
                        <div class="col-md-4">
                            <label for="file_comprobante" class="form-label">
                                archivo:</label>
                            <input type="file"
                                name="file_comprobante"
                                id="file_comprobante"
                                class="form-control"
                                accept=".pdf">
                            @error('file_comprobante')
                            <small class="text-danger">{{ '*' .$message}}</small>
                            @enderror

                        </div>

                        <!--Metodo de pago--->
                        <div class="col-md-6">
                            <label for="metodo_pago" class="form-label">
                               <span class="text-danger">*</span> Metodo de pago:</label>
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

                       <div class="col-md-6">
    <label for="fecha_hora" class="form-label">
       <span class="text-danger">*</span> Fecha y hora:</label>
    <input
        required
        type="datetime-local"
        name="fecha_hora"
        id="fecha_hora"
        class="form-control"
        value="">
    @error('fecha_hora')
    <small class="text-danger">{{ '*' .$message}}</small>
    @enderror
</div>


                    </div>
                </div>
            </div>

            <!------Compra producto---->
            <div class="col-12">
                <div class="text-white bg-primary p-1 text-center">
                    Detalles de la compra
                </div>
                <div class="p-3 border border-3 border-primary">
                    <div class="row g-4">

                        <!-----Producto---->
                        <div class="col-12">
                            <select id="producto_id"
                                class="form-control selectpicker"
                                data-live-search="true"
                                data-size="1"
                                title="Busque un producto aquí">
                                @foreach ($productos as $item)
                                <option value="{{$item->id}}">{{$item->nombre_completo}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-----Cantidad---->
                        <div class="col-sm-4 ">
                            <label for="cantidad" class="form-label"><span class="text-danger">*</span>Cantidad:</label>
                            <input type="number" id="cantidad" class="form-control">
                        </div>

                        <!-----Precio de compra---->
                        <div class="col-sm-4">
                            <label for="precio_compra" class="form-label"><span class="text-danger">*</span>Precio de compra:</label>
                            <input type="number" id="precio_compra" class="form-control" step="0.1">
                        </div>

                        <!-----fecha de vencimiento---->
                        <div class="col-sm-4">
                            <label for="fecha_vencimiento" class="form-label">
                                fecha de vencimiento:</label>
                            <input type="date" id="fecha_vencimiento" class="form-control">
                        </div>

                        <!-----botón para agregar--->
                        <div class="col-12 my-4 text-end">
                            <button id="btn_agregar" class="btn btn-primary" type="button">Agregar</button>
                        </div>

                        <!-----Tabla para el detalle de la compra--->
                        <div class="col-12">
                            <div class="table-responsive">
                                <table id="tabla_detalle" class="table table-hover">
                                    <thead class="bg-primary">
                                        <tr>
                                            <th class="text-white">Producto</th>
                                            <th class="text-white">Presentación</th>
                                            <th class="text-white">Cantidad</th>
                                            <th class="text-white">Precio</th>
                                            <th class="text-white">Vencimiento</th>
                                            <th class="text-white">Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th></th>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="5">Sumas</th>
                                            <th colspan="2">
                                                <input type="hidden" name="subtotal" value="0" id="inputSubtotal">
                                                <span id="sumas">0</span>
                                                <span>{{ $empresa->moneda->simbolo}}</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="5">{{$empresa->abreviatura_impuesto}} %</th>
                                            <th colspan="2">
                                                <input type="hidden" name="impuesto" value="0" id="inputImpuesto">
                                                <span id="igv">0</span>
                                                <span>{{ $empresa->moneda->simbolo}}</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="5">Total</th>
                                            <th colspan="2">
                                                <input type="hidden" name="total" value="0" id="inputTotal">
                                                <span id="total">0</span>
                                                <span>{{ $empresa->moneda->simbolo}}</span>
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!--Boton para cancelar compra-->
                        <div class="col-12 mt-2">
                            <button id="cancelar" type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                Cancelar compra
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <!--Botones--->
            <div class="col-12 mt-4 text-center">
                <button type="submit" class="btn btn-success" id="guardar">Realizar compra</button>
            </div>

        </div>
    </div>

    

    <!-- Modal para cancelar la compra -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Advertencia</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Seguro que quieres cancelar la compra?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button id="btnCancelarCompra" type="button" class="btn btn-danger" data-bs-dismiss="modal">Confirmar</button>
                </div>
            </div>
        </div>
    </div>

</form>
<div class="modal fade" id="createProveedorModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createProveedorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content rounded-lg shadow-xl">
                <div class="modal-header bg-gray-800 text-white rounded-t-lg p-4 flex justify-between items-center">
                    <h1 class="modal-title text-xl font-semibold" id="createProveedorModalLabel">Agregar Proveedor</h1>
                    <button type="button" class="btn-close text-white opacity-70 hover:opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-6 bg-white">
                    <form action="{{ route('proveedores.store')}}" method="post" id="ProveedorForm">
                        @csrf
                        <div class="space-y-6">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="tipoProveedorModal" class="form-label">Tipo de proveedor:</label>
                                    <select class="form-select" name="tipo" id="tipoProveedorModal">
                                        <option value="" selected disabled>Seleccione una opción</option>
                                        @foreach ($optionsTipoPersona as $item )
                                        <option value="{{$item->value}}" {{ old('tipo') == $item->value ? 'selected' : '' }}>{{$item->name}}</option>
                                        @endforeach
                                    </select>
                                    <small id="tipoProveedorModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                </div>

                                <div class="col-12" id="box-razon-social-modal" style="display: none;"> <label id="label-natural-modal" for="razon_socialProveedorModal" class="form-label">Nombres y apellidos:</label>
                                    <label id="label-juridica-modal" for="razon_socialProveedorModal" class="form-label" style="display: none;">Nombre de la empresa:</label>
                                    <input type="text" name="razon_social" id="razon_socialProveedorModal" class="form-control" placeholder="Razón social o Nombre">
                                    <small id="razon_socialProveedorModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                </div>

                                <div class="col-12">
                                    <label for="direccionProveedorModal" class="form-label">Dirección:</label>
                                    <input type="text" name="direccion" id="direccionProveedorModal" class="form-control" placeholder="Dirección del proveedor">
                                    <small id="direccionProveedorModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                </div>

                                <div class="col-md-6">
                                    <label for="emailProveedorModal" class="form-label">Correo electrónico:</label>
                                    <input type="email" name="email" id="emailProveedorModal" class="form-control" placeholder="Correo electrónico">
                                    <small id="emailProveedorModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                </div>

                                <div class="col-md-6">
                                    <label for="telefonoProveedorModal" class="form-label">Teléfono:</label>
                                    <input type="number" name="telefono" id="telefonoProveedorModal" class="form-control" placeholder="Número de teléfono">
                                    <small id="telefonoProveedorModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                </div>

                                <div class="col-md-6">
                                    <label for="documento_idProveedorModal" class="form-label">Tipo de documento:</label>
                                    <select class="form-select" name="documento_id" id="documento_idProveedorModal">
                                        <option value="" selected disabled>Seleccione una opción</option>
                                        @foreach ($documentos as $item)
                                        <option value="{{$item->id}}">{{$item->nombre}}</option>
                                        @endforeach
                                    </select>
                                    <small id="documento_idProveedorModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                </div>

                                <div class="col-md-6">
                                    <label for="numero_documentoProveedorModal" class="form-label">Número de documento:</label>
                                    <input type="text" name="numero_documento" id="numero_documentoProveedorModal" class="form-control" placeholder="Número de documento">
                                    <small id="numero_documentoProveedorModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-lg">
                    <button type="button" class="px-4 py-2 bg-gray-600 text-white font-semibold rounded-md shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-75" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" form="ProveedorForm" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75">Guardar</button>
                </div>
            </div>
        </div>
    </div>

<div class="contenedor-boton-derecha">
    <button type="button" class="help-button" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
        ?
    </button>
</div>

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda: Crear Compra</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Este formulario te permite registrar una nueva **compra** en el sistema. Se divide en dos secciones principales:</p>

                <h4 class="mt-3">Datos Generales de la Compra:</h4>
                <ul>
                    <li><strong>Proveedor:</strong> Selecciona el proveedor de la lista desplegable. Si no encuentras el proveedor, puedes agregarlo rápidamente usando el botón <span class="badge bg-danger">+</span>.</li>
                    <li><strong>Comprobante:</strong> Elige el tipo de documento de la compra (Boleta o Factura, entre otros).</li>
                    <li><strong>Número de comprobante:</strong> Ingresa el número de referencia del comprobante de la compra.</li>
                    <li><strong>Archivo:</strong> Sube una copia digital del comprobante, preferiblemente en formato **PDF**.</li>
                    <li><strong>Método de pago:</strong> Selecciona la forma en que se realizó el pago de la compra (Ej: Efectivo, Tarjeta, Pago Móvil).</li>
                    <li><strong>Fecha y hora:</strong> Por defecto, se muestra la fecha y hora actual, pero puedes ajustarla si la compra se realizó en otro momento.</li>
                </ul>

                <h4 class="mt-3">Detalles de la Compra (Productos):</h4>
                <ul>
                    <li><strong>Buscar producto:</strong> Utiliza este campo para buscar y seleccionar los productos que deseas incluir en la compra. Puedes buscar por nombre o código.</li>
                    <li><strong>Cantidad:</strong> Especifica la cantidad de unidades del producto seleccionado.</li>
                    <li><strong>Precio de compra:</strong> Introduce el precio unitario al que estás adquiriendo el producto.</li>
                    <li><strong>Fecha de vencimiento:</strong> Este campo es opcional. Úsalo para registrar la fecha de caducidad si el producto lo requiere.</li>
                    <li>Haz clic en el botón **"Agregar"** para añadir el producto con sus detalles a la tabla de compra.</li>
                </ul>

                <h4 class="mt-3">Funciones Adicionales:</h4>
                <ul>
                    <li>La tabla de detalles calculará automáticamente el **subtotal**, el **impuesto** (si aplica) y el **total** de la compra.</li>
                    <li>Si necesitas eliminar un producto de la tabla, simplemente haz clic en el botón con el **icono de bote de basura** (<i class="fa-solid fa-trash"></i>) en la fila correspondiente.</li>
                    <li>El botón **"Cancelar compra"** te permite descartar toda la operación antes de guardarla.</li>
                    <li>Una vez que hayas verificado todos los datos en la tabla, haz clic en **"Realizar compra"** para finalizar y guardar la compra en el sistema.</li>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Content Loaded - Script initialized.');

            const fechaHoraInput = document.getElementById('fecha_hora');

        // Función para obtener la fecha y hora actual en formato local (YYYY-MM-DDTHH:mm)
        function getLocalDateTimeString(date) {
            const year = date.getFullYear();
            const month = (date.getMonth() + 1).toString().padStart(2, '0');
            const day = date.getDate().toString().padStart(2, '0');
            const hours = date.getHours().toString().padStart(2, '0');
            const minutes = date.getMinutes().toString().padStart(2, '0');
            return `${year}-${month}-${day}T${hours}:${minutes}`;
        }

        // Establecer la fecha y hora máxima (hoy)
        const now = new Date();
        const maxDateTime = getLocalDateTimeString(now);
        fechaHoraInput.setAttribute('max', maxDateTime);

        // Establecer la fecha y hora mínima (hace 5 días)
        const fiveDaysAgo = new Date();
        fiveDaysAgo.setDate(now.getDate() - 5);
        const minDateTime = getLocalDateTimeString(fiveDaysAgo);
        fechaHoraInput.setAttribute('min', minDateTime);

        // Opcional: Agregar un listener para validación adicional en tiempo real si el usuario intenta cambiar manualmente el valor
        fechaHoraInput.addEventListener('change', function() {
            const selectedDateTime = new Date(this.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Para comparar solo la fecha
            const fiveDaysAgoPure = new Date();
            fiveDaysAgoPure.setDate(now.getDate() - 5);
            fiveDaysAgoPure.setHours(0, 0, 0, 0); // Para comparar solo la fecha

            // Validación: No permitir fechas futuras (a partir de mañana)
            if (selectedDateTime > now) {
                alert('No puedes seleccionar una fecha y hora futura. Solo hasta el día de hoy.');
                this.value = maxDateTime; // Restaura al valor máximo permitido
            }

            // Validación: No permitir fechas pasadas a 5 días
            if (selectedDateTime < fiveDaysAgo) {
                alert('No puedes seleccionar una fecha anterior a 5 días atrás.');
                this.value = minDateTime; // Restaura al valor mínimo permitido
            }
        });
        
            // --- Variables y Constantes para el formulario de Compra Principal ---
            let cont = 0;
            let subtotal = [];
            let sumas = 0;
            let igv = 0;
            let total = 0;
            let arrayIdProductos = [];
            const impuesto = 16; // Asumiendo que el impuesto es 16%

            // Referencias a elementos del formulario de compra principal
            const btnAgregarProducto = document.getElementById('btn_agregar');
            const btnCancelarCompraPrincipal = document.getElementById('btnCancelarCompra');
            const tablaDetalle = document.getElementById('tabla_detalle');
            const inputProductoId = document.getElementById('producto_id');
            const inputCantidad = document.getElementById('cantidad');
            const inputPrecioCompra = document.getElementById('precio_compra');
            const inputFechaVencimiento = document.getElementById('fecha_vencimiento');
            const spanSumas = document.getElementById('sumas');
            const spanIgv = document.getElementById('igv');
            const spanTotal = document.getElementById('total');
            const inputImpuestoHidden = document.getElementById('inputImpuesto');
            const inputSubtotalHidden = document.getElementById('inputSubtotal');
            const inputTotalHidden = document.getElementById('inputTotal');
            const btnGuardarCompra = document.getElementById('guardar');
            const btnCancelarModalCompra = document.getElementById('cancelar'); // El botón que abre el modal de cancelación

            // --- Variables y Constantes para el Modal de Proveedor ---
            const proveedorForm = document.getElementById('ProveedorForm');
            const tipoProveedorModal = document.getElementById('tipoProveedorModal');
            const razonSocialProveedorModal = document.getElementById('razon_socialProveedorModal');
            const direccionProveedorModal = document.getElementById('direccionProveedorModal');
            const emailProveedorModal = document.getElementById('emailProveedorModal');
            const telefonoProveedorModal = document.getElementById('telefonoProveedorModal');
            const documentoIdProveedorModal = document.getElementById('documento_idProveedorModal');
            const numeroDocumentoProveedorModal = document.getElementById('numero_documentoProveedorModal');

            // Elementos para mostrar mensajes de error del modal (asegúrate de que estos IDs coincidan con tus etiquetas <small>)
            const tipoProveedorModalError = document.getElementById('tipoProveedorModal-error');
            const razonSocialProveedorModalError = document.getElementById('razon_socialProveedorModal-error');
            const direccionProveedorModalError = document.getElementById('direccionProveedorModal-error');
            const emailProveedorModalError = document.getElementById('emailProveedorModal-error');
            const telefonoProveedorModalError = document.getElementById('telefonoProveedorModal-error');
            const documentoIdProveedorModalError = document.getElementById('documento_idProveedorModal-error');
            const numeroDocumentoProveedorModalError = document.getElementById('numero_documentoProveedorModal-error');

            // Etiquetas y contenedor para la visualización dinámica (razón social) en el modal
            const labelNaturalModal = document.getElementById('label-natural-modal');
            const labelJuridicaModal = document.getElementById('label-juridica-modal');
            const boxRazonSocialModal = document.getElementById('box-razon-social-modal');

            // --- Funciones de Utilidad ---

            /**
             * Redondea un número a un número específico de decimales.
             * Fuente: https://es.stackoverflow.com/questions/48958/redondear-a-dos-decimales-cuando-sea-necesario
             * @param {number} num - El número a redondear.
             * @param {number} [decimales=2] - El número de decimales.
             * @returns {number} El número redondeado.
             */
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

            /**
             * Muestra un mensaje de notificación usando SweetAlert2.
             * @param {string} message - El mensaje a mostrar.
             * @param {string} [icon='error'] - El icono del mensaje ('success', 'error', 'warning', 'info', 'question').
             */
            function showModal(message, icon = 'error') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });

                Toast.fire({
                    icon: icon,
                    title: message
                });
            }

            // --- Lógica del Formulario de Compra Principal ---

            /**
             * Habilita o deshabilita los botones de guardar y cancelar compra
             * dependiendo de si hay productos en el detalle.
             */
            function disableButtons() {
                if (total === 0) {
                    if (btnGuardarCompra) btnGuardarCompra.style.display = 'none';
                    if (btnCancelarModalCompra) btnCancelarModalCompra.style.display = 'none';
                } else {
                    if (btnGuardarCompra) btnGuardarCompra.style.display = 'block';
                    if (btnCancelarModalCompra) btnCancelarModalCompra.style.display = 'block';
                }
            }

            /**
             * Limpia los campos de entrada de producto.
             */
            function limpiarCampos() {
                if (inputProductoId) $(inputProductoId).selectpicker('val', ''); // Limpia el selectpicker
                if (inputCantidad) inputCantidad.value = '';
                if (inputPrecioCompra) inputPrecioCompra.value = '';
                if (inputFechaVencimiento) inputFechaVencimiento.value = '';
            }

            /**
             * Agrega un producto a la tabla de detalles de la compra.
             */
            function agregarProducto() {
                // Obtener valores de los campos
                let idProducto = inputProductoId ? inputProductoId.value : '';
                let textProducto = inputProductoId ? $(inputProductoId).find('option:selected').text() : '';
                let cantidad = inputCantidad ? inputCantidad.value : '';
                let precioCompra = inputPrecioCompra ? inputPrecioCompra.value : '';
                let fechaVencimiento = inputFechaVencimiento ? inputFechaVencimiento.value : '';

                // Validaciones
                if (textProducto !== '' && textProducto !== undefined && cantidad !== '' && precioCompra !== '') {
                    let nameProducto = '';
                    let presentacionProducto = '';

                    // Extraer nombre y presentación del texto del producto
                    const nameMatch = textProducto.match(/-\s(.*?)\s-/);
                    if (nameMatch && nameMatch[1]) {
                        nameProducto = nameMatch[1];
                    }
                    const presentacionMatch = textProducto.match(/Presentación:\s(.*)/);
                    if (presentacionMatch && presentacionMatch[1]) {
                        presentacionProducto = presentacionMatch[1];
                    }

                    // 2. Para que los valores ingresados sean los correctos
                    if (parseInt(cantidad) > 0 && (cantidad % 1 === 0) && parseFloat(precioCompra) > 0) {
                        // 3. Para que el producto no se duplique en la tabla
                        if (!arrayIdProductos.includes(idProducto)) {
                            // Calcular valores
                            subtotal[cont] = round(cantidad * precioCompra);
                            sumas = round(sumas + subtotal[cont]);
                            igv = round(sumas / 100 * impuesto);
                            total = round(sumas + igv);

                            // Crear la fila
                            let fila = '<tr id="fila' + cont + '">' +
                                '<td><input type="hidden" name="arrayidproducto[]" value="' + idProducto + '">' + nameProducto + '</td>' +
                                '<td>' + presentacionProducto + '</td>' +
                                '<td><input type="hidden" name="arraycantidad[]" value="' + cantidad + '">' + cantidad + '</td>' +
                                '<td><input type="hidden" name="arraypreciocompra[]" value="' + precioCompra + '">' + precioCompra + '</td>' +
                                '<td><input type="hidden" name="arrayfechavencimiento[]" value="' + fechaVencimiento + '">' + fechaVencimiento + '</td>' +
                                '<td>' + subtotal[cont] + '</td>' +
                                '<td><button class="btn btn-danger" type="button" onClick="eliminarProducto(' + cont + ', ' + idProducto + ')"><i class="fa-solid fa-trash"></i></button></td>' +
                                '</tr>';

                            // Acciones después de añadir la fila
                            if (tablaDetalle) {
                                // Si la tabla está vacía (solo tiene el thead y el tbody con una fila vacía), vacía el tbody primero
                                if ($(tablaDetalle).find('tbody tr').length === 1 && $(tablaDetalle).find('tbody tr th').length === 0) {
                                    $(tablaDetalle).find('tbody').empty();
                                }
                                $(tablaDetalle).append(fila);
                            }
                            limpiarCampos();
                            cont++;
                            disableButtons();

                            // Mostrar los campos calculados
                            if (spanSumas) spanSumas.innerHTML = sumas;
                            if (spanIgv) spanIgv.innerHTML = igv;
                            if (spanTotal) spanTotal.innerHTML = total;
                            if (inputImpuestoHidden) inputImpuestoHidden.value = igv;
                            if (inputSubtotalHidden) inputSubtotalHidden.value = sumas;
                            if (inputTotalHidden) inputTotalHidden.value = total;

                            // Agregar el id producto al arreglo
                            arrayIdProductos.push(idProducto);

                        } else {
                            showModal('Ya ha ingresado el producto');
                        }

                    } else {
                        showModal('Valores incorrectos (cantidad o precio de compra deben ser mayores a 0 y la cantidad debe ser un número entero).');
                    }

                } else {
                    showModal('Le faltan campos de producto por llenar.');
                }
            }

            /**
             * Elimina un producto de la tabla de detalles de la compra.
             * Esta función es global porque se llama desde el atributo onClick del botón.
             * @param {number} indice - El índice de la fila a eliminar.
             * @param {string} idProducto - El ID del producto a eliminar del array.
             */
            window.eliminarProducto = function(indice, idProducto) {
                // Calcular valores
                sumas -= round(subtotal[indice]);
                igv = round(sumas / 100 * impuesto);
                total = round(sumas + igv);

                // Mostrar los campos calculados
                if (spanSumas) spanSumas.innerHTML = sumas;
                if (spanIgv) spanIgv.innerHTML = igv;
                if (spanTotal) spanTotal.innerHTML = total;
                if (inputImpuestoHidden) inputImpuestoHidden.value = igv;
                if (inputSubtotalHidden) inputSubtotalHidden.value = sumas;
                if (inputTotalHidden) inputTotalHidden.value = total;

                // Eliminar la fila de la tabla
                $('#fila' + indice).remove();


                // Eliminar el id del arreglo
                let index = arrayIdProductos.indexOf(idProducto.toString());
                if (index > -1) {
                    arrayIdProductos.splice(index, 1);
                }

                disableButtons();

                // Si la tabla está vacía después de eliminar, reestablecer la fila vacía
                if ($(tablaDetalle).find('tbody tr').length === 0) {
                    let filaVacia = '<tr>' +
                        '<th></th>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                        '</tr>';
                    $(tablaDetalle).find('tbody').append(filaVacia);
                }
            };

            /**
             * Cancela la compra, reseteando la tabla y los totales.
             */
            function cancelarCompra() {
                // Eliminar el tbody de la tabla
                if (tablaDetalle) $(tablaDetalle).find('tbody').empty();

                // Añadir una nueva fila vacía a la tabla
                let filaVacia = '<tr>' +
                    '<th></th>' +
                    '<td></td>' +
                    '<td></td>' +
                    '<td></td>' +
                    '<td></td>' +
                    '<td></td>' +
                    '<td></td>' +
                    '</tr>';
                if (tablaDetalle) $(tablaDetalle).append(filaVacia);

                // Reiniciar valores de las variables
                cont = 0;
                subtotal = [];
                sumas = 0;
                igv = 0;
                total = 0;
                arrayIdProductos = [];

                // Mostrar los campos calculados
                if (spanSumas) spanSumas.innerHTML = sumas;
                if (spanIgv) spanIgv.innerHTML = igv;
                if (spanTotal) spanTotal.innerHTML = total;
                if (inputImpuestoHidden) inputImpuestoHidden.value = igv;
                if (inputSubtotalHidden) inputSubtotalHidden.value = sumas;
                if (inputTotalHidden) inputTotalHidden.value = total;

                limpiarCampos();
                disableButtons();
            }

            // --- Event Listeners para el Formulario de Compra Principal ---
            if (btnAgregarProducto) {
                btnAgregarProducto.addEventListener('click', agregarProducto);
            }

            if (btnCancelarCompraPrincipal) {
                btnCancelarCompraPrincipal.addEventListener('click', cancelarCompra);
            }

            // Inicializar el estado de los botones al cargar la página
            disableButtons();


            // --- Lógica y Event Listeners para el Modal de Proveedor ---

            /**
             * Limpia todos los mensajes de error mostrados y elimina las clases 'is-invalid' de los inputs del modal.
             */
            function clearModalErrors() {
                // Clear text content of error messages with null checks
                if (tipoProveedorModalError) tipoProveedorModalError.textContent = '';
                if (razonSocialProveedorModalError) razonSocialProveedorModalError.textContent = '';
                if (direccionProveedorModalError) direccionProveedorModalError.textContent = '';
                if (emailProveedorModalError) emailProveedorModalError.textContent = '';
                if (telefonoProveedorModalError) telefonoProveedorModalError.textContent = '';
                if (documentoIdProveedorModalError) documentoIdProveedorModalError.textContent = '';
                if (numeroDocumentoProveedorModalError) numeroDocumentoProveedorModalError.textContent = '';

                // Remove 'is-invalid' class from all relevant inputs with null checks
                if (tipoProveedorModal) tipoProveedorModal.classList.remove('is-invalid');
                if (razonSocialProveedorModal) razonSocialProveedorModal.classList.remove('is-invalid');
                if (direccionProveedorModal) direccionProveedorModal.classList.remove('is-invalid');
                if (emailProveedorModal) emailProveedorModal.classList.remove('is-invalid');
                if (telefonoProveedorModal) telefonoProveedorModal.classList.remove('is-invalid');
                if (documentoIdProveedorModal) documentoIdProveedorModal.classList.remove('is-invalid');
                if (numeroDocumentoProveedorModal) numeroDocumentoProveedorModal.classList.remove('is-invalid', 'is-valid');
            }

            /**
             * Muestra los errores de validación recibidos del servidor en el modal.
             * @param {object} errors - Un objeto donde las claves son los nombres de los inputs y los valores son arrays de mensajes de error.
             */
            function displayModalErrors(errors) {
                clearModalErrors(); // Limpiar errores previos antes de mostrar los nuevos

                // Aplicar errores a los elementos respectivos y añadir la clase 'is-invalid'
                if (errors.tipo && tipoProveedorModalError) {
                    tipoProveedorModalError.textContent = errors.tipo[0];
                    tipoProveedorModal.classList.add('is-invalid');
                }
                if (errors.razon_social && razonSocialProveedorModalError) {
                    razonSocialProveedorModalError.textContent = errors.razon_social[0];
                    razonSocialProveedorModal.classList.add('is-invalid');
                }
                if (errors.direccion && direccionProveedorModalError) {
                    direccionProveedorModalError.textContent = errors.direccion[0];
                    direccionProveedorModal.classList.add('is-invalid');
                }
                if (errors.email && emailProveedorModalError) {
                    emailProveedorModalError.textContent = errors.email[0];
                    emailProveedorModal.classList.add('is-invalid');
                }
                if (errors.telefono && telefonoProveedorModalError) {
                    telefonoProveedorModalError.textContent = errors.telefono[0];
                    telefonoProveedorModal.classList.add('is-invalid');
                }
                if (errors.documento_id && documentoIdProveedorModalError) {
                    documentoIdProveedorModalError.textContent = errors.documento_id[0];
                    documentoIdProveedorModal.classList.add('is-invalid');
                }
                if (errors.numero_documento && numeroDocumentoProveedorModalError) {
                    numeroDocumentoProveedorModalError.textContent = errors.numero_documento[0];
                    numeroDocumentoProveedorModal.classList.add('is-invalid');
                }
            }

            // --- Event Listeners para Validación/Formato en tiempo real del Modal ---
            if (razonSocialProveedorModal) {
                razonSocialProveedorModal.addEventListener('input', function() {
                    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
                });
            }

            if (direccionProveedorModal) {
                direccionProveedorModal.addEventListener('input', function() {
                    this.value = this.value.replace(/[^a-zA-Z0-9\s\.\,\#\-\_]/g, '');
                });
            }

            if (telefonoProveedorModal) {
                telefonoProveedorModal.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    if (this.value.length > 11) {
                        this.value = this.value.slice(0, 11);
                    }
                });
            }

            if (numeroDocumentoProveedorModal) {
                numeroDocumentoProveedorModal.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    if (this.value.length > 9) {
                        this.value = this.value.slice(0, 9);
                    }

                    const numeroDocumento = this.value.trim();
                    if (numeroDocumento.length > 0) {
                        numeroDocumentoProveedorModal.classList.remove('is-valid', 'is-invalid');
                        if (numeroDocumentoProveedorModalError) {
                            numeroDocumentoProveedorModalError.style.display = 'none';
                            numeroDocumentoProveedorModalError.textContent = '';
                        }

                        console.log('Fetching check-documento for:', numeroDocumento); // Debug log
                        fetch(`/proveedores/check-documento?numero_documento=${encodeURIComponent(numeroDocumento)}`)
                            .then(response => response.json())
                            .then(data => {
                                console.log('Check documento response:', data); // Debug log
                                if (data.exists) {
                                    numeroDocumentoProveedorModal.classList.add('is-invalid');
                                    if (numeroDocumentoProveedorModalError) {
                                        numeroDocumentoProveedorModalError.style.display = 'block';
                                        numeroDocumentoProveedorModalError.textContent = 'Este número de documento ya existe.';
                                    }
                                } else {
                                    numeroDocumentoProveedorModal.classList.add('is-valid');
                                    if (numeroDocumentoProveedorModalError) {
                                        numeroDocumentoProveedorModalError.style.display = 'none';
                                        numeroDocumentoProveedorModalError.textContent = '';
                                    }
                                }
                            })
                            .catch(error => {
                                console.error('Error al verificar el número de documento:', error);
                                if (numeroDocumentoProveedorModalError) {
                                    numeroDocumentoProveedorModalError.style.display = 'block';
                                    numeroDocumentoProveedorModalError.textContent = 'Error al verificar el documento.';
                                }
                            });
                    } else {
                        numeroDocumentoProveedorModal.classList.remove('is-valid', 'is-invalid');
                        if (numeroDocumentoProveedorModalError) {
                            numeroDocumentoProveedorModalError.style.display = 'none';
                            numeroDocumentoProveedorModalError.textContent = '';
                        }
                    }
                });
            }

            // --- Cambio de etiqueta dinámica basado en la selección de 'tipo' (usando jQuery) ---
            if (tipoProveedorModal) {
                $(tipoProveedorModal).on('change', function() {
                    console.log('Tipo de proveedor changed:', $(this).val()); // Debug log
                    let selectValue = $(this).val();
                    if (selectValue === 'NATURAL') {
                        if (labelJuridicaModal) labelJuridicaModal.style.display = 'none';
                        if (labelNaturalModal) labelNaturalModal.style.display = 'block';
                    } else if (selectValue === 'JURIDICA') {
                        if (labelNaturalModal) labelNaturalModal.style.display = 'none';
                        if (labelJuridicaModal) labelJuridicaModal.style.display = 'block';
                    } else {
                        if (labelNaturalModal) labelNaturalModal.style.display = 'none';
                        if (labelJuridicaModal) labelJuridicaModal.style.display = 'none';
                    }
                    if (boxRazonSocialModal) boxRazonSocialModal.style.display = 'block';
                });
            }

            // --- Envío de Formulario AJAX para el Modal de Proveedor ---
            if (proveedorForm) {
                proveedorForm.addEventListener('submit', async function(event) {
                    event.preventDefault(); // Prevent default form submission

                    console.log('ProveedorForm submit event triggered.'); // Debug log
                    clearModalErrors(); // Limpiar errores previos del modal

                    const formData = new FormData(this);
                    const submitButton = this.querySelector('button[type="submit"]');
                    const originalButtonText = submitButton ? submitButton.textContent : 'Guardar';

                    if (submitButton) {
                        submitButton.disabled = true;
                        submitButton.textContent = 'Guardando...';
                        console.log('Submit button disabled.'); // Debug log
                    }

                    try {
                        console.log('Attempting fetch to:', this.action); // Debug log
                        const response = await fetch(this.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });

                        console.log('Fetch response received, status:', response.status); // Debug log
                        const data = await response.json();
                        console.log('Response data:', data); // Debug log

                        if (response.ok) {
                            console.log('Response OK, processing success...'); // Debug log
                            const createProveedorModal = bootstrap.Modal.getInstance(document.getElementById('createProveedorModal'));
                            if (createProveedorModal) {
                                createProveedorModal.hide();
                                console.log('Modal hidden.'); // Debug log
                            }

                            proveedorForm.reset();
                            if (boxRazonSocialModal) boxRazonSocialModal.style.display = 'none';
                            if (labelNaturalModal) labelNaturalModal.style.display = 'none';
                            if (labelJuridicaModal) labelJuridicaModal.style.display = 'none';
                            if (numeroDocumentoProveedorModal) numeroDocumentoProveedorModal.classList.remove('is-valid', 'is-invalid');

                            // Actualizar el select de proveedores en el formulario de compra principal
                            const mainProveedorSelect = document.getElementById('proveedore_id'); // Usando el ID correcto
                            if (mainProveedorSelect) {
                                const newOption = new Option(data.proveedor.razon_social, data.proveedor.id, true, true);
                                mainProveedorSelect.add(newOption);
                                $(mainProveedorSelect).selectpicker('refresh'); // Refrescar Bootstrap Select
                                const event = new Event('change');
                                mainProveedorSelect.dispatchEvent(event);
                                console.log('Main supplier select updated and refreshed.'); // Debug log
                            }

                            showModal('Proveedor registrado con éxito', 'success');

                        } else if (response.status === 422) {
                            console.log('Response 422, displaying validation errors.'); // Debug log
                            displayModalErrors(data.errors);
                            showModal('Errores de validación en el formulario de proveedor.', 'error');
                        } else {
                            console.error('Error al registrar proveedor:', data.message || 'Error desconocido');
                            showModal(data.message || 'Error al registrar proveedor. Intente de nuevo.', 'error');
                        }
                    } catch (error) {
                        console.error('Error de red o del servidor:', error); // Debug log
                        showModal('Error de conexión. Por favor, intente de nuevo.', 'error');
                    } finally {
                        if (submitButton) {
                            submitButton.disabled = false;
                            submitButton.textContent = originalButtonText;
                            console.log('Submit button re-enabled.'); // Debug log
                        }
                    }
                });
            }

            // Limpiar formulario y errores del modal cuando se oculta
            const createProveedorModalElement = document.getElementById('createProveedorModal');
            if (createProveedorModalElement) {
                createProveedorModalElement.addEventListener('hidden.bs.modal', function() {
                    console.log('Proveedor modal hidden event triggered.'); // Debug log
                    if (proveedorForm) proveedorForm.reset();
                    clearModalErrors();
                    if (boxRazonSocialModal) boxRazonSocialModal.style.display = 'none';
                    if (labelNaturalModal) labelNaturalModal.style.display = 'none';
                    if (labelJuridicaModal) labelJuridicaModal.style.display = 'none';
                    if (numeroDocumentoProveedorModal) numeroDocumentoProveedorModal.classList.remove('is-valid', 'is-invalid');
                });
            }
        });
    </script>
    @endpush