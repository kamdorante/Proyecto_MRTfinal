@extends('layouts.app')

@section('title', 'Reporte de Ventas por Fecha')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
{{-- No es necesario jQuery aquí ya que ya se carga en el layout principal si 'layouts.app' lo incluye, o puedes agregarlo si no --}}
{{-- <script src="https://cdnjs.cloudflare.com/npm/jquery@3.6.4/dist/jquery.min.js"></script> --}}
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Reporte de Ventas por Fecha</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Reporte de Ventas</li>
    </ol>

    <div class="mb-3">
        {{-- Formulario de búsqueda --}}
        {{-- EL CAMBIO CLAVE ESTÁ AQUÍ EN EL ATRIBUTO action DEL FORMULARIO --}}
        <form action="{{ route('reportes.ventas.index') }}" method="GET">
            <div class="row gy-2">
                <div class="col-sm-5 d-flex align-items-center">
                    <label for="fecha_inicio" class="col-form-label text-center me-2">Fecha Inicio:</label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="{{ $fechaInicio ?? '' }}">
                </div>
                <div class="col-sm-5 d-flex align-items-center">
                    <label for="fecha_fin" class="col-form-label text-center me-2">Fecha Fin:</label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="{{ $fechaFin ?? '' }}">
                </div>
                <div class="col-sm-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-dark me-2">Buscar</button>

                    {{-- Botón para generar el reporte PDF --}}
                    {{-- Solo muestra el botón PDF si hay ventas cargadas o si se ha intentado una búsqueda --}}
                    @if(isset($ventas) && ($ventas->count() > 0 || ($fechaInicio || $fechaFin)))
                        <a type="button" class="btn btn-secondary"
                            href="{{ route('reportes.ventas.pdf', ['fecha_inicio' => $fechaInicio ?? '', 'fecha_fin' => $fechaFin ?? '']) }}" target="_blank">
                             Reporte 
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <br>

    {{-- Tabla de resultados si hay ventas --}}
    @if(isset($ventas) && $ventas->count() > 0)
    <div class="card">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Resultados de Ventas
            @if($fechaInicio && $fechaFin)
                ({{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }})
            @elseif($fechaInicio)
                (Desde {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }})
            @elseif($fechaFin)
                (Hasta {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }})
            @endif
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="datatablesSimple" class="table table-striped table-bordered fs-6">
                    <thead>
                        <tr>
                            <th>Fecha Venta</th>
                            <th>Nº Comprobante</th>
                            <th>Vendedor</th>
                            <th>Cliente</th>
                            <th>Método Pago</th>
                            <th>Productos Vendidos</th>
                            <th>Subtotal</th>
                            <th>Impuesto</th>
                            <th>Total Venta</th>
                            <th>Monto Recibido</th>
                            <th>Vuelto Entregado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ventas as $venta)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($venta->fecha_hora)->format('d/m/Y H:i') }}</td>
                                <td>{{ $venta->numero_comprobante }}</td>
                                <td>{{ $venta->user->name ?? 'N/A' }}</td>
                                <td>{{ $venta->cliente->razon_social ?? 'Cliente Genérico' }}</td>
                                <td>{{ $venta->metodo_pago }}</td>
                                <td>
                                    <ul>
                                        {{-- Se corrige la relación: 'productosVendidos' se cambia a 'productos' --}}
                                        {{-- Y se accede a los campos de la tabla pivote a través de $productoVenta->pivot-> --}}
                                        @if($venta->productos->isNotEmpty())
                                            @foreach($venta->productos as $productoVenta)
                                                <li>
                                                    {{ $productoVenta->nombre ?? 'Producto Desconocido' }}
                                                    (Cant: {{ $productoVenta->pivot->cantidad ?? 'N/A' }},
                                                    Precio: ${{ number_format($productoVenta->pivot->precio_venta ?? 0, 2) }})
                                                </li>
                                            @endforeach
                                        @else
                                            <li>No hay productos asociados.</li>
                                        @endif
                                    </ul>
                                </td>
                                <td>${{ number_format($venta->subtotal, 2) }}</td>
                                <td>${{ number_format($venta->impuesto, 2) }}</td>
                                <td>${{ number_format($venta->total, 2) }}</td>
                                <td>${{ number_format($venta->monto_recibido, 2) }}</td>
                                <td>${{ number_format($venta->vuelto_entregado, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-info">
                            <th colspan="6" class="text-right">Totales del Período:</th>
                            <th>${{ number_format($totalVentas, 2) }}</th>
                            <th>${{ number_format($totalMontoRecibido, 2) }}</th>
                            <th>${{ number_format($totalVueltoEntregado, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @elseif(isset($ventas) && ($fechaInicio || $fechaFin)) {{-- Muestra este mensaje si se hizo una búsqueda y no hubo resultados --}}
        <p class="text-center my-5">No se encontraron ventas para el rango de fechas seleccionado.</p>
    @else {{-- Muestra este mensaje si aún no se ha hecho ninguna búsqueda --}}
        <p class="text-center my-5">Seleccione un rango de fechas y haga clic en "Buscar".</p>
    @endif

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const startDateInput = document.getElementById('fecha_inicio');
        const endDateInput = document.getElementById('fecha_fin');

        function setMinEndDate() {
            if (startDateInput.value) {
                // Establece el atributo 'min' para la fecha final
                endDateInput.min = startDateInput.value;
                
                // Si la fecha final actual es anterior a la nueva fecha de inicio, la ajustamos
                if (endDateInput.value && endDateInput.value < startDateInput.value) {
                    endDateInput.value = startDateInput.value;
                }
            } else {
                // Si la fecha de inicio está vacía, no hay restricción mínima en la fecha final
                endDateInput.min = '';
            }
        }

        // Ejecuta la función al cargar la página para aplicar cualquier restricción inicial
        setMinEndDate();

        // Escucha el evento 'change' en la fecha de inicio para actualizar la fecha final
        startDateInput.addEventListener('change', setMinEndDate);

        // Opcional: Si el usuario selecciona primero la fecha final y luego una fecha de inicio posterior
        endDateInput.addEventListener('change', function() {
            if (startDateInput.value && endDateInput.value && startDateInput.value > endDateInput.value) {
                // Si la fecha de inicio es mayor que la fecha final, ajusta la fecha de inicio
                startDateInput.value = endDateInput.value;
            }
        });
    });
</script>
{{-- Termina el bloque de código a pegar --}}

@endpush
