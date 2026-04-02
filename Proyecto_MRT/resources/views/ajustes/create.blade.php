@extends('layouts.app')

@section('title','Realizar Ajuste de Inventario')

@push('css')
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .is-valid {
            border-color: #198754 !important;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        /* Puedes añadir aquí más estilos personalizados si los necesitas de tu vista de compra */

        /* Estilos para el botón de ayuda en línea */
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Realizar Ajuste de Inventario</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('inventario.index')}}">Inventario</a></li>
        <li class="breadcrumb-item active"> Ajuste de Inventario</li>
    </ol>

    <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>
</div>



<form action="{{ route('ajustes.store') }}" method="POST">
    @csrf

    <div class="container-lg mt-4">
        <div class="row gy-4">

            <!-----Datos Generales del Ajuste---->
            <div class="col-12">
                <div class="text-white bg-success p-1 text-center">
                    Datos Generales del Ajuste
                </div>
                <div class="p-3 border border-3 border-success">
                    <div class="row g-3">
                        <!--Motivo del Ajuste-->
                        <div class="col-12 mb-3">
                            <label for="motivo" class="form-label"><span class="text-danger">*</span>Motivo del Ajuste:</label>
                            <textarea class="form-control" id="motivo" name="motivo" rows="3" required>{{ old('motivo') }}</textarea>
                            @error('motivo')
                                <small class="text-danger">{{ '*'.$message }}</small>
                            @enderror
                        </div>

                        {{-- Los campos de usuario, fecha y hora no son inputs aquí ya que se capturan automáticamente en el controlador --}}
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Usuario:</label>
                            <p class="form-control-plaintext">{{ Auth::user()->name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Fecha y Hora Actual:</label>
                            <p class="form-control-plaintext">{{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
                        </div>

                    </div>
                </div>
            </div>

            <!------Detalles del Ajuste (Productos)---->
            <div class="col-12">
                <div class="text-white bg-primary p-1 text-center">
                    Detalles del Ajuste
                </div>
                <div class="p-3 border border-3 border-primary">
                    <div class="row g-4">

                        <!-----Producto---->
                        <div class="col-12">
                            <select id="producto_id_ajuste"
                                class="form-control selectpicker"
                                data-live-search="true"
                                data-size="1"
                                title="Busque un producto aquí">
                                @foreach ($productos as $producto)
                                    {{-- El data-current-stock es crucial para mostrar el stock actual --}}
                                    <option value="{{ $producto->id }}"
                                            data-nombre="{{ $producto->nombre }}"
                                            data-codigo="{{ $producto->codigo }}"
                                            data-presentacion="{{ $producto->presentacione->sigla ?? 'N/A' }}"
                                            data-current-stock="{{ $producto->inventario->cantidad ?? 0 }}">
                                        {{ $producto->getNombreCompletoAttribute() }} (Stock actual: {{ $producto->inventario->cantidad ?? 0 }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted mt-2 d-block" id="stock-actual-display">Stock actual: 0</small>
                        </div>

                        <!-----Ubicación---->
                        <div class="col-sm-4">
                            <label for="ubicacion_id_ajuste" class="form-label">Ubicación:</label>
                            <select id="ubicacion_id_ajuste" class="form-control selectpicker" title="Seleccione una ubicación">
                                @foreach ($ubicaciones as $ubicacion)
                                    <option value="{{ $ubicacion->id }}">{{ $ubicacion->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-----Cantidad a Ajustar---->
                        <div class="col-sm-4">
                            <label for="cantidad_ajustar" class="form-label">Cantidad a Ajustar (+/-):</label>
                            <input type="number" id="cantidad_ajustar" class="form-control" placeholder="Ej: 5 o -3">
                        </div>

                        <!-----Costo Unitario---->
                        <div class="col-sm-4">
                            <label for="costo_unitario_ajuste" class="form-label">Costo Unitario:</label>
                            <input type="number" id="costo_unitario_ajuste" class="form-control" step="0.01" value="0.00">
                        </div>

                        <!-----botón para agregar--->
                        <div class="col-12 my-4 text-end">
                            <button id="btn_agregar_ajuste" class="btn btn-primary" type="button">Agregar al Ajuste</button>
                        </div>

                        <!-----Tabla para el detalle del ajuste--->
                        <div class="col-12">
                            <div class="table-responsive">
                                <table id="tabla_detalle_ajuste" class="table table-hover">
                                    <thead class="bg-primary">
                                        <tr>
                                            <th class="text-white">Producto</th>
                                            <th class="text-white">Ubicación</th>
                                            <th class="text-white">Cant. Anterior</th>
                                            <th class="text-white">Cant. Ajustada</th>
                                            <th class="text-white">Cant. Final</th>
                                            <th class="text-white">Costo Unitario</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- Las filas se añadirán aquí con JavaScript --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Aquí no hay totales como en las compras, ya que es un ajuste, no una transacción monetaria total --}}

                        <!--Botón para cancelar ajuste-->
                        <div class="col-12 mt-2">
                            <button id="cancelar_ajuste" type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmCancelModal">
                                Cancelar Ajuste
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <!--Botones Finales--->
            <div class="col-12 mt-4 text-center">
                <button type="submit" class="btn btn-success" id="guardar_ajuste">Guardar Ajuste</button>
            </div>

        </div>
    </div>

    <!-- Modal para cancelar el ajuste -->
    <div class="modal fade" id="confirmCancelModal" tabindex="-1" aria-labelledby="confirmCancelModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="confirmCancelModalLabel">Advertencia</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Seguro que quieres cancelar el ajuste de inventario? Se perderán los datos ingresados.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button id="btnConfirmCancelAjuste" type="button" class="btn btn-danger">Confirmar</button>
                </div>
            </div>
        </div>
    </div>

</form>

{{-- Contenedor del botón de ayuda --}}
<div class="contenedor-boton-derecha">
    <button type="button" class="help-button" data-bs-toggle="modal" data-bs-target="#helpModal">
        ?
    </button>
</div>

{{-- Modal de ayuda --}}
<div class="modal fade" id="helpModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="helpModalLabel">Ayuda para Realizar Ajuste de Inventario</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Este formulario te permite **ajustar las cantidades de productos en tu inventario**. Esto es útil para corregir discrepancias, registrar pérdidas, o añadir inventario manualmente por motivos no relacionados con compras.</p>
                <p>Completa los siguientes campos:</p>
                <ul>
                    <li>**Motivo del Ajuste:** Describe claramente la razón por la cual estás realizando este ajuste (ej. "Conteo físico", "Producto dañado", "Entrada manual de inventario"). Este campo es obligatorio.</li>
                    <li>**Producto:** Selecciona el producto que deseas ajustar. Al seleccionarlo, verás su "Stock actual".</li>
                    <li>**Ubicación:** Selecciona la ubicación del producto en tu almacén.</li>
                    <li>**Cantidad a Ajustar (+/-):** Ingresa la cantidad por la que deseas ajustar el stock.
                        <ul>
                            <li>Usa un **número positivo** (ej., `5`) para **aumentar** el inventario.</li>
                            <li>Usa un **número negativo** (ej., `-3`) para **disminuir** el inventario.</li>
                        </ul>
                        Ten en cuenta que el stock final no puede ser negativo.
                    </li>
                    <li>**Costo Unitario:** Introduce el costo unitario del producto para este ajuste.</li>
                </ul>
                <p>Una vez que hayas ingresado los detalles de un producto, haz clic en **"Agregar al Ajuste"** para añadirlo a la tabla. Puedes agregar múltiples productos al mismo ajuste.</p>
                <p>Si necesitas eliminar un producto de la tabla antes de guardar, utiliza el botón <i class="fa-solid fa-trash"></i> en la fila correspondiente.</p>
                <p>Para finalizar y aplicar los cambios al inventario, haz clic en **"Guardar Ajuste"**. Si deseas descartar todos los cambios y empezar de nuevo, haz clic en **"Cancelar Ajuste"** y confirma en la ventana emergente.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM Content Loaded - Ajuste de Inventario Script initialized.');

        let cont = 0; // Contador para los índices de los detalles
        let arrayIdProductosAjuste = []; // Para controlar productos ya agregados y sus ubicaciones (opcional si permites múltiples ajustes del mismo producto en la misma ubicación)

        // Referencias a elementos del formulario
        const selectProducto = document.getElementById('producto_id_ajuste');
        const selectUbicacion = document.getElementById('ubicacion_id_ajuste');
        const inputCantidadAjustar = document.getElementById('cantidad_ajustar');
        const inputCostoUnitario = document.getElementById('costo_unitario_ajuste');
        const btnAgregarAjuste = document.getElementById('btn_agregar_ajuste');
        const tablaDetalleAjuste = document.getElementById('tabla_detalle_ajuste').getElementsByTagName('tbody')[0];
        const stockActualDisplay = document.getElementById('stock-actual-display');
        const btnCancelarAjuste = document.getElementById('cancelar_ajuste');
        const btnConfirmCancelAjuste = document.getElementById('btnConfirmCancelAjuste');
        const btnGuardarAjuste = document.getElementById('guardar_ajuste');

        // --- Funciones de Utilidad ---

        /**
         * Muestra un mensaje de notificación usando SweetAlert2.
         * @param {string} message - El mensaje a mostrar.
         * @param {string} [icon='error'] - El icono del mensaje ('success', 'error', 'warning', 'info', 'question').
         */
        function showNotification(message, icon = 'error') {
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
            });
            Toast.fire({
                icon: icon,
                title: message
            });
        }

        // --- Eventos ---

        // Evento para actualizar el stock actual mostrado al seleccionar un producto
        $(selectProducto).on('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const currentStock = selectedOption.dataset.currentStock || '0';
            stockActualDisplay.textContent = `Stock actual: ${currentStock}`;
        });

        // Evento para agregar un producto al detalle de ajuste
        btnAgregarAjuste.addEventListener('click', function() {
            const productoId = selectProducto.value;
            const ubicacionId = selectUbicacion.value;
            const cantidadAjustar = parseInt(inputCantidadAjustar.value);
            const costoUnitario = parseFloat(inputCostoUnitario.value);

            // Validaciones básicas
            if (!productoId) {
                showNotification('Debe seleccionar un producto.');
                return;
            }
            if (!ubicacionId) {
                showNotification('Debe seleccionar una ubicación.');
                return;
            }
            if (isNaN(cantidadAjustar) || cantidadAjustar === 0) {
                showNotification('La cantidad a ajustar debe ser un número diferente de cero.');
                return;
            }
            if (isNaN(costoUnitario) || costoUnitario < 0) {
                showNotification('El costo unitario debe ser un número no negativo.');
                return;
            }

            // Obtener datos del producto seleccionado
            const selectedOption = selectProducto.options[selectProducto.selectedIndex];
            const productoNombreCompleto = selectedOption.text;
            const productoNombre = selectedOption.dataset.nombre;
            const productoCodigo = selectedOption.dataset.codigo;
            const ubicacionNombre = selectUbicacion.options[selectUbicacion.selectedIndex].text;
            const cantidadAnterior = parseInt(selectedOption.dataset.currentStock || '0');
            const cantidadFinal = cantidadAnterior + cantidadAjustar;

            // Validar si el ajuste resulta en stock negativo
            if (cantidadFinal < 0) {
                showNotification(`El ajuste de ${cantidadAjustar} unidades para ${productoNombre} en ${ubicacionNombre} resultaría en un stock negativo (${cantidadFinal}). Por favor, ajuste la cantidad.`, 'warning');
                return;
            }

            // Crear la fila para la tabla
            const fila = tablaDetalleAjuste.insertRow();
            fila.id = `fila_${cont}`;

            // Insertar celdas
            fila.insertCell().textContent = `${productoCodigo} - ${productoNombre}`;
            fila.insertCell().textContent = ubicacionNombre;
            fila.insertCell().textContent = cantidadAnterior;
            fila.insertCell().textContent = cantidadAjustar;
            fila.insertCell().textContent = cantidadFinal;
            fila.insertCell().textContent = costoUnitario.toFixed(2); // Formatear a 2 decimales

            const celdaAccion = fila.insertCell();
            const btnEliminar = document.createElement('button');
            btnEliminar.type = 'button';
            btnEliminar.className = 'btn btn-danger btn-sm';
            btnEliminar.innerHTML = '<i class="fa-solid fa-trash"></i>'; // Icono de bote de basura
            btnEliminar.onclick = function() {
                eliminarFilaAjuste(cont);
            };
            celdaAccion.appendChild(btnEliminar);

            // Añadir campos ocultos al formulario principal para enviar los datos al controlador
            const inputHiddenProductoId = document.createElement('input');
            inputHiddenProductoId.type = 'hidden';
            inputHiddenProductoId.name = `detalles[${cont}][producto_id]`;
            inputHiddenProductoId.value = productoId;
            fila.appendChild(inputHiddenProductoId);

            const inputHiddenUbicacionId = document.createElement('input');
            inputHiddenUbicacionId.type = 'hidden';
            inputHiddenUbicacionId.name = `detalles[${cont}][ubicacion_id]`;
            inputHiddenUbicacionId.value = ubicacionId;
            fila.appendChild(inputHiddenUbicacionId);

            const inputHiddenCantidadAnterior = document.createElement('input');
            inputHiddenCantidadAnterior.type = 'hidden';
            inputHiddenCantidadAnterior.name = `detalles[${cont}][cantidad_anterior]`;
            inputHiddenCantidadAnterior.value = cantidadAnterior;
            fila.appendChild(inputHiddenCantidadAnterior);

            const inputHiddenCantidadAjustada = document.createElement('input');
            inputHiddenCantidadAjustada.type = 'hidden';
            inputHiddenCantidadAjustada.name = `detalles[${cont}][cantidad_ajustada]`;
            inputHiddenCantidadAjustada.value = cantidadAjustar;
            fila.appendChild(inputHiddenCantidadAjustada);

            const inputHiddenCantidadFinal = document.createElement('input');
            inputHiddenCantidadFinal.type = 'hidden';
            inputHiddenCantidadFinal.name = `detalles[${cont}][cantidad_final]`;
            inputHiddenCantidadFinal.value = cantidadFinal;
            fila.appendChild(inputHiddenCantidadFinal);

            const inputHiddenCostoUnitario = document.createElement('input');
            inputHiddenCostoUnitario.type = 'hidden';
            inputHiddenCostoUnitario.name = `detalles[${cont}][costo_unitario]`;
            inputHiddenCostoUnitario.value = costoUnitario;
            fila.appendChild(inputHiddenCostoUnitario);

            cont++; // Incrementa el contador para el próximo detalle

            // Limpiar campos para el siguiente ingreso
            selectProducto.value = '';
            $(selectProducto).selectpicker('refresh'); // Refrescar el selectpicker
            selectUbicacion.value = '';
            $(selectUbicacion).selectpicker('refresh');
            inputCantidadAjustar.value = '';
            inputCostoUnitario.value = '0.00';
            stockActualDisplay.textContent = 'Stock actual: 0';
            showNotification('Producto agregado al ajuste.', 'success');
        });

        // Función para eliminar una fila de la tabla de detalles
        function eliminarFilaAjuste(index) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: '¿Quieres eliminar este detalle del ajuste?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const filaAEliminar = document.getElementById(`fila_${index}`);
                    if (filaAEliminar) {
                        filaAEliminar.remove();
                        showNotification('Detalle eliminado.', 'info');
                    }
                }
            });
        }

        // Evento para el botón "Cancelar Ajuste"
        btnConfirmCancelAjuste.addEventListener('click', function() {
            // Aquí puedes redirigir a una página de inventario o recargar el formulario
            window.location.reload(); // Recarga la página para "cancelar" el formulario
            // O puedes redirigir a la página de inventario:
            // window.location.href = "{{ route('inventario.index') }}";
        });
        
        // Deshabilitar el botón de guardar si no hay productos en la tabla
        function updateGuardarButtonState() {
            if (tablaDetalleAjuste.rows.length > 0) {
                btnGuardarAjuste.removeAttribute('disabled');
            } else {
                btnGuardarAjuste.setAttribute('disabled', 'true');
            }
        }

        // Observar cambios en el tbody de la tabla para actualizar el estado del botón guardar
        const observer = new MutationObserver(updateGuardarButtonState);
        observer.observe(tablaDetalleAjuste, { childList: true });

        // Llamar inicialmente para establecer el estado del botón
        updateGuardarButtonState();
    });
</script>
@endpush
