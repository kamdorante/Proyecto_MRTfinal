<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Sistema de ventas de abarrotes" />
    <meta name="author" content="SakCode" />
    <title>Sistema ventas - @yield('title')</title>
    @stack('css-datatable')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    {{-- CSS de Bootstrap-Select --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta2/dist/css/bootstrap-select.min.css">
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    @stack('css')
</head>

<body class="sb-nav-fixed">

    @include('sweetalert::alert')
    @include('layouts.include.navigation-header')

    <div id="layoutSidenav">
        @include('layouts.include.navigation-menu')
        <div id="layoutSidenav_content">
            @include('layouts.partials.alert')
            <main>
                @yield('content')
            </main>
            @include('layouts.include.footer')
        </div>
    </div>

    {{-- ORDEN CRÍTICO DE SCRIPTS --}}
    {{-- 1. jQuery PRIMERO --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    {{-- 2. Bootstrap Bundle (incluye Popper) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    
    {{-- 3. Bootstrap-Select JS (después de jQuery y Bootstrap) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta2/dist/js/bootstrap-select.min.js"></script>
 
    {{-- 4. Tu script personalizado de Laravel (scripts.js) --}}
    <script src="{{ asset('js/scripts.js') }}"></script>

    {{-- 5. Finalmente, los scripts empujados desde las vistas hijas (@stack('js')) --}}
    {{-- Aquí se cargarán Select2 y tu lógica específica del formulario --}}
    @stack('js')

</body>
</html>