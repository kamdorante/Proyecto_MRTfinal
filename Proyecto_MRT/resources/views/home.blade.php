<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multirepuestos RT - Lo mejor en repuestos del mercado</title>
    <link rel="shortcut icon" href="{{ asset('template_home/img/Logo-removebg-preview.png') }}" type="image">
    <link rel="stylesheet" href="{{ asset('template_home/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <section class="home">
        <div class="home-box">
            <nav>
                <div class="logo bars">
                    <div class="bar">
                        {{-- Asegúrate de que esta URL sea correcta para tu ruta de inicio de Laravel --}}
                        <a href="{{ url('/') }}"><img src="{{ asset('template_home/img/Logo-removebg-preview.png') }}" alt="">
                        </a>
                        
                    </div>
                    
                </div>
                <div class="menu">
                    <div class="close">
                        <i class="fa fa-close"></i>
                    </div>
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/nosotros') }}">Nosotros</a></li> {{-- Esta ruta la crearemos luego --}}
                        <li><a href="{{ url('/productos') }}">Productos</a></li> {{-- Esta ruta la crearemos luego --}}
                        <li><a href="{{ url('/servicios') }}">Servicios</a></li> {{-- Esta ruta la crearemos luego --}}
                        <li><a href="{{ url('/contacto') }}">Contactanos</a></li> {{-- Esta ruta la crearemos luego --}}
                    </ul>
                </div>
                <div class="signup-login">
                    
                    <a href="http://127.0.0.1:8000/login">Iniciar sesión</a>
                </div>
            </nav>

            <div class="content">
                <h5>2021 CA</h5>
                <h1>¡Bienvenido a Multirepuestos RT!</h1>
                

                <div class="search">
                    <i class="fa fa-search"></i>
                    <input type="text" placeholder="ingresar lo que quieras bucar">
                    <button>Buscar</button>
                </div>
            </div>
        </div>
    </section>
    <section class="travel">
        <div class="container">
            <div class="box box1">
                <img src="{{ asset('template_home/img/planning.png') }}" alt="">
                <div class="content">
                    <h4>Productos de calidad asegurados</h4>
                    <p>Ofrecemos una amplia gama de productos de las marcas más reconocidas a nivel mundial. Cada artículo ha sido seleccionado cuidadosamente para garantizar la máxima calidad y rendimiento</p>
                </div>
            </div>
            <div class="box box2">
                <img src="{{ asset('template_home/img/map.png') }}" alt="">
                <div class="content">
                    <h4>Asesoria Garantizada</h4>
                    <p>Contamos con asesorias, calidad y confiabilidad de los productos que ofrecemos, con muy buen precio y asesoria gratuita a cualquier hora del dia.</p>
                </div>
            </div>
            <div class="box box3">
                <img src="{{ asset('template_home/img/trust.png') }}" alt="">
                <div class="content">
                    <h4>Buena atención asegurada</h4>
                    <p>Nos enorgullecemos de ofrecer un servicio de excelencia. Nuestro compromiso es brindarte una atención personalizada, rápida y eficiente. </p>
                </div>
            </div>
        </div>
    </section>
    <section class="destinations">
        
        <div class="container">
            <div class="container-box">
                <h2 class="heading">¿Quieres saber mas sobre nosotros?</h2>
                <div class="content">
                    <p>En Multirepuestos RT, encontrarás una amplia gama de repuestos para todas las marcas y modelos de vehículos. Trabajamos con las mejores marcas del mercado para ofrecerte productos de la más alta calidad y durabilidad. Nuestro compromiso es brindarte soluciones integrales para el mantenimiento y reparación de tu automóvil, llevamos 3 años trayendo los mejopres repuestos del mercado al alcance de tu mano.</p>
                    <a href="{{ url('/nosotros') }}">Ver mas <i class="fa fa-arrow-right"></i></a> {{-- Esta ruta la crearemos luego --}}
                </div>
            </div>
            <div class="gallery">
                <div class="box box1">
                    <img src="{{ asset('template_home/img/banner.jpeg') }}" alt="">
                    <div class="text">
                        
                    </div>
                </div>
                <div class="box box2">
                    <img src="{{ asset('template_home/img/foto5.jpeg') }}" alt="">
                    <div class="text">
                        
                    </div>
                </div>
                <div class="box box3">
                    <img src="{{ asset('template_home/img/foto7.jpeg') }}" alt="">
                    <div class="text">
                        
                    </div>
                </div>
                <div class="box box4">
                    <img src="{{ asset('template_home/img/foto1.jpeg') }}" alt="">
                    <div class="text">
                        
                    </div>
                </div>
                <div class="box box5">
                    <img src="{{ asset('template_home/img/foto1.jpeg') }}" alt="">
                    <div class="text">
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="featured">
        <div class="gallery">
            <div class="box box1">
                <div class="first-box">
                    
                    <h2 class="heading">¿Quieres conocer <br> 
                        nuestros productos?</h2>
                    <p>
                        Productos de calidad al alcanze de tu mano, renueva tu vehiculo con los mejores  repuestos del mercado. 
                    </p>             
    
                    <a href="{{ url('/productos') }}">Ver mas</a> {{-- Esta ruta la crearemos luego --}}
                    <div class="image">
                        
                    </div>
                </div>
            </div>
            <div class="box box2">
                <img src="{{ asset('template_home/img/bujias.jpeg') }}" alt="">
                <div class="content">
                    <h2>Bujias</h2>
                    <p>Marca DENSO</p>
                    <div class="review-and-idr">
                        
                        
                    </div>
                </div>
            </div>
            <div class="box box3">
                <img src="{{ asset('template_home/img/aceite.jpeg') }}" alt="">
                <div class="content">
                    <h2>Aceites</h2>
                    <p>Marca MEXLUB</p>
                    <div class="review-and-idr">
                        
                        
                    </div>
                </div>
            </div>
            <div class="box box4">
                <img src="{{ asset('template_home/img/aditivo gasolina.jpeg') }}" alt="">
                <div class="content">
                    <h2>Aditivo de Gasolina</h2>
                    <p>Marca MEXLUB</p>
                    <div class="review-and-idr">
                        
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="feedback">
        <div class="container">
            
            <h2 class="heading">Trabajamos con las mejores marcas del mercado</h2>
            <p class="paragraph">
                
            </p>
        </div>

        <div class="voices">
            <div class="voice box1">
                <div class="profile">
                    <img src="{{ asset('template_home/img/DENSO-Logo.png') }}" alt="">
                    <div class="detail">
                        <li>DENSO</li>
                        <li>Marca Registrada</li>
                    </div>
                </div>
                <p>Denso es una compañía multinacional japonesa cuyo negocio principal es la fabricación de componentes para la automoción.</p>
            </div>
            <div class="voice box2">
                <div class="profile">
                    <img src="{{ asset('template_home/img/scorpion-logo-removebg-preview.png') }}" alt="">
                    <div class="detail">
                        <li>SCORPIONS</li>
                        <li>Marca Registrada</li>
                    </div>
                </div>
                <p>Es una mayorista de repuestos como Luces y Barras Led Alarmas creada en Venezuela </p>
            </div>
            <div class="voice box3">
                <div class="profile">
                    <img src="{{ asset('template_home/img/bosh-logo-removebg-preview.png') }}" alt="">
                    <div class="detail">
                        <li>BOSH</li>
                        <li>Marca Registrada</li>
                    </div>
                </div>
                <p>Bosch o Robert Bosch GmbH es una compañía multinacional de ingeniería y tecnología con oficinas centrales en Stuttgart, Alemania. La compañía fue fundada por Robert Bosch en 1886.</p>
            </div>
            <div class="voice box4">
                <div class="profile">
                    <img src="{{ asset('template_home/img/hammer-logo.png') }}" alt="">
                    <div class="detail">
                        <li>HAMMER</li>
                        <li>Marca Registrada</li>
                    </div>
                    <img src="{{ asset('template_home/img/hammer-logo.png') }}" alt="">
                    <div class="detail">
                        <li>HAMMER</li>
                        <li>Marca Registrada</li>
                    </div>
                </div>
                <p>GRUPO HAMMER Creado en venezuela es una mayoristas a nivel Nacional de Faros y barras Led Accesorios Xtreme</p>
            </div>
            <div class="voice box5">
                <div class="profile">
                    <img src="{{ asset('template_home/img/gm-logo.png') }}" alt="">
                    <div class="detail">
                        <li>GM GENERALS MOTORS</li>
                        <li>Marca Registrada</li>
                    </div>
                </div>
                <p>General Motors Company es una compañía estadounidense que fabrica automóviles, camiones y motores. Fue fundada en 1908 con el nombre de General Motors Corporation y reestructurada a partir del año 2009 bajo su actual denominación.</p>
            </div>
            <div class="voice box6">
                <div class="profile">
                    <img src="{{ asset('template_home/img/acdelco-logo.png') }}" alt="">
                    <div class="detail">
                        <li>ACEDELCO</li>
                        <li>Marca Registrada</li>
                    </div>
                </div>
                <p>Tienda mayorista de venezuela-acarigua que venden autopartes, baterías y lubricantes para tu vehículo. .</p>
            </div>
        </div>
    </section>
    <section class="article">
        
        <h2 class="heading">¿Quieres conocer nuestros servicios?</h2>
        <div class="container">
            <div class="latest-article">
                <img src="{{ asset('template_home/img/foto7.jpeg') }}" alt="">
                <p></p>
                <h3>Ven y arregla tu carro con nosotros</h3>
                
            </div>
            <div class="more-article">
                <div class="box box1">
                    <div class="image">
                        <img src="{{ asset('template_home/img/limpienza 1.jpg') }}" alt="">
                    </div>
                    <div class="text">
                        <h3>Limpieza de Inyectores</h3>
                        
                    </div>
                </div>
                <div class="box box2">
                    <div class="image">
                        <img src="{{ asset('template_home/img/limpieza 2.jpg') }}" alt="">
                    </div>
                    <div class="text">
                        <h3>Revision de Scanner</h3>
                        
                    </div>
                </div>
                <div class="box box3">
                    <div class="image">
                        <img src="{{ asset('template_home/img/limpieza 3.jpg') }}" alt="">
                    </div>
                    <div class="text">
                        <h3>Limpieza delantera y entonacion mayor</h3>
                        
                    </div>
                </div>
                <div class="box box4">
                    <div class="image">
                        <img src="{{ asset('template_home/img/cambio de aceite 1.jpg') }}" alt="">
                    </div>
                    <div class="text">
                        <h3>Cambio de Aceite</h3>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer>
        <section class="footer">
            <div class="container">
                <div class="detail">
                    <h3>Multirepuestos RT</h3>
                    <p>Si quieres saber mas sobre nuestra tienda fisica o online, y comunicarte con nosotros</p>
                    <h5>Escribe aqui</h5>
                    <a href="#">Multirepuestos.rt@gmail.com</a>
                    <div class="social">
                        <a href="#"><i class="fa fa-linkedin-square"></i></a>
                        <a href="#"><i class="fa fa-facebook-square"></i></a>
                        <a href="#"><i class="fa fa-twitter-square"></i></a>
                    </div>
                </div>
                <div class="about-us">
                    <h4>Links</h4>
                    <li><a href="{{ url('/nosotros') }}">Nosotros</a></li> {{-- Esta ruta la crearemos luego --}}
                    <li><a href="{{ url('/productos') }}">Productos</a></li> {{-- Esta ruta la crearemos luego --}}
                    <li><a href="{{ url('/servicios') }}">Servicios</a></li> {{-- Esta ruta la crearemos luego --}}
                    <li><a href="{{ url('/contacto') }}">Contactanos</a></li> {{-- Esta ruta la crearemos luego --}}
                    
                </div>
                <div class="about-us">
                    <h4>contactanos por</h4>
                    <li><a href="#">Telefono</a></li>
                    <li><a href="#">Correo</a></li>
                    <li><a href="#">Horario</a></li>
                    <li><a href="#">Ubicacion</a></li>
                </div>
                <div class="about-us">
                    <h4>Links de marcas</h4>
                    <li><a href="#">DENSO</a></li>
                    <li><a href="#">ISAKA</a></li>
                    <li><a href="#">BOSH</li>
                    <li><a href="#">HAMMER</a></li>
                </div>
            </div>

            <div class="copyright">
                <div>
                    &copy;2024 - Multirepuestos RT 2021. CA
                </div>
                <div>
                    <a href="#">terminos y condiciones</a>
                    <a href="#">Politica de privacidad</a>
                </div>
            </div>
        </section>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js" integrity="sha512-EZI2cBcGPnmR89wTgVnN3602Yyi7muWo8y1B3a8WmIv1J9tYG+udH4LvmYjLiGp37yHB7FfaPBo8ly178m9g4Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js" integrity="sha512-OzC82YiH3UmMMs6Ydd9f2i7mS+UFL5f977iIoJ6oy07AJT+ePds9QOEtqXztSH29Nzua59fYS36knmMcv79GOg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('template_home/js/script.js') }}"></script>
</body>
</html>