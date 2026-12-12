@extends('layouts.admin')

@section('title', 'Inicio')

@section('content')
@php
    $isSeller = auth()->user()->hasRole('VENDEDOR');
@endphp
<section class="dashboard-page">
    <div class="dashboard-intro-grid">
        <div class="dashboard-welcome">
            <span class="dashboard-eyebrow">RESUMEN GENERAL</span>
            <h1>Dashboard Farmacia</h1>
            <p>Panorama general de la operación y los recursos de la farmacia.</p>
            @unless($isSeller)
            <div class="dashboard-highlights">
                <span><i class="bi bi-box-seam"></i> Productos: <strong>{{ number_format($summary['products']) }}</strong></span>
                <span><i class="bi bi-people"></i> Usuarios: <strong>{{ number_format($summary['users']) }}</strong></span>
                <span><i class="bi bi-geo-alt"></i> Sucursales: <strong>{{ number_format($summary['branches']) }}</strong></span>
            </div>
            @endunless
        </div>

        <div class="dashboard-profile">
            <div class="dashboard-profile-heading">
                <span class="dashboard-profile-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}</span>
                <div class="dashboard-profile-info">
                    <h2>{{ $user->name }}</h2>
                    <p>{{ $user->email }}</p>
                </div>
            </div>
            <span class="dashboard-role"><i class="bi bi-shield-check"></i> {{ $userRole }}</span>
            @if($employee)
                <p class="dashboard-profile-note"><i class="bi bi-person-check"></i> Empleado{{ $employee->sucursal ? ' · ' . $employee->sucursal->nombre : '' }}</p>
            @else
                <p class="dashboard-profile-note"><i class="bi bi-person"></i> Perfil de empleado no vinculado</p>
            @endif
        </div>
    </div>

    @unless($isSeller)
    <div class="dashboard-section-heading">
        <div>
            <span class="dashboard-eyebrow">TU FARMACIA EN CIFRAS</span>
            <h2>Resumen del sistema</h2>
        </div>
        <span class="dashboard-live"><span></span> Datos actuales</span>
    </div>

    <div class="dashboard-metrics">
        <a href="{{ route('admin.usuarios.index') }}" class="dashboard-metric">
            <span class="dashboard-metric-icon metric-blue"><i class="bi bi-people-fill"></i></span>
            <span class="dashboard-metric-content">
                <span class="dashboard-metric-label">Usuarios</span>
                <strong>{{ number_format($summary['users']) }}</strong>
                <small>Cuentas registradas</small>
            </span>
        </a>

        <a href="{{ route('admin.empleados.index') }}" class="dashboard-metric">
            <span class="dashboard-metric-icon metric-green"><i class="bi bi-person-badge-fill"></i></span>
            <span class="dashboard-metric-content">
                <span class="dashboard-metric-label">Empleados</span>
                <strong>{{ number_format($summary['employees']) }}</strong>
                <small>{{ number_format($summary['activeEmployees']) }} activos · {{ number_format($summary['inactiveEmployees']) }} inactivos</small>
            </span>
        </a>

        <a href="{{ route('admin.sucursales.index') }}" class="dashboard-metric">
            <span class="dashboard-metric-icon metric-cyan"><i class="bi bi-shop-window"></i></span>
            <span class="dashboard-metric-content">
                <span class="dashboard-metric-label">Sucursales</span>
                <strong>{{ number_format($summary['branches']) }}</strong>
                <small>{{ number_format($summary['activeBranches']) }} activas · {{ number_format($summary['inactiveBranches']) }} inactivas</small>
            </span>
        </a>

        <a href="{{ route('admin.categorias.index') }}" class="dashboard-metric">
            <span class="dashboard-metric-icon metric-purple"><i class="bi bi-tags-fill"></i></span>
            <span class="dashboard-metric-content">
                <span class="dashboard-metric-label">Categorías</span>
                <strong>{{ number_format($summary['categories']) }}</strong>
                <small>Clasificación de productos</small>
            </span>
        </a>

        <a href="{{ route('admin.laboratorios.index') }}" class="dashboard-metric">
            <span class="dashboard-metric-icon metric-orange"><i class="bi bi-building"></i></span>
            <span class="dashboard-metric-content">
                <span class="dashboard-metric-label">Laboratorios</span>
                <strong>{{ number_format($summary['laboratories']) }}</strong>
                <small>Proveedores registrados</small>
            </span>
        </a>

        <div class="dashboard-metric dashboard-metric-static">
            <span class="dashboard-metric-icon metric-sky"><i class="bi bi-capsule"></i></span>
            <span class="dashboard-metric-content">
                <span class="dashboard-metric-label">Productos</span>
                <strong>{{ number_format($summary['products']) }}</strong>
                <small>Productos en catálogo</small>
            </span>
        </div>

        <a href="{{ route('admin.roles.index') }}" class="dashboard-metric">
            <span class="dashboard-metric-icon metric-rose"><i class="bi bi-shield-lock-fill"></i></span>
            <span class="dashboard-metric-content">
                <span class="dashboard-metric-label">Roles</span>
                <strong>{{ number_format($summary['roles']) }}</strong>
                <small>Perfiles de acceso</small>
            </span>
        </a>

        <a href="{{ route('admin.ajustes.index') }}" class="dashboard-metric">
            <span class="dashboard-metric-icon metric-gold"><i class="bi bi-sliders"></i></span>
            <span class="dashboard-metric-content">
                <span class="dashboard-metric-label">Configuración</span>
                <strong class="dashboard-config-status">{{ $ajuste ? 'Lista' : 'Pendiente' }}</strong>
                <small>{{ $ajuste?->nombre ?? 'Completa los ajustes' }}</small>
            </span>
        </a>
    </div>

    <div class="dashboard-bottom-grid">
        <section class="dashboard-panel">
            <div class="dashboard-panel-heading">
                <div>
                    <span class="dashboard-eyebrow">ACCESO RÁPIDO</span>
                    <h2>Administración diaria</h2>
                </div>
                <i class="bi bi-arrow-up-right"></i>
            </div>
            <div class="dashboard-shortcuts">
                <a href="{{ route('admin.usuarios.index') }}"><i class="bi bi-person-gear"></i><span>Gestionar usuarios</span><i class="bi bi-chevron-right"></i></a>
                <a href="{{ route('admin.empleados.index') }}"><i class="bi bi-person-vcard"></i><span>Gestionar empleados</span><i class="bi bi-chevron-right"></i></a>
                <a href="{{ route('admin.sucursales.index') }}"><i class="bi bi-geo-alt"></i><span>Ver sucursales</span><i class="bi bi-chevron-right"></i></a>
                <a href="{{ route('admin.categorias.index') }}"><i class="bi bi-tags"></i><span>Organizar catálogo</span><i class="bi bi-chevron-right"></i></a>
            </div>
        </section>

        <section class="dashboard-panel dashboard-setup-panel">
            <span class="dashboard-setup-icon"><i class="bi bi-check2-circle"></i></span>
            <div>
                <span class="dashboard-eyebrow">ESTADO DE LA FARMACIA</span>
                <h2>{{ $ajuste ? $ajuste->nombre : 'Completa la configuración inicial' }}</h2>
                <p>{{ $ajuste ? 'La información principal de tu farmacia ya está configurada.' : 'Añade la información de tu farmacia para personalizar el sistema.' }}</p>
                <a href="{{ route('admin.ajustes.index') }}" class="dashboard-setup-link">{{ $ajuste ? 'Revisar configuración' : 'Configurar ahora' }} <i class="bi bi-arrow-right"></i></a>
            </div>
        </section>
    </div>
    @else
    <div class="dashboard-panel">
        <div class="dashboard-panel-heading">
            <div>
                <span class="dashboard-eyebrow">OPERACIÓN</span>
                <h2>Acciones disponibles</h2>
            </div>
        </div>
        <div class="dashboard-shortcuts">
            <a href="{{ route('admin.ventas.create') }}"><i class="bi bi-cart-plus"></i><span>Registrar venta</span><i class="bi bi-chevron-right"></i></a>
            <a href="{{ route('admin.ventas.index') }}"><i class="bi bi-receipt"></i><span>Historial de ventas</span><i class="bi bi-chevron-right"></i></a>
            <a href="{{ route('admin.cajas.index') }}"><i class="bi bi-safe"></i><span>Mi caja</span><i class="bi bi-chevron-right"></i></a>
            <a href="{{ route('admin.clientes.index') }}"><i class="bi bi-person-lines-fill"></i><span>Clientes</span><i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
    @endunless
</section>

<style>
    .dashboard-page {
        display: flex;
        flex-direction: column;
        gap: 23px;
    }

    .dashboard-intro-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(290px, .85fr);
        gap: 16px;
    }

    .dashboard-welcome,
    .dashboard-profile,
    .dashboard-panel {
        min-width: 0;
        padding: 22px;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 14px;
        box-shadow: 0 7px 22px rgba(40, 62, 100, .045);
    }

    .dashboard-welcome {
        background:
            radial-gradient(ellipse at 98% 0%, rgba(107, 145, 243, .1), transparent 38%),
            #fff;
    }

    .dashboard-eyebrow {
        display: block;
        color: #8b98ad;
        font-size: .62rem;
        font-weight: 800;
        letter-spacing: .1em;
    }

    .dashboard-welcome h1 {
        margin: 8px 0 4px;
        color: #1c2a43;
        font-size: clamp(1.35rem, 2.4vw, 1.8rem);
        font-weight: 800;
        letter-spacing: -.035em;
    }

    .dashboard-welcome > p {
        margin: 0;
        color: #8290a5;
        font-size: .82rem;
    }

    .dashboard-highlights {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 21px;
    }

    .dashboard-highlights span {
        padding: 7px 10px;
        color: #596981;
        background: #f5f7fb;
        border: 1px solid #edf1f7;
        border-radius: 7px;
        font-size: .68rem;
        white-space: nowrap;
    }

    .dashboard-highlights i {
        margin-right: 4px;
        color: #5478dc;
    }

    .dashboard-highlights strong {
        color: #273752;
    }

    .dashboard-profile {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 20px 22px;
        background: linear-gradient(135deg, #fff 60%, #f5f8ff);
    }

    .dashboard-profile-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .dashboard-profile-avatar {
        display: grid;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        place-items: center;
        color: #fff;
        background: linear-gradient(145deg, #4f7bf0, #315bd5);
        border-radius: 50%;
        font-size: 1.1rem;
        font-weight: 800;
    }

    .dashboard-profile-info {
        min-width: 0;
    }

    .dashboard-profile-info h2 {
        overflow: hidden;
        margin: 0 0 3px;
        color: #1c2a43;
        font-size: 1rem;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dashboard-profile-info p {
        overflow: hidden;
        margin: 0;
        color: #8491a6;
        font-size: .72rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dashboard-role {
        align-self: flex-start;
        margin: 14px 0 0 58px;
        padding: 5px 9px;
        color: #315dcf;
        background: #edf2ff;
        border-radius: 999px;
        font-size: .65rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .dashboard-profile-note {
        margin: 9px 0 0 58px;
        color: #8b98ad;
        font-size: .68rem;
    }

    .dashboard-profile-note i {
        margin-right: 4px;
        color: #52a98e;
    }

    .dashboard-section-heading,
    .dashboard-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .dashboard-section-heading h2,
    .dashboard-panel-heading h2 {
        margin: 4px 0 0;
        color: #263650;
        font-size: 1rem;
        font-weight: 800;
    }

    .dashboard-live {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #8a97aa;
        font-size: .67rem;
    }

    .dashboard-live span {
        width: 7px;
        height: 7px;
        background: #43b991;
        border-radius: 50%;
        box-shadow: 0 0 0 3px rgba(67, 185, 145, .12);
    }

    .dashboard-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
    }

    .dashboard-metric {
        display: flex;
        min-width: 0;
        min-height: 91px;
        align-items: center;
        gap: 12px;
        padding: 15px 14px;
        color: inherit;
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(40, 62, 100, .035);
        text-decoration: none;
        transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
    }

    a.dashboard-metric:hover {
        color: inherit;
        border-color: #d7e1fb;
        box-shadow: 0 9px 20px rgba(40, 62, 100, .08);
        transform: translateY(-2px);
    }

    .dashboard-metric-icon {
        display: grid;
        flex: 0 0 39px;
        width: 39px;
        height: 39px;
        place-items: center;
        color: #fff;
        border-radius: 9px;
        font-size: 1rem;
    }

    .metric-blue { background: #315fe0; }
    .metric-green { background: #05a783; }
    .metric-cyan { background: #19a9d8; }
    .metric-purple { background: #8a6ce2; }
    .metric-orange { background: #ff9a22; }
    .metric-sky { background: #079add; }
    .metric-rose { background: #f45b70; }
    .metric-gold { background: #f0ad37; }

    .dashboard-metric-content {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 1px;
    }

    .dashboard-metric-label {
        overflow: hidden;
        color: #8390a5;
        font-size: .69rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dashboard-metric-content strong {
        color: #263650;
        font-size: 1.12rem;
        font-weight: 800;
        line-height: 1.25;
    }

    .dashboard-metric-content strong.dashboard-config-status {
        font-size: .98rem;
    }

    .dashboard-metric-content small {
        overflow: hidden;
        color: #96a1b2;
        font-size: .62rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dashboard-bottom-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
        gap: 14px;
    }

    .dashboard-panel {
        padding: 19px 20px;
    }

    .dashboard-panel-heading > i {
        color: #a7b3c5;
    }

    .dashboard-shortcuts {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        margin-top: 15px;
    }

    .dashboard-shortcuts a {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 8px;
        padding: 10px;
        color: #52617a;
        background: #f8f9fc;
        border: 1px solid #f0f2f7;
        border-radius: 8px;
        font-size: .69rem;
        font-weight: 700;
        text-decoration: none;
    }

    .dashboard-shortcuts a:hover {
        color: #315dcf;
        background: #f2f5ff;
    }

    .dashboard-shortcuts a > i:first-child {
        color: #5276dc;
        font-size: .9rem;
    }

    .dashboard-shortcuts a > i:last-child {
        margin-left: auto;
        color: #a4afbf;
        font-size: .65rem;
    }

    .dashboard-setup-panel {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        background: linear-gradient(135deg, #fff, #f8faff);
    }

    .dashboard-setup-icon {
        display: grid;
        flex: 0 0 39px;
        width: 39px;
        height: 39px;
        place-items: center;
        color: #0c9d7c;
        background: #e8f8f3;
        border-radius: 10px;
        font-size: 1.1rem;
    }

    .dashboard-setup-panel h2 {
        margin: 5px 0 4px;
        color: #263650;
        font-size: .93rem;
        font-weight: 800;
    }

    .dashboard-setup-panel p {
        margin: 0 0 10px;
        color: #8995a8;
        font-size: .7rem;
    }

    .dashboard-setup-link {
        color: #3e67d6;
        font-size: .69rem;
        font-weight: 800;
        text-decoration: none;
    }

    .dashboard-setup-link:hover {
        color: #284fbd;
    }

    .dashboard-setup-link i {
        margin-left: 3px;
    }

    @media (max-width: 1100px) {
        .dashboard-metrics {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .dashboard-intro-grid,
        .dashboard-bottom-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-metrics {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 430px) {
        .dashboard-page {
            gap: 17px;
        }

        .dashboard-welcome,
        .dashboard-profile {
            padding: 17px;
        }

        .dashboard-metrics {
            gap: 8px;
        }

        .dashboard-metric {
            min-height: 79px;
            gap: 8px;
            padding: 10px 8px;
        }

        .dashboard-metric-icon {
            flex-basis: 33px;
            width: 33px;
            height: 33px;
            font-size: .85rem;
        }

        .dashboard-metric-content strong {
            font-size: 1rem;
        }

        .dashboard-shortcuts {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
