@extends('layouts.app')

@section('title','Crear Modelo')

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
    <h1 class="mt-4 text-center">Modelo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('modelos.index')}}">Modelos</a></li>
        <li class="breadcrumb-item active">Crear Modelo</li>
    </ol>

    <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>

    <div class="card">
        <form action="{{ route('modelos.store') }}" method="post">
            @csrf
            <div class="card-body text-bg-light">

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="marca_id" class="form-label"><span class="text-danger">*</span>Marca:</label>
                        <select name="marca_id" id="marca_id" class="form-control @error('marca_id') is-invalid @enderror" required>
                            <option value="">Seleccione una marca</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->id }}" {{ old('marca_id') == $marca->id ? 'selected' : '' }}>
                                    {{ $marca->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('marca_id')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nombre" class="form-label"><span class="text-danger">*</span>Nombre:</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="{{old('nombre')}}" required>
                        <small id="nombre-error" class="text-danger"></small>
                        @error('nombre')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <textarea name="descripcion" id="descripcion" rows="3" class="form-control">{{old('descripcion')}}</textarea>
                        @error('descripcion')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                </div>

            </div>
            <div class="card-footer text-center">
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
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda para Crear Modelo</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Este formulario te permite crear un nuevo **modelo**. A continuación, te explicamos los campos:</p>
                        <ul>
                            <li>El campo **"Marca"** es obligatorio. Debes seleccionar una marca existente de la lista desplegable.</li>
                            <li>El campo **"Nombre"** es obligatorio. Aquí debes ingresar el nombre del modelo.</li>
                            <li>El campo **"Descripción"** es opcional y te permite añadir más detalles sobre el modelo.</li>
                            <li>Los campos de texto aceptan letras, números y caracteres especiales.</li>
                            <li>Una vez que hayas ingresado los datos, haz clic en el botón **"Guardar"** para registrar el modelo.</li>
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
{{-- **SUGERENCIA**: Asegúrate de que esta librería (bootstrap-select) esté siendo usada e inicializada. --}}
{{-- Si no la utilizas activamente, puedes eliminarla para reducir el tamaño del script. --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

<script>
    const nombreInput = document.getElementById('nombre');
    const nombreErrorSmall = document.getElementById('nombre-error');

    nombreInput.addEventListener('input', function() {
        const nombre = this.value.trim();
        // Limpiar estilos y mensajes anteriores siempre
        this.classList.remove('is-valid', 'is-invalid');
        nombreErrorSmall.textContent = '';
        nombreErrorSmall.style.display = 'none';

        // **SUGERENCIA**: Puedes añadir una longitud mínima antes de hacer la llamada AJAX
        // para evitar llamadas innecesarias o validar nombres muy cortos.
        // Por ejemplo: if (nombre.length > 2) { ... }
        if (nombre.length > 0) {
            fetch(`/caracteristicas/check-nombre?nombre=${encodeURIComponent(nombre)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        this.classList.add('is-invalid');
                        nombreErrorSmall.textContent = 'Ya existe un modelo con este nombre.';
                        nombreErrorSmall.style.display = 'block';
                    } else {
                        this.classList.add('is-valid');
                    }
                })
                .catch(error => {
                    // **SUGERENCIA**: Manejo de errores para la petición fetch
                    console.error('Error en la verificación del nombre:', error);
                    // Opcional: Mostrar un mensaje de error genérico al usuario
                    // nombreErrorSmall.textContent = 'Error al verificar el nombre.';
                    // nombreErrorSmall.style.display = 'block';
                    // this.classList.add('is-invalid');
                });
        }
    });
</script>
@endpush