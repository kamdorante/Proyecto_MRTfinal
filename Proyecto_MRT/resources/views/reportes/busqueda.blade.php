@extends('layouts.app') {{-- Asegúrate de usar tu layout principal --}}

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Reporte de Búsqueda General</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Panel de Control</a></li>
        <li class="breadcrumb-item active">Búsqueda General</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-search me-1"></i>
            Formulario de Búsqueda
        </div>
        <div class="card-body">
            <form action="{{ route('reportes.busqueda.search') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="query" class="form-label">Término de Búsqueda:</label>
                    <input type="text" class="form-control" id="query" name="query" value="{{ old('query', $query ?? '') }}" placeholder="Ej: Toyota, aceite 5w30, filtro aire...">
                </div>
                <div class="col-md-3">
                    <label for="marca_id" class="form-label">Marca:</label>
                    <select class="form-select" id="marca_id" name="marca_id">
                        <option value="">Todas las Marcas</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca->id }}" {{ old('marca_id', $marcaId ?? '') == $marca->id ? 'selected' : '' }}>{{ $marca->caracteristica->nombre ?? $marca->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="categoria_id" class="form-label">Categoría:</label>
                    <select class="form-select" id="categoria_id" name="categoria_id">
                        <option value="">Todas las Categorías</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ old('categoria_id', $categoriaId ?? '') == $categoria->id ? 'selected' : '' }}>{{ $categoria->caracteristica->nombre ?? $categoria->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="presentacion_id" class="form-label">Presentación:</label>
                    <select class="form-select" id="presentacion_id" name="presentacion_id">
                        <option value="">Todas las Presentaciones</option>
                        @foreach($presentaciones as $presentacion)
                            <option value="{{ $presentacion->id }}" {{ old('presentacion_id', $presentacionId ?? '') == $presentacion->id ? 'selected' : '' }}>{{ $presentacion->sigla }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="min_price" class="form-label">Precio Mínimo:</label>
                    <input type="number" step="0.01" class="form-control" id="min_price" name="min_price" value="{{ old('min_price', $minPrice ?? '') }}">
                </div>
                <div class="col-md-3">
                    <label for="max_price" class="form-label">Precio Máximo:</label>
                    <input type="number" step="0.01" class="form-control" id="max_price" name="max_price" value="{{ old('max_price', $maxPrice ?? '') }}">
                </div>
                <div class="col-md-3">
                    <label for="estado" class="form-label">Estado del Producto:</label>
                    <select class="form-select" id="estado" name="estado">
                        <option value="">Todos</option>
                        <option value="1" {{ old('estado', $estado ?? '') === '1' ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ old('estado', $estado ?? '') === '0' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-2"></i>Filtrar y Buscar</button>
                    <a href="{{ route('reportes.busqueda.index') }}" class="btn btn-secondary ms-2"><i class="fas fa-sync-alt me-2"></i>Limpiar Filtros</a>
                </div>
            </form>
        </div>
    </div>

    @isset($productos)
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Resultados de la Búsqueda
            </div>
            <div class="card-body">
                @if ($productos->count() > 0)
                    <div class="mb-3">
                        {{-- Botón para generar PDF --}}
                        <a href="{{ route('export.pdf-reporte-busqueda', request()->query()) }}" class="btn btn-success" target="_blank">
                            <i class="fas fa-file-pdf me-2"></i>Exportar a PDF
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Nombre Producto</th>
                                    <th>Descripción Producto</th>
                                    <th>Precio</th>
                                    <th>Marca</th>
                                    <th>Modelo</th>
                                    <th>Categoría</th>
                                    <th>Presentación</th>
                                    <th>Stock Actual</th>
                                    <th>Ubicación</th>
                                    <th>Estado</th>
                                    @if (isset($query) && !empty($query))
                                        <th>Relevancia</th> {{-- Mostrar solo si hay búsqueda por texto --}}
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($productos as $producto)
                                <tr>
                                    <td>{{ $producto->codigo }}</td>
                                    <td>{{ $producto->nombre }}</td>
                                    <td>{{ $producto->descripcion }}</td>
                                    <td>${{ number_format($producto->precio, 2) }}</td>
                                    <td>{{ $producto->marca_nombre ?? 'N/A' }}</td> {{-- Usar el alias de la consulta --}}
                                    <td>{{ $producto->modelo_nombre ?? 'N/A' }}</td> {{-- Usar el alias de la consulta --}}
                                    <td>{{ $producto->categoria_nombre ?? 'N/A' }}</td> {{-- Usar el alias de la consulta --}}
                                    <td>{{ $producto->presentacion_sigla ?? 'N/A' }}</td> {{-- Usar el alias de la consulta --}}
                                    <td>{{ $producto->inventario->cantidad ?? '0' }}</td>
                                    <td>{{ $producto->inventario->ubicacione->nombre ?? 'Sin Ubicación' }}</td>
                                    <td>
                                        @if($producto->estado == 1)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-danger">Inactivo</span>
                                        @endif
                                    </td>
                                    @if (isset($query) && !empty($query))
                                        <td>{{ number_format($producto->score, 2) }}</td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        No se encontraron productos que coincidan con la búsqueda y los filtros aplicados.
                    </div>
                @endif
            </div>
        </div>
    @endisset
</div>
@endsection

@push('scripts')
    {{-- Scripts adicionales si usas DataTables o algo similar --}}
    {{-- <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script> --}}
    {{-- <script src="{{ asset('js/datatables-simple-demo.js') }}"></script> --}}
@endpush
