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
    <link rel="stylesheet" href="{{ asset('template_home/css/contacto.css') }}">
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

            
            <section class = "contact-section">
                <div class = "contact-bg">
                  <h3>Multirepuestos RT</h3>
                  <h2>Contactanos</h2>
                  <div class = "line">
                    <div></div>
                    <div></div>
                    <div></div>
                  </div>
                  <p class = "text">¿Tienes preguntas sobre nuestros productos o servicios? ¡Escríbenos! y siguenos en cualquiera de nuestras redes sociales, estaremos encantados de atenderte, Ya sea para una consulta, una sugerencia o simplemente para saludar, ¡nos encanta saber de ti!"</p>
                </div>
          
          
                <div class = "contact-body">
                  <div class = "contact-info">
                    <div>
                      <span><i class = "fas fa-mobile-alt"></i></span>
                      <span>Telefono</span>
                      <span class = "text">04145707636</span>
                    </div>
                    <div>
                      <span><i class = "fas fa-envelope-open"></i></span>
                      <span>Correo</span>
                      <span class = "text">Multirepuestos.rt@gmail.com</span>
                    </div>
                    <div>
                      <span><i class = "fas fa-map-marker-alt"></i></span>
                      <span>Ubicacion</span>
                      <span class = "text">Avenida circunvalación sur

                        barrio chaguaramos II
                        
                        local 05</span>
                    </div>
                    <div>
                      <span><i class = "fas fa-clock"></i></span>
                      <span>Horario</span>
                      <span class = "text">Lunes-Viernes(9:00 AM a 5:00 PM)</span>
                    </div>
                  </div>
          
                 
                <div class = "map">
                  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3934.687953091468!2d-69.19976682492758!3d9.535816080849726!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e7dc1477bda44df%3A0x88ac9f8134accc2!2sMultirepuestos%20r.t%202021!5e0!3m2!1ses!2sve!4v1729651223917!5m2!1ses!2sve" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
          
                <div class = "contact-footer">
                  <h3>Siguenos en nuestras redes sociales</h3>
                  <div class = "social-links">
                    <a href = "#" class = "fab fa-facebook-f"></a>
                    <a href = "#" class = "fab fa-twitter"></a>
                    <a href = "#" class = "fab fa-instagram"></a>
                    <a href = "#" class = "fab fa-linkedin"></a>
                    <a href = "#" class = "fab fa-youtube"></a>
                  </div>
                </div>
              </section>
          
              
          
            </body>
          </html>