@extends('layouts.app')

@section('title','Editar empleado')

@push('css')
<style>
    /* Estilos para evitar que los textareas se puedan redimensionar libremente */
    #razon_social {
        resize: none;
    }

    /* Estilo para las imágenes en el contenedor de visualización */
    .img-display {
        width: 200px; /* Ancho fijo para una visualización consistente */
        height: 150px; /* Alto fijo para que sea cuadrada */
        object-fit: cover; /* Cubre el área, recortando si es necesario */
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    /* Contenedor para las imágenes para controlar su diseño general */
    .image-display-container {
        flex-shrink: 0; /* Evita que se encoja */
        width: 170px; /* Establece un ancho fijo para el contenedor */
        height: 150px; /* Establece un alto fijo para el contenedor */
        margin-left: 1rem; /* Espacio entre el input y la imagen en pantallas md+ */
        display: flex; /* Usa flex para centrar la imagen si es más pequeña */
        align-items: center;
        justify-content: center;
        overflow: hidden; /* Oculta cualquier parte de la imagen que sobresalga */
    }

    /* Ajuste para pantallas pequeñas, revertir margin-left */
    @media (max-width: 767.98px) {
        .image-display-container {
            margin-left: 0;
            margin-top: 1rem; /* Espacio cuando las imágenes se apilan */
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Editar Empleado</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('empleados.index')}}">Empleados</a></li>
        <li class="breadcrumb-item active">Editar empleado</li>
    </ol>

    {{-- Muestra mensajes de sesión (éxito o error) --}}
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

    {{-- El componente de formulario personalizado --}}
    <x-forms.template :action="route('empleados.update',['empleado'=>$empleado])" method="post" file=true patch="true">
        <div class="row g-4">

            <div class="col-md-6">
                {{-- Campo para Nombre y Apellido (razon_social) --}}
                <x-forms.input id="razon_social" name="razon_social" :defaultValue="old('razon_social', $empleado->razon_social)" labelText="Nombre y Apellido" required="true" />
            </div>

            <div class="col-md-6">
                {{-- Campo para Cargo - Cambiado de textarea a input --}}
                <x-forms.input id="cargo" name="cargo" type="text" :defaultValue="old('cargo', $empleado->cargo)" labelText="Cargo" required="true" />
            </div>

            <div class="col-md-6">
                <label class="form-label">Imagen del Empleado</label>
                {{-- Contenedor flex para alinear el input de archivo y la imagen/previsualización --}}
                <div class="d-flex align-items-start flex-column flex-md-row"> 
                    <div class="flex-grow-1 me-md-3 mb-3 mb-md-0"> {{-- El input de archivo ocupa el espacio restante --}}
                        <x-forms.input id="img" name="img" type="file" labelText="Seleccione una nueva imagen (opcional)" />
                        <div class="form-check mt-2" id="remove-img-checkbox-container">
                            <input class="form-check-input" type="checkbox" value="1" id="remove_img" name="remove_img">
                            <label class="form-check-label" for="remove_img">
                                Eliminar imagen actual
                            </label>
                        </div>
                    </div>
                    <div class="flex-shrink-0 image-display-container"> {{-- Contenedor de la imagen (actual o previsualización) --}}
                        {{-- La imagen actual del empleado. Se inicializa oculta y se muestra con JS si existe. --}}
                        <img src="{{ asset('storage/' . $empleado->img_path) }}" 
                             alt="Imagen actual del empleado" 
                             class="img-fluid img-display" 
                             id="img-current-display"
                             style="display: none;"> {{-- Inicialmente oculto --}}
                        
                        {{-- Imagen por defecto (Caja.png). Se inicializa oculta y se muestra con JS si es necesario. --}}
                        <img src="{{ asset('assets/img/Caja.png')}}" 
                             alt="Imagen por defecto" 
                             class="img-fluid img-display" 
                             id="img-default-placeholder"
                             style="display: none;"> {{-- Inicialmente oculto --}}

                        {{-- Previsualización de la nueva imagen. Siempre oculta inicialmente. --}}
                        <img src="" 
                             alt="Previsualización de imagen" 
                             class="img-fluid img-display" 
                             id="img-preview" 
                             style="display: none;">
                    </div>
                </div>
            </div>

            {{-- Otros campos si los tienes en tu tabla de empleados --}}

        </div>

        <x-slot name='footer'>
            <button type="submit" class="btn btn-dark">Actualizar</button>
            <button type="reset" class="btn btn-secondary">Reiniciar</button>
        </x-slot>

    </x-forms.template>

</div>
@endsection

@push('js')
<script>
    const imgInput = document.getElementById('img');
    const imgPreview = document.getElementById('img-preview');
    const imgCurrentDisplay = document.getElementById('img-current-display');
    const imgDefaultPlaceholder = document.getElementById('img-default-placeholder');
    const removeImgCheckbox = document.getElementById('remove_img');
    const removeImgCheckboxContainer = document.getElementById('remove-img-checkbox-container');

    // Obtener la ruta de la imagen del empleado directamente desde Blade para JavaScript
    const empleadoImgPath = "{{ $empleado->img_path ?? '' }}"; // Usar el operador null coalesce para asegurar una cadena vacía si es nulo

    /**
     * Actualiza la visibilidad de las imágenes (actual, por defecto, previsualización)
     * y el checkbox de eliminar imagen.
     */
    function updateImageDisplay() {
        // Ocultar todas las imágenes por defecto antes de decidir cuál mostrar
        imgPreview.style.display = 'none';
        imgCurrentDisplay.style.display = 'none';
        imgDefaultPlaceholder.style.display = 'none';

        if (imgInput.files && imgInput.files.length > 0) {
            // Caso 1: Se ha seleccionado una nueva imagen (previsualizar)
            const file = imgInput.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                imgPreview.src = e.target.result;
                imgPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
            removeImgCheckbox.checked = false; // Desmarcar "Eliminar imagen"
            removeImgCheckboxContainer.style.display = 'none'; // Ocultar checkbox de eliminar al previsualizar nueva imagen
        } else if (removeImgCheckbox.checked) {
            // Caso 2: El checkbox "Eliminar imagen" está marcado (mostrar placeholder por defecto)
            imgDefaultPlaceholder.style.display = 'block';
            removeImgCheckboxContainer.style.display = 'block'; // Mantener visible para poder desmarcar
        } else {
            // Caso 3: No hay nueva imagen seleccionada y "Eliminar imagen" no está marcado
            if (empleadoImgPath) {
                // Si el empleado tiene una imagen actual, mostrarla
                imgCurrentDisplay.src = "{{ asset('storage/') }}" + "/" + empleadoImgPath; // Asegurarse de que la ruta es correcta
                imgCurrentDisplay.style.display = 'block';
                removeImgCheckboxContainer.style.display = 'block'; // Mostrar checkbox si hay una imagen inicial
            } else {
                // Si el empleado no tiene una imagen actual, mostrar el placeholder por defecto
                imgDefaultPlaceholder.style.display = 'block';
                removeImgCheckboxContainer.style.display = 'none'; // Ocultar checkbox si no hay imagen inicial
            }
        }
    }

    // Event Listeners
    imgInput.addEventListener('change', updateImageDisplay);
    
    removeImgCheckbox.addEventListener('change', function() {
        // Limpiar el input de archivo si el checkbox de eliminar está marcado
        if (this.checked) {
            imgInput.value = ''; // Esto asegura que no se suba un archivo al guardar
        }
        updateImageDisplay();
    });

    // Ejecutar al cargar la página para establecer el estado inicial
    document.addEventListener('DOMContentLoaded', updateImageDisplay);

</script>
@endpush
