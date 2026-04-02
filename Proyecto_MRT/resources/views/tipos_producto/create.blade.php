@extends('layouts.app')

@section('title','Crear Tipo de Producto')

@push('css')
<style>
    #descripcion {
        resize: none;
    }
    /* Estilos personalizados para la validación de Bootstrap */
    .is-valid {
        border-color: #198754 !important;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    .help-button {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1050;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #343a40; /* Color de fondo oscuro */
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 1.5em;
        cursor: pointer;
        border: none;
        outline: none;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        transition: background-color 0.3s ease;
    }

    .help-button:hover {
        background-color: #555; /* Un poco más claro al pasar el ratón */
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Tipo de Producto</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('tipos_producto.index')}}">Tipos de Producto</a></li>
        <li class="breadcrumb-item active">Crear Tipo de Producto</li>
    </ol>

    {{-- ELIMINADO: Bloque para mostrar errores de validación como alerta Bootstrap --}}
    {{--
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>¡Atención!</strong> Hay problemas con tu entrada.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    --}}

    <div class="card">
        <form action="{{ route('tipos_producto.store') }}" method="post">
            @csrf
            <div class="card-body text-bg-light">

                <div class="row g-4">

                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{old('nombre')}}" placeholder="Ingresa el nombre del tipo de producto" required>
                        <small id="nombre-error" class="text-danger"></small> {{-- Para el error JS --}}
                        @error('nombre')
                        <small class="text-danger">{{'*'.$message}}</small> {{-- Para el error de validación de Laravel --}}
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <textarea name="descripcion" id="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror" placeholder="Ingresa una descripción para el tipo de producto">{{old('descripcion')}}</textarea>
                        @error('descripcion')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- ELIMINADO: El campo Estado ha sido removido de la vista de creación. --}}
                    {{-- Se asumirá que el estado es 'activo' (true) por defecto al crear el registro. --}}
                </div>

            </div>
            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Guardar</button>
                <a href="{{ route('tipos_producto.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>

        {{-- Contenedor y Botón de Ayuda --}}
        <div class="contenedor-boton-derecha">
            <button type="button" class="help-button" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                ?
            </button>
        </div>

        {{-- Modal de Ayuda --}}
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda para Crear Tipo de Producto</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Este formulario te permite crear un nuevo tipo de producto. A continuación, te explicamos los campos:</p>
                        <ul>
                            <li>El campo **"Nombre"** es obligatorio.</li>
                            <li>El campo **"Descripción"** es opcional y te permite añadir más detalles sobre el tipo de producto.</li>
                            <li>Los campos aceptan letras, números y caracteres especiales.</li>
                            <li>Una vez que hayas ingresado los datos, haz clic en el botón **"Guardar"** para registrar el tipo de producto, que se creará como **activo** por defecto.</li>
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
@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nombreInput = document.getElementById('nombre');
        const nombreErrorDisplay = document.getElementById('nombre-error');

        if (nombreInput) {
            nombreInput.addEventListener('input', function() {
                const nombre = this.value.trim();
                nombreInput.classList.remove('is-valid', 'is-invalid');
                nombreErrorDisplay.textContent = '';

                if (nombre.length > 0) {
                    fetch(`/admin/tipos_producto/check-nombre?nombre=${encodeURIComponent(nombre)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.exists) {
                                nombreInput.classList.add('is-invalid');
                                nombreErrorDisplay.textContent = 'Ya existe un tipo de producto con este nombre.';
                            } else {
                                nombreInput.classList.add('is-valid');
                            }
                        })
                        .catch(error => {
                            console.error('Error al verificar el nombre del tipo de producto:', error);
                            nombreInput.classList.add('is-invalid');
                            nombreErrorDisplay.textContent = 'Error de conexión al verificar el nombre.';
                        });
                }
            });
        }
    });
</script>
{{-- Script para mostrar mensajes de SweetAlert (se mantienen para éxito/error) --}}
@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
@endif
@if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
@endif
@endpush
