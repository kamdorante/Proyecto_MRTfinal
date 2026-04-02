@extends('layouts.app')

@section('title','Crear cliente')

@push('css')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<style>
    #box-razon-social {
        display: none;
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
    <h1 class="mt-4 text-center">Cliente</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('clientes.index')}}">Clientes</a></li>
        <li class="breadcrumb-item active">Crear cliente</li>
    </ol>

    <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>


    <div class="card">
        <form action="{{ route('clientes.store') }}" method="post">
            @csrf
            <div class="card-body text-bg-light">

                <div class="row g-3">

                    <!----Tipo de persona----->
                    <div class="col-md-6">
                        <label for="tipo" class="form-label"><span class="text-danger">*</span>Tipo de cliente:</label>
                        <select class="form-select" name="tipo" id="tipo">
                            <option value="" selected disabled>Seleccione una opción</option>
                            @foreach ($optionsTipoPersona as $item )
                            <option value="{{$item->value}}" {{ old('tipo') == $item->value ? 'selected' : '' }}>{{$item->name}}</option>
                            @endforeach
                        </select>
                        @error('tipo')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <!-------Razón social------->
                    <div class="col-12" id="box-razon-social">
                        <label id="label-natural" for="razon_social" class="form-label"><span class="text-danger">*</span>Nombres y apellidos:</label>
                        <label id="label-juridica" for="razon_social" class="form-label"><span class="text-danger">*</span>Nombre de la empresa:</label>

                        <input required type="text" name="razon_social" id="razon_social" class="form-control" value="{{old('razon_social')}}">

                        @error('razon_social')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <!------Dirección---->
                    <div class="col-12">
                        <label for="direccion" class="form-label">Dirección:</label>
                        <input type="text" name="direccion" id="direccion" class="form-control" value="{{old('direccion')}}">
                        @error('direccion')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <!------Email---->
                    <div class="col-6">
                    <x-forms.input id="email" type="email" labelText="Correo eléctronico" />
                    </div>

                    <!------Email---->
                    <div class="col-6">
                    <x-forms.input id="telefono" type="number"  />
                    </div>

                    <!--------------Documento------->
                    <div class="col-md-6">
                        <label for="documento_id" class="form-label"><span class="text-danger">*</span>Tipo de documento:</label>
                        <select class="form-select" name="documento_id" id="documento_id">
                            <option value="" selected disabled>Seleccione una opción</option>
                            @foreach ($documentos as $item)
                            <option value="{{$item->id}}" {{ old('documento_id') == $item->id ? 'selected' : '' }}>{{$item->nombre}}</option>
                            @endforeach
                        </select>
                        @error('documento_id')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="numero_documento" class="form-label"><span class="text-danger">*</span>Numero de documento:</label>
                        <input required type="text" name="numero_documento" id="numero_documento" class="form-control" value="{{old('numero_documento')}}">
                        <div id="numero-documento-feedback" class="invalid-feedback" style="display: none;"></div>
                        @error('numero_documento')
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
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda para Crear Cliente</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Este formulario te permite registrar un nuevo **cliente**. A continuación, te explicamos los campos:</p>
                        <ul>
                            <li>El campo **"Tipo de cliente"** es obligatorio. Aquí debes seleccionar si el cliente es una persona **Natural** o **Jurídica**. Esto cambiará dinámicamente los campos siguientes.</li>
                            <li>El campo **"Nombres y apellidos"** (para persona Natural) o **"Nombre de la empresa"** (para persona Jurídica) es obligatorio.</li>
                            <li>El campo **"Dirección"** es opcional y te permite especificar la dirección del cliente.</li>
                            <li>El campo **"Correo electrónico"** es opcional.</li>
                            <li>El campo **"Teléfono"** es opcional y solo acepta números (máximo 11 dígitos).</li>
                            <li>El campo **"Tipo de documento"** es obligatorio. Debes seleccionar el tipo de documento del cliente (ej. Cédula de Identidad, RIF).</li>
                            <li>El campo **"Número de documento"** es obligatorio y solo acepta números (máximo 9 dígitos). Se valida si el número ya existe en el sistema.</li>
                            <li>Los campos marcados con <span class="text-danger">*</span> son obligatorios.</li>
                            <li>Una vez que hayas ingresado los datos, haz clic en el botón **"Guardar"** para registrar el cliente.</li>
                            <li>Si ingresas un dato incorrecto, recibirás un mensaje de error en color rojo debajo del campo correspondiente.</li>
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
    const inputRazonSocial = document.getElementById('razon_social');
    const inputDireccion = document.getElementById('direccion');
    const inputTelefono = document.getElementById('telefono');
    const inputNumeroDocumento = document.getElementById('numero_documento');
    const numeroDocumentoFeedback = document.getElementById('numero-documento-feedback');

    inputRazonSocial.addEventListener('input', function() {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });

    inputDireccion.addEventListener('input', function() {
        this.value = this.value.replace(/[^a-zA-Z0-9\s\.\,\#\-\_]/g, '');
    });

    inputTelefono.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 11) {
            this.value = this.value.slice(0, 11);
        }
    });

    inputNumeroDocumento.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 9) {
            this.value = this.value.slice(0, 9);
        }
        const numeroDocumento = this.value.trim();
        if (numeroDocumento.length > 0) {
            fetch(`/proveedores/check-documento?numero_documento=${encodeURIComponent(numeroDocumento)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        inputNumeroDocumento.classList.remove('is-valid');
                        inputNumeroDocumento.classList.add('is-invalid');
                        numeroDocumentoFeedback.style.display = 'block';
                        numeroDocumentoFeedback.textContent = 'Este número de documento ya existe.';
                    } else {
                        inputNumeroDocumento.classList.remove('is-invalid');
                        inputNumeroDocumento.classList.add('is-valid');
                        numeroDocumentoFeedback.style.display = 'none';
                        numeroDocumentoFeedback.textContent = '';
                    }
                })
                .catch(error => {
                    console.error('Error al verificar el número de documento:', error);
                });
        } else {
            inputNumeroDocumento.classList.remove('is-valid');
            inputNumeroDocumento.classList.remove('is-invalid');
            numeroDocumentoFeedback.style.display = 'none';
            numeroDocumentoFeedback.textContent = '';
        }
    });

    $(document).ready(function() {
        $('#tipo').on('change', function() {
            let selectValue = $(this).val();
            //natural //juridica
            if (selectValue == 'NATURAL') {
                $('#label-juridica').hide();
                $('#label-natural').show();
            } else {
                $('#label-natural').hide();
                $('#label-juridica').show();
            }

            $('#box-razon-social').show();
        });
    });
</script>
@endpush