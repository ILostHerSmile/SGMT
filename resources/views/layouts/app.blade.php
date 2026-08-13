<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Mercado de Abastos</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @yield('styles')
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">

        <!-- MENÚ LATERAL -->
        <nav class="col-md-3 col-lg-2 sidebar p-0">
            <div class="text-center text-white py-4 border-bottom sidebar-header">
                <img src="{{ asset('img/logo.jpeg') }}" alt="Logo Mercado" class="sidebar-logo mb-2">
                <h5 class="mb-0">Mercado de Abastos</h5>
                <small>Pampas – Tayacaja</small>
            </div>

            <ul class="nav flex-column mt-3 px-2">

                {{-- SOLO ADMIN --}}
                @if(auth()->user()->role === 'ADMIN')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('comerciantes*') ? 'active' : '' }}" href="/comerciantes">
                            Comerciantes
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('puestos*') ? 'active' : '' }}" href="{{ route('puestos.index') }}">
                            Puestos
                        </a>
                    </li>
                @endif

                {{-- ADMIN Y CAJERO --}}
                @if(auth()->user()->role === 'ADMIN' || auth()->user()->role === 'CAJERO')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pagos*') ? 'active' : '' }}" href="/pagos">
                            Pagos
                        </a>
                    </li>
                @endif

            </ul>
        </nav>

        <!-- CONTENIDO -->
        <div class="col-md-9 col-lg-10">

            <!-- HEADER SUPERIOR -->
            <header class="topbar d-flex align-items-center justify-content-between px-4">
                <div class="topbar-title">
                    SISTEMA DE GESTIÓN DEL MERCADO DE TAYACAJA (SGMT)
                </div>

                <div class="topbar-user d-flex align-items-center gap-3">
                    <span class="user-info">
                        {{ auth()->user()->role }} / {{ auth()->user()->name }}
                    </span>

                    <form action="/logout" method="POST">
                        @csrf
                        <button class="btn btn-link logout-link p-0">
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </header>

            <!-- CONTENIDO DINÁMICO -->
            <main class="px-md-4 py-4 main-content">
                @yield('content')
            </main>

        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('js/app.js') }}"></script>

@yield('scripts')

</body>
</html>
