@extends('layouts.app')

@section('title','Editar categoría')

@push('css')
<style>
    #descripcion {
        resize: none;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Categoría</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('categorias.index')}}">Categorías</a></li>
        <li class="breadcrumb-item active">Editar categoría</li>
    </ol>

    <x-forms.template :action="route('categorias.update',['categoria'=>$categoria])" method="post" patch="true">
        <div class="row g-4">

            <div class="col-md-6">
            <x-forms.input id="nombre" :defaultValue="$categoria->caracteristica->nombre" required="true" />
            </div>

            <div class="col-12">
            <x-forms.textarea id="descripcion" :defaultValue="$categoria->caracteristica->descripcion" />
            </div>

        </div>

        <x-slot name='footer'>
            <button type="submit" class="btn btn-dark">Actualizar</button>
            <button type="reset" class="btn btn-secondary">Reiniciar</button>
        </x-slot>

    </x-forms.template>


</div>
@endsection

@push('js')

@endpush