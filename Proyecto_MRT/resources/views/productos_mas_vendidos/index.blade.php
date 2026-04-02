@extends('layouts.app')

@section('title', 'Reporte de Productos Más Vendidos')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Reporte de Productos Más Vendidos</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Productos Más Vendidos</li>
    </ol>

    <div class="mb-3">
        {{-- Formulario de búsqueda para filtrar por fechas --}}
        <form action="{{ route('reportes.productos_mas_vendidos.index') }}" method="GET">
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
                    {{-- ¡IMPORTANTE: Añade name="buscar" a este botón! --}}
                    <button type="submit" class="btn btn-dark me-2" name="buscar" value="1">Buscar</button>

                    {{-- Botón para generar el reporte PDF. Solo se muestra si hay productos en la colección (después de una búsqueda y con resultados) --}}
                    @if($productosMasVendidos->count() > 0)
                        <a type="button" class="btn btn-secondary"
                           href="{{ route('reportes.productos_mas_vendidos.pdf', ['fecha_inicio' => $fechaInicio ?? '', 'fecha_fin' => $fechaFin ?? '']) }}" target="_blank">
                            Reporte
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <br>

    {{-- Lógica condicional para mostrar la tabla o los mensajes --}}
    @if($busquedaRealizada) {{-- Solo si ya se hizo una búsqueda (el controlador envía $busquedaRealizada) --}}
        @if($productosMasVendidos->count() > 0)
            {{-- Tabla de resultados si hay productos más vendidos --}}
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Resultados de Productos Más Vendidos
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
                                    <th>#</th>
                                    <th>Código</th>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th>Marca</th>
                                    <th>Cantidad Vendida</th>
                                    <th>Ingreso Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productosMasVendidos as $index => $producto)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $producto['codigo'] }}</td>
                                        <td>{{ $producto['nombre'] }}</td>
                                        <td>{{ $producto['categoria'] }}</td>
                                        <td>{{ $producto['marca'] }}</td>
                                        <td>{{ $producto['cantidad_total'] }}</td>
                                        <td>${{ number_format($producto['ingreso_total'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-info">
                                    <th colspan="5" class="text-right">Total Acumulado:</th>
                                    <th>{{ $productosMasVendidos->sum('cantidad_total') }}</th>
                                    <th>${{ number_format($productosMasVendidos->sum('ingreso_total'), 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @else
            {{-- Mensaje si se hizo una búsqueda pero no hubo resultados --}}
            <p class="text-center my-5">No se encontraron productos vendidos para el rango de fechas seleccionado.</p>
        @endif
    @else
        {{-- Mensaje si aún no se ha hecho ninguna búsqueda (carga inicial de la página) --}}
        <p class="text-center my-5">Seleccione un rango de fechas y haga clic en "Buscar" para ver los productos más vendidos.</p>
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
@endpush