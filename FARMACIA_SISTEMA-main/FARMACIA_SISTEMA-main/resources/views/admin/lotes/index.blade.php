@extends('layouts.admin')

@section('title', 'Lotes')

@section('content')
<style>
    .lots-page { display: flex; flex-direction: column; gap: 16px; }
    .lots-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .lots-heading h1 { margin: 0; color: #1d2b45; font-size: 1.45rem; font-weight: 800; }
    .lots-heading p { margin: 4px 0 0; color: #8390a5; font-size: .8rem; }
    .lots-card { overflow: hidden; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .lots-card h2 { margin: 0; padding: 17px 19px 0; color: #293852; font-size: .93rem; font-weight: 800; }
    .lots-card-body { padding: 15px 19px 18px; }
    .lots-pagination { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 14px; color: #8390a5; font-size: .73rem; }
    .lots-pagination .pagination { margin: 0; }
    .lot-view-dialog { width: min(680px, calc(100% - 24px)); max-height: 85vh; padding: 0; overflow: auto; border: 0; border-radius: 13px; box-shadow: 0 20px 60px rgba(17, 24, 39, .25); }
    .lot-view-dialog::backdrop { background: rgba(15, 23, 42, .55); backdrop-filter: blur(2px); }
    .lot-view-dialog header { display: flex; align-items: center; justify-content: space-between; padding: 16px 19px; color: #fff; background: #3e67d6; }
    .lot-view-dialog header h2 { margin: 0; color: inherit; font-size: 1rem; font-weight: 800; }
    .lot-view-dialog header button { filter: invert(1); }
    .lot-view-content { padding: 18px 19px; background: #fff; }
    .lots-product-count { display: inline-flex; min-width: 25px; height: 23px; align-items: center; justify-content: center; padding: 0 7px; color: #315dcf; background: #edf2ff; border-radius: 20px; font-size: .69rem; font-weight: 800; }
    @media (max-width: 620px) { .lots-heading, .lots-pagination { align-items: flex-start; flex-direction: column; } }
</style>

<section class="lots-page">
    <header class="lots-heading">
        <div><h1>Lotes</h1><p>Controla los lotes, sus proveedores, productos y fechas de vencimiento.</p></div>
        <a href="{{ route('admin.lotes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo lote</a>
    </header>
    @if(session('success'))<div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger mb-0" role="alert">{{ session('error') }}</div>@endif
    <section class="lots-card">
        <h2>Listado de lotes registrados</h2>
        <div class="lots-card-body">
            <form method="GET" action="{{ route('admin.lotes.index') }}" class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar por proveedor o código de lote..." aria-label="Buscar lote">
                    <button class="btn btn-primary" type="submit">Buscar</button>
                    @if($search !== '')<a href="{{ route('admin.lotes.index') }}" class="btn btn-outline-secondary">Limpiar</a>@endif
                </div>
            </form>
            <div class="text-muted mb-2" role="status">{{ $lotes->total() }} {{ $lotes->total() === 1 ? 'lote registrado' : 'lotes registrados' }}</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th style="width: 55px;">#</th><th>Proveedor</th><th>Nombre lote</th><th>Vencimiento</th><th>Productos</th><th class="text-end">Acción</th></tr></thead>
                    <tbody>
                        @forelse($lotes as $lote)
                            <tr>
                                <td>{{ $lotes->firstItem() + $loop->index }}</td>
                                <td>{{ $lote->proveedor->nombre }}</td>
                                <td>{{ $lote->codigo }}</td>
                                <td>
                                    <span class="{{ $lote->fecha_vencimiento->isBefore(today()) ? 'text-danger fw-bold' : '' }}">{{ $lote->fecha_vencimiento->format('d/m/Y') }}</span>
                                    @if($lote->fecha_vencimiento->isBefore(today()))<small class="d-block text-danger">Vencido</small>@endif
                                </td>
                                <td><span class="lots-product-count">{{ $lote->productos->count() }}</span></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-info btn-sm text-white" data-open-lot-dialog="view-lot-{{ $lote->id }}" title="Ver productos"><i class="bi bi-eye"></i> Ver productos</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-4 text-center text-muted">{{ $search !== '' ? 'No se encontraron lotes.' : 'Todavía no hay lotes registrados.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="lots-pagination"><span>Mostrando {{ $lotes->firstItem() ?? 0 }} a {{ $lotes->lastItem() ?? 0 }} de {{ $lotes->total() }} registros</span>{{ $lotes->links('roles.pagination') }}</div>
        </div>
    </section>
</section>

@foreach($lotes as $lote)
    <dialog class="lot-view-dialog" id="view-lot-{{ $lote->id }}" aria-labelledby="view-lot-title-{{ $lote->id }}">
        <header><h2 id="view-lot-title-{{ $lote->id }}">Productos del lote {{ $lote->codigo }}</h2><button type="button" class="btn-close" data-close-lot-dialog aria-label="Cerrar"></button></header>
        <div class="lot-view-content">
            <p class="small text-muted">Proveedor: {{ $lote->proveedor->nombre }} · Vencimiento: {{ $lote->fecha_vencimiento->format('d/m/Y') }}</p>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Código</th><th>Producto</th><th class="text-end">Cantidad</th><th class="text-end">Costo unitario</th></tr></thead>
                    <tbody>
                        @forelse($lote->productos as $producto)
                            <tr><td>{{ $producto->codigo_producto }}</td><td>{{ $producto->nombre_comercial }}</td><td class="text-end">{{ number_format((float) $producto->pivot->cantidad, 3) }}</td><td class="text-end">{{ $producto->pivot->costo_unitario === null ? '—' : number_format((float) $producto->pivot->costo_unitario, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="py-3 text-center text-muted">Este lote todavía no tiene productos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </dialog>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-open-lot-dialog]').forEach(function (button) {
            button.addEventListener('click', function () { document.getElementById(button.dataset.openLotDialog)?.showModal(); });
        });
        document.querySelectorAll('[data-close-lot-dialog]').forEach(function (button) {
            button.addEventListener('click', function () { button.closest('dialog')?.close(); });
        });
        document.querySelectorAll('.lot-view-dialog').forEach(function (dialog) {
            dialog.addEventListener('click', function (event) { if (event.target === dialog) dialog.close(); });
        });
    });
</script>
@endsection
