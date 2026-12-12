<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') | Sis Farmacia</title>

    <link rel="shortcut icon" href="{{ asset('assets/compiled/svg/favicon.svg') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/iconly.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/farmacia-admin.css') }}">
    @stack('styles')
</head>

<body class="farmacia-body">
    @php
        $isAdmin = auth()->check() && auth()->user()->hasAnyRole(['SUPER ADMIN', 'ADMINISTRADOR']);
    @endphp
    <div class="farmacia-app">
        @unless(isset($hideSidebar) && $hideSidebar)
            <aside class="farmacia-sidebar" id="farmacia-sidebar">
                <a class="farmacia-brand" href="{{ route('admin.index') }}">
                    <span class="farmacia-brand-icon"><i class="bi bi-capsule"></i></span>
                    <span>Sis Farmacia</span>
                </a>

                <div class="farmacia-nav-label">MENÚ PRINCIPAL</div>
                <nav class="farmacia-nav" aria-label="Navegación principal">
                    <a class="farmacia-nav-link {{ Request::routeIs('admin.index') ? 'active' : '' }}" href="{{ route('admin.index') }}">
                        <i class="bi bi-grid-1x2-fill"></i><span>Inicio</span>
                    </a>

                    @if($isAdmin)
                    <details class="farmacia-nav-group {{ Request::routeIs('admin.usuarios.*', 'admin.roles.*', 'admin.ajustes.*', 'admin.empleados.*') ? 'is-active' : '' }}" {{ Request::routeIs('admin.usuarios.*', 'admin.roles.*', 'admin.ajustes.*', 'admin.empleados.*') ? 'open' : '' }}>
                        <summary class="farmacia-nav-link {{ Request::routeIs('admin.usuarios.*', 'admin.roles.*', 'admin.ajustes.*', 'admin.empleados.*') ? 'active' : '' }}">
                            <i class="bi bi-gear"></i><span>Administración</span><i class="bi bi-chevron-down nav-chevron"></i>
                        </summary>
                        <div class="farmacia-subnav">
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.ajustes.*') ? 'active' : '' }}" href="{{ route('admin.ajustes.index') }}"><i class="bi bi-sliders"></i><span>Ajustes</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}"><i class="bi bi-shield-lock"></i><span>Roles</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.usuarios.*') ? 'active' : '' }}" href="{{ route('admin.usuarios.index') }}"><i class="bi bi-people"></i><span>Usuarios</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.empleados.*') ? 'active' : '' }}" href="{{ route('admin.empleados.index') }}"><i class="bi bi-person-badge"></i><span>Empleados</span></a>
                        </div>
                    </details>
                    @endif

                    @if($isAdmin)
                    <details class="farmacia-nav-group {{ Request::routeIs('admin.sucursales.*', 'admin.ubicaciones.*') ? 'is-active' : '' }}" {{ Request::routeIs('admin.sucursales.*', 'admin.ubicaciones.*') ? 'open' : '' }}>
                        <summary class="farmacia-nav-link {{ Request::routeIs('admin.sucursales.*', 'admin.ubicaciones.*') ? 'active' : '' }}">
                            <i class="bi bi-geo-alt"></i><span>Ubicaciones</span><i class="bi bi-chevron-down nav-chevron"></i>
                        </summary>
                        <div class="farmacia-subnav">
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.sucursales.*') ? 'active' : '' }}" href="{{ route('admin.sucursales.index') }}"><i class="bi bi-shop"></i><span>Sucursales</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.ubicaciones.*') ? 'active' : '' }}" href="{{ route('admin.ubicaciones.index') }}"><i class="bi bi-geo"></i><span>Ubicaciones físicas</span></a>
                        </div>
                    </details>
                    @endif

                    @if($isAdmin)
                    <details class="farmacia-nav-group {{ Request::routeIs('admin.categorias.*', 'admin.laboratorios.*', 'admin.formas-farmaceuticas.*', 'admin.presentaciones.*', 'admin.productos.*', 'admin.lotes.*') ? 'is-active' : '' }}" {{ Request::routeIs('admin.categorias.*', 'admin.laboratorios.*', 'admin.formas-farmaceuticas.*', 'admin.presentaciones.*', 'admin.productos.*', 'admin.lotes.*') ? 'open' : '' }}>
                        <summary class="farmacia-nav-link {{ Request::routeIs('admin.categorias.*', 'admin.laboratorios.*', 'admin.formas-farmaceuticas.*', 'admin.presentaciones.*', 'admin.productos.*', 'admin.lotes.*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam"></i><span>Catálogo</span><i class="bi bi-chevron-down nav-chevron"></i>
                        </summary>
                        <div class="farmacia-subnav">
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.categorias.*') ? 'active' : '' }}" href="{{ route('admin.categorias.index') }}"><i class="bi bi-tags"></i><span>Categorías</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.laboratorios.*') ? 'active' : '' }}" href="{{ route('admin.laboratorios.index') }}"><i class="bi bi-building"></i><span>Laboratorios</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.formas-farmaceuticas.*') ? 'active' : '' }}" href="{{ route('admin.formas-farmaceuticas.index') }}"><i class="bi bi-capsule"></i><span>Forma farmacéutica</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.presentaciones.*') ? 'active' : '' }}" href="{{ route('admin.presentaciones.index') }}"><i class="bi bi-box"></i><span>Presentaciones</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.productos.*') ? 'active' : '' }}" href="{{ route('admin.productos.index') }}"><i class="bi bi-prescription2"></i><span>Productos</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.lotes.*') ? 'active' : '' }}" href="{{ route('admin.lotes.index') }}"><i class="bi bi-upc-scan"></i><span>Lotes</span></a>
                        </div>
                    </details>
                    @endif

                    <div class="farmacia-nav-label farmacia-nav-label-secondary">OPERACIÓN</div>
                    @if($isAdmin)
                    <a class="farmacia-nav-link {{ Request::routeIs('admin.proveedores.*') ? 'active' : '' }}" href="{{ route('admin.proveedores.index') }}"><i class="bi bi-truck"></i><span>Proveedores</span></a>
                    @endif
                    <a class="farmacia-nav-link {{ Request::routeIs('admin.clientes.*') ? 'active' : '' }}" href="{{ route('admin.clientes.index') }}"><i class="bi bi-person-lines-fill"></i><span>Clientes</span></a>
                    @if($isAdmin)
                    <details class="farmacia-nav-group {{ Request::routeIs('admin.inventario.*') ? 'is-active' : '' }}" {{ Request::routeIs('admin.inventario.*') ? 'open' : '' }}>
                        <summary class="farmacia-nav-link {{ Request::routeIs('admin.inventario.*') ? 'active' : '' }}">
                            <i class="bi bi-boxes"></i><span>Inventario</span><i class="bi bi-chevron-down nav-chevron"></i>
                        </summary>
                        <div class="farmacia-subnav">
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.inventario.index') ? 'active' : '' }}" href="{{ route('admin.inventario.index') }}"><i class="bi bi-grid"></i><span>Panel</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.inventario.resumen') ? 'active' : '' }}" href="{{ route('admin.inventario.resumen') }}"><i class="bi bi-card-list"></i><span>Resumen</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.inventario.existencias') ? 'active' : '' }}" href="{{ route('admin.inventario.existencias') }}"><i class="bi bi-box-seam"></i><span>Existencias</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.inventario.movimientos') ? 'active' : '' }}" href="{{ route('admin.inventario.movimientos') }}"><i class="bi bi-arrow-left-right"></i><span>Movimientos</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.inventario.kardex') ? 'active' : '' }}" href="{{ route('admin.inventario.kardex') }}"><i class="bi bi-journal-text"></i><span>Kardex</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.inventario.vencimientos') ? 'active' : '' }}" href="{{ route('admin.inventario.vencimientos') }}"><i class="bi bi-calendar-x"></i><span>Lotes y vencimientos</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.inventario.reportes') ? 'active' : '' }}" href="{{ route('admin.inventario.reportes') }}"><i class="bi bi-bar-chart"></i><span>Reportes</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.inventario.ajustes*') ? 'active' : '' }}" href="{{ route('admin.inventario.ajustes') }}"><i class="bi bi-sliders"></i><span>Ajustes</span></a>
                            <a class="farmacia-nav-link {{ Request::routeIs('admin.inventario.traslados*') ? 'active' : '' }}" href="{{ route('admin.inventario.traslados') }}"><i class="bi bi-arrow-left-right"></i><span>Traslados</span></a>
                        </div>
                    </details>
                    <a class="farmacia-nav-link {{ Request::routeIs('admin.cajas.*') ? 'active' : '' }}" href="{{ route('admin.cajas.index') }}"><i class="bi bi-safe"></i><span>Cajas / Arqueos</span></a>
                    <a class="farmacia-nav-link {{ Request::routeIs('admin.compras.*') ? 'active' : '' }}" href="{{ route('admin.compras.index') }}"><i class="bi bi-bag-plus"></i><span>Compras</span></a>
                    @else
                    <a class="farmacia-nav-link {{ Request::routeIs('admin.cajas.*') ? 'active' : '' }}" href="{{ route('admin.cajas.index') }}"><i class="bi bi-safe"></i><span>Cajas / Arqueos</span></a>
                    @endif
                    <a class="farmacia-nav-link {{ Request::routeIs('admin.ventas.*') ? 'active' : '' }}" href="{{ route('admin.ventas.index') }}"><i class="bi bi-cart-check"></i><span>Ventas</span></a>

                    <div class="farmacia-nav-label farmacia-nav-label-secondary">MI CUENTA</div>
                    @auth
                        <div class="farmacia-account">
                            <span class="farmacia-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="farmacia-account-copy">
                                <strong>{{ auth()->user()->name }}</strong>
                                <small>{{ auth()->user()->email }}</small>
                            </span>
                        </div>
                        <a class="farmacia-nav-link {{ Request::routeIs('admin.perfil') ? 'active' : '' }}" href="{{ route('admin.perfil') }}">
                            <i class="bi bi-person-circle"></i><span>Mi perfil</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="farmacia-nav-link farmacia-logout" type="submit">
                                <i class="bi bi-box-arrow-left"></i><span>Cerrar sesión</span>
                            </button>
                        </form>
                    @endauth
                </nav>
                <div class="farmacia-sidebar-foot">Gestión clara para tu farmacia</div>
            </aside>
        @endunless

        <main class="farmacia-main {{ isset($hideSidebar) && $hideSidebar ? 'farmacia-main-full' : '' }}">
            <header class="farmacia-topbar">
                <div class="farmacia-topbar-title">
                    <span class="farmacia-topbar-kicker">SISTEMA DE GESTIÓN</span>
                    <span>Sis Farmacia</span>
                </div>
                @auth
                    <div class="farmacia-topbar-user">
                        <span class="farmacia-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                @endauth
            </header>
            <div class="farmacia-content">
                @yield('content')
            </div>
        </main>
    </div>

    <script src="{{ asset('assets/static/js/initTheme.js') }}"></script>
    <script src="{{ asset('assets/static/js/components/dark.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
