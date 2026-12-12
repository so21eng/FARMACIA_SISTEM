<style>
    .categories-page {
        width: 100%;
        min-height: calc(100vh - 48px);
    }

    .categories-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
    }

    .categories-modal {
        position: fixed;
        inset: 0;
        z-index: 1050;
        display: none;
        align-items: center;
        justify-content: center;
        overflow-y: auto;
        padding: 16px;
        background: rgba(0, 0, 0, 0.5);
    }

    .categories-modal.show {
        display: flex;
    }

    .categories-modal .modal-dialog {
        width: min(100%, 520px);
        margin: auto;
    }

    .categories-modal .modal-content {
        overflow: hidden;
        border: 1px solid rgba(20, 25, 35, 0.08);
        border-radius: 12px;
        background: #fff;
        color: #2a3b52;
        box-shadow: 0 16px 40px rgba(17, 24, 39, 0.2);
    }

    .categories-modal .modal-body,
    .categories-modal .modal-footer {
        background: #fff;
    }

    .categories-modal .modal-body {
        padding: 18px 20px;
    }

    .categories-modal .modal-footer {
        padding: 0 20px 20px;
    }

    #createCategoriaModal .modal-header {
        color: #fff;
        background: #2d6fe8;
    }

    #createCategoriaModal .modal-title,
    [id^="editCategoriaModal"] .modal-title {
        color: #fff;
        font-weight: 700;
    }

    #createCategoriaModal .btn-close,
    [id^="editCategoriaModal"] .btn-close {
        filter: invert(1);
    }

    [id^="editCategoriaModal"] .modal-header {
        color: #fff;
        background: #198754;
    }

    .category-form-label {
        display: block;
        margin-bottom: 8px;
        color: #354765;
        font-weight: 600;
    }

    .category-input-shell {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 44px;
        padding: 0 12px;
        border: 1px solid rgba(38, 50, 69, 0.16);
        border-radius: 8px;
        background: #fff;
        box-sizing: border-box;
    }

    .category-input-shell:focus-within {
        border-color: #3d6dd7;
        box-shadow: 0 0 0 0.15rem rgba(61, 109, 215, 0.15);
    }

    .category-input-shell.is-invalid {
        border-color: #dc3545;
    }

    .category-input-icon {
        flex: 0 0 20px;
        color: #9ab0d1;
        font-size: 17px;
        text-align: center;
    }

    .category-input-shell .form-control {
        min-width: 0;
        min-height: 42px;
        padding: 8px 0;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .category-input-shell .form-control:focus {
        border: 0;
        box-shadow: none;
    }

    .categories-pagination {
        min-height: 34px;
    }

    .categories-pagination-info {
        font-size: 0.8rem;
        white-space: nowrap;
    }

    .categories-pagination nav {
        margin-left: auto;
    }

    .categories-pagination .pagination {
        margin-bottom: 0;
    }

    @media (max-width: 575.98px) {
        .categories-pagination {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 8px;
        }

        .categories-pagination nav {
            margin-left: 0;
        }
    }
</style>

@extends('layouts.admin')

@section('content')
<div class="categories-page">
    <div class="d-flex justify-content-between align-items-center mb-3" style="max-width: 1100px;">
        <h1 class="mb-0" style="font-size: 28px; font-weight: 700; color: #1f3458;">Categorías</h1>
        <button type="button" class="btn btn-primary" data-category-modal-target="createCategoriaModal">+ Nueva categoría</button>
    </div>

    <div class="row">
        <div class="col-md-10 col-lg-9">
            <div class="card categories-card">
                <div class="card-header" style="background: transparent; padding-bottom: 0;">
                    <h5 class="card-title" style="font-size: 16px; color: #555;">Listado de categorías registradas</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.categorias.index') }}" class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar categoría..." aria-label="Buscar categoría">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                            @if($search !== '')
                                <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                            @endif
                        </div>
                    </form>

                    <div class="alert alert-info py-2 mb-3" role="status" aria-live="polite">
                        {{ $categorias->total() }} {{ $categorias->total() === 1 ? 'resultado encontrado' : 'resultados encontrados' }}
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Nombre</th>
                                    <th style="text-align: right; width: 120px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categorias as $categoria)
                                    <tr>
                                        <td>{{ $categorias->firstItem() + $loop->index }}</td>
                                        <td>{{ $categoria->nombre }}</td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 4px;">
                                                <button type="button" class="btn btn-success btn-sm" data-category-modal-target="editCategoriaModal{{ $categoria->id }}" title="Editar" style="padding: 4px 10px;"><i class="bi bi-pencil-fill"></i></button>
                                                <form action="{{ route('admin.categorias.destroy', $categoria) }}" method="POST" id="delete-categoria-form-{{ $categoria->id }}" style="margin: 0; display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm" title="Eliminar" style="padding: 4px 10px;" onclick="confirmCategoriaDelete({{ $categoria->id }})"><i class="bi bi-trash-fill"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            {{ $search !== '' ? 'No se encontraron categorías con ese nombre.' : 'No hay categorías registradas.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 categories-pagination">
                        <div class="text-muted categories-pagination-info">
                            Mostrando {{ $categorias->firstItem() ?? 0 }} a {{ $categorias->lastItem() ?? 0 }} de {{ $categorias->total() }} registros
                        </div>
                        {{ $categorias->links('roles.pagination') }}
                    </div>

                    @foreach($categorias as $categoria)
                        @php
                            $isEditingCategoriaWithErrors = $errors->getBag('updateCategoria')->any()
                                && (string) old('categoria_id') === (string) $categoria->id;
                        @endphp
                        <div class="categories-modal" id="editCategoriaModal{{ $categoria->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="categoria_id" value="{{ $categoria->id }}">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar categoría</h5>
                                            <button type="button" class="btn-close" data-category-modal-close="editCategoriaModal{{ $categoria->id }}" aria-label="Cerrar"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label for="edit-categoria-name-{{ $categoria->id }}" class="category-form-label">Nombre</label>
                                            <div class="category-input-shell @if($isEditingCategoriaWithErrors && $errors->getBag('updateCategoria')->has('nombre')) is-invalid @endif">
                                                <span class="category-input-icon" aria-hidden="true"><i class="bi bi-tag"></i></span>
                                                <input id="edit-categoria-name-{{ $categoria->id }}" type="text" name="nombre" value="{{ $isEditingCategoriaWithErrors ? old('nombre') : $categoria->nombre }}" class="form-control" maxlength="150" placeholder="Nombre de la categoría" required>
                                            </div>
                                            @if($isEditingCategoriaWithErrors)
                                                @error('nombre', 'updateCategoria')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-category-modal-close="editCategoriaModal{{ $categoria->id }}">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">Guardar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="categories-modal" id="createCategoriaModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.categorias.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Crear categoría</h5>
                    <button type="button" class="btn-close" data-category-modal-close="createCategoriaModal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <label for="new-categoria-name" class="category-form-label">Nombre</label>
                    <div class="category-input-shell @if($errors->getBag('createCategoria')->has('nombre')) is-invalid @endif">
                        <span class="category-input-icon" aria-hidden="true"><i class="bi bi-tag"></i></span>
                        <input id="new-categoria-name" type="text" name="nombre" value="{{ $errors->getBag('createCategoria')->any() ? old('nombre') : '' }}" class="form-control" maxlength="150" placeholder="Nombre de la categoría" required>
                    </div>
                    @error('nombre', 'createCategoria')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-category-modal-close="createCategoriaModal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                title: 'Mensaje',
                text: @json(session('success')),
                icon: 'success',
                confirmButtonText: 'Aceptar'
            });
        });
    </script>
@endif

<script>
    function openCategoriaModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeCategoriaModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function confirmCategoriaDelete(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: '¿Deseas eliminar esta categoría?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(function (result) {
            if (result.isConfirmed) {
                document.getElementById('delete-categoria-form-' + id).submit();
            }
        });
    }

    document.querySelectorAll('[data-category-modal-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            openCategoriaModal(this.dataset.categoryModalTarget);
        });
    });

    document.querySelectorAll('[data-category-modal-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            closeCategoriaModal(this.dataset.categoryModalClose);
        });
    });

    document.querySelectorAll('.categories-modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeCategoriaModal(modal.id);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.categories-modal.show').forEach(function (modal) {
                closeCategoriaModal(modal.id);
            });
        }
    });

    @if($errors->getBag('createCategoria')->any())
        openCategoriaModal('createCategoriaModal');
    @endif

    @if($errors->getBag('updateCategoria')->any() && old('categoria_id'))
        openCategoriaModal('editCategoriaModal{{ old('categoria_id') }}');
    @endif
</script>
@endsection
