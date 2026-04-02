<?php
use App\Models\Empresa;
// Asegúrate de importar el modelo User si no lo tienes ya (es buena práctica)
use App\Models\User;

$empresa = Empresa::first();
?>

<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3" href="{{ route('panel') }}">{{$empresa->nombre ?? '' }}</a>
    <!-- Sidebar Toggle-->
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
    <!-- Navbar Search-->
    <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
        <div class="input-group">
            <input name="search" class="form-control" type="text" placeholder="Buscar ...." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
            <button class="btn btn-mrt" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
        </div>
    </form>

    <!-- Navbar-->
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
        {{-- Sección de Notificaciones --}}
        @auth
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" id="navbarDropdownNotifications" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell"></i>
                    {{-- Contador de notificaciones no leídas --}}
                    @if (auth()->user()->unreadNotifications->count() > 0)
                        <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill" style="font-size: 0.6em;">
                            {{ auth()->user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownNotifications">
                    <li class="dropdown-header">Notificaciones</li>
                    <li><hr class="dropdown-divider"></li>
                    @forelse (auth()->user()->unreadNotifications->take(5) as $notification) {{-- Mostrar solo las últimas 5 sin leer --}}
                        <li>
                            <a class="dropdown-item" href="{{ route('notifications.show', $notification->id) }}">
                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small><br>
                                {{ $notification->data['message'] ?? 'Nueva notificación' }}
                            </a>
                        </li>
                    @empty
                        <li><span class="dropdown-item text-muted">No tienes notificaciones nuevas.</span></li>
                    @endforelse
                    @if (auth()->user()->unreadNotifications->count() > 0)
                        <li><hr class="dropdown-divider"></li>
                        {{-- Añadido ID 'markAllAsReadLink' para que el JS pueda identificarlo --}}
                        <li><a class="dropdown-item text-center text-primary" href="{{ route('notifications.markAllAsRead') }}" id="markAllAsReadLink">Marcar todas como leídas</a></li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-center" href="{{ route('notifications.index') }}">Ver todas las notificaciones</a></li>
                </ul>
            </li>
        @endauth

        {{-- Sección del Usuario (tu código existente) --}}
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                @can('ver-perfil')
                    <li><a class="dropdown-item" href="{{ route('profile.index') }}">Configuraciones</a></li>
                @endcan

                @can('ver-registro-actividad')
                <li><a class="dropdown-item" href="{{ route('activityLog.index') }}">Registro de actividad</a></li>
                @endcan
                <li>
                    <hr class="dropdown-divider" />
                </li>
                <li><a class="dropdown-item" href="{{ route('logout') }}">Cerrar sesión</a></li>
            </ul>
        </li>
    </ul>
</nav>

{{-- A partir de aquí, asumiríamos que sigue el resto del layout,
     como el sidebar, el contenido principal y el footer.
     Las etiquetas <audio> y <script> deben ir antes del </body> final.
     Por lo tanto, si este es el final de tu archivo de menú,
     pega el siguiente bloque justo antes del </body> en tu archivo layout principal.
--}}

{{-- Audio para Notificaciones --}}
<audio id="notificationSound" src="{{ asset('sounds/notification-2-269292.mp3') }}" preload="auto"></audio>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @auth
            const currentUnreadCount = {{ auth()->user()->unreadNotifications->count() }};
            const lastKnownUnreadCount = parseInt(localStorage.getItem('last_unread_notifications_count') || 0); // Convierte a entero
            const notificationSound = document.getElementById('notificationSound');

            // Solo reproduce el sonido si hay nuevas notificaciones (el conteo actual es mayor que el último conocido)
            // Y el conteo actual es mayor que 0.
            if (currentUnreadCount > lastKnownUnreadCount && currentUnreadCount > 0) {
                if (notificationSound) {
                    notificationSound.play().catch(e => {
                        // Captura el error si el navegador bloquea la reproducción automática (por ejemplo, sin interacción del usuario)
                        console.warn("Error al reproducir el sonido de notificación:", e);
                        console.warn("Los navegadores modernos pueden bloquear la reproducción automática de audio sin interacción del usuario.");
                    });
                }
            }

            // Actualiza el último conteo conocido en el almacenamiento local
            localStorage.setItem('last_unread_notifications_count', currentUnreadCount);

            // Opcional: Cuando el usuario hace clic en "Marcar todas como leídas", reseteamos el contador en localStorage
            const markAllAsReadLink = document.getElementById('markAllAsReadLink');
            if (markAllAsReadLink) {
                markAllAsReadLink.addEventListener('click', function() {
                    localStorage.setItem('last_unread_notifications_count', 0); // Resetea el conteo a 0
                });
            }
        @endauth
    });
</script>
