@extends('layouts.app')

@section('title', 'Reporte de Compras por Fecha')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Reporte de Compras por Fecha</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Reporte de Compras</li>
    </ol>

    <div class="mb-3">
        {{-- Formulario de búsqueda --}}
        <form action="{{ route('reportes.compras.index') }}" method="GET">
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
                    @if(isset($compras) && ($compras->count() > 0 || ($fechaInicio || $fechaFin)))
                        <a type="button" class="btn btn-secondary"
                           href="{{ route('reportes.compras.pdf', ['fecha_inicio' => $fechaInicio ?? '', 'fecha_fin' => $fechaFin ?? '']) }}" target="_blank">
                            Reporte 
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <br>

    {{-- Tabla de resultados si hay compras --}}
    @if(isset($compras) && $compras->count() > 0)
    <div class="card">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Resultados de Compras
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
                            <th>Fecha Compra</th>
                            <th>Nº Comprobante</th>
                            <th>Proveedor</th>
                            <th>Usuario</th>
                            <th>Tipo Comprobante</th>
                            <th>Método Pago</th>
                            <th>Productos Comprados</th>
                            <th>Subtotal</th>
                            <th>Impuesto</th>
                            <th>Total Compra</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($compras as $compra)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($compra->fecha_hora)->format('d/m/Y H:i') }}</td>
                                <td>{{ $compra->numero_comprobante }}</td>
                                {{-- Asegúrate de que tu modelo Proveedore tenga la relación 'persona' o ajusta según cómo accedas al nombre --}}
                                <td>{{ $compra->proveedore->persona->razon_social ?? $compra->proveedore->razon_social ?? 'Proveedor Genérico' }}</td>
                                <td>{{ $compra->user->name ?? 'N/A' }}</td>
                                <td>{{ $compra->comprobante->tipo_comprobante ?? 'N/A' }}</td>
                                <td>{{ $compra->metodo_pago->name ?? 'N/A' }}</td>
                                <td>
                                    <ul>
                                        @if($compra->productos->isNotEmpty())
                                            @foreach($compra->productos as $productoCompra)
                                                <li>
                                                    {{ $productoCompra->nombre ?? 'Prod. Desconocido' }}
                                                    (Cant: {{ $productoCompra->pivot->cantidad ?? 'N/A' }},
                                                    Precio Ud.: ${{ number_format($productoCompra->pivot->precio_compra ?? 0, 2) }},
                                                    **Gasto: ${{ number_format(($productoCompra->pivot->cantidad ?? 0) * ($productoCompra->pivot->precio_compra ?? 0), 2) }},**
                                                    Venc: {{ \Carbon\Carbon::parse($productoCompra->pivot->fecha_vencimiento)->format('d/m/Y') ?? 'N/A' }})
                                                </li>
                                            @endforeach
                                        @else
                                            <li>No hay productos asociados.</li>
                                        @endif
                                    </ul>
                                </td>
                                <td>${{ number_format($compra->subtotal, 2) }}</td>
                                <td>${{ number_format($compra->impuesto, 2) }}</td>
                                <td>${{ number_format($compra->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No se encontraron compras para el período seleccionado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="table-info">
                            <th colspan="7" class="text-right">Totales del Período:</th>
                            <th>${{ number_format($totalSubtotal, 2) }}</th>
                            <th>${{ number_format($totalImpuesto, 2) }}</th>
                            <th>${{ number_format($totalCompras, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @elseif(isset($compras) && ($fechaInicio || $fechaFin))
        <p class="text-center my-5">No se encontraron compras para el rango de fechas seleccionado.</p>
    @else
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
@endpush