<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Inicio de sesión del sistema de ventas de repuestos" />
    <meta name="author" content="SakCode" />
    <title>Multirepuestos RT - Iniciar Sesión</title>
    <link rel="icon" href="https://via.placeholder.com/32x32/FF0000/000000?text=R" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        body {
            background: linear-gradient(to right, #1a1a1a, #0a0a0a); /* Degradado oscuro para el fondo general */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            background-color: #ffffff; /* **Fondo blanco para la tarjeta** */
            border-radius: 1rem;
            border: 1px solid #e0e0e0; /* Borde sutil gris claro */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); /* Sombra para resaltar */
            max-width: 450px;
            width: 90%; /* Ajuste responsivo */
            padding: 2.5rem;
            color: #333333; /* **Texto oscuro para la tarjeta** */
        }

        .login-card .card-header {
            background-color: transparent;
            border-bottom: none;
            padding-bottom: 1.5rem;
            text-align: center;
        }

        .login-card .card-header h3 {
            color: #cc0000; /* **Rojo más oscuro para el título** */
            font-weight: 700;
            font-size: 2.2rem;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .login-card .card-header p {
            color: #666666; /* **Gris oscuro para el subtítulo** */
            font-size: 1rem;
            margin-top: 0;
        }

        .form-floating label {
            color: #999999; /* **Color de las etiquetas flotantes más oscuro** */
        }

        .form-control {
            background-color: #f8f8f8; /* Fondo ligeramente gris para los inputs */
            border: 1px solid #cccccc; /* Borde visible */
            color: #333333; /* Texto oscuro en los inputs */
            padding: 1rem 0.75rem;
            transition: border-color 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .form-control:focus {
            background-color: #ffffff; /* Blanco al enfocar */
            border-color: #ff3333; /* **Borde rojo al enfocar** */
            box-shadow: 0 0 0 0.25rem rgba(255, 51, 51, 0.25); /* Sombra roja suave al enfocar */
            color: #333333;
        }

        .form-control::placeholder {
            color: #aaaaaa; /* Color del placeholder más oscuro */
        }

        .btn-primary {
            background-color: #ff3333; /* Rojo brillante para el botón principal */
            border-color: #ff3333;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            transition: background-color 0.3s ease-in-out, border-color 0.3s ease-in-out, transform 0.2s ease-in-out;
            width: 100%;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            color: #ffffff; /* **Texto blanco en el botón** */
        }

        .btn-primary:hover {
            background-color: #e60000; /* Rojo más oscuro al pasar el ratón */
            border-color: #e60000;
            transform: translateY(-2px);
        }

        .btn-primary:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 51, 51, 0.5);
        }

        .alert-danger {
            background-color: #ffe6e6; /* **Fondo rojo claro para alertas de error** */
            border-color: #ffcccc;
            color: #cc0000; /* **Texto rojo oscuro para alertas** */
        }

        .alert-danger .btn-close {
            filter: none; /* **Quitar el filtro para que el ícono sea oscuro en fondo claro** */
        }

        .text-muted {
            color: #999999 !important; /* Color más oscuro para el texto del footer */
        }

        .login-footer {
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid #f0f0f0; /* Borde superior sutil */
        }

        .login-footer a {
            color: #ff6666; /* Rojo más claro para los enlaces del footer */
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #e60000; /* Rojo más oscuro al pasar el ratón */
            text-decoration: underline;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .login-card {
                padding: 1.5rem;
            }
            .login-card .card-header h3 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="card-header">
            <h3><i class="fas fa-tools me-2"></i>Inicio de sesión Multirepuestos RT 2021 C.A</h3>
            <p>Ingresa tus datos para continuar</p>
        </div>
        <div class="card-body">
            @if ($errors->any())
            @foreach ($errors->all() as $item)
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{$item}}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endforeach
            @endif
            <form action="{{ route ('login.login') }}" method="post">
                @csrf
                <div class="form-floating mb-4">
                    <input autofocus autocomplete="off" value="invitado@gmail.com" class="form-control" name="email" id="inputEmail" type="email" placeholder="nombre@ejemplo.com" />
                    <label for="inputEmail">Correo electrónico</label>
                </div>
                <div class="form-floating mb-4">
                    <input class="form-control" name="password" value="12345678" id="inputPassword" type="password" placeholder="Contraseña" />
                    <label for="inputPassword">Contraseña</label>
                </div>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                    </button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center login-footer">
            <div class="small">
                <div class="text-muted">Copyright &copy; Multirepuestos RT 2021 C.A {{ date('Y') }}</div>
                <div>
                    <a href="#">Política de Privacidad</a>
                    &middot;
                    <a href="#">Términos y Condiciones</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>

</html>