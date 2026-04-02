@extends('layouts.app')

@section('title','Crear Producto')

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
{{-- Agrega SweetAlert2 CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.min.css">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Producto</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('productos.index')}}">Productos</a></li>
        <li class="breadcrumb-item active">Crear producto</li>
    </ol>

    <div class="card">
        <form action="{{ route('productos.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card-body text-bg-light">

                <div class="row g-4">

                    <div class="col-md-6">
                        <label for="codigo" class="form-label">Código:</label>
                        <input type="text" name="codigo" id="codigo" class="form-control" value="{{old('codigo')}}">
                        <small id="codigo-error" class="text-danger"></small>
                        @error('codigo')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="{{old('nombre')}}">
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

                            

                            <div class="col-10">
                                <label for="categoria_id" class="form-label">Categoría:</label>
                                <select data-size="4" title="Seleccione una categoria" data-live-search="true" name="categoria_id" id="categoria_id" class="form-control selectpicker show-tick">
                                    @foreach ($categorias as $item)
                                    <option value="{{$item->id}}" {{ old('categoria_id') == $item->id ? 'selected' : '' }}>
                                        {{$item->caracteristica->nombre ?? 'N/A'}} {{$item->sigla}}
                                    </option>
                                    @endforeach
                                </select>
                                @error('categoria_id')
                                <small class="text-danger">{{'*'.$message}}</small>
                                @enderror
                            </div>

                            <div class="col-2">
                                <button type="button" class="px-3 py-1 text-white font-semibold rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-opacity-75 text-xl btn-custom-red" data-bs-toggle="modal" data-bs-target="#createCategoriaModal">
                                    +
                                </button>
                            </div>

                             <div class="col-10">
                                <label for="presentacione_id" class="form-label">Presentación:</label>
                                <select data-size="4" title="Seleccione una presentación" data-live-search="true" name="presentacione_id" id="presentacione_id" class="form-control selectpicker show-tick">
                                    @foreach ($presentaciones as $item)
                                    <option value="{{$item->id}}" {{ old('presentacione_id') == $item->id ? 'selected' : '' }}>
                                        {{$item->caracteristica->nombre ?? 'N/A'}} {{$item->sigla}}
                                    </option>
                                    @endforeach
                                </select>
                                @error('presentacione_id')
                                <small class="text-danger">{{'*'.$message}}</small>
                                @enderror
                            </div>

                            <div class="col-2">
                                <button type="button" class="px-3 py-1 text-white font-semibold rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-opacity-75 text-xl btn-custom-red" data-bs-toggle="modal" data-bs-target="#createPresentacionModal">
                                    +
                                </button>
                            </div>
                            
                            <div class="col-10">
                                <label for="marca_id" class="form-label">Marca:</label>
                                <select data-size="4" title="Seleccione una marca" data-live-search="true" name="marca_id" id="marca_id" class="form-control selectpicker show-tick">
                                    <option value="">No tiene marca</option>
                                    @foreach ($marcas as $item)
                                    <option value="{{$item->id}}" {{ old('marca_id') == $item->id ? 'selected' : '' }}>{{$item->nombre}}</option>
                                    @endforeach
                                </select>
                                @error('marca_id')
                                <small class="text-danger">{{'*'.$message}}</small>
                                @enderror

                            </div>

                            <div class="col-2">
                                <button type="button" class="px-3 py-1 text-white font-semibold rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-opacity-75 text-xl btn-custom-red" data-bs-toggle="modal" data-bs-target="#createBrandModal">
                                    +
                                </button>
                            </div>

                            {{-- INICIO: NUEVO CAMPO DE MODELO --}}
                            <div class="col-10">
                                <label for="modelo_id" class="form-label">Modelo:</label>
                                <select data-size="4" title="Seleccione un modelo" data-live-search="true" name="modelo_id" id="modelo_id" class="form-control selectpicker show-tick" disabled>
                                    <option value="">Seleccione una marca primero</option>
                                    {{-- Las opciones de modelo se cargarán dinámicamente aquí --}}
                                </select>
                                @error('modelo_id')
                                <small class="text-danger">{{'*'.$message}}</small>
                                @enderror
                            </div>

                            <div class="col-2">
                                <button type="button" class="px-3 py-1 text-white font-semibold rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-opacity-75 text-xl btn-custom-red" data-bs-toggle="modal" data-bs-target="#createModeloModal">
                                    +
                                </button>
                            </div>
                            {{-- FIN: NUEVO CAMPO DE MODELO --}}

                           


                        </div>
                    </div>

                    <div class="col-md-6">
                        <p>Imagen del producto:</p>

                        <img id="img-default" class="img-fluid" src="{{asset('assets/img/Caja.png')}}" alt="Imagen por defecto">

                        <img src="" alt="Ha cargado un archivo no compatible" id="img-preview" class="img-fluid img-thumbnail" style="display: none;">
                    </div>


                </div>
            </div>

            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Guardar</button>
            </div>
        </form>


        {{-- Modal de Marca --}}
        <div class="modal fade" id="createBrandModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createBrandModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content rounded-lg shadow-xl">
                    <div class="modal-header bg-gray-800 text-white rounded-t-lg p-4 flex justify-between items-center">
                        <h1 class="modal-title text-xl font-semibold" id="createBrandModalLabel">Agregar Marca</h1>
                        <button type="button" class="btn-close text-white opacity-70 hover:opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-6 bg-white">
                        <form action="{{ route('marcas.store') }}" method="post" id="BrandForm">
                            @csrf
                            <div class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="col-span-1">
                                        <label for="nombreMarcaModal" class="block text-sm font-medium text-gray-700 mb-1">Nombre:</label>
                                        <input type="text" name="nombre" id="nombreMarcaModal" class="form-control block w-full ..." placeholder="Nombre de la marca">
                                        <small id="nombreMarcaModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                        @error('nombre')
                                        <small class="text-danger">{{'*'.$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-span-full">
                                    <label for="descripcionMarcaModal" class="block text-sm font-medium text-gray-700 mb-1">Descripción:</label>
                                    <textarea name="descripcion" id="descripcionMarcaModal" rows="3" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm resize-none" placeholder="Descripción de la marca"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-lg">
                        <button type="button" class="px-4 py-2 bg-gray-600 text-white font-semibold rounded-md shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-75" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" form="BrandForm" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75">Guardar</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- INICIO: NUEVO MODAL PARA AGREGAR MODELOS --}}
        <div class="modal fade" id="createModeloModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createModeloModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content rounded-lg shadow-xl">
                    <div class="modal-header bg-gray-800 text-white rounded-t-lg p-4 flex justify-between items-center">
                        <h1 class="modal-title text-xl font-semibold" id="createModeloModalLabel">Agregar Modelo</h1>
                        <button type="button" class="btn-close text-white opacity-70 hover:opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-6 bg-white">
                        <form action="{{ route('modelos.store') }}" method="post" id="createModeloForm">
                            @csrf
                            <div class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="col-span-1">
                                        <label for="nombreModeloModal" class="block text-sm font-medium text-gray-700 mb-1">Nombre:</label>
                                        <input type="text" name="nombre" id="nombreModeloModal" class="form-control block w-full ..." placeholder="Nombre del modelo">
                                        <small id="nombreModeloModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                    </div>
                                    <div class="col-span-1">
                                        <label for="marcaModeloModal" class="block text-sm font-medium text-gray-700 mb-1">Marca:</label>
                                        <select data-size="4" title="Seleccione una marca para el modelo" data-live-search="true" name="marca_id" id="marcaModeloModal" class="form-control selectpicker show-tick">
                                            <option value="">Seleccione una marca</option>
                                            @foreach ($marcas as $item)
                                            <option value="{{$item->id}}">{{$item->nombre}}</option>
                                            @endforeach
                                        </select>
                                        <small id="marcaModeloModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                    </div>
                                </div>
                                <div class="col-span-full">
                                    <label for="descripcionModeloModal" class="block text-sm font-medium text-gray-700 mb-1">Descripción:</label>
                                    <textarea name="descripcion" id="descripcionModeloModal" rows="3" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm resize-none" placeholder="Descripción del modelo"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-lg">
                        <button type="button" class="px-4 py-2 bg-gray-600 text-white font-semibold rounded-md shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-75" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" form="createModeloForm" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
        {{-- FIN: NUEVO MODAL PARA AGREGAR MODELOS --}}

        {{-- Modal de Presentación --}}
        <div class="modal fade" id="createPresentacionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createPresentacionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content rounded-lg shadow-xl">
                    <div class="modal-header bg-gray-800 text-white rounded-t-lg p-4 flex justify-between items-center">
                        <h1 class="modal-title text-xl font-semibold" id="createPresentacionModalLabel">Agregar Presentación</h1>
                        <button type="button" class="btn-close text-white opacity-70 hover:opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-6 bg-white">
                        <form action="{{ route('presentaciones.store') }}" method="post" id="createPresentacionForm">
                            @csrf
                            <div class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="col-span-1">
                                        <label for="nombrePresentacionModal" class="block text-sm font-medium text-gray-700 mb-1">Nombre:</label>
                                        <input type="text" name="nombre" id="nombrePresentacionModal" class="form-control block w-full ..." placeholder="Nombre de la presentacion">
                                        <small id="nombrePresentacionModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                        @error('nombre')
                                        <small class="text-danger">{{'*'.$message}}</small>
                                        @enderror
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="col-span-1">
                                            <label for="siglaPresentacionModal" class="block text-sm font-medium text-gray-700 mb-1">Sigla:</label>
                                            <input type="text" name="sigla" id="siglaPresentacionModal" class="form-control block w-full ..." placeholder="Sigla ">
                                            <small id="siglaPresentacionModal-error" class="text-red-600 text-xs mt-1 block"></small>
                                            @error('sigla')
                                            <small class="text-danger">{{'*'.$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-full">
                                    <label for="descripcionPresentacionModal" class="block text-sm font-medium text-gray-700 mb-1">Descripción:</label>
                                    <textarea name="descripcion" id="descripcionPresentacionModal" rows="3" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm resize-none" placeholder="Descripción de la presentacion"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-lg">
                        <button type="button" class="px-4 py-2 bg-gray-600 text-white font-semibold rounded-md shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-75" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" form="createPresentacionForm" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75">Guardar</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal de Categoría --}}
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
                        Este formulario es para registrar un producto.
                        <br>
                        <br>
                        En el vas a encontrar los campos de "codigo", "nombre", "descripción", "imagen", "imagen de producto" y van haber tres campos con opciones desplegables que son "Marca", "Categoria", "Presentacion" los cuales dezpliegan las marcas, categorias y presentaciones registradas en el sistema, los campos que contengan un * de color rojo
                        son obligatorios, la marca acepta letras, numeros y caracteres especiales.
                        <br>
                        <br>
                        Cuando estes seguro de los datos ingresados le das en el boton de guardar para registrar el Producto, si ha ingresado un dato incorrecto recibira un mensaje debajo del campo en color rojo para identificar que tipo de error ha escrito.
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
                // Inicialización de todos los selectpicker
                $('.selectpicker').selectpicker();

                // Bloque de verificación de código de producto (mantener como está, funciona bien)
                $('#codigo').on('keyup', function() {
                    var codigo = $(this).val();
                    var codigoError = $('#codigo-error');

                    if (codigo.length >= 2) {
                        $.ajax({
                            url: "{{route('productos.verificarCodigo')}}",
                            method: 'POST',
                            data: {
                                codigo: codigo,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.disponible) {
                                    codigoError.text('');
                                    $('#codigo').removeClass('is-invalid').addClass('is-valid');
                                } else {
                                    codigoError.text('Este código ya está registrado.');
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

                // Opcional: Limpiar los estilos de validación al enviar el formulario del producto principal
                $('form:not(#createBrandForm, #createModeloForm, #createPresentacionForm, #createCategoriaForm)').on('submit', function() { // Excluye los formularios de los modales
                    $('#codigo').removeClass('is-invalid').removeClass('is-valid');
                    $('#codigo-error').text('');
                });

                // Bloque de previsualización de imagen (mantener como está, funciona bien)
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
                        imagenPreview.style.display = 'none';
                        imagenDefault.style.display = 'block';
                    }
                });

                  // --- LÓGICA DE CARGA DINÁMICA DE MODELOS ---
                // Al cambiar la marca principal, carga modelos
$('#marca_id').change(function() {
  const marcaId = $(this).val();
  const modeloSelect = $('#modelo_id');
  const modeloError = $('#modelo_id-error');

  modeloSelect.empty().selectpicker('refresh');

  if (marcaId) {
    modeloSelect.prop('disabled', false).selectpicker('refresh');
    $.ajax({
      url: '{{ route('productos.get-modelos-por-marca') }}',
      type: 'GET',
      data: { marca_id: marcaId },
      success(response) {
        if (response.length) {
          response.forEach(v => modeloSelect.append($('<option>', { value: v.id, text: v.nombre })));
          modeloError.text('');
        } else {
          modeloSelect.append($('<option>', { value: '', text: 'No hay modelos para esta marca' }))
            .prop('disabled', true);
        }
        modeloSelect.selectpicker('refresh');
      },
      error(xhr, status, error) {
        console.error("Error al cargar modelos:", error);
        modeloSelect.empty()
          .append($('<option>', { value: '', text: 'Error al cargar modelos' }))
          .prop('disabled', true)
          .selectpicker('refresh');
        modeloError.text('Error al cargar los modelos.');
        Swal.fire({ icon: 'error', title: 'Error de Conexión', text: 'No se pudieron cargar los modelos.', confirmButtonText: 'Entendido' });
      }
    });
  } else {
    modeloSelect.empty()
      .append($('<option>', { value: '', text: 'Seleccione una marca primero' }))
      .prop('disabled', true)
      .selectpicker('refresh');
    modeloError.text('');
  }
});

// Variables del modal de marca
const nombreInputMarcaModal = document.querySelector('#createBrandModal #nombreMarcaModal');
const descripcionInputMarcaModal = document.querySelector('#createBrandModal #descripcionMarcaModal');
const nombreErrorMarcaModal = document.querySelector('#createBrandModal #nombreMarcaModal-error');
const brandForm = document.querySelector('#createBrandModal form');

$('#createBrandModal').on('hidden.bs.modal', function() {
  brandForm.reset();
  nombreErrorMarcaModal.textContent = '';
  nombreInputMarcaModal.classList.remove('is-invalid', 'is-valid');
  descripcionInputMarcaModal.classList.remove('is-invalid', 'is-valid');
});

// Verificación de nombre de marca
nombreInputMarcaModal.addEventListener('input', function() {
  const nombre = this.value.trim();
  if (nombre.length < 2) {
    nombreErrorMarcaModal.textContent = '';
    nombreInputMarcaModal.classList.remove('is-valid', 'is-invalid');
    return;
  }
  $.ajax({
    url: "{{ route('marcas.verificarNombre') }}",
    method: 'POST',
    data: { nombre, _token: '{{ csrf_token() }}' },
    success(response) {
      nombreErrorMarcaModal.textContent = response.disponible ? '' : 'Este nombre de marca ya existe.';
      nombreInputMarcaModal.classList.toggle('is-valid', response.disponible);
      nombreInputMarcaModal.classList.toggle('is-invalid', !response.disponible);
    },
    error() {
      nombreErrorMarcaModal.textContent = 'Error al verificar el nombre de la marca.';
      nombreInputMarcaModal.classList.remove('is-valid');
      nombreInputMarcaModal.classList.add('is-invalid');
    }
  });
});

// Envío AJAX del formulario de marca
brandForm.addEventListener('submit', function(event) {
  event.preventDefault();
  const formData = new FormData(this);

  $.ajax({
    url: "{{ route('marcas.store') }}",
    method: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success(response) {
      if (!response.success) {
        return Swal.fire({ icon: 'error', title: '¡Error!', text: 'Error al guardar la marca: ' + (response.message || ''), confirmButtonText: 'Entendido' });
      }

      Swal.fire({ icon: 'success', title: '¡Éxito!', text: response.message, showConfirmButton: false, timer: 1500 });

      const myModalEl = document.getElementById('createBrandModal');
      bootstrap.Modal.getInstance(myModalEl)?.hide();

      brandForm.reset();
      nombreErrorMarcaModal.textContent = '';
      nombreInputMarcaModal.classList.remove('is-invalid', 'is-valid');
      descripcionInputMarcaModal.classList.remove('is-invalid', 'is-valid');

      // 🔥 Agrega la nueva marca a ambos selects
      const nueva = $('<option>', { value: response.brand.id, text: response.brand.nombre });
      $('#marca_id').append(nueva.clone().prop('selected', true)).selectpicker('refresh');
      $('#marcaModeloModal').append(nueva).selectpicker('refresh');
    },
    error(xhr) {
      const errors = xhr.responseJSON?.errors || {};
      if (errors.nombre) {
        nombreErrorMarcaModal.textContent = errors.nombre[0];
        nombreInputMarcaModal.classList.add('is-invalid');
        Swal.fire({ icon: 'warning', title: 'Error de validación', text: errors.nombre[0], confirmButtonText: 'Entendido' });
      }
      if (errors.descripcion) {
        document.querySelector('#createBrandModal #descripcionMarcaModal-error').textContent = errors.descripcion[0];
        descripcionInputMarcaModal.classList.add('is-invalid');
      }
    }
  });
});

// Modal de modelo y envío AJAX
const createModeloForm = document.getElementById('createModeloForm');
const nombreInputModeloModal = document.getElementById('nombreModeloModal');
const nombreErrorModeloModal = $('#nombreModeloModal-error');
const marcaInputModeloModal = document.getElementById('marcaModeloModal');
const marcaErrorModeloModal = $('#marcaModeloModal-error');
const descripcionInputModeloModal = document.getElementById('descripcionModeloModal');

$('#createModeloModal').on('hidden.bs.modal', function() {
  createModeloForm.reset();
  nombreErrorModeloModal.text('');
  nombreInputModeloModal.classList.remove('is-invalid', 'is-valid');
  marcaErrorModeloModal.text('');
  marcaInputModeloModal.classList.remove('is-invalid', 'is-valid');
  descripcionInputModeloModal.classList.remove('is-invalid', 'is-valid');
  $('#marcaModeloModal').selectpicker('val', '');
});

// Verificación de modelo
nombreInputModeloModal.addEventListener('input', function() {
  const nombre = this.value.trim();
  const marcaId = marcaInputModeloModal.value;
  if (!nombre || !marcaId) {
    nombreErrorModeloModal.text('');
    nombreInputModeloModal.classList.remove('is-valid', 'is-invalid');
    return;
  }
  $.ajax({
    url: "{{ route('modelos.verificarNombre') }}",
    method: 'POST',
    data: { nombre, marca_id: marcaId, _token: '{{ csrf_token() }}' },
    success(response) {
      const ok = response.disponible;
      nombreErrorModeloModal.text(ok ? '' : 'Este nombre de modelo ya existe para esta marca.');
      nombreInputModeloModal.classList.toggle('is-valid', ok);
      nombreInputModeloModal.classList.toggle('is-invalid', !ok);
    },
    error() {
      nombreErrorModeloModal.text('Error al verificar el nombre del modelo.');
      nombreInputModeloModal.classList.remove('is-valid');
      nombreInputModeloModal.classList.add('is-invalid');
    }
  });
});

// Envío AJAX del formulario de modelo
createModeloForm.addEventListener('submit', function(event) {
  event.preventDefault();
  const formData = new FormData(this);
  $.ajax({
    url: "{{ route('modelos.store') }}",
    method: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success(response) {
      if (!response.success) {
        Swal.fire({ icon: 'error', title: 'Error', text: response.message || 'Hubo un problema al guardar el modelo.', confirmButtonText: 'Entendido' });
        if (response.errors?.nombre) {
          nombreErrorModeloModal.text(response.errors.nombre[0]);
          nombreInputModeloModal.classList.add('is-invalid');
        }
        if (response.errors?.marca_id) {
          marcaErrorModeloModal.text(response.errors.marca_id[0]);
          marcaInputModeloModal.classList.add('is-invalid');
        }
        return;
      }
      Swal.fire({ icon: 'success', title: '¡Éxito!', text: response.message, showConfirmButton: false, timer: 1500 });
      bootstrap.Modal.getInstance(document.getElementById('createModeloModal'))?.hide();

      const selectedMarca = $('#marca_id').val();
      if (selectedMarca == response.modelo.marca_id) {
        $('#modelo_id').append($('<option>', {
          value: response.modelo.id,
          text: response.modelo.nombre,
          selected: true
        })).prop('disabled', false).selectpicker('refresh');
      }

      createModeloForm.reset();
      nombreErrorModeloModal.text('');
      nombreInputModeloModal.classList.remove('is-invalid', 'is-valid');
      marcaErrorModeloModal.text('');
      marcaInputModeloModal.classList.remove('is-invalid', 'is-valid');
      descripcionInputModeloModal.classList.remove('is-invalid', 'is-valid');
      $('#marcaModeloModal').selectpicker('val', '');
    },
    error(xhr, status, error) {
      Swal.fire({ icon: 'error', title: 'Error de Conexión', text: 'No se pudo conectar con el servidor.', confirmButtonText: 'Entendido' });
      console.error("Error en AJAX del modal de modelo:", error, xhr.responseText);
    }
  });
});


                // Selectores específicos para los campos del modal de Presentacion
                const nombreInputPresentacionModal = document.querySelector('#createPresentacionModal #nombrePresentacionModal');
                const siglaInputPresentacionModal = document.querySelector('#createPresentacionModal #siglaPresentacionModal'); // <-- NUEVO
                const descripcionInputPresentacionModal = document.querySelector('#createPresentacionModal #descripcionPresentacionModal');
                const nombreErrorPresentacionModal = document.querySelector('#createPresentacionModal #nombrePresentacionModal-error');
                const siglaErrorPresentacionModal = document.querySelector('#createPresentacionModal #siglaPresentacionModal-error'); // <-- NUEVO
                const presentacionForm = document.querySelector('#createPresentacionModal form');

                // Listener para limpiar los campos del modal cuando se cierra
                $('#createPresentacionModal').on('hidden.bs.modal', function() {
                    presentacionForm.reset();
                    nombreErrorPresentacionModal.text('');
                    siglaErrorPresentacionModal.text(''); // <-- NUEVO: Limpiar error de sigla
                    nombreInputPresentacionModal.classList.remove('is-invalid', 'is-valid');
                    siglaInputPresentacionModal.classList.remove('is-invalid', 'is-valid'); // <-- NUEVO: Limpiar clases de validación de sigla
                    descripcionInputPresentacionModal.classList.remove('is-invalid', 'is-valid');
                });

                // *CORRECCIÓN AQUÍ: Implementar la verificación AJAX para el nombre de la Presentacion*
                // No necesitas verificación AJAX para la sigla a menos que quieras que sea única y la verifiques en tiempo real.
                // Si la sigla también debe ser única, podrías replicar la lógica del 'nombre' para la 'sigla'.
                nombreInputPresentacionModal.addEventListener('input', function() {
                    const nombre = this.value.trim();
                    if (nombre.length >= 2) { // Puedes ajustar la longitud mínima para verificar
                        $.ajax({
                            url: "{{ route('presentaciones.verificarNombre') }}", // RUTA CORRECTA para verificar nombre de Presentacion
                            method: 'POST',
                            data: {
                                nombre: nombre,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.disponible) {
                                    nombreErrorPresentacionModal.text('');
                                    nombreInputPresentacionModal.classList.remove('is-invalid');
                                    nombreInputPresentacionModal.classList.add('is-valid');
                                } else {
                                    nombreErrorPresentacionModal.text('Este nombre de presentacion ya existe.');
                                    nombreInputPresentacionModal.classList.remove('is-valid');
                                    nombreInputPresentacionModal.classList.add('is-invalid');
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error("Error en la petición AJAX de verificación de nombre de presentacion:", error);
                                nombreErrorPresentacionModal.text('Error al verificar el nombre de la presentacion.');
                                nombreInputPresentacionModal.classList.remove('is-valid');
                                nombreInputPresentacionModal.classList.add('is-invalid');
                            }
                        });
                    } else {
                        nombreErrorPresentacionModal.text('');
                        nombreInputPresentacionModal.classList.remove('is-valid');
                        nombreInputPresentacionModal.classList.remove('is-invalid');
                    }
                });

                // Bloque de envío de formulario del modal de Presentacion (donde aplicamos SweetAlert)
                presentacionForm.addEventListener('submit', function(event) {
                    event.preventDefault();

                    const formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('presentaciones.store') }}",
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

                                const myModalEl = document.getElementById('createPresentacionModal');
                                const modal = bootstrap.Modal.getInstance(myModalEl);
                                if (modal) {
                                    modal.hide();
                                }

                                // Agrega y selecciona la nueva Presentacion
                                // Aquí también he ajustado la referencia de 'presentacion_id'
                                $('#presentacione_id').append($('<option>', {
                                    value: response.presentacion.id, // Asegúrate que tu backend envía 'presentacion'
                                    text: response.presentacion.nombre,
                                    selected: true
                                }));
                                $('#presentacione_id').selectpicker('refresh');

                                // Limpia los campos del formulario del modal
                                presentacionForm.reset();
                                nombreErrorPresentacionModal.text('');
                                siglaErrorPresentacionModal.text(''); // <-- NUEVO: Limpiar error de sigla
                                nombreInputPresentacionModal.classList.remove('is-invalid', 'is-valid');
                                siglaInputPresentacionModal.classList.remove('is-invalid', 'is-valid'); // <-- NUEVO: Limpiar clases de sigla
                                descripcionInputPresentacionModal.classList.remove('is-invalid', 'is-valid');

                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: '¡Error!',
                                    text: 'Error al guardar la presentacion: ' + response.message,
                                    showConfirmButton: true
                                });
                            }
                        },
                        error: function(xhr) {
                            let errors = xhr.responseJSON.errors;
                            if (errors) {
                                if (errors.nombre) {
                                    nombreErrorPresentacionModal.text(errors.nombre[0]);
                                    nombreInputPresentacionModal.classList.add('is-invalid');
                                    nombreInputPresentacionModal.classList.remove('is-valid');
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Error de validación',
                                        text: 'Por favor, revisa el campo de nombre de presentacion: ' + errors.nombre[0],
                                        showConfirmButton: true
                                    });
                                } else {
                                    nombreErrorPresentacionModal.text('');
                                    nombreInputPresentacionModal.classList.remove('is-invalid');
                                }

                                if (errors.sigla) { // <-- NUEVO: Manejo de errores para la sigla
                                    siglaErrorPresentacionModal.text(errors.sigla[0]);
                                    siglaInputPresentacionModal.classList.add('is-invalid');
                                    siglaInputPresentacionModal.classList.remove('is-valid');
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Error de validación',
                                        text: 'Por favor, revisa el campo de sigla de presentacion: ' + errors.sigla[0],
                                        showConfirmButton: true
                                    });
                                } else {
                                    siglaErrorPresentacionModal.text('');
                                    siglaInputPresentacionModal.classList.remove('is-invalid');
                                }


                                if (errors.descripcion) {
                                    document.querySelector('#createPresentacionModal #descripcionPresentacionModal-error').textContent = errors.descripcion[0];
                                    descripcionInputPresentacionModal.classList.add('is-invalid');
                                    descripcionInputPresentacionModal.classList.remove('is-valid');
                                } else {
                                    document.querySelector('#createPresentacionModal #descripcionPresentacionModal-error').textContent = '';
                                    descripcionInputPresentacionModal.classList.remove('is-invalid');
                                }
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: '¡Error Inesperado!',
                                    text: 'Ocurrió un error inesperado al guardar la presentacion. Por favor, inténtalo de nuevo.',
                                    showConfirmButton: true
                                });
                                console.error("Error en la petición AJAX:", xhr.responseText);
                            }
                        }
                    });
                });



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

                // *CORRECCIÓN AQUÍ: Implementar la verificación AJAX para el nombre de la categoria*
                // No necesitas verificación AJAX para la sigla a menos que quieras que sea única y la verifiques en tiempo real.
                nombreInputCategoriaModal.addEventListener('input', function() {
                    const nombre = this.value.trim();
                    if (nombre.length >= 2) { // Puedes ajustar la longitud mínima para verificar
                        $.ajax({
                            url: "{{ route('categorias.verificarNombre') }}", // RUTA CORRECTA para verificar nombre de categoria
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
                                    nombreErrorCategoriaModal.text('Este nombre de categoria ya existe.');
                                    nombreInputCategoriaModal.classList.remove('is-valid');
                                    nombreInpuCategoriaCategoriaModal.classList.add('is-invalid');
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error("Error en la petición AJAX de verificación de nombre de categoria:", error);
                                nombreErrorCategoriaModal.text('Error al verificar el nombre de la categoria.');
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
                                // Aquí también he ajustado la referencia de 'categoria_id'
                                $('#categoria_id').append($('<option>', {
                                    value: response.brand.id, // Asegúrate que tu backend envía 'presentacion'
                                    text: response.brand.nombre,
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
                                    text: 'Error al guardar la categoria: ' + response.message,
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
                                        text: 'Por favor, revisa el campo de nombre de categoria: ' + errors.nombre[0],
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
                                    text: 'Ocurrió un error inesperado al guardar la categoria. Por favor, inténtalo de nuevo.',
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
