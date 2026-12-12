@extends('layouts.admin')

@section('title', $title)

@section('content')
<style>
    .inventory-page { display: flex; flex-direction: column; gap: 16px; }
    .inventory-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .inventory-heading h1 { margin: 0; color: #1d2b45; font-size: 1.45rem; font-weight: 800; }
    .inventory-heading p { margin: 4px 0 0; color: #8390a5; font-size: .8rem; }
    .inventory-card { overflow: hidden; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .inventory-card h2 { margin: 0; padding: 17px 19px 0; color: #293852; font-size: .93rem; font-weight: 800; }
    .inventory-card-body { padding: 15px 19px 18px; }
    .inventory-table { min-width: 760px; }
    .inventory-table thead th { color: #718099; background: #f7f9fc; font-size: .67rem; text-transform: uppercase; white-space: nowrap; }
    .inventory-table td { color: #52617a; font-size: .75rem; vertical-align: middle; }
    .inventory-name { color: #293852; font-weight: 700; }
    .inventory-pagination { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 14px; color: #8390a5; font-size: .73rem; }
    .inventory-pagination .pagination { margin: 0; }
    .inventory-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .inventory-stat { display: flex; align-items: center; gap: 12px; padding: 17px; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .inventory-stat-icon { display: grid; width: 40px; height: 40px; flex: 0 0 auto; place-items: center; color: #fff; border-radius: 10px; background: #3e67d6; font-size: 1.1rem; }
    .inventory-stat:nth-child(2) .inventory-stat-icon { background: #00a88f; }
    .inventory-stat:nth-child(3) .inventory-stat-icon { background: #ff9a00; }
    .inventory-stat:nth-child(4) .inventory-stat-icon { background: #ef5264; }
    .inventory-stat small { display: block; color: #8390a5; font-size: .68rem; }
    .inventory-stat strong { display: block; color: #1d2b45; font-size: 1.1rem; }
    .inventory-note { color: #66758d; font-size: .73rem; }
    .inventory-charts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .inventory-chart { min-width: 0; padding: 16px; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .inventory-chart h2 { margin: 0 0 12px; color: #293852; font-size: .8rem; font-weight: 800; }
    .inventory-chart canvas { width: 100%; max-height: 225px; }
    .inventory-shortcuts { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .inventory-shortcut { display: flex; min-height: 112px; flex-direction: column; padding: 14px; background: #fff; border: 1px solid #e7edf5; border-radius: 11px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .inventory-shortcut-title { display: flex; align-items: center; gap: 8px; color: #293852; font-size: .75rem; font-weight: 800; }
    .inventory-shortcut-title i { display: grid; width: 27px; height: 27px; place-items: center; color: #3e67d6; background: #eef3ff; border-radius: 8px; }
    .inventory-shortcut p { flex: 1; margin: 7px 0 10px; color: #8390a5; font-size: .68rem; }
    @media (max-width: 900px) { .inventory-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 900px) { .inventory-shortcuts { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 620px) {
        .inventory-heading, .inventory-pagination { align-items: flex-start; flex-direction: column; }
        .inventory-stats { grid-template-columns: 1fr; }
        .inventory-shortcuts, .inventory-charts { grid-template-columns: 1fr; }
    }
</style>

<section class="inventory-page">
    <header class="inventory-heading">
        <div>
            <h1>{{ $title }}</h1>
            <p>Control de existencias por producto, lote y fecha de vencimiento.</p>
        </div>
        @if($section === 'existencias')
            <a href="{{ route('admin.lotes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Registrar lote</a>
        @elseif($section === 'ajustes' || $section === 'traslados')
            <a href="{{ $section === 'ajustes' ? route('admin.inventario.existencias') : route('admin.inventario.ajustes') }}" class="btn btn-outline-secondary">Ver existencias</a>
        @endif
    </header>

    @if(session('success'))<div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>@endif
    @if($errors->getBag('adjustment')->any() || $errors->getBag('transfer')->any())
        <div class="alert alert-danger mb-0" role="alert">Revisa los datos del formulario. {{ $errors->getBag('adjustment')->first() }}{{ $errors->getBag('transfer')->first() }}</div>
    @endif

    @if($section === 'panel')
        <div class="inventory-stats">
            <article class="inventory-stat"><span class="inventory-stat-icon"><i class="bi bi-prescription2"></i></span><div><small>Productos catalogados</small><strong>{{ number_format($resumen['productos']) }}</strong></div></article>
            <article class="inventory-stat"><span class="inventory-stat-icon"><i class="bi bi-box-seam"></i></span><div><small>Unidades registradas</small><strong>{{ number_format((float) $resumen['unidadesRegistradas'], 2) }}</strong></div></article>
            <article class="inventory-stat"><span class="inventory-stat-icon"><i class="bi bi-upc-scan"></i></span><div><small>Lotes registrados</small><strong>{{ number_format($resumen['lotes']) }}</strong></div></article>
            <article class="inventory-stat"><span class="inventory-stat-icon"><i class="bi bi-calendar-x"></i></span><div><small>Lotes vencidos</small><strong>{{ number_format($resumen['vencidos']) }}</strong></div></article>
        </div>
        <div class="inventory-charts">
            <section class="inventory-chart">
                <h2>Entradas y salidas de inventario · últimos 7 días</h2>
                <canvas id="inventory-movements-chart" aria-label="Gráfico de entradas y salidas de inventario"></canvas>
            </section>
            <section class="inventory-chart">
                <h2>Existencias por categoría</h2>
                <canvas id="inventory-categories-chart" aria-label="Gráfico de existencias por categoría"></canvas>
            </section>
        </div>
        <p class="inventory-note mb-0">Los gráficos muestran entradas, ajustes y traslados registrados. Aún no hay módulos de compras ni ventas para reportar esas operaciones.</p>
        <div class="inventory-shortcuts">
            <a class="inventory-shortcut text-decoration-none" href="{{ route('admin.inventario.resumen') }}"><span class="inventory-shortcut-title"><i class="bi bi-card-list"></i>Resumen de inventario</span><p>Indicadores principales y unidades por categoría.</p><span class="btn btn-primary btn-sm">Ver más</span></a>
            <a class="inventory-shortcut text-decoration-none" href="{{ route('admin.inventario.existencias') }}"><span class="inventory-shortcut-title"><i class="bi bi-box-seam"></i>Existencias por producto</span><p>Consulta stock total y por ubicación física.</p><span class="btn btn-primary btn-sm">Ver más</span></a>
            <a class="inventory-shortcut text-decoration-none" href="{{ route('admin.inventario.movimientos') }}"><span class="inventory-shortcut-title"><i class="bi bi-arrow-left-right"></i>Movimientos</span><p>Entradas, salidas, ajustes y traslados.</p><span class="btn btn-primary btn-sm">Ver más</span></a>
            <a class="inventory-shortcut text-decoration-none" href="{{ route('admin.inventario.ajustes') }}"><span class="inventory-shortcut-title"><i class="bi bi-sliders"></i>Ajustes de inventario</span><p>Registra diferencias con conteos físicos.</p><span class="btn btn-primary btn-sm">Ver más</span></a>
            <a class="inventory-shortcut text-decoration-none" href="{{ route('admin.inventario.kardex') }}"><span class="inventory-shortcut-title"><i class="bi bi-journal-text"></i>Kardex por producto/lote</span><p>Consulta el historial cronológico y el saldo.</p><span class="btn btn-primary btn-sm">Ver más</span></a>
            <a class="inventory-shortcut text-decoration-none" href="{{ route('admin.inventario.vencimientos') }}"><span class="inventory-shortcut-title"><i class="bi bi-calendar-x"></i>Lotes y vencimientos</span><p>Controla productos vencidos y próximos a vencer.</p><span class="btn btn-primary btn-sm">Ver más</span></a>
            <a class="inventory-shortcut text-decoration-none" href="{{ route('admin.inventario.traslados') }}"><span class="inventory-shortcut-title"><i class="bi bi-arrow-left-right"></i>Traslados entre sucursales</span><p>Transfiere unidades y actualiza cada ubicación.</p><span class="btn btn-primary btn-sm">Ver más</span></a>
            <a class="inventory-shortcut text-decoration-none" href="{{ route('admin.inventario.reportes') }}"><span class="inventory-shortcut-title"><i class="bi bi-bar-chart"></i>Reportes</span><p>Revisa existencias consolidadas por categoría.</p><span class="btn btn-primary btn-sm">Ver más</span></a>
        </div>
        <section class="inventory-card">
            <h2>Últimos movimientos registrados</h2>
            <div class="inventory-card-body">
                @include('admin.inventario.movimientos-tabla', ['movimientos' => $ultimasEntradas, 'paginated' => false])
                <div class="mt-3"><a href="{{ route('admin.inventario.movimientos') }}">Ver todos los movimientos</a></div>
            </div>
        </section>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Chart === 'undefined') return;
                const labels = @json($chartLabels);
                new Chart(document.getElementById('inventory-movements-chart'), {
                    type: 'bar',
                    data: { labels: labels, datasets: [
                        { label: 'Entradas', data: @json($chartEntries), backgroundColor: '#24a18b', borderRadius: 4 },
                        { label: 'Salidas', data: @json($chartExits), backgroundColor: '#ef5264', borderRadius: 4 }
                    ] },
                    options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
                });
                new Chart(document.getElementById('inventory-categories-chart'), {
                    type: 'line',
                    data: { labels: @json($categoryLabels), datasets: [
                        { label: 'Unidades', data: @json($categoryStocks), borderColor: '#20a18c', backgroundColor: 'rgba(32,161,140,.12)', fill: true, tension: .35 }
                    ] },
                    options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
                });
            });
        </script>
    @elseif($section === 'existencias')
        <section class="inventory-card">
            <h2>Existencias por producto</h2>
            <div class="inventory-card-body">
                <form method="GET" action="{{ route('admin.inventario.existencias') }}" class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar por código o nombre..." aria-label="Buscar producto en inventario">
                        @if($ubicaciones->isNotEmpty())
                            <select name="ubicacion_id" class="form-select" aria-label="Filtrar por ubicación" style="max-width: 260px">
                                <option value="">Todas las ubicaciones</option>
                                @foreach($ubicaciones as $ubicacion)
                                    <option value="{{ $ubicacion->id }}" @selected($ubicacionId === $ubicacion->id)>{{ $ubicacion->sucursal->nombre }} — {{ $ubicacion->nombre }}</option>
                                @endforeach
                            </select>
                        @endif
                        <button class="btn btn-primary" type="submit">Buscar</button>
                        @if($search !== '' || $ubicacionId > 0)<a href="{{ route('admin.inventario.existencias') }}" class="btn btn-outline-secondary">Limpiar</a>@endif
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 inventory-table">
                        <thead><tr><th>Código</th><th>Producto</th><th>Categoría</th><th class="text-end">Existencia {{ $ubicacionId > 0 ? 'en ubicación' : 'total' }}</th><th></th></tr></thead>
                        <tbody>
                            @forelse($productos as $producto)
                                <tr>
                                    <td>{{ $producto->codigo_producto }}</td>
                                    <td class="inventory-name">{{ $producto->nombre_comercial }}</td>
                                    <td>{{ $producto->categoria->nombre }}</td>
                                    <td class="text-end fw-bold">{{ number_format((float) ($producto->existencias ?? 0), 2) }}</td>
                                    <td class="text-end"><a class="btn btn-outline-primary btn-sm" href="{{ route('admin.inventario.kardex', ['producto_id' => $producto->id]) }}">Ver kardex</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-4 text-center text-muted">No se encontraron productos.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="inventory-pagination"><span>Mostrando {{ $productos->firstItem() ?? 0 }} a {{ $productos->lastItem() ?? 0 }} de {{ $productos->total() }} productos</span>{{ $productos->links('roles.pagination') }}</div>
            </div>
        </section>
    @elseif($section === 'movimientos')
        <section class="inventory-card">
            <h2>Movimientos de inventario</h2>
            <div class="inventory-card-body">
                <p class="inventory-note">Consulta entradas por lote, ajustes de stock, ventas y traslados entre ubicaciones.</p>
                <form method="GET" action="{{ route('admin.inventario.movimientos') }}" class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar por producto o lote..." aria-label="Buscar movimiento">
                        <button class="btn btn-primary" type="submit">Buscar</button>
                    </div>
                </form>
                @include('admin.inventario.movimientos-tabla', ['movimientos' => $movimientos, 'paginated' => true])
                <div class="inventory-pagination"><span>Mostrando {{ $movimientos->firstItem() ?? 0 }} a {{ $movimientos->lastItem() ?? 0 }} de {{ $movimientos->total() }} entradas</span>{{ $movimientos->links('roles.pagination') }}</div>
            </div>
        </section>
    @elseif($section === 'kardex')
        <section class="inventory-card">
            <h2>Seleccionar producto</h2>
            <div class="inventory-card-body">
                <form method="GET" action="{{ route('admin.inventario.kardex') }}" class="row g-2 align-items-end mb-3">
                    <div class="col-md-9">
                        <label for="producto_id" class="form-label">Producto</label>
                        <select id="producto_id" name="producto_id" class="form-select" required>
                            <option value="">Selecciona un producto</option>
                            @foreach($productos as $opcion)
                                <option value="{{ $opcion->id }}" @selected($producto?->id === $opcion->id)>{{ $opcion->codigo_producto }} — {{ $opcion->nombre_comercial }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3"><button type="submit" class="btn btn-primary w-100">Consultar kardex</button></div>
                </form>
                @if($producto)
                    <h3 class="h6 mt-4">Kardex: {{ $producto->nombre_comercial }} <small class="text-muted">({{ $producto->codigo_producto }})</small></h3>
                    <p class="inventory-note">El saldo acumulado se basa en entradas de lotes; no incluye salidas ni ajustes.</p>
                    @include('admin.inventario.movimientos-tabla', ['movimientos' => $movimientos, 'showBalance' => true, 'saldoInicial' => $saldoInicial])
                    <div class="inventory-pagination"><span>Mostrando {{ $movimientos->firstItem() ?? 0 }} a {{ $movimientos->lastItem() ?? 0 }} de {{ $movimientos->total() }} entradas</span>{{ $movimientos->links('roles.pagination') }}</div>
                @endif
            </div>
        </section>
    @elseif($section === 'ajustes')
        <section class="inventory-card">
            <h2>Registrar ajuste físico</h2>
            <div class="inventory-card-body">
                <p class="inventory-note">Usa una entrada o salida para igualar el saldo registrado con el conteo real. Una salida no puede superar las existencias de la ubicación seleccionada.</p>
                <form method="POST" action="{{ route('admin.inventario.ajustes.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label for="adjustment-product" class="form-label">Producto</label>
                        <select id="adjustment-product" name="producto_id" class="form-select @error('producto_id', 'adjustment') is-invalid @enderror" required>
                            <option value="">Selecciona un producto</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}" @selected(old('producto_id') == $producto->id)>{{ $producto->codigo_producto }} — {{ $producto->nombre_comercial }}</option>
                            @endforeach
                        </select>
                        @error('producto_id', 'adjustment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="adjustment-lot" class="form-label">Lote del producto</label>
                        <select id="adjustment-lot" name="lote_producto_id" class="form-select @error('lote_producto_id', 'adjustment') is-invalid @enderror" required>
                            <option value="">Selecciona un lote</option>
                            @foreach($lotes as $lote)
                                <option value="{{ $lote->id }}" data-product="{{ $lote->producto_id }}" @selected(old('lote_producto_id') == $lote->id)>{{ $lote->codigo_producto }} — {{ $lote->nombre_comercial }} · {{ $lote->codigo }} · vence {{ \Illuminate\Support\Carbon::parse($lote->fecha_vencimiento)->format('d/m/Y') }}</option>
                            @endforeach
                        </select>
                        @error('lote_producto_id', 'adjustment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="adjustment-location" class="form-label">Ubicación</label>
                        <select id="adjustment-location" name="ubicacion_fisica_id" class="form-select @error('ubicacion_fisica_id', 'adjustment') is-invalid @enderror">
                            <option value="">Stock sin ubicación asignada</option>
                            @foreach($ubicaciones as $ubicacion)
                                <option value="{{ $ubicacion->id }}" @selected(old('ubicacion_fisica_id') == $ubicacion->id)>{{ $ubicacion->sucursal->nombre }} — {{ $ubicacion->nombre }}</option>
                            @endforeach
                        </select>
                        @error('ubicacion_fisica_id', 'adjustment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="adjustment-type" class="form-label">Tipo</label>
                        <select id="adjustment-type" name="tipo" class="form-select @error('tipo', 'adjustment') is-invalid @enderror" required>
                            <option value="">Selecciona el tipo</option>
                            <option value="entrada" @selected(old('tipo') === 'entrada')>Aumentar existencia</option>
                            <option value="salida" @selected(old('tipo') === 'salida')>Disminuir existencia</option>
                        </select>
                        @error('tipo', 'adjustment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="adjustment-quantity" class="form-label">Cantidad</label>
                        <input id="adjustment-quantity" type="number" step="0.001" min="0.001" name="cantidad" value="{{ old('cantidad') }}" class="form-control @error('cantidad', 'adjustment') is-invalid @enderror" required>
                        @error('cantidad', 'adjustment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 d-flex align-items-end"><button type="submit" class="btn btn-primary w-100">Guardar ajuste</button></div>
                    <div class="col-12">
                        <label for="adjustment-note" class="form-label">Motivo del ajuste</label>
                        <textarea id="adjustment-note" name="observacion" rows="2" maxlength="1000" class="form-control @error('observacion', 'adjustment') is-invalid @enderror" required>{{ old('observacion') }}</textarea>
                        @error('observacion', 'adjustment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </form>
            </div>
        </section>
        <section class="inventory-card">
            <h2>Historial de ajustes</h2>
            <div class="inventory-card-body">
                @include('admin.inventario.movimientos-tabla', ['movimientos' => $ajustes])
                <div class="inventory-pagination"><span>Mostrando {{ $ajustes->firstItem() ?? 0 }} a {{ $ajustes->lastItem() ?? 0 }} de {{ $ajustes->total() }} ajustes</span>{{ $ajustes->links('roles.pagination') }}</div>
            </div>
        </section>
    @elseif($section === 'traslados')
        <section class="inventory-card">
            <h2>Registrar traslado entre ubicaciones</h2>
            <div class="inventory-card-body">
                <p class="inventory-note">El stock histórico que aún no tiene ubicación aparece como “Stock sin ubicación asignada”. Puedes trasladarlo a una ubicación para iniciar su control físico.</p>
                <form method="POST" action="{{ route('admin.inventario.traslados.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label for="transfer-product" class="form-label">Producto</label>
                        <select id="transfer-product" name="producto_id" class="form-select @error('producto_id', 'transfer') is-invalid @enderror" required>
                            <option value="">Selecciona un producto</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}" @selected(old('producto_id') == $producto->id)>{{ $producto->codigo_producto }} — {{ $producto->nombre_comercial }}</option>
                            @endforeach
                        </select>
                        @error('producto_id', 'transfer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="transfer-quantity" class="form-label">Cantidad</label>
                        <input id="transfer-quantity" type="number" step="0.001" min="0.001" name="cantidad" value="{{ old('cantidad') }}" class="form-control @error('cantidad', 'transfer') is-invalid @enderror" required>
                        @error('cantidad', 'transfer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="transfer-origin" class="form-label">Origen</label>
                        <select id="transfer-origin" name="ubicacion_origen_id" class="form-select @error('ubicacion_origen_id', 'transfer') is-invalid @enderror">
                            <option value="">Stock sin ubicación asignada</option>
                            @foreach($ubicaciones as $ubicacion)
                                <option value="{{ $ubicacion->id }}" @selected(old('ubicacion_origen_id') == $ubicacion->id)>{{ $ubicacion->sucursal->nombre }} — {{ $ubicacion->nombre }}</option>
                            @endforeach
                        </select>
                        @error('ubicacion_origen_id', 'transfer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="transfer-destination" class="form-label">Destino</label>
                        <select id="transfer-destination" name="ubicacion_destino_id" class="form-select @error('ubicacion_destino_id', 'transfer') is-invalid @enderror">
                            <option value="">Stock sin ubicación asignada</option>
                            @foreach($ubicaciones as $ubicacion)
                                <option value="{{ $ubicacion->id }}" @selected(old('ubicacion_destino_id') == $ubicacion->id)>{{ $ubicacion->sucursal->nombre }} — {{ $ubicacion->nombre }}</option>
                            @endforeach
                        </select>
                        @error('ubicacion_destino_id', 'transfer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="transfer-note" class="form-label">Observación (opcional)</label>
                        <textarea id="transfer-note" name="observacion" rows="2" maxlength="1000" class="form-control @error('observacion', 'transfer') is-invalid @enderror">{{ old('observacion') }}</textarea>
                        @error('observacion', 'transfer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 text-end"><button type="submit" class="btn btn-primary">Registrar traslado</button></div>
                </form>
            </div>
        </section>
        <section class="inventory-card">
            <h2>Historial de traslados</h2>
            <div class="inventory-card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 inventory-table">
                        <thead><tr><th>Fecha</th><th>Producto</th><th>Origen</th><th>Destino</th><th class="text-end">Cantidad</th><th>Observación</th><th>Registrado por</th></tr></thead>
                        <tbody>
                            @forelse($traslados as $traslado)
                                <tr>
                                    <td>{{ $traslado->created_at->format('d/m/Y H:i') }}</td>
                                    <td><span class="inventory-name">{{ $traslado->producto->nombre_comercial }}</span><small class="d-block text-muted">{{ $traslado->producto->codigo_producto }}</small></td>
                                    <td>{{ $traslado->origen ? $traslado->origen->sucursal->nombre . ' — ' . $traslado->origen->nombre : 'Sin ubicación asignada' }}</td>
                                    <td>{{ $traslado->destino ? $traslado->destino->sucursal->nombre . ' — ' . $traslado->destino->nombre : 'Sin ubicación asignada' }}</td>
                                    <td class="text-end">{{ number_format((float) $traslado->cantidad, 2) }}</td>
                                    <td>{{ $traslado->observacion ?: '—' }}</td>
                                    <td>{{ $traslado->usuario?->name ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-4 text-center text-muted">Todavía no hay traslados registrados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="inventory-pagination"><span>Mostrando {{ $traslados->firstItem() ?? 0 }} a {{ $traslados->lastItem() ?? 0 }} de {{ $traslados->total() }} traslados</span>{{ $traslados->links('roles.pagination') }}</div>
            </div>
        </section>
    @elseif($section === 'vencimientos')
        <section class="inventory-card">
            <h2>Lotes vencidos o que vencen en los próximos 60 días</h2>
            <div class="inventory-card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 inventory-table">
                        <thead><tr><th>Lote</th><th>Proveedor</th><th>Productos</th><th>Vencimiento</th><th>Estado</th><th></th></tr></thead>
                        <tbody>
                            @forelse($lotes as $lote)
                                @php
                                    $diasRestantes = now()->startOfDay()->diffInDays($lote->fecha_vencimiento, false);
                                    $vencido = $lote->fecha_vencimiento->lt(now()->startOfDay());
                                @endphp
                                <tr>
                                    <td class="inventory-name">{{ $lote->codigo }}</td>
                                    <td>{{ $lote->proveedor?->nombre ?? '—' }}</td>
                                    <td>{{ $lote->productos->pluck('nombre_comercial')->join(', ') ?: '—' }}</td>
                                    <td>{{ $lote->fecha_vencimiento->format('d/m/Y') }}</td>
                                    <td><span class="badge {{ $vencido ? 'text-bg-danger' : 'text-bg-warning' }}">{{ $vencido ? 'Vencido' : 'Vence en ' . $diasRestantes . ' días' }}</span></td>
                                    <td><a href="{{ route('admin.lotes.index', ['search' => $lote->codigo]) }}" class="btn btn-outline-primary btn-sm">Ver lote</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-4 text-center text-muted">No hay lotes vencidos ni próximos a vencer en 60 días.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="inventory-pagination"><span>Mostrando {{ $lotes->firstItem() ?? 0 }} a {{ $lotes->lastItem() ?? 0 }} de {{ $lotes->total() }} lotes</span>{{ $lotes->links('roles.pagination') }}</div>
            </div>
        </section>
    @elseif($section === 'resumen' || $section === 'reportes')
        <section class="inventory-card">
            <h2>Resumen de existencias por categoría</h2>
            <div class="inventory-card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 inventory-table">
                        <thead><tr><th>Categoría</th><th class="text-end">Productos</th><th class="text-end">Unidades registradas</th></tr></thead>
                        <tbody>
                            @forelse($totalesPorCategoria as $total)
                                <tr><td class="inventory-name">{{ $total->categoria }}</td><td class="text-end">{{ $total->productos }}</td><td class="text-end">{{ number_format((float) $total->unidades, 2) }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="py-4 text-center text-muted">No hay datos para reportar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        @if($section === 'reportes')
            <section class="inventory-card">
                <h2>Detalle de existencias</h2>
                <div class="inventory-card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 inventory-table">
                            <thead><tr><th>Código</th><th>Producto</th><th>Categoría</th><th class="text-end">Unidades</th></tr></thead>
                            <tbody>
                                @forelse($productos as $producto)
                                    <tr><td>{{ $producto->codigo_producto }}</td><td class="inventory-name">{{ $producto->nombre_comercial }}</td><td>{{ $producto->categoria->nombre }}</td><td class="text-end">{{ number_format((float) ($producto->existencias ?? 0), 2) }}</td></tr>
                                @empty
                                    <tr><td colspan="4" class="py-4 text-center text-muted">No hay productos registrados.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="inventory-pagination"><span>Mostrando {{ $productos->firstItem() ?? 0 }} a {{ $productos->lastItem() ?? 0 }} de {{ $productos->total() }} productos</span>{{ $productos->links('roles.pagination') }}</div>
                </div>
            </section>
        @endif
    @endif
</section>
@if($section === 'ajustes')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const product = document.getElementById('adjustment-product');
            const lot = document.getElementById('adjustment-lot');
            function filterLots() {
                Array.from(lot.options).forEach(function (option) {
                    if (!option.value) return;
                    option.hidden = option.dataset.product !== product.value;
                    if (option.hidden && option.selected) lot.value = '';
                });
            }
            product.addEventListener('change', filterLots);
            filterLots();
        });
    </script>
@endif
@endsection
