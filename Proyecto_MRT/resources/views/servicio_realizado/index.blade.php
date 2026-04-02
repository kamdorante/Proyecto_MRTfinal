@extends('layouts.app')

@section('title', 'Reporte de Servicios Más Realizados')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
{{-- No es necesario jQuery aquí ya que ya se carga en el layout principal si 'layouts.app' lo incluye, o puedes agregarlo si no --}}
{{-- <script src="https://cdnjs.cloudflare.com/npm/jquery@3.6.4/dist/jquery.min.js"></script> --}}
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Reporte de Servicios Más Realizados</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Reporte de Servicios</li>
    </ol>

    <div class="mb-3">
        {{-- Formulario de búsqueda --}}
        <form action="{{ route('reportes.serviciosMasRealizados') }}" method="GET">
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
                    <button type="submit" name="buscar" value="1" class="btn btn-dark me-2">Buscar</button>

                    {{-- Botón para generar el reporte PDF --}}
                    {{-- El botón aparece si hay resultados DE SERVICIOS o si se ha intentado una búsqueda con fechas --}}
                    @if(isset($serviciosReporte) && ($serviciosReporte->count() > 0 || ($fechaInicio || $fechaFin)))
                        <a type="button" class="btn btn-secondary"
                            href="{{ route('reportes.serviciosMasRealizados.pdf', ['fecha_inicio' => $fechaInicio ?? '', 'fecha_fin' => $fechaFin ?? '']) }}" target="_blank">
                            Reporte 
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <br>

    {{-- Mensajes de error de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>¡Error!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabla de resultados del reporte --}}
    @if ($busquedaRealizada)
        @if ($serviciosReporte->isEmpty())
            <p class="text-center my-5">No se encontraron servicios realizados en el rango de fechas seleccionado.</p>
        @else
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Resultados de Servicios Más Realizados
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
                                    <th>ID del Servicio</th>
                                    <th>Nombre del Servicio</th>
                                    <th>Total de Realizaciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($serviciosReporte as $servicio)
                                    <tr>
                                        <td>{{ $servicio->id }}</td>
                                        <td>{{ $servicio->nombre }}</td>
                                        <td>{{ $servicio->total_realizaciones }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-info">
                                    <th colspan="2" class="text-right">Total Servicios Únicos:</th>
                                    <th>{{ $serviciosReporte->count() }}</th>
                                </tr>
                                <tr class="table-info">
                                    <th colspan="2" class="text-right">Total de Todas las Realizaciones:</th>
                                    <th>{{ $serviciosReporte->sum('total_realizaciones') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    @else
        <p class="text-center my-5">Selecciona un rango de fechas y haz clic en "Buscar" para ver los resultados.</p>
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
