@extends('layouts.app')

@section('title','Servicio')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
@endpush

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Servicio</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Servicio</li>
    </ol>

    {{-- Botón para agregar un nuevo registro (Servicio) --}}
    @can('crear-servicio')
    <div class="mb-4">
        <a href="{{route('servicios.create')}}">
            <button type="button" class="btn btn-dark">Agregar</button>
        </a>
    </div>
    @endcan


    <div class="card">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Tabla servicios
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped fs-6">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categorías</th>
                        <th>Duración estimada</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($servicios as $item)
                    <tr>
                        <td>
                            {{$item->codigo}}
                        </td>
                        <td>
                            {{$item->nombre}}
                        </td>
                        <td>
                            {{$item->categoria->caracteristica->nombre}}
                        </td>
                        <td>
                            {{$item->duracion_estimada}}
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
                                {{-- Sección de opciones para editar/ver --}}
                                @canany(['editar-servicio', 'ver-servicio']) {{-- Muestra el botón de opciones si tiene permiso para editar o ver --}}
                                <div>
                                    <button title="Opciones" class="btn btn-datatable btn-icon btn-transparent-dark me-2" data-bs-toggle="dropdown" aria-expanded="false">
                                        <svg class="svg-inline--fa fa-ellipsis-vertical" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="ellipsis-vertical" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 512" data-fa-i2svg="">
                                            <path fill="currentColor" d="M56 472a56 56 0 1 1 0-112 56 56 0 1 1 0 112zm0-160a56 56 0 1 1 0-112 56 56 0 1 1 0 112zM0 96a56 56 0 1 1 112 0A56 56 0 1 1 0 96z"></path>
                                        </svg>
                                    </button>
                                    <ul class="dropdown-menu text-bg-light" style="font-size: small;">
                                        @can('editar-servicio')
                                        <li><a class="dropdown-item" href="{{route('servicios.edit',['servicio' => $item])}}">Editar</a></li>
                                        @endcan
                                        {{-- Si tienes un método show, aquí iría el enlace para ver detalles --}}
                                        {{-- @can('ver-servicio')
                                        <li><a class="dropdown-item" href="{{route('servicios.show',['servicio' => $item])}}">Ver Detalles</a></li>
                                        @endcan --}}
                                    </ul>
                                </div>
                                @endcanany

                                <div>
                                    <div class="vr"></div>
                                </div>

                               

                    <!-- Modal de confirmación para activar/desactivar -->
                    <!--
                    <div class="modal fade" id="confirmModal-{{$item->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Mensaje de confirmación</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    {{ $item->estado == 1 ? '¿Seguro que quieres desactivar el servicio?' : '¿Seguro que quieres restaurar el servicio?' }}
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    <form action="{{ route('servicios.destroy',['servicio'=>$item->id]) }}" method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button type="submit" class="btn btn-danger">Confirmar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    -->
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
