@extends('layouts.app')

@section('title','Crear retiro')

@push('css')

{{-- Enlace a Bootstrap CSS (asegúrate de que no se duplique si ya está en layouts.app) --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        background-color: #343a40; /* Color de fondo oscuro */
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
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Nuevo retiro</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('cajas.index') }}">Cajas</a></li>
        <li class="breadcrumb-item "><a href="{{ route('movimientos.index',['caja_id' => $caja_id]) }}">Movimientos de caja</a></li>
        <li class="breadcrumb-item active">Retiro</li>
    </ol>

    <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>

    <x-forms.template :action="route('movimientos.store')" method="post">

        <div class="row g-4">

            <div class="col-12">
                <x-forms.input id="descripcion" required="true"
                    labelText="Descripcion del retiro" />
            </div>

            <div class="col-md-6">
                <label for="metodo_pago" class="form-label"><span class="text-danger">*</span>Metodo de retiro:</label>
                <select required name="metodo_pago" id="metodo_pago"
                    class="form-select">
                    @foreach ($optionMetodoPago as $item)
                    <option value="{{$item->value}}">{{$item->name}}</option>
                    @endforeach
                </select>
                @error('metodo_pago')
                <small class="text-danger">{{'*'.$message}}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <x-forms.input id="monto" required="true"
                    labelText="Monto del retiro" type="number" />
            </div>

            <input type="hidden" name="tipo" value="RETIRO">
            <input type="hidden" name="caja_id" value="{{$caja_id}}">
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
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda para Nuevo Retiro</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Este formulario te permite registrar un nuevo retiro de caja.</p>
                    <ul>
                        <li>El campo **"Descripción del retiro"** es obligatorio. Aquí debes especificar el motivo del retiro.</li>
                        <li>El campo **"Método de retiro"** es obligatorio. Debes seleccionar el método por el cual se realiza el retiro.</li>
                        <li>El campo **"Monto del retiro"** es obligatorio y solo acepta números. Aquí debes ingresar la cantidad de dinero a retirar.</li>
                        <li>Los campos marcados con <span class="text-danger">*</span> son obligatorios.</li>
                        <li>Una vez que hayas ingresado los datos, haz clic en el botón **"Guardar"** para registrar el retiro.</li>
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
    const inputMonto = document.getElementById('monto');

    inputMonto.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');

    });
</script>
@endpush