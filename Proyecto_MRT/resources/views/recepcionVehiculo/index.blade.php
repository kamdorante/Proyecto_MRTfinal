@extends('layouts.app')

@section('title', 'Recepción de Vehículos')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
@endpush

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    /* Estilos para el botón de acciones del datatable */
    .btn-datatable {
        font-size: 0.875rem; /* Ajusta el tamaño de la fuente si es necesario */
        padding: 0.25rem 0.5rem; /* Ajusta el padding */
    }
    .vr {
        margin: 0 0.5rem; /* Espacio entre los botones */
    }
</style>
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Recepción de Vehículos</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Recepción de Vehículos</li>
    </ol> 

    {{-- Botón para añadir nueva recepción --}}
    @can('crear-recepcion-vehiculo')
    <div class="mb-4">
        <a href="{{ route('recepcionVehiculos.create') }}">
            <button type="button" class="btn btn-dark">Agregar</button>
        </a>
    </div>
    @endcan

    <div class="card">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Tabla de Recepciones de Vehículos
        </div>
        <div class="card-body">
            {{-- Mensajes de éxito o error (usando las sesiones flash del controlador) --}}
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

            <table id="datatablesSimple" class="table table-striped fs-6">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Vehículo (Placa - Modelo)</th>
                        <th>Fecha de Recepción</th>
                        <th>Recepcionado por</th>
                        <th>Observaciones</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recepciones as $item)
                    <tr>
                        <td>{{ $item->cliente->persona->razon_social ?? 'N/A' }}</td>
                        <td>{{ $item->vehiculo->placa ?? 'N/A' }} - {{ $item->vehiculo->modelo->caracteristica->nombre ?? 'N/A' }}</td>
                        <td>{{ $item->fecha_recepcion->format('d/m/Y H:i') }}</td>
                        <td>{{ $item->usuario->name ?? 'N/A' }}</td>
                        <td>{{ Str::limit($item->observaciones, 50, '...') }}</td> {{-- Limita la longitud de las observaciones --}}
                        <td>
                            @if ($item->estado == 1)
                                <span class="btn btn-outline-success btn-sm">En Curso</span>
                            @else
                                <span class="btn btn-outline-danger btn-sm">Finalizada/Inactiva</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-around">
                                {{-- Sección de opciones (Ver Detalles, Editar, etc.) --}}
                                @canany(['ver-recepcion-vehiculo', 'editar-recepcion-vehiculo'])
                                <div>
                                    <button title="Opciones" class="btn btn-datatable btn-icon btn-transparent-dark me-2" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu text-bg-light" style="font-size: small;">
                                        @can('ver-recepcion-vehiculo')
                                        <li><a class="dropdown-item" href="{{route('recepcionVehiculos.show', ['recepcionVehiculo'=>$item]) }}">Ver Detalles</a></li>
                                        @endcan
                                        {{-- Botón para Editar (si se implementa el método edit/update en el controlador) --}}
                                        @can('editar-recepcion-vehiculo')
                                        <li><a class="dropdown-item" href="{{ route('recepcionVehiculos.edit', ['recepcionVehiculo' => $item]) }}">Editar</a></li>
                                        @endcan
                                    </ul>
                                </div>
                                @endcanany
                                
                                <div>
                                    <div class="vr"></div>
                                </div>

                                {{-- Botón para eliminar o cambiar estado (si se implementa destroy en el controlador) --}}
                                @can('eliminar-recepcion-vehiculo')
                                <div>
                                    {{-- Aquí iría la lógica para el botón de eliminar/cambiar estado, similar al de servicios --}}
                                    {{-- Por ejemplo:
                                    <button title="{{ $item->estado == 1 ? 'Finalizar/Inactivar' : 'Activar' }}"
                                            data-bs-toggle="modal" data-bs-target="#confirmModal-{{$item->id}}"
                                            class="btn btn-datatable btn-icon btn-transparent-dark">
                                        @if ($item->estado == 1)
                                            <i class="fa-solid fa-power-off text-danger"></i>
                                        @else
                                            <i class="fa-solid fa-rotate text-success"></i>
                                        @endif
                                    </button>
                                    --}}
                                </div>
                                @endcan
                            </div>
                        </td>
                    </tr>

                    {{--
                    <!-- Modal de confirmación para eliminar/cambiar estado -->
                    <div class="modal fade" id="confirmModal-{{$item->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Mensaje de confirmación</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    ¿Seguro que quieres {{ $item->estado == 1 ? 'finalizar/inactivar' : 'activar' }} esta recepción?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    <form action="{{ route('recepcionVehiculos.destroy',['recepcionVehiculo'=>$item->id]) }}" method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button type="submit" class="btn btn-danger">Confirmar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    --}}
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
{{-- Asegúrate de que este script exista y configure Simple DataTables --}}
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>

@endpush
