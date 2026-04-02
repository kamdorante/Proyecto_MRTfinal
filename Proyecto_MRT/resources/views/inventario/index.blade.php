@extends('layouts.app')

@section('title','Inventario')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
@endpush


@section('content')

 
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Inventario</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Inventario</li>
    </ol>
 

     {{-- --- BOTÓN PARA REALIZAR AJUSTE DE INVENTARIO (MOVIDO ARRIBA DE LA TABLA) --- --}}
    <div class="mb-4"> {{-- Este div proporciona un margen inferior --}}
        <a href="{{ route('ajustes.create') }}">
            <button type="button" class="btn btn-dark">
                <i class="fas fa-plus"></i> Realizar Ajuste de Inventario
            </button>
        </a>
    </div>
    {{-- --- FIN DEL BOTÓN --- --}}
    <div class="card">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Tabla inventario
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table-striped fs-6">
                <thead>
                    <tr>
                        <th>Producto</th> 
                        <th>Stock</th>
                        <th>Minimo</th>
                        <th>Maximo</th>
                        <th>Punto de reorden</th>
                        <th>Ubicación</th>

                    </tr>
                </thead>
                <tbody>
                @foreach ($inventario as $item)
                    <tr>
                        <td>
                            {{$item->producto->codigo}} {{$item->producto->nombre}}
                        </td>
                        <td>
                            {{$item->cantidad}}
                        </td>
                        <td>
                            {{$item->cantidad_minima}}
                        </td>
                        <td>
                            {{$item->cantidad_maxima}}
                        </td>
                        <td>
                            {{$item->punto_reorden}}
                        </td>
                        <td>
                            {{$item->ubicacione->nombre}}
                        </td>
                    </tr>

                    
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
@endpush