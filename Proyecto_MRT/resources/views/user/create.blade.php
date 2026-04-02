@extends('layouts.app')

@section('title','Crear usuario')

@push('css')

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
    <h1 class="mt-4 text-center">Crear Usuario</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('users.index')}}">Usuarios</a></li>
        <li class="breadcrumb-item active">Crear Usuario</li>
    </ol>

    <p class="text-muted mb-3"><i class="fas fa-info-circle me-1"></i>Todos los campos que contengan <span class="text-danger">*</span> son obligatorios</p>
    <div class="card text-bg-light">
        <form action="{{ route('users.store') }}" method="post">
            @csrf
            <div class="card-header">
                <p class="">Nota: Los usuarios son los que pueden ingresar al sistema</p>
            </div>
            <div class="card-body">

             <!---Empleado---->
                <div class="row mb-4">
                    <label for="empleado_id" class="col-lg-2 col-form-label"><span class="text-danger">*</span>
                        Empleado:</label>
                    <div class="col-lg-4">
                        <select name="empleado_id" id="empleado_id" 
                        class="form-select">
                        <option value="" selected disabled>Seleccione:</option>
                        @foreach ($empleados as $item)
                        <option value="{{$item->id}}">
                            {{old('empleado_id') == $item->id ? 'selected': '' }}
                            {{$item->razon_social }}
                        </option>
                            
                        @endforeach
                    
                    
                    </select>
                    </div>
                </div>

                <!---Nombre---->
                <div class="row mb-4">
                    <label for="name" class="col-lg-2 col-form-label"><span class="text-danger">*</span>Nombres:</label>
                    <div class="col-lg-4">
                        <input autocomplete="off" type="text" name="name" id="name" class="form-control" value="{{old('name')}}" aria-labelledby="nameHelpBlock">
                    </div>
                    <div class="col-lg-4">
                        <div class="form-text" id="nameHelpBlock">
                            Escriba un solo nombre
                        </div>
                    </div>
                    <div class="col-lg-2">
                        @error('name')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                </div>

                <!---Email---->
                <div class="row mb-4">
                    <label for="email" class="col-lg-2 col-form-label"><span class="text-danger">*</span>Email:</label>
                    <div class="col-lg-4">
                        <input autocomplete="off" type="email" name="email" id="email" class="form-control" value="{{old('email')}}" aria-labelledby="emailHelpBlock">
                    </div>
                    <div class="col-lg-4">
                        <div class="form-text" id="emailHelpBlock">
                            Dirección de correo eléctronico
                        </div>
                    </div>
                    <div class="col-lg-2">
                        @error('email')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                </div>

                <!---Password---->
                <div class="row mb-4">
                    <label for="password" class="col-lg-2 col-form-label"><span class="text-danger">*</span>Contraseña:</label>
                    <div class="col-lg-4">
                        <input type="password" name="password" id="password" class="form-control" aria-labelledby="passwordHelpBlock">
                        <div class="form-text">
                            Debe contener al menos una letra mayúscula, un número, un carácter especial y tener 8 dígitos.
                        </div>
                        <div id="password-requisitos" class="form-text">
                            <span id="mayuscula-ok" class="text-danger">✓</span> <small>Mayúscula</small><br>
                            <span id="numero-ok" class="text-danger">✓</span> <small>Número</small><br>
                            <span id="especial-ok" class="text-danger">✓</span> <small>Carácter especial</small><br>
                            <span id="longitud-ok" class="text-danger">✓</span> <small>8 dígitos</small>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-text" id="passwordHelpBlock">
                            Escriba una constraseña segura. Debe incluir números.
                        </div>
                    </div>
                    <div class="col-lg-2">
                        @error('password')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                </div>

                <!---Confirm_Password---->
                <div class="row mb-4">
                    <label for="password_confirm" class="col-lg-2 col-form-label"><span class="text-danger">*</span>Confirmar:</label>
                    <div class="col-lg-4">
                        <input type="password" name="password_confirm" id="password_confirm" class="form-control" aria-labelledby="passwordConfirmHelpBlock">
                        <div id="password-confirm-mensaje" class="form-text">
                            Las contraseñas no coinciden.
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-text" id="passwordConfirmHelpBlock">
                            Vuelva a escribir su contraseña.
                        </div>
                    </div>
                    <div class="col-lg-2">
                        @error('password_confirm')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                </div>


                <!---Roles---->
                <div class="row mb-4">
                    <label for="role" class="col-lg-2 col-form-label"><span class="text-danger">*</span>Rol:</label>
                    <div class="col-lg-4">
                        <select name="role" id="role" class="form-select" aria-labelledby="rolHelpBlock">
                            <option value="" selected disabled>Seleccione:</option>
                            @foreach ($roles as $item)
                            <option value="{{$item->name}}" @selected(old('role')==$item->name)>{{$item->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-text" id="rolHelpBlock">
                            Escoja un rol para el usuario.
                        </div>
                    </div>
                    <div class="col-lg-2">
                        @error('role')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                </div>

            </div>
            <div class="card-footer text-center">
                <button type="submit" class="btn btn-dark">Guardar</button>
            </div>
        </form>
    </div>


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
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Ayuda para Crear Usuario</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Este formulario te permite crear un nuevo **usuario** que podrá acceder al sistema.</p>
                    <ul>
                        <li>El campo **"Empleado"** te permite asociar el usuario a un empleado existente.</li>
                        <li>El campo **"Nombres"** es para el nombre de usuario que se usará para iniciar sesión.</li>
                        <li>El campo **"Email"** es la dirección de correo electrónico del usuario.</li>
                        <li>Los campos **"Contraseña"** y **"Confirmar"** son para establecer y verificar la contraseña del usuario. Asegúrate de que la contraseña cumpla con los requisitos de seguridad.</li>
                        <li>El campo **"Rol"** te permite asignar un nivel de acceso y permisos al usuario dentro del sistema.</li>
                        <li>Una vez que hayas completado todos los campos, haz clic en el botón **"Guardar"** para crear el usuario.</li>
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
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const passwordConfirmInput = document.getElementById('password_confirm');
    const requisitosDiv = document.getElementById('password-requisitos');
    const mayusculaOk = document.getElementById('mayuscula-ok');
    const numeroOk = document.getElementById('numero-ok');
    const especialOk = document.getElementById('especial-ok');
    const longitudOk = document.getElementById('longitud-ok');
    const confirmMensaje = document.getElementById('password-confirm-mensaje');

    // Ocultar el mensaje de no coincidencia al inicio
    confirmMensaje.style.display = 'none';

    passwordInput.addEventListener('input', validarContraseña);
    passwordConfirmInput.addEventListener('input', validarConfirmacionContraseña);

    function validarContraseña() {
        const password = passwordInput.value;
        const cumpleLongitud = password.length >= 8;
        const tieneMayuscula = /[A-Z]/.test(password);
        const tieneNumero = /[0-9]/.test(password);
        const tieneEspecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);

        // Actualizar visualmente los requisitos
        actualizarRequisito(mayusculaOk, tieneMayuscula);
        actualizarRequisito(numeroOk, tieneNumero);
        actualizarRequisito(especialOk, tieneEspecial);
        actualizarRequisito(longitudOk, cumpleLongitud);

        let seguridad = 0;
        if (cumpleLongitud) seguridad++;
        if (tieneMayuscula) seguridad++;
        if (tieneNumero) seguridad++;
        if (tieneEspecial) seguridad++;

        if (cumpleLongitud && tieneMayuscula && tieneNumero && tieneEspecial) {
            passwordInput.classList.remove('is-invalid', 'is-warning');
            passwordInput.classList.add('is-valid');
        } else if (seguridad >= 3 && cumpleLongitud) {
            passwordInput.classList.remove('is-invalid', 'is-valid');
            passwordInput.classList.add('is-warning');
        } else {
            passwordInput.classList.remove('is-valid', 'is-warning');
            passwordInput.classList.add('is-invalid');
        }

        // También validamos la confirmación al cambiar la contraseña
        validarConfirmacionContraseña();
    }

    function actualizarRequisito(elemento, cumple) {
        if (cumple) {
            elemento.classList.remove('text-danger');
            elemento.classList.add('text-success');
            elemento.textContent = '✓';
        } else {
            elemento.classList.remove('text-success');
            elemento.classList.add('text-danger');
            elemento.textContent = '✓';
        }
    }

    function validarConfirmacionContraseña() {
        const password = passwordInput.value;
        const passwordConfirm = passwordConfirmInput.value;

        if (passwordConfirm === "") {
            confirmMensaje.style.display = 'none';
            passwordConfirmInput.classList.remove('is-valid', 'is-invalid');
            return;
        }

        if (password === passwordConfirm) {
            confirmMensaje.style.display = 'none';
            passwordConfirmInput.classList.remove('is-invalid');
            passwordConfirmInput.classList.add('is-valid');
        } else {
            confirmMensaje.style.display = 'block';
            passwordConfirmInput.classList.remove('is-valid');
            passwordConfirmInput.classList.add('is-invalid');
        }
    }
});
</script>
@endpush