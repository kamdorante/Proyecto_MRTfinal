<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - Multirepuestos RT</title>
    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('template_home/img/Logo-removebg-preview.png') }}" type="image">
    {{-- Remixicon CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet" />
    {{-- Custom CSS for Nosotros --}}
    <link rel="stylesheet" href="{{ asset('template_home/css/nosotros.css') }}">
    {{-- Font Awesome (v4.7 and v5) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" integrity="sha512-+4zCK9k+qNFUR5X+cKL9EIR+ZOhtIloNl9GIKS57V1MyNsYpYcUrUeQc9vNfzsWfV28IaLL3i96P9sdNyeRssA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <section class="home">
        <div class="home-box">
            <nav>
                <div class="logo bars">
                    <div class="bar">
                        <a href="{{ route('multirepuestos.home') }}"><img src="{{ asset('template_home/img/Logo-removebg-preview.png') }}" alt="Logo Multirepuestos RT"></a>
                    </div>
                </div>
                <div class="menu">
                    <div class="close">
                        <i class="fa fa-close"></i>
                    </div>
                    <ul>
                        <li><a href="{{ route('multirepuestos.home') }}">Home</a></li>
                        <li><a href="{{ route('nosotros') }}">Nosotros</a></li>
                        <li><a href="{{ route('productos') }}">Productos</a></li>
                        <li><a href="{{ route('servicios') }}">Servicios</a></li>
                        <li><a href="{{ route('contacto') }}">Contáctanos</a></li>
                    </ul>
                </div>
                <div class="signup-login">
                    {{-- Usa la ruta con nombre para el login --}}
                    <a href="{{ route('login.index') }}">Iniciar sesión</a>
                </div>
            </nav>

            <section class="contact-section">
                <div class="contact-bg">
                    <h3>Multirepuestos RT</h3>
                    <h2>Nosotros</h2>
                    <div class="line">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                    <p class="text"></p>
                </div>

                <div class="about">
                    <div class="inner-section">
                        <h1>Conócenos</h1>
                        <p class="text">
                            El negocio de MULTIREPUESTOS RT 2021 C.A RIF: J-50103113-4 fue constituido el 15 de abril del 2021, Los fundadores son ROYBER JOSE TOVAR MENDOZA y FERDINAND RAMON TOVAR GONZALES. ¿Qué nos hace diferente de la competencia? Que somos un negocio con precios competitivos y accesibles al cliente, lo cual se adaptan a la situación del país. Ofreciendo servicios de limpieza de inyectores, servicio de escáner, mantenimiento preventivo y cambios de lubricantes. La visión del negocio es ser uno de los principales proveedores de repuestos, accesorios y servicios en la localidad y seguir avanzando para ofrecer servicios de ventas de baterías, cauchos y servicios de alineación y crear franquicias en todo el estado, para poder abastecer toda la demanda de repuestos y servicios.
                        </p>
                    </div>
                </div>

                <div class="contact-footer">
                    <h3>Síguenos en nuestras redes sociales</h3>
                    <div class="social-links">
                        <a href="#" class="fab fa-facebook-f"></a>
                        <a href="#" class="fab fa-twitter"></a>
                        <a href="#" class="fab fa-instagram"></a>
                        <a href="#" class="fab fa-linkedin"></a>
                        <a href="#" class="fab fa-youtube"></a>
                    </div>
                </div>
            </section>
        </div>
    </section>
</body>
</html>