@extends('layouts.app')

@section('title','Panel')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    /* Estilos para los cuadros de información */
    .dashboard-item {
        display: flex;
        flex-direction: column;
        align-items: center; /* Centra el contenido horizontalmente */
        justify-content: center; /* Centra el contenido verticalmente */
        padding: 20px;
        border-radius: 10px;
        color: white;
        text-align: center; /* Centra el texto */
        height: 180px;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .dashboard-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
    }

    .card-link {
        text-decoration: none;
        color: inherit;
        display: block;
        border-radius: 10px;
        overflow: hidden;
        height: 100%;
    }

    .icon-area {
        font-size: 1.5rem;
        margin-bottom: 10px; /* Espacio entre el área del icono/título y el número */
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px; /* Espacio entre icono y texto del título */
    }

    .icon-area i {
        font-size: 3rem; /* Iconos grandes */
        margin-bottom: 5px;
    }

    .item-count-display {
        /* ESTOS SON LOS ESTILOS PARA EL NÚMERO SIN CÍRCULO */
        font-size: 2.2rem; /* Tamaño del número */
        font-weight: bold;
        /* Hemos quitado background-color, border-radius, width, height, etc. */
        margin-bottom: 15px; /* Mantiene un poco de espacio debajo del número */
    }

    .view-more {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: rgba(0, 0, 0, 0.2);
        padding: 8px;
        font-size: 0.9rem;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: background-color 0.3s ease-in-out;
    }

    .dashboard-item:hover .view-more {
        background-color: rgba(0, 0, 0, 0.3);
    }

    .view-more i {
        margin-left: 5px;
    }

    /* Colores de fondo para cada item */
    .bg-custom-red { background-color: #dc3545 !important; }
    .bg-custom-blue { background-color: #007bff !important; }
    .bg-custom-green { background-color: #28a745 !important; }
    .bg-custom-yellow { background-color: #ffc107 !important; }
    .bg-custom-cyan { background-color: #17a2b8 !important; }
    .bg-custom-purple { background-color: #6f42c1 !important; }
    .bg-custom-orange { background-color: #fd7e14 !important; }
    .bg-custom-teal { background-color: #20c997 !important; }

    /* Margen inferior para las columnas */
    .col-xl-3.col-md-6 {
        margin-bottom: 1.5rem;
    }
</style>
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4">Panel</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Panel</li>
    </ol>
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <a href="{{ route('clientes.index') }}" class="card-link">
                <div class="dashboard-item bg-custom-red">
                    <div class="icon-area">
                        <i class="fa-solid fa-people-group"></i>
                        <span>Clientes</span>
                    </div>
                    <div class="item-count-display"> {{-- Clase para el número sin círculo --}}
                        <?php use App\Models\Cliente; $clientes = count(Cliente::all()); ?>
                        {{$clientes}}
                    </div>
                    <div class="view-more">
                        Ver más <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('categorias.index') }}" class="card-link">
                <div class="dashboard-item bg-custom-blue">
                    <div class="icon-area">
                        <i class="fa-solid fa-tag"></i>
                        <span>Categorías</span>
                    </div>
                    <div class="item-count-display">
                        <?php use App\Models\Categoria; $categorias = count(Categoria::all()); ?>
                        {{$categorias}}
                    </div>
                    <div class="view-more">
                        Ver más <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('compras.index') }}" class="card-link">
                <div class="dashboard-item bg-custom-green">
                    <div class="icon-area">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>Compras</span>
                    </div>
                    <div class="item-count-display">
                        <?php use App\Models\Compra; $compras = count(Compra::all()); ?>
                        {{$compras}}
                    </div>
                    <div class="view-more">
                        Ver más <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('ventas.index') }}" class="card-link">
                <div class="dashboard-item bg-custom-yellow">
                    <div class="icon-area">
                        <i class="fa-solid fa-dollar-sign"></i>
                        <span>Ventas</span>
                    </div>
                    <div class="item-count-display">
                        <?php use App\Models\Venta; $ventas = count(Venta::all()); ?>
                        {{$ventas}}
                    </div>
                    <div class="view-more">
                        Ver más <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('marcas.index') }}" class="card-link">
                <div class="dashboard-item bg-custom-cyan">
                    <div class="icon-area">
                        <i class="fa-solid fa-bookmark"></i>
                        <span>Marcas</span>
                    </div>
                    <div class="item-count-display">
                        <?php use App\Models\Marca; $marcas = count(Marca::all()); ?>
                        {{$marcas}}
                    </div>
                    <div class="view-more">
                        Ver más <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('presentaciones.index') }}" class="card-link">
                <div class="dashboard-item bg-custom-purple">
                    <div class="icon-area">
                        <i class="fa-solid fa-boxes-stacked"></i>
                        <span>Presentaciones</span>
                    </div>
                    <div class="item-count-display">
                        <?php use App\Models\Presentacione; $presentaciones = count(Presentacione::all()); ?>
                        {{$presentaciones}}
                    </div>
                    <div class="view-more">
                        Ver más <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('productos.index') }}" class="card-link">
                <div class="dashboard-item bg-custom-orange">
                    <div class="icon-area">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <span>Productos</span>
                    </div>
                    <div class="item-count-display">
                        <?php use App\Models\Producto; $productos = count(Producto::all()); ?>
                        {{$productos}}
                    </div>
                    <div class="view-more">
                        Ver más <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('proveedores.index') }}" class="card-link">
                <div class="dashboard-item bg-custom-teal">
                    <div class="icon-area">
                        <i class="fa-solid fa-truck-fast"></i>
                        <span>Proveedores</span>
                    </div>
                    <div class="item-count-display">
                        <?php use App\Models\Proveedore; $proveedores = count(Proveedore::all()); ?>
                        {{$proveedores}}
                    </div>
                    <div class="view-more">
                        Ver más <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('users.index') }}" class="card-link">
                <div class="dashboard-item bg-custom-red">
                    <div class="icon-area">
                        <i class="fa-solid fa-users"></i>
                        <span>Usuarios</span>
                    </div>
                    <div class="item-count-display">
                        <?php use App\Models\User; $users = count(User::all()); ?>
                        {{$users}}
                    </div>
                    <div class="view-more">
                        Ver más <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </a>
        </div>

    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    5 Productos Más vendidos
                </div>
                <div class="card-body">
                    <canvas id="productosChart" width="100%" height="30"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
               <div class="card-header">
                <i class="fas fa-chart-area me-1"></i>
                Ventas en los ultimos 7 dias
               </div>
               <div class="card-body"><canvas id="ventasChart" width="100%" height="30"></canvas></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>

<script>
    // --- GRÁFICA DE VENTAS (Modificada para colores por punto) ---
    let datosVenta = @json($totalVentasPorDia);

    const fechas = datosVenta.map(venta => {
        const [year, month, day] = venta.fecha.split('-');
        return `${day}/${month}/${year}`;
    });

    const montos = datosVenta.map(venta => parseFloat(venta.total));

    // --- Arrays de colores para los puntos ---
    const coloresPuntosFondo = [
        'rgba(255, 99, 132, 1)',
        'rgba(54, 162, 235, 1)',
        'rgba(255, 206, 86, 1)',
        'rgba(75, 192, 192, 1)',
        'rgba(153, 102, 255, 1)',
        'rgba(255, 159, 64, 1)',
        'rgba(201, 203, 207, 1)',
        'rgba(100, 100, 100, 1)',
        'rgba(0, 128, 0, 1)',
        'rgba(0, 0, 128, 1)',
    ];

    const coloresPuntosBorde = [
        'rgba(255, 255, 255, 0.8)',
        'rgba(255, 255, 255, 0.8)',
        'rgba(255, 255, 255, 0.8)',
        'rgba(255, 255, 255, 0.8)',
        'rgba(255, 255, 255, 0.8)',
        'rgba(255, 255, 255, 0.8)',
        'rgba(255, 255, 255, 0.8)',
        'rgba(255, 255, 255, 0.8)',
        'rgba(255, 255, 255, 0.8)',
        'rgba(255, 255, 255, 0.8)',
    ];

    const ventasChart = document.getElementById('ventasChart');

    new Chart(ventasChart, {
        type: 'line',
        data: {
            labels: fechas,
            datasets: [{
                label: "Ventas",
                lineTension: 0.3,
                backgroundColor: "rgba(255, 0, 0, 0.2)",
                borderColor: "rgba(255, 0, 0, 1)",
                pointRadius: 5,
                pointBackgroundColor: coloresPuntosFondo,
                pointBorderColor: coloresPuntosBorde,
                pointHoverRadius: 5,
                pointHoverBackgroundColor: coloresPuntosFondo,
                pointHitRadius: 50,
                data: montos,
            }],
        },
        options: {
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        min: 0,
                    },
                    grid: {
                        color: "rgba(0, 0, 0, .125)",
                    }
                }
            },
            legend: {
                display: false
            }
        }
    });

   // Gráfica de Productos Más Vendidos
    let datosProductos = @json($productosMasVendidos);

    const nombres = datosProductos.map(obj => obj.nombre);
    const ventasTotales = datosProductos.map(obj => parseFloat(obj.total_vendido));

    // --- Array de colores para cada barra ---
    const coloresBarras = [
        'rgba(255, 99, 132, 0.7)',
        'rgba(54, 162, 235, 0.7)',
        'rgba(255, 206, 86, 0.7)',
        'rgba(75, 192, 192, 0.7)',
        'rgba(153, 102, 255, 0.7)',
        'rgba(255, 159, 64, 0.7)',
        'rgba(201, 203, 207, 0.7)'
    ];

    // --- Array de colores para el borde de cada barra ---
    const bordesBarras = [
        'rgba(255, 99, 132, 1)',
        'rgba(54, 162, 235, 1)',
        'rgba(255, 206, 86, 1)',
        'rgba(75, 192, 192, 1)',
        'rgba(153, 102, 255, 1)',
        'rgba(255, 159, 64, 1)',
        'rgba(201, 203, 207, 1)'
    ];

    const productosChart = document.getElementById('productosChart');

    new Chart(productosChart, {
        type: 'bar',
        data: {
            labels: nombres,
            datasets: [{
                label: "Cantidad Vendida",
                backgroundColor: coloresBarras,
                borderColor: bordesBarras,
                data: ventasTotales,
                borderWidth: 2,
                hoverBorderColor: '#aaa',
                base: 0
            }],
        },
        options: {
            legend: {
                display: false
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Cantidad Total Vendida'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Producto'
                    }
                }
            }
        }
    });
</script>
@endpush