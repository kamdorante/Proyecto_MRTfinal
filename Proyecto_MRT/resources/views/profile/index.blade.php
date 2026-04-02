@extends('layouts.app')

@section('title','Perfil')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')


<div class="container-fluid">
    <h1 class="mt-4 mb-4 text-center">Configurar perfil</h1>

    <div class="card">
        <div class="card-header">
            <p class="lead">Configure y personalize su perfil</p>
        </div>
          <form action="{{route('profile.update',['profile' => auth()->user() ])}}" method="POST">
                @method('PATCH')
                @csrf
        <div class="card-body">


                <div class="row g-4">
            
                <!--- name--->
                <div class="col-12">
                    <x-forms.input id="name"
                    required='true'
                    labelText='Nombre de usuario'
                    :defaultValue='auth()->user()->name' />
                </div>

                <!--- Email--->
                <div class="col-12">
                    <x-forms.input id="email"
                    required='true'
                    type='email'
                    labelText='Correo electronico'
                    :defaultValue='auth()->user()->email' />
                </div>

                <!--- Password--->
                <div class="col-12">
                    <x-forms.input id="password"
                    type='password'
                    labelText='Nueva contraseña'/>
                </div>


                </div>

            
        </div>
</div>
        <div class="card-footer">

          <div class="col text-center mt-4" >
          <input class="btn btn-success" type="submit" value="Guardar cambios">
                </div>

        </div>
    </form>

</div>
@endsection

@push('js')

@endpush