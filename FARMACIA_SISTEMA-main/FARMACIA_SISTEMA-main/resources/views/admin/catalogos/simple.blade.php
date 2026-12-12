@extends('layouts.admin')

@section('title', $title)

@section('content')
<style>
    .simple-catalog-page {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .simple-catalog-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .simple-catalog-heading h1 {
        margin: 0;
        color: #1d2b45;
        font-size: 1.45rem;
        font-weight: 800;
    }

    .simple-catalog-heading p {
        margin: 4px 0 0;
        color: #8390a5;
        font-size: .8rem;
    }

    .simple-catalog-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 12px;
        box-shadow: 0 7px 22px rgba(40, 62, 100, .045);
    }

    .simple-catalog-card h2 {
        margin: 0;
        padding: 17px 19px 0;
        color: #293852;
        font-size: .93rem;
        font-weight: 800;
    }

    .simple-catalog-body {
        padding: 15px 19px 18px;
    }

    .simple-catalog-filter {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }

    .simple-catalog-table {
        margin-bottom: 0;
    }

    .simple-catalog-table thead th {
        color: #718099;
        background: #f7f9fc;
        font-size: .68rem;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .simple-catalog-table td {
        color: #52617a;
        font-size: .77rem;
        vertical-align: middle;
    }

    .simple-catalog-actions {
        display: flex;
        justify-content: flex-end;
        gap: 5px;
        white-space: nowrap;
    }

    .simple-catalog-actions .btn {
        width: 31px;
        height: 30px;
        padding: 0;
    }

    .simple-catalog-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 14px;
        color: #8390a5;
        font-size: .73rem;
    }

    .simple-catalog-pagination .pagination {
        margin: 0;
    }

    .simple-catalog-dialog {
        width: min(500px, calc(100% - 24px));
        max-height: min(90vh, 700px);
        padding: 0;
        overflow: auto;
        border: 0;
        border-radius: 13px;
        color: #2a3b52;
        box-shadow: 0 20px 60px rgba(17, 24, 39, .25);
    }

    .simple-catalog-dialog::backdrop {
        background: rgba(15, 23, 42, .55);
        backdrop-filter: blur(2px);
    }

    .simple-catalog-dialog header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 19px;
        color: #fff;
        background: #3e67d6;
    }

    .simple-catalog-dialog header h2 {
        margin: 0;
        color: inherit;
        font-size: 1rem;
        font-weight: 800;
    }

    .simple-catalog-dialog header button {
        filter: invert(1);
    }

    .simple-catalog-dialog-body {
        display: flex;
        flex-direction: column;
        gap: 13px;
        padding: 19px;
        background: #fff;
    }

    .simple-catalog-dialog-body label {
        display: block;
        margin-bottom: 6px;
        color: #354765;
        font-size: .78rem;
        font-weight: 700;
    }

    .simple-catalog-dialog footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 0 19px 19px;
        background: #fff;
    }

    @media (max-width: 620px) {
        .simple-catalog-heading {
            align-items: flex-start;
        }

        .simple-catalog-filter,
        .simple-catalog-pagination {
            align-items: flex-start;
            flex-direction: column;
        }

        .simple-catalog-filter .input-group {
            width: 100%;
        }
    }
</style>

<section class="simple-catalog-page">
    <header class="simple-catalog-heading">
        <div>
            <h1>{{ $title }}</h1>
            <p>Administra los datos que organizan el catálogo de productos.</p>
        </div>
        <button type="button" class="btn btn-primary" data-open-catalog-dialog="create-catalog-item">
            <i class="bi bi-plus-lg"></i> Nueva {{ $singular }}
        </button>
    </header>

    @if(session('success'))
        <div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mb-0" role="alert">{{ session('error') }}</div>
    @endif
    @if($errors->getBag('createCatalogItem')->any() || $errors->getBag('updateCatalogItem')->any())
        <div class="alert alert-danger mb-0" role="alert">Revisa los campos indicados en el formulario.</div>
    @endif

    <section class="simple-catalog-card">
        <h2>Listado de {{ $title }}</h2>
        <div class="simple-catalog-body">
            <form method="GET" action="{{ route($routePrefix . '.index') }}" class="simple-catalog-filter">
                <div class="input-group">
                    <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar {{ $singular }}..." aria-label="Buscar {{ $singular }}">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </div>
                @if($search !== '')
                    <a href="{{ route($routePrefix . '.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif
            </form>

            <div class="text-muted mb-2" role="status" aria-live="polite">
                {{ $items->total() }} {{ $items->total() === 1 ? 'registro encontrado' : 'registros encontrados' }}
            </div>
            <div class="table-responsive">
                <table class="table table-hover simple-catalog-table">
                    <thead>
                        <tr>
                            <th style="width: 55px;">#</th>
                            @foreach($fields as $field)
                                @if($field['type'] !== 'textarea')
                                    <th>{{ $field['label'] }}</th>
                                @endif
                            @endforeach
                            <th class="text-end" style="width: 100px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $items->firstItem() + $loop->index }}</td>
                                @foreach($fields as $field)
                                    @if($field['type'] !== 'textarea')
                                        <td>{{ $item->{$field['name']} ?: '—' }}</td>
                                    @endif
                                @endforeach
                                <td>
                                    <div class="simple-catalog-actions">
                                        <button type="button" class="btn btn-outline-primary btn-sm" data-open-catalog-dialog="edit-catalog-item-{{ $item->id }}" aria-label="Editar {{ $item->nombre }}" title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form method="POST" action="{{ route($routePrefix . '.destroy', $item) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Eliminar {{ $item->nombre }}" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ count($fields) + 2 }}" class="py-4 text-center text-muted">{{ $search !== '' ? 'No se encontraron registros.' : 'Todavía no hay registros.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="simple-catalog-pagination">
                <span>Mostrando {{ $items->firstItem() ?? 0 }} a {{ $items->lastItem() ?? 0 }} de {{ $items->total() }} registros</span>
                {{ $items->links('roles.pagination') }}
            </div>
        </div>
    </section>
</section>

<dialog class="simple-catalog-dialog" id="create-catalog-item" aria-labelledby="create-catalog-item-title">
    <form method="POST" action="{{ route($routePrefix . '.store') }}">
        @csrf
        <header>
            <h2 id="create-catalog-item-title">Nueva {{ $singular }}</h2>
            <button type="button" class="btn-close" data-close-catalog-dialog aria-label="Cerrar"></button>
        </header>
        <div class="simple-catalog-dialog-body">
            @foreach($fields as $field)
                <div>
                    <label for="create-catalog-{{ $field['name'] }}">{{ $field['label'] }}</label>
                    @if($field['type'] === 'textarea')
                        <textarea id="create-catalog-{{ $field['name'] }}" name="{{ $field['name'] }}" class="form-control @error($field['name'], 'createCatalogItem') is-invalid @enderror" rows="3" maxlength="1000">{{ $errors->getBag('createCatalogItem')->any() ? old($field['name']) : '' }}</textarea>
                    @else
                        <input id="create-catalog-{{ $field['name'] }}" type="text" name="{{ $field['name'] }}" value="{{ $errors->getBag('createCatalogItem')->any() ? old($field['name']) : '' }}" class="form-control @error($field['name'], 'createCatalogItem') is-invalid @enderror" maxlength="{{ $field['name'] === 'unidad' ? 50 : 150 }}" @if($field['required']) required @endif>
                    @endif
                    @error($field['name'], 'createCatalogItem')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach
        </div>
        <footer>
            <button type="button" class="btn btn-outline-secondary" data-close-catalog-dialog>Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </footer>
    </form>
</dialog>

@foreach($items as $item)
    @php
        $isEditingWithErrors = $errors->getBag('updateCatalogItem')->any()
            && (string) old('catalog_item_id') === (string) $item->id;
    @endphp
    <dialog class="simple-catalog-dialog" id="edit-catalog-item-{{ $item->id }}" aria-labelledby="edit-catalog-item-title-{{ $item->id }}">
        <form method="POST" action="{{ route($routePrefix . '.update', $item) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="catalog_item_id" value="{{ $item->id }}">
            <header>
                <h2 id="edit-catalog-item-title-{{ $item->id }}">Editar {{ $singular }}</h2>
                <button type="button" class="btn-close" data-close-catalog-dialog aria-label="Cerrar"></button>
            </header>
            <div class="simple-catalog-dialog-body">
                @foreach($fields as $field)
                    <div>
                        <label for="edit-catalog-{{ $item->id }}-{{ $field['name'] }}">{{ $field['label'] }}</label>
                        @if($field['type'] === 'textarea')
                            <textarea id="edit-catalog-{{ $item->id }}-{{ $field['name'] }}" name="{{ $field['name'] }}" class="form-control @if($isEditingWithErrors && $errors->getBag('updateCatalogItem')->has($field['name'])) is-invalid @endif" rows="3" maxlength="1000">{{ $isEditingWithErrors ? old($field['name']) : $item->{$field['name']} }}</textarea>
                        @else
                            <input id="edit-catalog-{{ $item->id }}-{{ $field['name'] }}" type="text" name="{{ $field['name'] }}" value="{{ $isEditingWithErrors ? old($field['name']) : $item->{$field['name']} }}" class="form-control @if($isEditingWithErrors && $errors->getBag('updateCatalogItem')->has($field['name'])) is-invalid @endif" maxlength="{{ $field['name'] === 'unidad' ? 50 : 150 }}" @if($field['required']) required @endif>
                        @endif
                        @if($isEditingWithErrors)
                            @error($field['name'], 'updateCatalogItem')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @endif
                    </div>
                @endforeach
            </div>
            <footer>
                <button type="button" class="btn btn-outline-secondary" data-close-catalog-dialog>Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </footer>
        </form>
    </dialog>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-open-catalog-dialog]').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById(button.dataset.openCatalogDialog)?.showModal();
            });
        });
        document.querySelectorAll('[data-close-catalog-dialog]').forEach(function (button) {
            button.addEventListener('click', function () {
                button.closest('dialog')?.close();
            });
        });
        document.querySelectorAll('.simple-catalog-dialog').forEach(function (dialog) {
            dialog.addEventListener('click', function (event) {
                if (event.target === dialog) dialog.close();
            });
        });
        @if($errors->getBag('createCatalogItem')->any())
            document.getElementById('create-catalog-item')?.showModal();
        @endif
        @if($errors->getBag('updateCatalogItem')->any() && old('catalog_item_id'))
            document.getElementById('edit-catalog-item-{{ old('catalog_item_id') }}')?.showModal();
        @endif
    });
</script>
@endsection
