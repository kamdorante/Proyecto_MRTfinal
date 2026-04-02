@extends('layouts.app')

@section('title','Empresa')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
@endpush

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    <h1 class="mt-4 text-center">Empresa</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Mi empresa</li>
    </ol>

    <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>

    <x-forms.template :action="route('empresa.update',['empresa' => $empresa])" method="post" patch="true">

        <div class="row g-4">

            <div class="col-md-6">
                <x-forms.input id="nombre" required="true" :defaultValue="$empresa->nombre" />
            </div>

            <div class="col-md-6">
                <x-forms.input id="propietario" required="true" :defaultValue="$empresa->propietario" />
            </div>

            <div class="col-md-6">
                <x-forms.input id="ruc" required="true" labelText="RIF" :defaultValue="$empresa->ruc" />
            </div>

            <div class="col-md-6">
                <x-forms.input id="direccion" required="true" :defaultValue="$empresa->direccion" />
            </div>

            <div class="col-md-6">
                <x-forms.input id="porcentaje_impuesto" required="true" :defaultValue="$empresa->porcentaje_impuesto"
                    type="number" labelText="Porcentaje del impuesto" />
            </div>

            <div class="col-md-6">
                <x-forms.input id="abreviatura_impuesto" required="true" :defaultValue="$empresa->abreviatura_impuesto"
                    labelText="Abreviatura del impuesto" />
            </div>

            <div class="col-md-4">
                <x-forms.input id="correo" type="email" :defaultValue="$empresa->correo" />
            </div>

            <div class="col-md-4">
                <x-forms.input id="telefono" :defaultValue="$empresa->telefono" />
            </div>


            <div class="col-4">
                <label for="moneda_id" class="form-label">Moneda seleccionada:</label>
                <select name="moneda_id" id="moneda_id"
                    class="form-select">
                    @foreach ($monedas as $moneda)
                    <option value="{{$moneda->id}}"
                        {{$empresa->moneda_id == $moneda->id || old('moneda_id') == $moneda->id ? 'selected' : ''}}>
                        {{$moneda->nombre_completo}}
                    </option>
                    @endforeach
                </select>
                @error('moneda_id')
                <small class="text-danger">{{'*'.$message}}</small>
                @enderror
            </div>
        </div>

        <x-slot name='footer'>
            <button type="submit" class="btn btn-dark">Actualizar</button>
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
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda para Configuración de Empresa</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Este formulario te permite **actualizar la información de tu empresa**. Úsalo solo si necesitas modificar los datos existentes.</p>
                    <ul>
                        <li>Los campos como **"Nombre"**, **"Propietario"**, **"RIF"**, y **"Dirección"** son obligatorios y deben reflejar la información actual de tu empresa.</li>
                        <li>**"Porcentaje del impuesto"** y **"Abreviatura del impuesto"** son cruciales para la facturación y cálculos.</li>
                        <li>**"Correo"** y **"Teléfono"** son para los datos de contacto de la empresa.</li>
                        <li>El campo **"Moneda seleccionada"** te permite elegir la moneda principal para las operaciones del sistema.</li>
                        <li>Después de realizar los cambios, haz clic en el botón **"Actualizar"** para guardar la nueva configuración.</li>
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
    const inputPropietario = document.getElementById('propietario');
    const inputRuc = document.getElementById('ruc');
    const inputDireccion = document.getElementById('direccion');
    const inputPorcentajeImpuesto = document.getElementById('porcentaje_impuesto');
    const inputAbreviaturaImpuesto = document.getElementById('abreviatura_impuesto');
    const inputTelefono = document.getElementById('telefono');

    inputPropietario.addEventListener('input', function() {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });

    inputRuc.addEventListener('input', function() {
        this.value = this.value.replace(/[^a-zA-Z0-9\s\-\_]/g, '');
    });

    inputDireccion.addEventListener('input', function() {
        this.value = this.value.replace(/[^a-zA-Z0-9\s\.\,\#\-\_]/g, '');
    });

    inputPorcentajeImpuesto.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    inputAbreviaturaImpuesto.addEventListener('input', function() {
        this.value = this.value.replace(/[^a-zA-Z]/g, '');
    });

    inputTelefono.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 11) {
            this.value = this.value.slice(0, 11);
        }
    });

</script>
@endpush