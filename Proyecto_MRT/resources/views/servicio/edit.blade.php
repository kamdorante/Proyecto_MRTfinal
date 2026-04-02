@extends('layouts.app')

@section('title', 'Editar servicio')

@push('css')
<style>
    #descripcion {
        resize: none;
    }

    body {
        font-family: 'Inter', sans-serif;
    }

    /* Custom styles for demonstration, using Tailwind where possible */
    .form-control.is-valid {
        border-color: #198754 !important;
        /* Bootstrap's success green */
    }

    .form-control.is-invalid {
        border-color: #dc3545 !important;
        /* Bootstrap's danger red */
    }

    /* Override Bootstrap's default button focus outline to be more subtle */
    .btn:focus {
        box-shadow: none !important;
    }

    /* Ensure modal content is scrollable if it gets too long */
    .modal-dialog-scrollable .modal-body {
        overflow-y: auto;
    }

    /* Custom red color for the button */
    .btn-custom-red {
        background-color: #ad2422;
    }

    .btn-custom-red:hover {
        background-color: #921f1d;
        /* Slightly darker shade for hover effect */
    }

    .btn-custom-red:focus {
        box-shadow: 0 0 0 0.25rem rgba(173, 36, 34, 0.5);
        /* Focus ring based on custom red */
    }
</style>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.min.css">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Editar Servicio</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('servicios.index')}}">Servicios</a></li>
        <li class="breadcrumb-item active">Editar servicio</li>
    </ol>

    <div class="card">
        {{-- Formulario para editar el servicio --}}
        <form action="{{ route('servicios.update', ['servicio' => $servicio]) }}" method="post" enctype="multipart/form-data">
            @method('PUT') {{-- o @method('PATCH') --}}
            @csrf
            <div class="card-body text-bg-light">

                <div class="row g-4">

                    <div class="col-md-6">
                        <label for="codigo" class="form-label">Código:</label>
                        {{-- Se utiliza $servicio->codigo para pre-popular el campo --}}
                        <input type="text" name="codigo" id="codigo" class="form-control" value="{{old('codigo', $servicio->codigo)}}">
                        <small id="codigo-error" class="text-danger"></small>
                        @error('codigo')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre:</label>
                        {{-- Se utiliza $servicio->nombre para pre-popular el campo --}}
                        <input type="text" name="nombre" id="nombre" class="form-control" value="{{old('nombre', $servicio->nombre)}}">
                        @error('nombre')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        {{-- Se utiliza $servicio->descripcion para pre-popular el campo --}}
                        <textarea name="descripcion" id="descripcion" rows="3" class="form-control">{{old('descripcion', $servicio->descripcion)}}</textarea>
                        @error('descripcion')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                </div>

                <br>

                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="row g-4">

                            <div class="col-12">
                                <label for="img_path" class="form-label">Imagen:</label>
                                <input type="file" name="img_path" id="img_path" class="form-control" accept="image/*">
                                @error('img_path')
                                <small class="text-danger">{{'*'.$message}}</small>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="precio_estimado" class="form-label">Precio estimado:</label>
                                {{-- Se utiliza $servicio->precio_estimado para pre-popular el campo --}}
                                <input type="number" name="precio_estimado" id="precio_estimado" class="form-control" value="{{old('precio_estimado', $servicio->precio_estimado)}}">
                                @error('precio_estimado')
                                <small class="text-danger">{{'*'.$message}}</small>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="duracion_estimada" class="form-label">Duracion estimada:</label>
                                {{-- Se utiliza $servicio->duracion_estimada para pre-popular el campo --}}
                                <textarea name="duracion_estimada" id="duracion_estimada" rows="3" class="form-control">{{old('duracion_estimada', $servicio->duracion_estimada)}}</textarea>
                                @error('duracion_estimada')
                                <small class="text-danger">{{'*'.$message}}</small>
                                @enderror
                            </div>


                            <div class="col-10">
                                <label for="categoria_id" class="form-label">Categoría:</label>
                                <select data-size="4" title="Seleccione la categoría"
                                    data-live-search="true"
                                    name="categoria_id"
                                    id="categoria_id"
                                    class="form-control selectpicker show-tick">
                                    @foreach ($categorias as $item)
                                    {{-- Se selecciona la categoría actual del servicio --}}
                                    <option value="{{$item->id}}" {{ old('categoria_id', $servicio->categoria_id) == $item->id ? 'selected' : '' }}>
                                        {{$item->nombre}}
                                    </option>
                                    @endforeach
                                </select>
                                @error('categoria_id')
                                <small class="text-danger">{{'*'.$message}}</small>
                                @enderror
                            </div>

                            
                        </div>
                    </div>

                    <div class="col-md-6">
                        <p>Imagen actual del servicio:</p>
                        {{-- Muestra la imagen actual del servicio si existe --}}
                        @if ($servicio->img_path)
                            <img id="img-default" class="img-fluid" src="{{ asset('storage/' . $servicio->img_path) }}" alt="Imagen actual del servicio">
                        @else
                            <img id="img-default" class="img-fluid" src="{{ asset('assets/img/Caja.png') }}" alt="Imagen por defecto">
                        @endif

                        <img src="" alt="Ha cargado un archivo no compatible" id="img-preview" class="img-fluid img-thumbnail" style="display: none;">
                    </div>


                </div>
            </div>

            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Actualizar</button>
            </div>
        </form>


        {{-- Modal para crear categoría (mantener sin cambios ya que es funcional) --}}
        <div class="modal fade" id="createCategoriaModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createCategoriaModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content rounded-lg shadow-xl">
                    <div class="modal-header bg-gray-800 text-white rounded-t-lg p-4 flex justify-between items-center">
                        <h1 class="modal-title text-xl font-semibold" id="createCategoriaModalLabel">Agregar Categoría</h1>
                        <button type="button" class="btn-close text-white opacity-70 hover:opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-6 bg-white">
                        <form action="{{ route('categorias.store') }}" method="post" id="createCategoriaForm">
                            @csrf
                            <div class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="col-span-1">
                                        <label for="nombreCategoriaModal" class="block text-sm font-medium text-gray-700 mb-1">Nombre:</label>
                                        <input type="text" name="nombre" id="nombreCategoriaModal" class="form-control block w-full ..." placeholder="Nombre de la categoria">
                                        <small id="nombreCategoriaModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                        @error('nombre')
                                        <small class="text-danger">{{'*'.$message}}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-span-full">
                                    <label for="descripcionCategoriaModal" class="block text-sm font-medium text-gray-700 mb-1">Descripción:</label>
                                    <textarea name="descripcion" id="descripcionCategoriaModal" rows="3" class="form-control block w-full px-3 py-2 border
                                    border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm resize-none"
                                        placeholder="Descripción de la categoria"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-lg">
                        <button type="button" class="px-4 py-2 bg-gray-600 text-white font-semibold rounded-md shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-75" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" form="createCategoriaForm" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75">Guardar</button>
                    </div>
                </div>
            </div>
        </div>

    </div> {{-- Cierra la tarjeta --}}

    {{-- Agrega SweetAlert2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.all.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .contenedor-boton-derecha {
            position: fixed;
            bottom: 20px;
            /* Ajusta la distancia desde la parte inferior */
            right: 20px;
            /* Ajusta la distancia desde la derecha */
            z-index: 1050;
            /* Asegura que esté por encima de otros elementos */
        }
    </style>
    </head>

    <body>


        <div class="contenedor-boton-derecha">
            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                Ayuda
            </button>
        </div>

        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda en línea</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Este formulario es para editar un servicio existente.
                        <br>
                        <br>
                        En el vas a encontrar los campos de "codigo", "nombre", "descripción", "imagen", "imagen de servicio" y posterior a esto un campo con opciones desplegables el cual se llama "Categoria" que contiene las categorías registradas en el sistema. Los campos que contengan un * de color rojo son obligatorios.
                        <br>
                        <br>
                        Cuando estés seguro de los datos ingresados, haz clic en el botón "Actualizar" para guardar los cambios del servicio. Si has ingresado un dato incorrecto, recibirás un mensaje debajo del campo en color rojo para identificar el tipo de error.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cerrar</button>

                    </div>
                </div>

            </div>


        </div>
        @endsection

        @push('js')
        <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

        <script>
            $(document).ready(function() {
                // Bloque de verificación de código de servicio (actualizado para edición)
                $('#codigo').on('keyup', function() {
                    var codigo = $(this).val();
                    var servicioId = "{{ $servicio->id }}"; // Pasa el ID del servicio
                    var codigoError = $('#codigo-error');

                    if (codigo.length >= 2) {
                        $.ajax({
                            url: "{{route('servicios.verificarCodigo')}}",
                            method: 'POST',
                            data: {
                                codigo: codigo,
                                id: servicioId, // Envía el ID del servicio actual
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.disponible) {
                                    codigoError.text('');
                                    $('#codigo').removeClass('is-invalid').addClass('is-valid');
                                } else {
                                    codigoError.text('Este código ya está registrado por otro servicio.');
                                    $('#codigo').removeClass('is-valid').addClass('is-invalid');
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error("Error en la petición AJAX:", error);
                                codigoError.text('Error al verificar el código.');
                                $('#codigo').removeClass('is-valid').addClass('is-invalid');
                            }
                        });
                    } else {
                        codigoError.text('');
                        $('#codigo').removeClass('is-invalid').removeClass('is-valid');
                    }
                });

                // Opcional: Limpiar los estilos de validación al enviar el formulario del servicio principal
                $('form:not(#createCategoriaForm)').on('submit', function() {
                    $('#codigo').removeClass('is-invalid').removeClass('is-valid');
                    $('#codigo-error').text('');
                });
            });

            // Bloque de previsualización de imagen (modificado para mostrar imagen actual y nueva)
            const inputImagen = document.getElementById('img_path');
            const imagenPreview = document.getElementById('img-preview');
            const imagenDefault = document.getElementById('img-default');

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
                    // Si no se selecciona una nueva imagen, mostrar la imagen por defecto o la actual del servicio
                    imagenPreview.style.display = 'none';
                    imagenDefault.style.display = 'block';
                }
            });


            document.addEventListener('DOMContentLoaded', function() {
                // Selectores específicos para los campos del modal de Categoria
                const nombreInputCategoriaModal = document.querySelector('#createCategoriaModal #nombreCategoriaModal');
                const descripcionInputCategoriaModal = document.querySelector('#createCategoriaModal #descripcionCategoriaModal');
                const nombreErrorCategoriaModal = document.querySelector('#createCategoriaModal #nombreCategoriaModal-error');
                const categoriaForm = document.querySelector('#createCategoriaModal form');

                // Listener para limpiar los campos del modal cuando se cierra
                $('#createCategoriaModal').on('hidden.bs.modal', function() {
                    categoriaForm.reset();
                    nombreErrorCategoriaModal.text('');
                    nombreInputCategoriaModal.classList.remove('is-invalid', 'is-valid');
                    descripcionInputCategoriaModal.classList.remove('is-invalid', 'is-valid');
                });

                // Implementar la verificación AJAX para el nombre de la categoria
                nombreInputCategoriaModal.addEventListener('input', function() {
                    const nombre = this.value.trim();
                    if (nombre.length >= 2) {
                        $.ajax({
                            url: "{{ route('categorias.verificarNombre') }}",
                            method: 'POST',
                            data: {
                                nombre: nombre,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.disponible) {
                                    nombreErrorCategoriaModal.text('');
                                    nombreInputCategoriaModal.classList.remove('is-invalid');
                                    nombreInputCategoriaModal.classList.add('is-valid');
                                } else {
                                    nombreErrorCategoriaModal.text('Este nombre de categoría ya existe.');
                                    nombreInputCategoriaModal.classList.remove('is-valid');
                                    nombreInputCategoriaModal.classList.add('is-invalid');
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error("Error en la petición AJAX de verificación de nombre de categoria:", error);
                                nombreErrorCategoriaModal.text('Error al verificar el nombre de la categoría.');
                                nombreInputCategoriaModal.classList.remove('is-valid');
                                nombreInputCategoriaModal.classList.add('is-invalid');
                            }
                        });
                    } else {
                        nombreErrorCategoriaModal.text('');
                        nombreInputCategoriaModal.classList.remove('is-valid');
                        nombreInputCategoriaModal.classList.remove('is-invalid');
                    }
                });

                // Bloque de envío de formulario del modal de Categoria (donde aplicamos SweetAlert)
                categoriaForm.addEventListener('submit', function(event) {
                    event.preventDefault();

                    const formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('categorias.store') }}",
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '¡Éxito!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                });

                                const myModalEl = document.getElementById('createCategoriaModal');
                                const modal = bootstrap.Modal.getInstance(myModalEl);
                                if (modal) {
                                    modal.hide();
                                }

                                // Agrega y selecciona la nueva categoria
                                $('#categoria_id').append($('<option>', {
                                    value: response.categoria.id, // Asegúrate que tu backend envía 'categoria' y no 'brand'
                                    text: response.categoria.nombre,
                                    selected: true
                                }));
                                $('#categoria_id').selectpicker('refresh');

                                // Limpia los campos del formulario del modal
                                categoriaForm.reset();
                                nombreErrorCategoriaModal.text('');
                                nombreInputCategoriaModal.classList.remove('is-invalid', 'is-valid');
                                descripcionInputCategoriaModal.classList.remove('is-invalid', 'is-valid');

                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: '¡Error!',
                                    text: 'Error al guardar la categoría: ' + response.message,
                                    showConfirmButton: true
                                });
                            }
                        },
                        error: function(xhr) {
                            let errors = xhr.responseJSON.errors;
                            if (errors) {
                                if (errors.nombre) {
                                    nombreErrorCategoriaModal.text(errors.nombre[0]);
                                    nombreInputCategoriaModal.classList.add('is-invalid');
                                    nombreInputCategoriaModal.classList.remove('is-valid');
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Error de validación',
                                        text: 'Por favor, revisa el campo de nombre de categoría: ' + errors.nombre[0],
                                        showConfirmButton: true
                                    });
                                } else {
                                    nombreErrorCategoriaModal.text('');
                                    nombreInputCategoriaModal.classList.remove('is-invalid');
                                }

                                if (errors.descripcion) {
                                    document.querySelector('#createCategoriaModal #descripcionCategoriaModal-error').textContent = errors.descripcion[0];
                                    descripcionInputCategoriaModal.classList.add('is-invalid');
                                    descripcionInputCategoriaModal.classList.remove('is-valid');
                                } else {
                                    document.querySelector('#createCategoriaModal #descripcionCategoriaModal-error').textContent = '';
                                    descripcionInputCategoriaModal.classList.remove('is-invalid');
                                }
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: '¡Error Inesperado!',
                                    text: 'Ocurrió un error inesperado al guardar la categoría. Por favor, inténtalo de nuevo.',
                                    showConfirmButton: true
                                });
                                console.error("Error en la petición AJAX:", xhr.responseText);
                            }
                        }
                    });
                });
            });
        </script>
        @endpush