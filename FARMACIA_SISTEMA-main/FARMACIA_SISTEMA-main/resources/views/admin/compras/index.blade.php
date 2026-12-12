@extends('layouts.admin')

@section('title', 'Compras')

@section('content')
<style>
    .purchases-page { display: flex; flex-direction: column; gap: 16px; }
    .purchases-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .purchases-heading h1 { margin: 0; color: #1d2b45; font-size: 1.45rem; font-weight: 800; }
    .purchases-heading p { margin: 4px 0 0; color: #8390a5; font-size: .8rem; }
    .purchases-card { overflow: hidden; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .purchases-card h2 { margin: 0; padding: 17px 19px 0; color: #293852; font-size: .93rem; font-weight: 800; }
    .purchases-card-body { padding: 15px 19px 18px; }
    .purchases-table { min-width: 720px; }
    .purchases-table thead th { color: #718099; background: #f7f9fc; font-size: .67rem; text-transform: uppercase; }
    .purchases-table td { color: #52617a; font-size: .75rem; vertical-align: middle; }
    @media (max-width: 620px) { .purchases-heading { align-items: flex-start; flex-direction: column; } }
</style>
<section class="purchases-page">
    <header class="purchases-heading"><div><h1>Compras</h1><p>Registra compras a proveedores e ingresa los productos a sus lotes.</p></div><a class="btn btn-primary" href="{{ route('admin.compras.create') }}"><i class="bi bi-plus-lg"></i> Nueva compra</a></header>
    @if(session('success'))<div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>@endif
    <section class="purchases-card">
        <h2>Historial de compras</h2>
        <div class="purchases-card-body">
            <div class="table-responsive">
                <table class="table table-hover mb-0 purchases-table">
                    <thead><tr><th>Fecha</th><th>Número</th><th>Proveedor</th><th>Productos</th><th>Total</th><th>Pago</th><th>Registrado por</th><th></th></tr></thead>
                    <tbody>
                        @forelse($compras as $compra)
                            <tr><td>{{ $compra->comprada_en->format('d/m/Y H:i') }}</td><td>{{ $compra->codigo }}</td><td>{{ $compra->proveedor->nombre }}</td><td>{{ $compra->detalles_count }}</td><td>{{ number_format((float) $compra->total, 2) }}</td><td>{{ ucfirst($compra->metodo_pago) }}</td><td>{{ $compra->usuario?->name ?? '—' }}</td><td class="text-end"><a href="{{ route('admin.compras.show', $compra) }}" class="btn btn-outline-primary btn-sm">Ver detalle</a></td></tr>
                        @empty
                            <tr><td colspan="7" class="py-4 text-center text-muted">Todavía no hay compras registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center gap-2 mt-3 text-muted small"><span>Mostrando {{ $compras->firstItem() ?? 0 }} a {{ $compras->lastItem() ?? 0 }} de {{ $compras->total() }} compras</span>{{ $compras->links('roles.pagination') }}</div>
        </div>
    </section>
</section>
@endsection
