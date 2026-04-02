@extends('layouts.app')

@section('title','Vehículos')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
@endpush

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Vehículos</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Vehículos</li>
    </ol>

 
    <div class="mb-4">
        <a href="{{ route('vehiculos.create') }}">
            <button type="button" class="btn btn-dark">Agregar</button>
        </a>
    </div>


    <div class="card">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Tabla vehículos
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped fs-6">
                <thead>
                    <tr>
                        <th>Placa</th>
                        <th>Color</th>
                        <th>Cliente</th>
                        <th>Marca</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vehiculos as $item)
                    <tr>
                        <td>{{ $item->placa }}</td>
                        <td>{{ $item->color }}</td> {{-- Ahora sí muestra el color --}}
                        <td>{{ $item->cliente->persona->razon_social}}</td>
                        <td>
                            {{$item->marca->caracteristica->nombre}} / {{$item->modelo->caracteristica->nombre}}
                        </td>
                        <td>
                            @if ($item->estado == 1)
                            <span class="btn btn-outline-success">Activo</span>
                            @else
                            <span class="btn btn-outline-danger">Desactivado</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-around">

                                <div>
                                    <button title="Opciones" class="btn btn-datatable btn-icon btn-transparent-dark me-2" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu text-bg-light" style="font-size: small;">
                                        @can('editar-vehiculo')
                                        <li><a class="dropdown-item" href="{{ route('vehiculos.edit', ['vehiculo' => $item->id]) }}">Editar</a></li>
                                        @endcan
                                    </ul>
                                </div>
                                <div class="vr"></div>
                                <div>
                                    @can('eliminar-vehiculo')
                                    @if ($item->estado == 1)
                                    <button title="Eliminar" data-bs-toggle="modal" data-bs-target="#confirmModal-{{ $item->id }}" class="btn btn-datatable btn-icon btn-transparent-dark">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @else
                                    <button title="Restaurar" data-bs-toggle="modal" data-bs-target="#confirmModal-{{ $item->id }}" class="btn btn-datatable btn-icon btn-transparent-dark">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                    @endif
                                    @endcan
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal -->
                    <div class="modal fade" id="confirmModal-{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Mensaje de confirmación</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body">
                                    {{ $item->estado == 1 ? '¿Seguro que quieres eliminar el vehículo?' : '¿Seguro que quieres restaurar el vehículo?' }}
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    <form action="{{ route('vehiculos.destroy', ['vehiculo' => $item->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Confirmar</button>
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
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
@endpush