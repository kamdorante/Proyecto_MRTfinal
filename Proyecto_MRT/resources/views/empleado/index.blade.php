@extends('layouts.app')

@section('title','empleados')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
@endpush

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')

 
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Empleados</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Empleados</li>
    </ol>

    <div class="mb-4">
        <a href="{{route('empleados.create')}}">
            <button type="button" class="btn btn-dark">Agregar</button>
        </a>
    </div>


    <div class="card">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Tabla categorías
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table-striped fs-6">
                <thead>
                    <tr>
                        <th>Nombre y Apellido</th>
                        <th>Cargo</th>
                        <th>Imagen</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($empleados as $item)
                    <tr>
                        <td>
                            {{$item->razon_social}}
                        </td>
                        <td>
                            {{$item->cargo}}
                        </td>
                        <td>
                          @if ($item->img_path)
                          <img class="img-thumbnail img rounded mx-auto d-block" src="{{ asset($item->img_path)}}" alt="{{$item->razon_social}}">
                          @else
                          <p class="text-muted text-center">No tiene una imagen</p>
                          @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-around">

                                <div>
                                    <button title="Opciones" class="btn btn-datatable btn-icon btn-transparent-dark me-2" data-bs-toggle="dropdown" aria-expanded="false">
                                        <svg class="svg-inline--fa fa-ellipsis-vertical" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="ellipsis-vertical" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 512" data-fa-i2svg="">
                                            <path fill="currentColor" d="M56 472a56 56 0 1 1 0-112 56 56 0 1 1 0 112zm0-160a56 56 0 1 1 0-112 56 56 0 1 1 0 112zM0 96a56 56 0 1 1 112 0A56 56 0 1 1 0 96z"></path>
                                        </svg>
                                    </button>
                                    <ul class="dropdown-menu text-bg-light" style="font-size: small;">
                                        <!-----Editar categoría--->

                                        <li><a class="dropdown-item" href="{{route('empleados.edit',['empleado'=>$item])}}">Editar</a></li>
                                                               </div>

                               

                                
                            </div>
                        </td>
                    </tr>

                    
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