<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - Multirepuestos RT</title>
    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('template_home/img/Logo-removebg-preview.png') }}" type="image">
    {{-- Remixicon CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet" />
    {{-- Custom CSS for Nosotros --}}
    <link rel="stylesheet" href="{{ asset('template_home/css/sevicios.css') }}">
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
                  <h2>Servicios</h2>
                  <div class = "line">
                    <div></div>
                    <div></div>
                    <div></div>
                  </div>
                  <p class = "text">En Multirepuestos RT, ofrecemos una amplia gama de servicios diseñados para satisfacer tus necesidades. Desde Servicio de Limpieza de Inyectores hasta Servicio de papel ahumado, nuestro equipo de expertos se dedica a brindarte soluciones personalizadas y de alta calidad. Con años de experiencia en la industria, nos comprometemos a superar tus expectativas y ayudarte a alcanzar tus objetivos.</p>
                </div>



               
                <div class="services-box">
           
                    <div class="box">
                           <div class="ser-box">
                              <div class="icon">
                                  <img src="template_home/img/setting.png">
                              </div>
                              <h4>Limpieza de Inyectores</h4>
                              <p>Cuando el motor está en funcionamiento, los inyectores van acumulando ciertos residuos de impurezas del combustible, barniz y carbón, los cuales afectan la efectividad de los inyectores ya que obstruyen la correcta distribución del combustible. Es por esto que se debe realizar una limpieza de inyectores cada determinado tiempo. 
                                La forma más optima para hacer una limpieza de inyectores es utilizando equipos especializados, y en nuestro negocio ofrecemos este servicio al mejor precio.</p>
                           </div>
                    </div>
         
                    <div class="box">
                         <div class="ser-box">
                            <div class="icon">
                                <img src="template_home/img/speed.png">
                            </div>
                            <h4>Papel Ahumado</h4>
                            <p>Privacidad y rechazo de calor, tienen una funcionalidad visual dinámica. Es decir, se perciben más oscuras desde fuera del auto o ventana y más claro desde adentro. Esto mejora la experiencia de conducción, la hace más segura y mantiene un alto nivel de privacidad.
                                Es un polarizado de alto rendimiento. Tiene una alta resistencia Termo-Lumínica, lo que le permite reducir el calor hasta 5 veces más que un polarizado convencional, filtra rayos UV hasta un 90%</p>
                         </div>
                    </div>
         
                   <div class="box">
                     <div class="ser-box">
                        <div class="icon">
                            <img src="template_home/img/protect.png">
                        </div>
                        <h4>Scanner</h4>
                        <p>Realizar un escaneo de tu vehículo es esencial para prevenir problemas en el futuro y detectar posibles fallas en áreas críticas del automóvil, como el sistema de frenos, el motor. Si posees un vehículo con sistemas electrónicos avanzados, un escaneo puede detectar problemas en componentes electrónicos que pueden afectar el rendimiento y la seguridad. Llevar tu vehículo a un taller especializado para realizar un escaneo es una medida preventiva clave para mantener su buen estado y prolongar su vida útil.</p>
                     </div>
                   </div>
         
                   <div class="box">
                     <div class="ser-box">
                        <div class="icon">
                            <img src="template_home/img/backup.png">
                        </div>
                        <h4>Limpieza delantera y entonacion</h4>
                        <p> De una afinación mayor del motor es el de recuperar o mantener el desempeño y la eficiencia original del vehículo; esto se logra mediante el reemplazo de partes que por su uso normal se desgastan, se contaminan o pierden la efectividad en su funcionamiento.

                            Señales de que el auto necesita afinación:
                            
                            > Pérdida de potencia. 
                            > El humo del escape comienza a ser negro.
                            > Aumenta el consumo de combustible</p>
                     </div>
                   </div>
         
                   <div class="box">
                   <div class="ser-box">
                      <div class="icon">
                          <img src="template_home/img/freessl.png">
                      </div>
                      <h4>Cambio de aceite</h4>
                      <p>El aceite del motor se agota con el tiempo y, de vez en cuando, debe ser reemplazado. Por lo tanto, puede ser una de las cosas más importantes que haga para mantener su carro en buenas condiciones de funcionamiento. Debe colocarse correctamente la viscosidad del aceite que utiliza tu vehículo indicado por el fabricante. La condición y los hábitos de manejo de su carro determinarán con qué frecuencia necesitará cambiar el aceite.</p>
                   </div>
                   </div>
         
                   <div class="box">
                    <div class="ser-box">
                       <div class="icon">
                          <img src="template_home/img/database.png">
                       </div>
                      <h4>Venta de repuestos</h4>
                      <p>Contamos con un amplio stock de repuestos y un sistema de entrega eficiente para que puedas reparar tu vehículo lo antes posible. Ya sea que necesites una pieza para un cambio de aceite o para una reparación más compleja, te garantizamos un servicio rápido y confiable, Nuestro equipo de profesionales te atenderá con amabilidad y eficiencia, y te ayudará a encontrar la solución más adecuada para tu vehículo.</p>
                    </div>
                   </div>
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