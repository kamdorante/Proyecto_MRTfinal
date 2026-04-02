@extends('layouts.app')

@section('title','Crear categoría')

@push('css')
<style>
    #descripcion {
        resize: none;
    }
    .is-valid {
        border-color: #198754 !important;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }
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
{{-- Enlace a Bootstrap CSS (asegúrate de que no se duplique si ya está en layouts.app) --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Categoría</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('categorias.index')}}">Categorías</a></li>
        <li class="breadcrumb-item active">Crear categoría</li>
    </ol>

     <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>

    <x-forms.template :action="route('categorias.store')" method="post">

        <div class="row g-4">

            <div class="col-md-6">
                <x-forms.input id="nombre" required="true" />
            </div>

            <div class="col-12">
            <x-forms.textarea id="descripcion" />
                
            </div>
        </div>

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
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda para Crear Categoría</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Este formulario te permite crear una nueva **categoría** para tus productos. A continuación, te explicamos los campos:</p>
                    <ul>
                        <li>El campo **"Nombre"** es obligatorio. Aquí debes ingresar el nombre de la categoría.</li>
                        <li>El campo **"Descripción"** es opcional y te permite añadir más detalles sobre la categoría.</li>
                        <li>Los campos de texto aceptan letras, números y caracteres especiales.</li>
                        <li>Una vez que hayas ingresado los datos, haz clic en el botón **"Guardar"** para registrar la categoría.</li>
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
    const nombreInput = document.getElementById('nombre');
    const nombreFeedback = document.getElementById('nombre-feedback');

    nombreInput.addEventListener('input', function() {
        const nombre = this.value.trim();
        if (nombre.length > 0) {
            fetch(`/categorias/check-nombre?nombre=${encodeURIComponent(nombre)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        nombreInput.classList.remove('is-valid');
                        nombreInput.classList.add('is-invalid');
                        nombreFeedback.style.display = 'block';
                        nombreFeedback.textContent = 'Esta categoría ya existe.';
                    } else {
                        nombreInput.classList.remove('is-invalid');
                        nombreInput.classList.add('is-valid');
                        nombreFeedback.style.display = 'none';
                        nombreFeedback.textContent = '';
                    }
                })
                .catch(error => {
                    console.error('Error al verificar el nombre:', error);
                });
        } else {
            nombreInput.classList.remove('is-valid');
            nombreInput.classList.remove('is-invalid');
            nombreFeedback.style.display = 'none';
            nombreFeedback.textContent = '';
        }
    });
</script>
@endpush