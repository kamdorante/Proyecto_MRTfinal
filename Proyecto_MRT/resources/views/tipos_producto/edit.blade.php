@extends('layouts.app')

@section('title','Editar Tipo de Producto')

@push('css')
<style>
    #descripcion {
        resize: none; /* Evita que el textarea sea redimensionable */
    }
    .is-valid {
        border-color: #198754 !important; /* Borde verde para campos válidos */
    }
    .is-invalid {
        border-color: #dc3545 !important; /* Borde rojo para campos inválidos */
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
{{-- Asegúrate de que Bootstrap CSS esté cargado globalmente en layouts.app --}}
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Editar Tipo de Producto</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('tipos_producto.index')}}">Tipos de Producto</a></li>
        <li class="breadcrumb-item active">Editar Tipo de Producto</li>
    </ol>

    <div class="card">
        <form action="{{ route('tipos_producto.update', ['tipos_producto' => $tipos_producto->id]) }}" method="post">
            @csrf
            @method('PUT') {{-- Importante para indicar que es una actualización --}}
            <div class="card-body text-bg-light">

                <div class="row g-4">
                    {{-- Campo Nombre --}}
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="{{old('nombre', $tipos_producto->nombre)}}">
                        <small id="nombre-error" class="text-danger">
                            {{-- Aquí se mostrarán errores de validación JS si existen --}}
                        </small>
                        @error('nombre')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Campo Descripción --}}
                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <textarea name="descripcion" id="descripcion" rows="3" class="form-control">{{old('descripcion', $tipos_producto->descripcion)}}</textarea>
                        @error('descripcion')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- El campo Estado ha sido removido según tu solicitud --}}
                    
                </div>

            </div>
            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Actualizar</button>
                <button type="reset" class="btn btn-secondary">Reiniciar</button> {{-- Botón de Reiniciar --}}
            </div>
        </form>

        {{-- Botón de ayuda flotante --}}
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
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda para Editar Tipo de Producto</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Este formulario te permite editar un tipo de producto existente. A continuación, te explicamos los campos:</p>
                        <ul>
                            <li>El campo **"Nombre"** es obligatorio y debe ser único (excepto para el tipo de producto actual).</li>
                            <li>El campo **"Descripción"** es opcional.</li>
                            <li>Los campos aceptan letras, números y caracteres especiales.</li>
                            <li>Una vez que hayas modificado los datos, haz clic en el botón **"Actualizar"** para guardar los cambios.</li>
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
{{-- Script para mostrar mensajes de SweetAlert (si no se maneja globalmente) --}}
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
                    const currentTipoProductoId = "{{ $tipos_producto->id ?? '' }}";

                    fetch(`/admin/tipos_producto/check-nombre?nombre=${encodeURIComponent(nombre)}&ignore_id=${currentTipoProductoId}`)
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
                            nombreErrorDisplay.textContent = 'Error al verificar la disponibilidad del nombre.';
                        });
                }
            });
        }
    });
</script>
@endpush
