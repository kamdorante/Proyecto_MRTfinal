@extends('layouts.app')

@section('title','Editar Producto')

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

    /* Estilo para el contenedor del botón de ayuda en la esquina inferior izquierda */
    .contenedor-boton-izquierda {
        position: fixed;
        bottom: 20px; /* Ajusta según sea necesario */
        left: 20px; /* Ajusta según sea necesario */
        z-index: 1000; /* Asegura que esté por encima de otros elementos */
    }
</style>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
{{-- Ya no necesitamos bootstrap-select para campos no editables --}}
{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css"> --}}
{{-- Agrega SweetAlert2 CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.min.css">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Editar Producto</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('productos.index')}}">Productos</a></li>
        <li class="breadcrumb-item active">Editar producto</li>
    </ol>

    <div class="card">
        <form action="{{route('productos.update',['producto'=>$producto])}}" method="post" enctype="multipart/form-data">
            @method('PATCH') {{-- Importante para las actualizaciones en Laravel --}}
            @csrf
            <div class="card-body text-bg-light">

                <div class="row g-4">

                    <div class="col-md-6">
                        <label for="codigo" class="form-label">Código:</label>
                        <input type="text" name="codigo" id="codigo" class="form-control" value="{{ old('codigo', $producto->codigo) }}">
                        <small id="codigo-error" class="text-danger"></small>
                        @error('codigo')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Código de Barras (Lectura) --}}
                    <div class="col-md-6">
                        <p class="form-label">Código de barras:</p>
                        <?php
                            // Asegúrate de que el paquete Picqer/Barcode esté instalado y configurado
                            // composer require picqer/php-barcode-generator
                            require base_path('vendor/autoload.php');
                            $codigo = $producto->codigo;
                            $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
                            echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($codigo, $generator::TYPE_EAN_13)) . '">';
                        ?>
                    </div>

                    <div class="col-md-12">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $producto->nombre) }}">
                        @error('nombre')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <textarea name="descripcion" id="descripcion" rows="3" class="form-control">{{ old('descripcion', $producto->descripcion) }}</textarea>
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

                            {{-- Marca (Solo lectura) --}}
                            <div class="col-12">
                                <label for="marca" class="form-label">Marca:</label>
                                <input type="text" id="marca" class="form-control" value="{{ $producto->marca->nombre ?? 'N/A' }}" readonly>
                                {{-- Si necesitas enviar el ID de la marca para el update, puedes usar un hidden input --}}
                                <input type="hidden" name="marca_id" value="{{ $producto->marca_id }}">
                            </div>

                            {{-- Modelo (Solo lectura) --}}
                            <div class="col-12">
                                <label for="modelo" class="form-label">Modelo:</label>
                                <input type="text" id="modelo" class="form-control" value="{{ $producto->modelo->nombre ?? 'N/A' }}" readonly>
                                {{-- Si necesitas enviar el ID del modelo para el update, puedes usar un hidden input --}}
                                <input type="hidden" name="modelo_id" value="{{ $producto->modelo_id }}">
                            </div>

                            {{-- Presentación (Solo lectura) --}}
                            <div class="col-12">
                                <label for="presentacion" class="form-label">Presentación:</label>
                                <input type="text" id="presentacion" class="form-control" value="{{ ($producto->presentacione->caracteristica->nombre ?? 'N/A') . ' (' . ($producto->presentacione->sigla ?? '') . ')' }}" readonly>
                                {{-- Si necesitas enviar el ID de la presentación para el update, puedes usar un hidden input --}}
                                <input type="hidden" name="presentacione_id" value="{{ $producto->presentacione_id }}">
                            </div>

                            {{-- Categoría (Solo lectura) --}}
                            <div class="col-12">
                                <label for="categoria" class="form-label">Categoría:</label>
                                <input type="text" id="categoria" class="form-control" value="{{ $producto->categoria->caracteristica->nombre ?? 'N/A' }}" readonly>
                                {{-- Si necesitas enviar el ID de la categoría para el update, puedes usar un hidden input --}}
                                <input type="hidden" name="categoria_id" value="{{ $producto->categoria_id }}">
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <p>Imagen del producto:</p>

                        @if($producto->img_path)
                            <img id="img-preview" class="img-fluid img-thumbnail" src="{{ Storage::url('public/productos/' . $producto->img_path) }}" alt="Imagen actual del producto">
                            <img id="img-default" class="img-fluid" src="{{asset('assets/img/Caja.png')}}" alt="Imagen por defecto" style="display: none;">
                        @else
                            <img id="img-preview" class="img-fluid img-thumbnail" src="" alt="Previsualización de la imagen" style="display: none;">
                            <img id="img-default" class="img-fluid" src="{{asset('assets/img/Caja.png')}}" alt="Imagen por defecto">
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Actualizar</button>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div> {{-- Cierra la tarjeta --}}

    {{-- Botón de Ayuda Flotante (Ahora en la esquina inferior izquierda) --}}
    <div class="contenedor-boton-izquierda">
        <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            Ayuda
        </button>
    </div>

    {{-- Modal de Ayuda (Se mantiene el modal, solo se mueve el botón) --}}
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda en línea</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Este formulario es para editar un producto existente.
                    <br>
                    <br>
                    Aquí podrás modificar los campos de "código", "nombre", "descripción" e "imagen". Los campos como "Marca", "Modelo", "Categoría" y "Presentación" solo muestran los datos actuales del producto y no pueden ser modificados.
                    <br>
                    <br>
                    Asegúrate de que los campos obligatorios estén correctamente llenados. Si ingresas datos incorrectos, recibirás un mensaje de error debajo del campo afectado.
                    <br>
                    <br>
                    Cuando estés seguro de los cambios, haz clic en el botón "Actualizar" para guardar el producto. Si deseas descartar los cambios, haz clic en "Cancelar".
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
{{-- **Asegúrate de que este script.js es el que controla el sidebar** --}}
<script src="{{asset('js/scripts.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="{{asset('js/datatables-simple-demo.js')}}"></script>
{{-- Ya no necesitamos bootstrap-select para campos no editables --}}
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.all.min.js"></script>

<script>
    $(document).ready(function() {
        // Validación de código AJAX
        $('#codigo').on('input', function() {
            var codigo = $(this).val();
            var url = '{{ route('productos.verificarCodigo') }}';
            var productoId = "{{ $producto->id }}";

            if (codigo.length > 0) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        codigo: codigo,
                        producto_id: productoId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        var errorElement = $('#codigo-error');
                        if (response.exists) {
                            errorElement.text('Este código ya está registrado.').show();
                            $('#codigo').addClass('is-invalid').removeClass('is-valid');
                        } else {
                            errorElement.hide();
                            $('#codigo').removeClass('is-invalid').addClass('is-valid');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error al verificar el código:", error);
                        var errorElement = $('#codigo-error');
                        errorElement.text('Error al verificar el código.').show();
                        $('#codigo').addClass('is-invalid').removeClass('is-valid');
                    }
                });
            } else {
                $('#codigo-error').hide();
                $('#codigo').removeClass('is-invalid is-valid');
            }
        });

        // Previsualización de la imagen
        $('#img_path').change(function() {
            const file = this.files[0];
            const imgPreview = $('#img-preview');
            const imgDefault = $('#img-default');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imgPreview.attr('src', e.target.result).show();
                    imgDefault.hide();
                };
                reader.readAsDataURL(file);
            } else {
                // Si no se selecciona ningún archivo, mostrar la imagen original o por defecto
                @if($producto->img_path)
                    imgPreview.attr('src', "{{ Storage::url('public/productos/' . $producto->img_path) }}").show();
                    imgDefault.hide();
                @else
                    imgPreview.hide();
                    imgDefault.show();
                @endif
            }
        });
    });
</script>
@endpush