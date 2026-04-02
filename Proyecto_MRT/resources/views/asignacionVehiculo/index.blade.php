@extends('layouts.app')

@section('title', 'Asignaciones de Servicio')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
@endpush

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    /* Estilos adicionales para mejorar la visualización del estado */
    .btn-outline-success {
        color: #198754;
        border-color: #198754;
    }
    .btn-outline-danger {
        color: #dc3545;
        border-color: #dc3545;
    }
    .btn-outline-warning {
        color: #ffc107;
        border-color: #ffc107;
    }
    .btn-outline-info {
        color: #0dcaf0;
        border-color: #0dcaf0;
    }

    /* Ajustes para los iconos de acción */
    .btn-datatable {
        font-size: 1.1rem;
        padding: 0.25rem 0.5rem;
    }
</style>
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Asignaciones de Servicio</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Asignaciones de Servicio</li>
    </ol>

    {{-- Mensajes de éxito o error --}}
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
    {{-- Fin Mensajes --}}

      @can('crear-asignacion-servicio')
    <div class="mb-4">
        <a href="{{ route('asignacionVehiculos.create') }}">
            <button type="button" class="btn btn-dark">Agregar</button>
        </a>
    </div>
    @endcan

    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <i class="fas fa-table me-1"></i>
            Tabla de Asignaciones de Servicio
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped table-hover fs-6">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Vehículo (Placa)</th>
                        <th>Cliente</th>
                        <th>Empleado a Cargo</th>
                        <th>Fecha de Asignación</th>
                        <th>Costo Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($asignacionVehiculos as $item)
                    <tr>
                        <td>{{ $item->codigo }}</td>
                        <td>{{ $item->recepcionVehiculo->vehiculo->marca->caracteristica->nombre }} {{ $item->recepcionVehiculo->vehiculo->modelo->caracteristica->nombre }} ({{ $item->recepcionVehiculo->vehiculo->placa }})</td>
                        <td>{{ $item->recepcionVehiculo->cliente->persona->razon_social }}</td> 
                        <td>{{ $item->empleado->razon_social }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->fecha_asignacion)->format('d/m/Y H:i') }}</td>
                        <td>${{ $item->costo_total}} $</td>
                        <td>
                            @if ($item->estado == 1)
                                <span class="btn btn-outline-success btn-sm">Activo</span>
                            @elseif ($item->estado == 2)
                                <span class="btn btn-outline-info btn-sm">En Proceso</span> {{-- Nuevo estado, si lo necesitas --}}
                            @elseif ($item->estado == 3)
                                <span class="btn btn-outline-warning btn-sm">Pendiente Pago</span> {{-- Nuevo estado, si lo necesitas --}}
                            @else
                                <span class="btn btn-outline-danger btn-sm">Finalizado/Anulado</span> {{-- Estado para servicios terminados o cancelados --}}
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-around">
                                @canany(['ver-asignacion-servicio', 'editar-asignacion-servicio'])
                                <div>
                                    <button title="Opciones" class="btn btn-datatable btn-icon btn-transparent-dark me-2" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu text-bg-light" style="font-size: small;">
                                        {{-- Ver detalles (opcional, si creas una vista show) --}}
                                          @can('ver-asignacion-servicio')
                                       <li><a class="dropdown-item" href="{{ route('asignacionVehiculos.show', ['asignacionVehiculo' => $item->id]) }}">Ver Detalles</a></li>
                                         @endcan
                                        {{-- Aquí puedes agregar opciones para cambiar estado (ej: marcar como 'En Proceso', 'Finalizado') --}}
                                        {{-- Por ejemplo, un modal para cambiar el estado --}}
                                        <li><hr class="dropdown-divider"></li>
                                        @can('cambiar-estado-asignacion-vehiculo')
                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#statusModal-{{ $item->id }}">Cambiar Estado</a></li>
                                        @endcan
                                    </ul>
                                </div>
                                @endcanany
                                <div class="vr"></div>
                                <div>
                                    @can('eliminar-asignacion-vehiculo')
                                    @if ($item->estado == 1) {{-- Solo se "elimina" (cambia estado a inactivo) si está activo --}}
                                    <button title="Anular/Finalizar" data-bs-toggle="modal" data-bs-target="#confirmModal-{{ $item->id }}" class="btn btn-datatable btn-icon btn-transparent-dark">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                    @else {{-- Opción para "restaurar" (si aplica) o simplemente dejar inactivo --}}
                                    <button title="Restaurar" data-bs-toggle="modal" data-bs-target="#confirmModal-{{ $item->id }}" class="btn btn-datatable btn-icon btn-transparent-dark">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                    @endif
                                    @endcan
                                </div>
                            </div>
                        </td>
                    </tr>

                    

                    {{-- Modal para cambiar estado (Opcional, si deseas más control sobre los estados) --}}
                    <div class="modal fade" id="statusModal-{{ $item->id }}" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-dark text-white">
                                    <h5 class="modal-title" id="statusModalLabel">Cambiar Estado de Asignación - {{ $item->codigo }}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('asignacion-vehiculos.update-status', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH') {{-- O PUT, dependiendo de cómo manejes el update --}}
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="new_estado_{{ $item->id }}" class="form-label">Seleccionar Nuevo Estado:</label>
                                            <select class="form-select" id="new_estado_{{ $item->id }}" name="estado">
                                                <option value="1" {{ $item->estado == 1 ? 'selected' : '' }}>Activo</option>
                                                <option value="2" {{ $item->estado == 2 ? 'selected' : '' }}>En Proceso</option>
                                                <option value="3" {{ $item->estado == 3 ? 'selected' : '' }}>Pendiente Pago</option>
                                                <option value="0" {{ $item->estado == 0 ? 'selected' : '' }}>Finalizado/Anulado</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>

@endpush