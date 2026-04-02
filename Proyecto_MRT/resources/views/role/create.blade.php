@extends('layouts.app')

@section('title','Crear rol')

@push('css')
<style>
    /* Estilos para el botón de ayuda en línea */
    .help-button {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1050;
        width: 40px; /* Ajusta el tamaño según necesites */
        height: 40px; /* Debe ser igual al ancho para que sea un círculo */
        border-radius: 50%; /* Lo convierte en un círculo */
        background-color: #343a40; /* Color de fondo oscuro (igual que tu botón original) */
        color: white; /* Color del signo de interrogación */
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 1.5em; /* Tamaño del signo de interrogación */
        cursor: pointer;
        border: none;
        outline: none;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Sombra opcional para profundidad */
        transition: background-color 0.3s ease; /* Transición suave al pasar el ratón */
    }

    .help-button:hover {
        background-color: #555; /* Un poco más claro al pasar el ratón */
    }

    /* Contenedor para el botón de ayuda, si es necesario, aunque help-button ya es fixed */
    .contenedor-boton-derecha {
        position: fixed;
        bottom: 20px; /* Ajusta la distancia desde la parte inferior */
        right: 20px; /* Ajusta la distancia desde la derecha */
        z-index: 1050; /* Asegura que esté por encima de otros elementos */
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush


@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Rol</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('roles.index')}}">Roles</a></li>
        <li class="breadcrumb-item active">Crear rol</li>
    </ol>

    <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>

    <div class="card">
        <div class="card-header">
            <p><i class="fas fa-info-circle me-1"></i>Nota: Los roles son un conjunto de permisos</p>
        </div>
        <div class="card-body">
            <form action="{{ route('roles.store') }}" method="post">
                @csrf
                <!---Nombre de rol---->
                <div class="row mb-4">
                    <label for="name" class="col-md-auto col-form-label"><span class="text-danger">*</span>Nombre del rol:</label>
                    <div class="col-md-4">
                        <input autocomplete="off" type="text" name="name" id="name" class="form-control" value="{{old('name')}}">
                    </div>
                    <div class="col-md-4">
                        @error('name')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                </div>

                <!---Permisos---->
                <div class="col-12">
                    <p class="text-muted">Permisos para el rol:</p>
                    @foreach ($permisos as $item)
                    <div class="form-check mb-2">
                        <input type="checkbox" name="permission[]" id="{{$item->id}}" class="form-check-input" value="{{$item->id}}">
                        <label for="{{$item->id}}" class="form-check-label">{{$item->name}}</label>
                    </div>
                    @endforeach
                </div>
                @error('permission')
                <small class="text-danger">{{'*'.$message}}</small>
                @enderror

                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-dark">Guardar</button>
                </div>

            </form>

            {{-- Contenedor del botón de ayuda --}}
            <div class="contenedor-boton-derecha">
                <button type="button" class="help-button" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    ?
                </button>
            </div>

            {{-- Modal de ayuda --}}
            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda para Crear Rol</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Este formulario te permite crear un nuevo **rol** y asignarle permisos específicos.</p>
                            <ul>
                                <li>El campo **"Nombre del rol"** es obligatorio. Aquí debes ingresar un nombre descriptivo para el rol (ej. "Administrador", "Editor", "Visor").</li>
                                <li>Debajo, encontrarás una lista de **"Permisos para el rol"**. Debes seleccionar uno o más permisos que este rol tendrá. Un rol es un conjunto de estos permisos.</li>
                                <li>Una vez que hayas ingresado el nombre del rol y seleccionado los permisos, haz clic en el botón **"Guardar"** para registrar el nuevo rol.</li>
                            </ul>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('js')

@endpush