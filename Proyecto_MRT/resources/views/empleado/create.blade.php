@extends('layouts.app')

@section('title','Crear empleado')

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
    <h1 class="mt-4 text-center">Empleado</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('empleados.index')}}">Empleados</a></li>
        <li class="breadcrumb-item active">Crear empleado</li>
    </ol>

    <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>

    <x-forms.template :action="route('empleados.store')" method="post" file=true>

        <div class="row g-4">

            <div class="col-md-6">
                <x-forms.input id="razon_social" required="true" labelText="Nombre y Apellido"/>
            </div>

            <div class="col-md-6">
            <x-forms.input id="cargo" required="true"/>   
            </div>

            <div class="col-md-6">
            <x-forms.input id="img" type="file" labelText="seleccione una imagen"/>   
            </div>

            <div class="col-md-6">
            <p>Imagen seleccionada:</p>

            <img id="img-default" class="img-fluid" src="{{ asset('assets/img/Caja.png')}}" alt="Imagen por defecto">
            <img src="" alt="Ha cargado un archivo no compatible"
            id="img-preview" class="img-fluid img-thumbnail" style="display: none;">
        </div>
        <br>
        <br>

        <x-slot name='footer'>
            <button type="submit" class="btn btn-dark">Guardar</button>
        </x-slot>
    </x-forms.template>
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
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda para Crear Empleado</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Este formulario te permite crear un nuevo **empleado**.</p>
                    <ul>
                        <li>El campo **"Nombre y Apellido"** es obligatorio. Aquí debes ingresar el nombre completo del empleado.</li>
                        <li>El campo **"Cargo"** también es obligatorio. Este campo es para especificar el puesto o rol que tendrá el empleado.</li>
                        <li>El campo **"Seleccione una imagen"** es opcional y te permite subir una foto del empleado.</li>
                        <li>Todos los campos de texto aceptan letras, números y caracteres especiales.</li>
                        <li>Una vez que hayas ingresado los datos, haz clic en el botón **"Guardar"** para registrar al empleado.</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('js')
<script>
 
    const inputNombre = document.getElementById('razon_social');
    const inputCargo = document.getElementById('cargo');
    const inputImagen = document.getElementById('img');
    const imagenPreview = document.getElementById('img-preview');
    const imagenDefault = document.getElementById('img-default');

    inputNombre.addEventListener('input', function() {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });

    inputCargo.addEventListener('input', function() {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });

    inputImagen.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                imagenPreview.src = e.target.result;
                imagenPreview.style.display = 'block';
                imagenDefault.style.display = 'none';
            }

            reader.readAsDataURL(this.files[0]);
        } else {
            imagenPreview.style.display = 'none';
            imagenDefault.style.display = 'block';
            imagenPreview.src = ''; // Limpiar la vista previa si no hay archivo seleccionado
        }
    });
</script>
@endpush