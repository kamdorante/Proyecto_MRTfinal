@extends('layouts.app')

@section('title','Editar Modelo')

@push('css')
<style>
    #descripcion {
        resize: none;
    }
    /* Estilos personalizados para la validación de Bootstrap */
    .is-valid {
        border-color: #198754 !important;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Modelo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('modelos.index')}}">Modelos</a></li>
        <li class="breadcrumb-item active">Editar Modelo</li>
    </ol>

    <div class="card">
        <form action="{{ route('modelos.update',['modelo'=>$modelo]) }}" method="post">
            @method('PUT') {{-- Usamos PUT para las actualizaciones RESTful --}}
            @csrf
            <div class="card-body text-bg-light">

                <div class="row g-4">
                    {{-- Campo Nombre del Modelo --}}
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre:</label>
                        {{-- old() para mantener el valor si hay un error de validación, sino usa el valor actual del modelo --}}
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $modelo->nombre) }}" required>
                        <small id="nombre-error" class="text-danger"></small> {{-- Para el mensaje de error de JS --}}
                        @error('nombre')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Campo Marca --}}
                    <div class="col-md-6">
                        <label for="marca_id" class="form-label">Marca:</label>
                        <select name="marca_id" id="marca_id" class="form-control @error('marca_id') is-invalid @enderror" required>
                            <option value="">Seleccione una marca</option>
                            @foreach($marcas as $marca)
                                {{-- old() para mantener la selección si hay un error, sino usa la marca_id actual del modelo --}}
                                <option value="{{ $marca->id }}" {{ old('marca_id', $modelo->marca_id) == $marca->id ? 'selected' : '' }}>
                                    {{ $marca->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('marca_id')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    {{-- Campo Descripción --}}
                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <textarea name="descripcion" id="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $modelo->descripcion) }}</textarea>
                        @error('descripcion')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                </div>

            </div>
            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Actualizar</button>
                <a href="{{ route('modelos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

</div>
@endsection

@push('js')


<script>
    const nombreInput = document.getElementById('nombre');
    const nombreErrorSmall = document.getElementById('nombre-error');

    nombreInput.addEventListener('input', function() {
        const nombre = this.value.trim();
        const modeloId = "{{ $modelo->id }}"; // Obtenemos el ID del modelo actual para excluirlo de la validación
        
        // Limpiar estilos y mensajes anteriores
        this.classList.remove('is-valid', 'is-invalid');
        nombreErrorSmall.textContent = '';
        nombreErrorSmall.style.display = 'none';

        if (nombre.length > 0) {
            // Ajustar la URL para incluir el ID del modelo para el método de "ignorar" en la validación de unicidad
            fetch(`/caracteristicas/check-nombre?nombre=${encodeURIComponent(nombre)}&except_id=${modeloId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        this.classList.add('is-invalid');
                        nombreErrorSmall.textContent = 'Ya existe otro modelo con este nombre.';
                        nombreErrorSmall.style.display = 'block';
                    } else {
                        this.classList.add('is-valid');
                    }
                })
                .catch(error => {
                    console.error('Error al verificar el nombre:', error);
                    this.classList.add('is-invalid');
                    nombreErrorSmall.textContent = 'Error al verificar la disponibilidad del nombre.';
                    nombreErrorSmall.style.display = 'block';
                });
        }
    });
</script>
@endpush