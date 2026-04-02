<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multirepuestos RT - Lo mejor en repuestos del mercado</title>
    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('template_home/img/Logo-removebg-preview.png') }}" type="image/png">
    {{-- Custom CSS for Productos --}}
    <link rel="stylesheet" href="{{ asset('template_home/css/producto.css') }}">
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
                    <h2>Productos</h2>
                    <div class="line">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                    <p class="text">Los productos son mucho mas que solo objetos; son experiencias, Al elegir un producto, los consumidores buscan no solo funcionalidad sino tambien calidad, es por eso que en nuestra tienda vendemos productos de la mas alta calidad de la mano de las mejores marcas del mercado.</p>
                </div>

                <div class="slider">
                    <div class="slide-track">
                        <div class="slide">
                            <img src="{{ asset('template_home/img/DENSO-Logo.png') }}" alt="DENSO Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/acdelco-logo.png') }}" alt="ACDelco Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/scorpion-logo-removebg-preview.png') }}" alt="Scorpion Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/gm-logo.png') }}" alt="GM Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/hammer-logo.png') }}" alt="Hammer Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/mitsuba-logo.png') }}" alt="Mitsuba Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/isaka-logo.png') }}" alt="Isaka Logo">
                        </div>

                        <div class="slide">
                            <img src="{{ asset('template_home/img/DENSO-Logo.png') }}" alt="DENSO Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/acdelco-logo.png') }}" alt="ACDelco Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/scorpion-logo-removebg-preview.png') }}" alt="Scorpion Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/gm-logo.png') }}" alt="GM Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/hammer-logo.png') }}" alt="Hammer Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/mitsuba-logo.png') }}" alt="Mitsuba Logo">
                        </div>
                        <div class="slide">
                            <img src="{{ asset('template_home/img/isaka-logo.png') }}" alt="Isaka Logo">
                        </div>
                    </div>
                </div>

                <div class="carousel">
                    <div class="list">
                        <div class="item">
                            <img src="{{ asset('template_home/img/bujias-removebg-preview.png') }}" alt="Bujías">
                            <div class="introduce">
                                <div class="title">Productos</div>
                                <div class="topic">Bujias</div>
                                <div class="des">
                                    La bujía, esa pequeña pieza de metal y cerámica, es el detonante de la potencia de un motor. Al generar la chispa que enciende la mezcla de aire y combustible,
                                </div>
                                <button class="seeMore">Ver mas &#8599</button>
                            </div>
                            <div class="detail">
                                <div class="title">Bujias</div>
                                <div class="des">
                                    La bujía, esa pequeña pieza de metal y cerámica, es el detonante de la potencia de un motor. Al generar la chispa que enciende la mezcla de aire y combustible, la bujía se convierte en el corazón del sistema de ignición. Su diseño y materiales deben resistir altas temperaturas y presiones, garantizando una vida útil prolongada y un funcionamiento confiable en las condiciones más exigentes.
                                </div>
                                <div class="specifications">
                                    <div>
                                        <p>Marca</p>
                                        <p>Denso</p>
                                    </div>
                                    <div>
                                        <p>Linea</p>
                                        <p>Standar</p>
                                    </div>
                                    <div>
                                        <p>Modelo</p>
                                        <p>4549</p>
                                    </div>
                                    <div>
                                        <p>Numero de pieza</p>
                                        <p>CR7HSA</p>
                                    </div>
                                    <div>
                                        <p>Precio</p>
                                        <p>3$</p>
                                    </div>
                                </div>
                                <div class="checkout">
                                </div>
                            </div>
                        </div>

                        <div class="item">
                            <img src="{{ asset('template_home/img/pila-removebg-preview (1).png') }}" alt="Bomba de Gasolina">
                            <div class="introduce">
                                <div class="title">Producto</div>
                                <div class="topic">Bomba de Gasolina</div>
                                <div class="des">
                                    La bomba de gasolina es un componente esencial del sistema de combustible de un vehículo. Su función principal es extraer la gasolina del tanque
                                </div>
                                <button class="seeMore">Ver mas &#8599</button>
                            </div>
                            <div class="detail">
                                <div class="title">Bomba de Gasolina</div>
                                <div class="des">
                                    La bomba de gasolina es un componente esencial del sistema de combustible de un vehículo. Su función principal es extraer la gasolina del tanque y suministrarla a presión al motor, a través de los inyectores o del carburador.
                                    Es una pieza fundamental del sistema de combustible de un vehículo. Su correcto funcionamiento es esencial para garantizar un rendimiento óptimo del motor.
                                </div>
                                <div class="specifications">
                                    <div>
                                        <p>Marca</p>
                                        <p>Bosch</p>
                                    </div>
                                    <div>
                                        <p>Tipo</p>
                                        <p>Electrica</p>
                                    </div>
                                    <div>
                                        <p>Numero de pieza</p>
                                        <p>8012</p>
                                    </div>
                                    <div>
                                        <p>Combustible</p>
                                        <p>Gasolina</p>
                                    </div>
                                    <div>
                                        <p>Precio</p>
                                        <p>9$</p>
                                    </div>
                                </div>
                                <div class="checkout">
                                </div>
                            </div>
                        </div>

                        <div class="item">
                            <img src="{{ asset('template_home/img/aceite2-removebg-preview.png') }}" alt="Aceite de Motor">
                            <div class="introduce">
                                <div class="title">Producto</div>
                                <div class="topic">Aceite de Motor</div>
                                <div class="des">
                                    El aceite de motor es un fluido esencial para el correcto funcionamiento de cualquier vehículo con motor de combustión interna. Actúa como una especie de "sangre" para el motor,
                                </div>
                                <button class="seeMore">Ver mas &#8599</button>
                            </div>
                            <div class="detail">
                                <div class="title">Aceite de Motor</div>
                                <div class="des">
                                    El aceite de motor es un fluido esencial para el correcto funcionamiento de cualquier vehículo con motor de combustión interna. Actúa como una especie de "sangre" para el motor, cumpliendo diversas funciones vitales.
                                    Es un componente esencial para el cuidado y mantenimiento de tu vehículo. Elegir el aceite adecuado y realizar los cambios de aceite de forma regular te permitirá prolongar la vida útil de tu motor y evitar costosas reparaciones.
                                </div>
                                <div class="specifications">
                                    <div>
                                        <p>Marca</p>
                                        <p>Shell</p>
                                    </div>
                                    <div>
                                        <p>linea</p>
                                        <p>helix HX7</p>
                                    </div>
                                    <div>
                                        <p>Grado de Viscosidad</p>
                                        <p>10w40= 15w40</p>
                                    </div>
                                    <div>
                                        <p>Volumen de la unidad</p>
                                        <p>1L</p>
                                    </div>
                                    <div>
                                        <p>Precio</p>
                                        <p>12$</p>
                                    </div>
                                </div>
                                <div class="checkout">
                                </div>
                            </div>
                        </div>

                        <div class="item">
                            <img src="{{ asset('template_home/img/filtro2-removebg-preview.png') }}" alt="Filtro de Gasolina">
                            <div class="introduce">
                                <div class="title">Producto</div>
                                <div class="topic">Filtro de gasolina</div>
                                <div class="des">
                                    Un filtro de gasolina es un componente esencial en el sistema de combustible de un vehículo. Su función principal es filtrar las impurezas que pueden encontrarse en el combustible,
                                </div>
                                <button class="seeMore">Ver mas &#8599</button>
                            </div>
                            <div class="detail">
                                <div class="title">Filtro de Gasolina</div>
                                <div class="des">
                                    Un filtro de gasolina es un componente esencial en el sistema de combustible de un vehículo. Su función principal es filtrar las impurezas que pueden encontrarse en el combustible, como óxido, partículas de suciedad, agua o residuos de la producción.
                                    sirve para proteger el motor, mejorar el rendimiento y aumentar la vida util del motor, el filtro de gasolina es una pieza fundamental para mantener el motor de tu vehículo en óptimas condiciones. Al garantizar la limpieza del combustible, contribuye a un funcionamiento eficiente y prolonga la vida útil de tu vehículo
                                </div>
                                <div class="specifications">
                                    <div>
                                        <p>Marca</p>
                                        <p>Bosch</p>
                                    </div>
                                    <div>
                                        <p>Numero de pieza</p>
                                        <p>8012</p>
                                    </div>
                                    <div>
                                        <p>Tipo</p>
                                        <p>Electrica</p>
                                    </div>
                                    <div>
                                        <p>Tipo de combustible</p>
                                        <p>Gasolina</p>
                                    </div>
                                    <div>
                                        <p>Precio</p>
                                        <p>9$</p>
                                    </div>
                                </div>
                                <div class="checkout">
                                </div>
                            </div>
                        </div>

                        <div class="item">
                            <img src="{{ asset('template_home/img/rolinera-removebg-preview (1).png') }}" alt="Rolinera">
                            <div class="introduce">
                                <div class="title">Producto</div>
                                <div class="topic">Rolinera</div>
                                <div class="des">
                                    Una rolinera de carro, también conocida como rodamiento de rueda, es un componente esencial de cualquier vehículo. Su función principal es permitir que las ruedas giren suavemente sobre el eje.
                                </div>
                                <button class="seeMore">Ver mas &#8599</button>
                            </div>
                            <div class="detail">
                                <div class="title">Rolinera</div>
                                <div class="des">
                                    Una rolinera de carro, también conocida como rodamiento de rueda, es un componente esencial de cualquier vehículo. Su función principal es permitir que las ruedas giren suavemente sobre el eje, reduciendo al mínimo la fricción y soportando las cargas que se generan durante la conducción
                                    las rolineras de carro son componentes fundamentales para el correcto funcionamiento de un vehículo. Su buen estado es esencial para garantizar la seguridad, la comodidad y el rendimiento del mismo.
                                </div>
                                <div class="specifications">
                                    <div>
                                        <p>Marca</p>
                                        <p>Maxxun</p>
                                    </div>
                                    <div>
                                        <p>Numero de pieza</p>
                                        <p>516008</p>
                                    </div>
                                    <div>
                                        <p>Tipo de montaje</p>
                                        <p>Trasero</p>
                                    </div>
                                    <div>
                                        <p>Año</p>
                                        <p>2002-2011</p>
                                    </div>
                                    <div>
                                        <p>Precio</p>
                                        <p>15$</p>
                                    </div>
                                </div>
                                <div class="checkout">

                                </div>
                            </div>
                        </div>

                        <div class="item">
                            <img src="{{ asset('template_home/img/kit-removebg-preview.png') }}" alt="Kit de Tiempo">
                            <div class="introduce">
                                <div class="title">Producto</div>
                                <div class="topic">Kit de Tiempo</div>
                                <div class="des">
                                    Un kit de tiempo es un conjunto de componentes que trabajan en conjunto para sincronizar el movimiento de varias partes fundamentales del motor de un vehículo. Su principal función es asegurar que las válvulas se abran y cierren en el momento preciso
                                </div>
                                <button class="seeMore">Ver mas &#8599</button>
                            </div>
                            <div class="detail">
                                <div class="title">Kit de tiempo</div>
                                <div class="des">
                                    Un kit de tiempo es un conjunto de componentes que trabajan en conjunto para sincronizar el movimiento de varias partes fundamentales del motor de un vehículo. Su principal función es asegurar que las válvulas se abran y cierren en el momento preciso para permitir la entrada de la mezcla de aire y combustible y la salida de los gases de combustión.
                                    este incluye correa o cadena de distribucion, tensores, poleas,Guias y sello de aceite.el kit de tiempo es un componente vital del motor de un vehículo. Su correcto funcionamiento es esencial para garantizar la durabilidad y el rendimiento del motor. Por ello, es fundamental seguir las recomendaciones del fabricante y cambiar el kit de tiempo cuando sea necesario.
                                </div>
                                <div class="specifications">
                                    <div>
                                        <p>Marca</p>
                                        <p>Gates Power Grip- Mitsuba</p>
                                    </div>
                                    <div>
                                        <p>Modelo</p>
                                        <p>Correa gates 103 dientes 103RU25</p>
                                    </div>
                                    <div>
                                        <p>Numero de pieza</p>
                                        <p>12810</p>
                                    </div>
                                    <div>
                                        <p>Marca del tensor</p>
                                        <p>Mitsuba</p>
                                    </div>
                                    <div>
                                        <p>Precio</p>
                                        <p>50$</p>
                                    </div>
                                </div>
                                <div class="checkout">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="arrows">
                        <button id="prev"><</button>
                        <button id="next">></button>
                        <button id="back">Volver  &#8599</button>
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

            {{-- Custom JS for Productos --}}
            <script src="{{ asset('template_home/js/app.js') }}"></script>
        </div>
    </section>
</body>
</html>