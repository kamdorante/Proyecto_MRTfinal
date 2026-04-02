@extends('layouts.app')

@section('title','Inicializar producto')

@push('css')

@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Inicializar Producto</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('productos.index')}}">Productos</a></li>
        <li class="breadcrumb-item active">Inicializar producto</li>
    </ol>

    <x-forms.template :action="route('inventario.store')" method="post">

        <x-slot name="header">

            <p>Producto: <span class="fw-bold">{{$producto->codigo}} - {{$producto->nombre}} </span></p>
        </x-slot>

        <input type="hidden" name="producto_id" value="{{ $producto->id }}">

        <div class="row g-4">

            <div class="col-12">
                <label for="ubicacione_id" class="form-label">Seleccione una ubicacion:</label>
                <select name="ubicacione_id"
                    id="ubicacione_id"
                    class="form-select">
                    @foreach ($ubicaciones as $item)
                    <option value="{{$item->id}}" {{ old('ubicacione_id') == $item->id ? 'selected' : ''}}>
                        {{$item->nombre}}
                    </option>
                    @endforeach
                </select>
                @error('ubicacione_id')
                <small class="text-danger">{{'*'.$message}}</small>
                @enderror
            </div>

            <div class="col-md-4">
                <x-forms.input id="cantidad" required="true" type="number" labelText="Stock"/>
            </div>

            <div class="col-md-4">
                <x-forms.input id="cantidad_minima" type="number" labelText="Stock minimo"/>
            </div>

            <div class="col-md-4">
                {{-- Modificación aquí: Añadir un ID único para el input de stock máximo --}}
                <x-forms.input id="cantidad_maxima" type="number" labelText="Stock maximo"/>
            </div>

            <div class="col-md-4">
                <x-forms.input id="punto_reorden" type="number" labelText="Punto de reorden"/>
            </div>

            <div class="col-md-4">
                <x-forms.input id="fecha_vencimiento" type="date" labelText="Fecha de Vencimiento" />
            </div>

            <div class="col-md-4">
                <x-forms.input id="costo_unitario" type="number" labelText="Costo Unitario" required="true"/>
            </div>
        </div>

        <x-slot name='footer'>
            <button type="submit" class="btn btn-primary">Inicializar</button>
        </x-slot>
    </x-forms.template>

</div>
@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Obtenemos los elementos de los inputs
        const stockMaximoInput = document.getElementById('cantidad_maxima');
        const stockMinimoInput = document.getElementById('cantidad_minima');
        const puntoReordenInput = document.getElementById('punto_reorden');

        // Verificamos que los elementos existan antes de añadir el event listener
        if (stockMaximoInput && stockMinimoInput && puntoReordenInput) {
            stockMaximoInput.addEventListener('input', function() {
                // Obtenemos el valor actual del stock máximo
                let stockMaximo = parseFloat(this.value);

                // Si el valor no es un número válido o es negativo, lo ignoramos o ponemos 0
                if (isNaN(stockMaximo) || stockMaximo < 0) {
                    stockMaximo = 0;
                }

                // Calculamos el 20%
                const veintePorCiento = stockMaximo * 0.20;

                // Redondeamos al número entero más cercano (puedes ajustar el redondeo si lo necesitas)
                const stockMinimoCalculado = Math.round(veintePorCiento);
                const puntoReordenCalculado = Math.round(veintePorCiento);

                // Rellenamos los otros campos
                stockMinimoInput.value = stockMinimoCalculado;
                puntoReordenInput.value = puntoReordenCalculado;
            });
        } else {
            console.warn("Alguno de los elementos (cantidad_maxima, cantidad_minima, punto_reorden) no fue encontrado en el DOM.");
        }
    });
</script>
@endpush