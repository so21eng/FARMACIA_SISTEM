@extends('layouts.admin')

@section('title', 'Productos')

@section('content')
<style>
    .products-page {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .products-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .products-heading h1 {
        margin: 0;
        color: #1d2b45;
        font-size: 1.45rem;
        font-weight: 800;
    }

    .products-heading p {
        margin: 4px 0 0;
        color: #8390a5;
        font-size: .8rem;
    }

    .products-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 12px;
        box-shadow: 0 7px 22px rgba(40, 62, 100, .045);
    }

    .products-card h2 {
        margin: 0;
        padding: 17px 19px 0;
        color: #293852;
        font-size: .93rem;
        font-weight: 800;
    }

    .products-card-body {
        padding: 15px 19px 18px;
    }

    .products-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 14px;
        color: #8390a5;
        font-size: .73rem;
    }

    .products-pagination .pagination {
        margin: 0;
    }

    .products-table {
        min-width: 900px;
    }

    .products-table thead th {
        color: #718099;
        background: #f7f9fc;
        font-size: .67rem;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .products-table td {
        color: #52617a;
        font-size: .75rem;
        vertical-align: middle;
    }

    .products-table .product-name {
        color: #293852;
        font-weight: 800;
    }

    .products-table .product-code {
        display: block;
        margin-top: 2px;
        color: #8d99aa;
        font-size: .65rem;
    }

    .product-actions {
        display: flex;
        justify-content: flex-end;
        gap: 4px;
        white-space: nowrap;
    }

    .product-actions .btn {
        width: 30px;
        height: 29px;
        padding: 0;
    }

    .product-delete-dialog {
        width: min(440px, calc(100% - 24px));
        padding: 0;
        overflow: hidden;
        border: 0;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(17, 24, 39, .28);
    }

    .product-delete-dialog::backdrop {
        background: rgba(15, 23, 42, .48);
        backdrop-filter: blur(2px);
    }

    .product-delete-dialog-body {
        padding: 24px 28px 20px;
        background: #fff;
    }

    .product-delete-icon {
        display: grid;
        width: 54px;
        height: 54px;
        place-items: center;
        margin: 0 auto 13px;
        color: #f27474;
        border: 2px solid #f27474;
        border-radius: 50%;
        font-size: 1.65rem;
        line-height: 1;
    }

    .product-delete-dialog h2 {
        margin: 0 0 7px;
        color: #545454;
        font-size: 1.13rem;
        font-weight: 700;
    }

    .product-delete-dialog p {
        margin: 0 0 9px;
        color: #666;
        font-size: .78rem;
    }

    .product-delete-relations {
        display: inline-flex;
        flex-direction: column;
        align-items: flex-start;
        margin: 0 auto 12px;
        padding-left: 20px;
        color: #555;
        font-size: .77rem;
        text-align: left;
    }

    .product-delete-note {
        margin-bottom: 15px !important;
        color: #777 !important;
        font-size: .72rem !important;
    }

    .product-details-dialog {
        width: min(520px, calc(100% - 24px));
        max-height: 85vh;
        padding: 0;
        overflow: auto;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 20px 60px rgba(17, 24, 39, .25);
    }

    .product-details-dialog::backdrop {
        background: rgba(15, 23, 42, .48);
        backdrop-filter: blur(2px);
    }

    .product-details-dialog header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 18px;
        color: #fff;
        background: #3e67d6;
    }

    .product-details-dialog header h2 {
        margin: 0;
        padding: 0;
        color: inherit;
        font-size: .98rem;
        font-weight: 800;
    }

    .product-details-dialog header button {
        filter: invert(1);
    }

    .product-details-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
        padding: 18px;
    }

    .product-details-image {
        display: grid;
        min-height: 170px;
        place-items: center;
        overflow: hidden;
        border: 1px solid #e7edf5;
        border-radius: 8px;
        background: #f4f7fb;
    }

    .product-details-image img {
        width: 100%;
        height: 190px;
        object-fit: contain;
    }

    .product-details-image span {
        color: #8390a5;
        font-size: .75rem;
    }

    .product-details-list div {
        min-width: 0;
    }

    .product-details-list dt {
        margin-bottom: 3px;
        color: #8794a8;
        font-size: .68rem;
        font-weight: 600;
    }

    .product-details-list dd {
        margin: 0;
        overflow-wrap: anywhere;
        color: #293852;
        font-size: .78rem;
        font-weight: 700;
    }

    @media (max-width: 620px) {
        .products-heading,
        .products-pagination {
            align-items: flex-start;
            flex-direction: column;
        }

        .product-details-list {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="products-page">
    <header class="products-heading">
        <div>
            <h1>Productos</h1>
            <p>Administra los productos farmacéuticos de tu catálogo.</p>
        </div>
        <a href="{{ route('admin.productos.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo producto</a>
    </header>

    @if(session('success'))
        <div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>
    @endif
    @if(session('deleteBlocked'))
        <dialog class="product-delete-dialog" id="product-delete-blocked-dialog" aria-labelledby="product-delete-blocked-title">
            <div class="product-delete-dialog-body">
                <span class="product-delete-icon" aria-hidden="true"><i class="bi bi-x-lg"></i></span>
                <h2 id="product-delete-blocked-title">No se puede eliminar</h2>
                <p>El producto <strong>{{ session('deleteBlocked.product') }}</strong> tiene:</p>
                <ul class="product-delete-relations">
                    @foreach(session('deleteBlocked.relations', []) as $relation)
                        <li>{{ $relation['count'] }} {{ $relation['label'] }}</li>
                    @endforeach
                </ul>
                <p class="product-delete-note">Debes quitar las relaciones antes de eliminar.</p>
                <button type="button" class="btn btn-danger btn-sm" data-close-delete-blocked>Entendido</button>
            </div>
        </dialog>
    @endif

    <section class="products-card">
        <h2>Listado de productos</h2>
        <div class="products-card-body">
            <form method="GET" action="{{ route('admin.productos.index') }}" class="mb-3">
                <div class="input-group">
                    <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar por código o nombre..." aria-label="Buscar producto">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                    @if($search !== '')
                        <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    @endif
                </div>
            </form>
            <div class="text-muted mb-2" role="status" aria-live="polite">
                {{ $productos->total() }} {{ $productos->total() === 1 ? 'producto registrado' : 'productos registrados' }}
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 products-table">
                    <thead>
                        <tr>
                            <th>Categoría</th>
                            <th>Laboratorio</th>
                            <th>Nombre comercial</th>
                            <th>Nombre genérico</th>
                            <th>Concentración</th>
                            <th>Receta</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productos as $producto)
                            <tr>
                                <td>{{ $producto->categoria->nombre }}</td>
                                <td>{{ $producto->laboratorio?->nombre ?? '—' }}</td>
                                <td><span class="product-name">{{ $producto->nombre_comercial }}</span><small class="product-code">{{ $producto->codigo_producto }}</small></td>
                                <td>{{ $producto->nombre_generico }}</td>
                                <td>{{ $producto->concentracion ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $producto->usa_receta ? 'text-bg-warning' : 'text-bg-light' }}">
                                        {{ $producto->usa_receta ? 'Sí' : 'No' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="product-actions">
                                        <button type="button" class="btn btn-outline-info btn-sm" data-open-product-details="product-details-{{ $producto->id }}" aria-label="Ver {{ $producto->nombre_comercial }}" title="Ver producto"><i class="bi bi-eye"></i></button>
                                        <a href="{{ route('admin.productos.edit', $producto) }}" class="btn btn-outline-primary btn-sm" aria-label="Editar {{ $producto->nombre_comercial }}" title="Editar"><i class="bi bi-pencil-square"></i></a>
                                        <form method="POST" action="{{ route('admin.productos.destroy', $producto) }}" data-product-delete-form>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Eliminar {{ $producto->nombre_comercial }}" title="Eliminar"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-4 text-center text-muted">{{ $search !== '' ? 'No se encontraron productos.' : 'Todavía no hay productos registrados.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="products-pagination">
                <span>Mostrando {{ $productos->firstItem() ?? 0 }} a {{ $productos->lastItem() ?? 0 }} de {{ $productos->total() }} registros</span>
                {{ $productos->links('roles.pagination') }}
            </div>
        </div>
    </section>
</section>

@foreach($productos as $producto)
    <dialog class="product-details-dialog" id="product-details-{{ $producto->id }}" aria-labelledby="product-details-title-{{ $producto->id }}">
        <header>
            <h2 id="product-details-title-{{ $producto->id }}">{{ $producto->nombre_comercial }}</h2>
            <button type="button" class="btn-close" data-close-product-details aria-label="Cerrar"></button>
        </header>
        <dl class="product-details-list">
            <div class="product-details-image">
                @if($producto->imagen)
                    <img src="{{ Storage::disk('public')->url($producto->imagen) }}" alt="Imagen de {{ $producto->nombre_comercial }}">
                @else
                    <span><i class="bi bi-image"></i> Sin imagen registrada</span>
                @endif
            </div>
            <div><dt>Código</dt><dd>{{ $producto->codigo_producto }}</dd></div>
            <div><dt>Código de barras</dt><dd>{{ $producto->codigo_barra ?: '—' }}</dd></div>
            <div><dt>Nombre genérico</dt><dd>{{ $producto->nombre_generico }}</dd></div>
            <div><dt>Categoría</dt><dd>{{ $producto->categoria->nombre }}</dd></div>
            <div><dt>Laboratorio</dt><dd>{{ $producto->laboratorio?->nombre ?? '—' }}</dd></div>
            <div><dt>Forma farmacéutica</dt><dd>{{ $producto->formaFarmaceutica?->nombre ?? '—' }}</dd></div>
            <div><dt>Presentación</dt><dd>{{ $producto->presentacion?->nombre ?? '—' }}</dd></div>
            <div><dt>Concentración</dt><dd>{{ $producto->concentracion ?: '—' }}</dd></div>
            <div><dt>Unidad de medida</dt><dd>{{ $producto->unidad_medida ?: '—' }}</dd></div>
            <div><dt>Requiere receta</dt><dd>{{ $producto->usa_receta ? 'Sí' : 'No' }}</dd></div>
            <div><dt>Acción terapéutica</dt><dd>{{ $producto->accion_terapeutica ?: '—' }}</dd></div>
        </dl>
    </dialog>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-open-product-details]').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById(button.dataset.openProductDetails)?.showModal();
            });
        });

        document.querySelectorAll('[data-close-product-details]').forEach(function (button) {
            button.addEventListener('click', function () {
                button.closest('dialog')?.close();
            });
        });

        document.querySelectorAll('.product-details-dialog').forEach(function (dialog) {
            dialog.addEventListener('click', function (event) {
                if (event.target === dialog) dialog.close();
            });
        });

        document.querySelectorAll('[data-product-delete-form]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                const productName = form.querySelector('button[aria-label^="Eliminar"]')?.getAttribute('aria-label').replace('Eliminar ', '') || 'este producto';

                if (typeof Swal === 'undefined') {
                    if (window.confirm('¿Eliminar ' + productName + '?')) form.submit();
                    return;
                }

                Swal.fire({
                    title: '¿Eliminar producto?',
                    text: 'Se eliminará ' + productName + '.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                }).then(function (result) {
                    if (result.isConfirmed) form.submit();
                });
            });
        });

        const blockedDialog = document.getElementById('product-delete-blocked-dialog');
        if (blockedDialog) {
            blockedDialog.showModal();
            blockedDialog.querySelector('[data-close-delete-blocked]')?.addEventListener('click', function () {
                blockedDialog.close();
            });
            blockedDialog.addEventListener('click', function (event) {
                if (event.target === blockedDialog) blockedDialog.close();
            });
        }
    });
</script>
@endsection
