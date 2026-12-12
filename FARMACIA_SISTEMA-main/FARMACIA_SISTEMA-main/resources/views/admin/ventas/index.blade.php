@extends('layouts.admin')

@section('title', 'Ventas')

@section('content')
<style>
    .sales-page { display: flex; flex-direction: column; gap: 16px; }
    .sales-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .sales-heading h1 { margin: 0; color: #1d2b45; font-size: 1.45rem; font-weight: 800; }
    .sales-heading p { margin: 4px 0 0; color: #8390a5; font-size: .8rem; }
    .sales-card { overflow: hidden; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .sales-card h2 { margin: 0; padding: 17px 19px 0; color: #293852; font-size: .93rem; font-weight: 800; }
    .sales-card-body { padding: 15px 19px 18px; }
    .sales-table { min-width: 720px; }
    .sales-table thead th { color: #718099; background: #f7f9fc; font-size: .67rem; text-transform: uppercase; }
    .sales-table td { color: #52617a; font-size: .75rem; vertical-align: middle; }
    .sales-filter { display: grid; grid-template-columns: repeat(2, minmax(150px, 220px)) auto; gap: 10px; align-items: end; padding: 15px 19px 0; }
    .sales-filter-actions { display: flex; gap: 8px; padding-bottom: 1px; }
    .sales-summary { display: grid; grid-template-columns: repeat(2, minmax(180px, 1fr)); gap: 12px; padding: 15px 19px 0; }
    .sales-summary-item { border: 1px solid #e7edf5; border-radius: 9px; padding: 12px 14px; background: #f7f9fc; }
    .sales-summary-item span { display: block; color: #718099; font-size: .72rem; }
    .sales-summary-item strong { display: block; margin-top: 3px; color: #1d2b45; font-size: 1.25rem; }
    @media(max-width:620px) { .sales-filter { grid-template-columns: 1fr; } .sales-summary { grid-template-columns: 1fr; } .sales-filter-actions { width: 100%; } }
    @media(max-width:620px) { .sales-heading { align-items: flex-start; flex-direction: column; } }
</style>
<section class="sales-page">
    <header class="sales-heading"><div><h1>Ventas</h1><p>Consulta las ventas registradas y su método de pago.</p></div><a class="btn btn-primary" href="{{ route('admin.ventas.create') }}"><i class="bi bi-plus-lg"></i> Nueva venta</a></header>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <section class="sales-card">
        <h2>Reporte de ventas</h2>
        <form method="GET" action="{{ route('admin.ventas.index') }}" class="sales-filter">
            <div><label class="form-label" for="sales-from">Desde</label><input id="sales-from" name="desde" type="date" value="{{ request('desde') }}" class="form-control"></div>
            <div><label class="form-label" for="sales-to">Hasta</label><input id="sales-to" name="hasta" type="date" value="{{ request('hasta') }}" class="form-control"></div>
            <div class="sales-filter-actions"><button type="submit" class="btn btn-primary">Filtrar</button><a href="{{ route('admin.ventas.index') }}" class="btn btn-outline-secondary">Limpiar</a></div>
        </form>
        @error('desde')<div class="px-3 pt-2 text-danger small">{{ $message }}</div>@enderror
        @error('hasta')<div class="px-3 pt-2 text-danger small">{{ $message }}</div>@enderror
        <div class="sales-summary">
            <div class="sales-summary-item"><span>Total vendido</span><strong>{{ number_format((float) $totalVentas, 2) }}</strong></div>
            <div class="sales-summary-item"><span>Cantidad de ventas</span><strong>{{ $cantidadVentas }}</strong></div>
        </div>
    </section>
    <section class="sales-card"><h2>Historial de ventas</h2><div class="sales-card-body"><div class="table-responsive">
        <table class="table table-hover mb-0 sales-table"><thead><tr><th>Fecha</th><th>Número</th><th>Cliente</th><th>Pago</th><th>Total</th><th>Vendedor</th><th></th></tr></thead><tbody>
            @forelse($ventas as $venta)
                <tr><td>{{ $venta->vendida_en->format('d/m/Y H:i') }}</td><td>{{ $venta->codigo }}</td><td>{{ $venta->cliente?->nombres_apellidos ?? 'Cliente general' }}</td><td>{{ ucfirst($venta->metodo_pago) }}</td><td>{{ number_format((float) $venta->total, 2) }}</td><td>{{ $venta->usuario?->name ?? '—' }}</td><td class="text-end"><a href="{{ route('admin.ventas.show', $venta) }}" class="btn btn-outline-primary btn-sm">Ver comprobante</a></td></tr>
            @empty
                <tr><td colspan="7" class="py-4 text-center text-muted">Todavía no hay ventas registradas.</td></tr>
            @endforelse
        </tbody></table>
    </div><div class="d-flex justify-content-between align-items-center gap-2 mt-3 text-muted small"><span>Mostrando {{ $ventas->firstItem() ?? 0 }} a {{ $ventas->lastItem() ?? 0 }} de {{ $ventas->total() }} ventas</span>{{ $ventas->links('roles.pagination') }}</div></div></section>
</section>
@endsection
