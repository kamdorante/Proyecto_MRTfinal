@extends('layouts.app')

@section('title', 'Diagnósticos de Vehículo')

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
    <h1 class="mt-4 text-center">Diagnósticos de Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Diagnósticos de Vehículo</li>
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

    {{-- Botón para añadir nuevo Diagnóstico --}}
    @can('crear-diagnostico')
    <div class="mb-4">
        <a href="{{ route('diagnosticos.create') }}">
            <button type="button" class="btn btn-dark">Agregar</button>
        </a>
    </div>
    @endcan

    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <i class="fas fa-table me-1"></i>
            Tabla de Diagnósticos de Vehículo
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped table-hover fs-6">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Vehículo (Placa)</th>
                        <th>Cliente</th>
                        <th>Mecánico a Cargo</th>
                        <th>Fecha Diagnóstico</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($diagnosticos as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>
                            @if($item->recepcionVehiculo && $item->recepcionVehiculo->vehiculo)
                                {{ $item->recepcionVehiculo->vehiculo->marca->caracteristica->nombre ?? 'N/A' }}
                                {{ $item->recepcionVehiculo->vehiculo->modelo->caracteristica->nombre ?? 'N/A' }}
                                ({{ $item->recepcionVehiculo->vehiculo->placa }})
                            @else
                                Vehículo no disponible
                            @endif
                        </td>
                        <td>
                            @if($item->recepcionVehiculo && $item->recepcionVehiculo->cliente && $item->recepcionVehiculo->cliente->persona)
                                {{ $item->recepcionVehiculo->cliente->persona->razon_social ?? 'N/A' }}
                            @else
                                Cliente no disponible
                            @endif
                        </td>
                        <td>
                            {{-- Se accede directamente a razon_social de Empleado, ya que no tiene relación 'persona' --}}
                            {{ $item->empleado->razon_social ?? 'N/A' }}
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->fecha_diagnostico)->format('d/m/Y H:i') }}</td>
                        
                        <td>
                            @if ($item->estado == 1)
                                <span class="btn btn-outline-warning btn-sm">Pendiente</span>
                            @elseif ($item->estado == 2)
                                <span class="btn btn-outline-success btn-sm">Completado</span>
                            @else {{-- estado == 0 --}}
                                <span class="btn btn-outline-danger btn-sm">Cancelado</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-around">
                                {{-- Sección de opciones del dropdown --}}
                                @canany(['ver-diagnostico', 'editar-diagnostico'])
                                <div>
                                    <button title="Opciones" class="btn btn-datatable btn-icon btn-transparent-dark me-2" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu text-bg-light" style="font-size: small;">
                                        @can('ver-diagnostico')
                                        <li><a class="dropdown-item" href="{{route('diagnosticos.show', ['diagnostico'=>$item]) }}">Ver Detalles</a></li>
                                        @endcan
                                        
                                        @can('editar-diagnostico')
                                            <li><a class="dropdown-item" href="{{route('diagnosticos.edit', ['diagnostico'=>$item]) }}">Editar</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            {{-- Botón para abrir modal de Cambiar Estado --}}
                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#statusModal-{{ $item->id }}">Cambiar Estado</a></li>
                                        @endcan
                                    </ul>
                                </div>
                                @endcanany

                                <div class="vr"></div>
                                
                                <div>
                                    {{-- Botón para Cancelar/Eliminar (lógicamente) --}}
                                    @can('eliminar-diagnostico')
                                        @if ($item->estado != 0) {{-- Solo se puede cancelar si no está ya cancelado --}}
                                        <button title="Cancelar Diagnóstico" data-bs-toggle="modal" data-bs-target="#confirmModal-{{ $item->id }}" class="btn btn-datatable btn-icon btn-transparent-dark">
                                            <i class="fas fa-ban text-danger"></i>
                                        </button>
                                        @else {{-- Si ya está cancelado, podrías ofrecer una opción de "Restaurar" si aplica --}}
                                        <button title="Diagnóstico Cancelado" class="btn btn-datatable btn-icon btn-transparent-dark text-muted" disabled>
                                            <i class="fas fa-ban"></i>
                                        </button>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                        </td>
                    </tr>

                    {{-- Modal para Cambiar Estado --}}
                    <div class="modal fade" id="statusModal-{{ $item->id }}" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-dark text-white">
                                    <h5 class="modal-title" id="statusModalLabel">Cambiar Estado de Diagnóstico #{{ $item->id }}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('diagnosticos.update', ['diagnostico' => $item->id]) }}" method="POST">
                                    @csrf
                                    @method('PATCH') {{-- Usamos PATCH para actualizar parcialmente un recurso --}}
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="new_estado_{{ $item->id }}" class="form-label">Seleccionar Nuevo Estado:</label>
                                            <select class="form-select" id="new_estado_{{ $item->id }}" name="estado">
                                                <option value="1" {{ $item->estado == 1 ? 'selected' : '' }}>Pendiente</option>
                                                <option value="2" {{ $item->estado == 2 ? 'selected' : '' }}>Completado</option>
                                                <option value="0" {{ $item->estado == 0 ? 'selected' : '' }}>Cancelado</option>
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

                    {{-- Modal para Confirmar Cancelación/Eliminación Lógica --}}
                    <div class="modal fade" id="confirmModal-{{ $item->id }}" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title" id="confirmModalLabel">Confirmar Cancelación de Diagnóstico</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    ¿Está seguro de que desea cancelar el diagnóstico #{{ $item->id }}? Esta acción cambiará su estado a "Cancelado".
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Cerrar</button>
                                    <form action="{{ route('diagnosticos.destroy', ['diagnostico' => $item->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Sí, Cancelar</button>
                                    </form>
                                </div>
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
{{-- Asegúrate de que este archivo exista y sea accesible --}}
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>

<script>
    window.addEventListener('DOMContentLoaded', event => {
        // Inicializar Simple Datatables si el elemento existe
        const datatablesSimple = document.getElementById('datatablesSimple');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }

        // Script para los modales de SweetAlert2 (usado para mensajes de éxito/error de sesión)
        // Puedes agregar más lógica aquí si necesitas confirmaciones JS personalizadas
    });
</script>

@endpush
