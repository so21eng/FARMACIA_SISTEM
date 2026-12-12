<style>
    .branches-page {
        width: 100%;
        min-height: calc(100vh - 48px);
    }

    .branches-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
    }

    .branches-modal {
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

    .branches-modal.show {
        display: flex;
    }

    .branches-modal .modal-dialog {
        width: min(100%, 560px);
        margin: auto;
    }

    .branches-modal .modal-content {
        display: flex;
        flex-direction: column;
        width: 100%;
        overflow: hidden;
        border: 1px solid rgba(20, 25, 35, 0.08);
        border-radius: 12px;
        background: #fff;
        color: #2a3b52;
        box-shadow: 0 16px 40px rgba(17, 24, 39, 0.2);
    }

    .branches-modal .modal-body,
    .branches-modal .modal-footer {
        background: #fff;
    }

    .branches-modal .modal-body {
        padding: 18px 20px;
    }

    .branches-modal .modal-footer {
        padding: 0 20px 20px;
    }

    #createSucursalModal .modal-header {
        color: #fff;
        background: #2d6fe8;
    }

    #createSucursalModal .modal-title,
    [id^="editSucursalModal"] .modal-title {
        color: #fff;
        font-weight: 700;
    }

    #createSucursalModal .btn-close,
    [id^="editSucursalModal"] .btn-close {
        filter: invert(1);
    }

    [id^="editSucursalModal"] .modal-header {
        color: #fff;
        background: #198754;
    }

    .branch-form-label {
        display: block;
        margin-bottom: 8px;
        color: #354765;
        font-weight: 600;
    }

    .branch-input-shell {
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

    .branch-input-shell:focus-within {
        border-color: #3d6dd7;
        box-shadow: 0 0 0 0.15rem rgba(61, 109, 215, 0.15);
    }

    .branch-input-shell.is-invalid {
        border-color: #dc3545;
    }

    .branch-input-icon {
        flex: 0 0 20px;
        color: #9ab0d1;
        font-size: 17px;
        text-align: center;
    }

    .branch-input-shell .form-control,
    .branch-input-shell .form-select {
        min-width: 0;
        min-height: 42px;
        padding: 8px 0;
        border: 0;
        background-color: transparent;
        box-shadow: none;
    }

    .branch-input-shell .form-control:focus,
    .branch-input-shell .form-select:focus {
        border: 0;
        box-shadow: none;
    }

    .branch-textarea-shell {
        align-items: flex-start;
        padding-top: 8px;
    }

    .branch-input-shell textarea.form-control {
        min-height: 84px;
        resize: vertical;
    }

    .branches-pagination {
        min-height: 34px;
    }

    .branches-pagination-info {
        font-size: 0.8rem;
        white-space: nowrap;
    }

    .branches-pagination nav {
        margin-left: auto;
    }

    .branches-pagination .pagination {
        margin-bottom: 0;
    }

    @media (max-width: 575.98px) {
        .branches-pagination {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 8px;
        }

        .branches-pagination nav {
            margin-left: 0;
        }
    }
</style>

@extends('layouts.admin')

@section('content')
<div class="branches-page">
    <div class="d-flex justify-content-between align-items-center mb-3" style="max-width: 1100px;">
        <h1 class="mb-0" style="font-size: 28px; font-weight: 700; color: #1f3458;">Sucursales</h1>
        <button type="button" class="btn btn-primary" data-branch-modal-target="createSucursalModal">+ Nueva sucursal</button>
    </div>

    @if(session('error'))
        <div class="alert alert-danger mt-2 mb-3" role="alert" style="max-width: 1100px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-10 col-lg-9">
            <div class="card branches-card">
                <div class="card-header" style="background: transparent; padding-bottom: 0;">
                    <h5 class="card-title" style="font-size: 16px; color: #555;">Listado de sucursales registradas</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.sucursales.index') }}" class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar por nombre, dirección o teléfono..." aria-label="Buscar sucursal">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                            @if($search !== '')
                                <a href="{{ route('admin.sucursales.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                            @endif
                        </div>
                    </form>

                    <div class="alert alert-info py-2 mb-3" role="status" aria-live="polite">
                        {{ $sucursales->total() }} {{ $sucursales->total() === 1 ? 'resultado encontrado' : 'resultados encontrados' }}
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Nombre</th>
                                    <th>Dirección</th>
                                    <th>Teléfono</th>
                                    <th>Estado</th>
                                    <th style="text-align: right; width: 120px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sucursales as $sucursal)
                                    <tr>
                                        <td>{{ $sucursales->firstItem() + $loop->index }}</td>
                                        <td>{{ $sucursal->nombre }}</td>
                                        <td>{{ $sucursal->direccion }}</td>
                                        <td>{{ $sucursal->telefono ?: '—' }}</td>
                                        <td>
                                            <span class="badge {{ $sucursal->estado ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $sucursal->estado ? 'Activa' : 'Inactiva' }}
                                            </span>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 4px;">
                                                <button type="button" class="btn btn-success btn-sm" data-branch-modal-target="editSucursalModal{{ $sucursal->id }}" title="Editar" style="padding: 4px 10px;">✎</button>
                                                <form action="{{ route('admin.sucursales.destroy', $sucursal) }}" method="POST" id="delete-sucursal-form-{{ $sucursal->id }}" style="margin: 0; display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm" title="Eliminar" style="padding: 4px 10px;" onclick="confirmSucursalDelete({{ $sucursal->id }})">🗑</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            {{ $search !== '' ? 'No se encontraron sucursales con esos datos.' : 'No hay sucursales registradas.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 branches-pagination">
                        <div class="text-muted branches-pagination-info">
                            Mostrando {{ $sucursales->firstItem() ?? 0 }} a {{ $sucursales->lastItem() ?? 0 }} de {{ $sucursales->total() }} registros
                        </div>
                        {{ $sucursales->links('roles.pagination') }}
                    </div>

                    @foreach($sucursales as $sucursal)
                        @php
                            $isEditingSucursalWithErrors = $errors->getBag('updateSucursal')->any()
                                && (string) old('sucursal_id') === (string) $sucursal->id;
                        @endphp
                        <div class="branches-modal fade" id="editSucursalModal{{ $sucursal->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.sucursales.update', $sucursal) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="sucursal_id" value="{{ $sucursal->id }}">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar sucursal</h5>
                                            <button type="button" class="btn-close" data-branch-modal-close="editSucursalModal{{ $sucursal->id }}" aria-label="Cerrar"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="edit-sucursal-name-{{ $sucursal->id }}" class="branch-form-label">Nombre</label>
                                                <div class="branch-input-shell @if($isEditingSucursalWithErrors && $errors->getBag('updateSucursal')->has('nombre')) is-invalid @endif">
                                                    <span class="branch-input-icon" aria-hidden="true"><i class="bi bi-shop"></i></span>
                                                    <input id="edit-sucursal-name-{{ $sucursal->id }}" type="text" name="nombre" value="{{ $isEditingSucursalWithErrors ? old('nombre') : $sucursal->nombre }}" class="form-control" maxlength="150" placeholder="Nombre de la sucursal" required>
                                                </div>
                                                @if($isEditingSucursalWithErrors)
                                                    @error('nombre', 'updateSucursal')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label for="edit-sucursal-address-{{ $sucursal->id }}" class="branch-form-label">Dirección</label>
                                                <div class="branch-input-shell branch-textarea-shell @if($isEditingSucursalWithErrors && $errors->getBag('updateSucursal')->has('direccion')) is-invalid @endif">
                                                    <span class="branch-input-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                                                    <textarea id="edit-sucursal-address-{{ $sucursal->id }}" name="direccion" class="form-control" placeholder="Dirección de la sucursal" required>{{ $isEditingSucursalWithErrors ? old('direccion') : $sucursal->direccion }}</textarea>
                                                </div>
                                                @if($isEditingSucursalWithErrors)
                                                    @error('direccion', 'updateSucursal')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label for="edit-sucursal-phone-{{ $sucursal->id }}" class="branch-form-label">Teléfono</label>
                                                <div class="branch-input-shell @if($isEditingSucursalWithErrors && $errors->getBag('updateSucursal')->has('telefono')) is-invalid @endif">
                                                    <span class="branch-input-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                                                    <input id="edit-sucursal-phone-{{ $sucursal->id }}" type="text" name="telefono" value="{{ $isEditingSucursalWithErrors ? old('telefono') : $sucursal->telefono }}" class="form-control" maxlength="50" placeholder="Teléfono (opcional)">
                                                </div>
                                                @if($isEditingSucursalWithErrors)
                                                    @error('telefono', 'updateSucursal')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                                @endif
                                            </div>
                                            <div>
                                                <label for="edit-sucursal-status-{{ $sucursal->id }}" class="branch-form-label">Estado</label>
                                                <div class="branch-input-shell @if($isEditingSucursalWithErrors && $errors->getBag('updateSucursal')->has('estado')) is-invalid @endif">
                                                    <span class="branch-input-icon" aria-hidden="true"><i class="bi bi-toggle-on"></i></span>
                                                    <select id="edit-sucursal-status-{{ $sucursal->id }}" name="estado" class="form-select" required>
                                                        <option value="1" @selected(($isEditingSucursalWithErrors ? old('estado') : (int) $sucursal->estado) == 1)>Activa</option>
                                                        <option value="0" @selected(($isEditingSucursalWithErrors ? old('estado') : (int) $sucursal->estado) == 0)>Inactiva</option>
                                                    </select>
                                                </div>
                                                @if($isEditingSucursalWithErrors)
                                                    @error('estado', 'updateSucursal')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                                @endif
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-branch-modal-close="editSucursalModal{{ $sucursal->id }}">Cancelar</button>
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

<div class="branches-modal fade" id="createSucursalModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.sucursales.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Crear sucursal</h5>
                    <button type="button" class="btn-close" data-branch-modal-close="createSucursalModal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="new-sucursal-name" class="branch-form-label">Nombre</label>
                        <div class="branch-input-shell @if($errors->getBag('createSucursal')->has('nombre')) is-invalid @endif">
                            <span class="branch-input-icon" aria-hidden="true"><i class="bi bi-shop"></i></span>
                            <input id="new-sucursal-name" type="text" name="nombre" value="{{ $errors->getBag('createSucursal')->any() ? old('nombre') : '' }}" class="form-control" maxlength="150" placeholder="Nombre de la sucursal" required>
                        </div>
                        @error('nombre', 'createSucursal')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="new-sucursal-address" class="branch-form-label">Dirección</label>
                        <div class="branch-input-shell branch-textarea-shell @if($errors->getBag('createSucursal')->has('direccion')) is-invalid @endif">
                            <span class="branch-input-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                            <textarea id="new-sucursal-address" name="direccion" class="form-control" placeholder="Dirección de la sucursal" required>{{ $errors->getBag('createSucursal')->any() ? old('direccion') : '' }}</textarea>
                        </div>
                        @error('direccion', 'createSucursal')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="new-sucursal-phone" class="branch-form-label">Teléfono</label>
                        <div class="branch-input-shell @if($errors->getBag('createSucursal')->has('telefono')) is-invalid @endif">
                            <span class="branch-input-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                            <input id="new-sucursal-phone" type="text" name="telefono" value="{{ $errors->getBag('createSucursal')->any() ? old('telefono') : '' }}" class="form-control" maxlength="50" placeholder="Teléfono (opcional)">
                        </div>
                        @error('telefono', 'createSucursal')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label for="new-sucursal-status" class="branch-form-label">Estado</label>
                        <div class="branch-input-shell @if($errors->getBag('createSucursal')->has('estado')) is-invalid @endif">
                            <span class="branch-input-icon" aria-hidden="true"><i class="bi bi-toggle-on"></i></span>
                            <select id="new-sucursal-status" name="estado" class="form-select" required>
                                <option value="1" @selected((string) old('estado', '1') === '1')>Activa</option>
                                <option value="0" @selected((string) old('estado', '1') === '0')>Inactiva</option>
                            </select>
                        </div>
                        @error('estado', 'createSucursal')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-branch-modal-close="createSucursalModal">Cancelar</button>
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
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#435ebe'
            });
        });
    </script>
@endif

<script>
    function openBranchModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'flex';
            modal.classList.add('show');
        }
    }

    function closeBranchModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
        }
    }

    function confirmSucursalDelete(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: '¿Deseas eliminar esta sucursal?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-sucursal-form-' + id).submit();
            }
        });
    }

    document.querySelectorAll('[data-branch-modal-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            openBranchModal(this.dataset.branchModalTarget);
        });
    });

    document.querySelectorAll('[data-branch-modal-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            closeBranchModal(this.dataset.branchModalClose);
        });
    });

    document.querySelectorAll('.branches-modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeBranchModal(modal.id);
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.branches-modal').forEach(function (modal) {
                closeBranchModal(modal.id);
            });
        }
    });

    document.querySelectorAll('.branches-modal form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Guardando...';
            }
        });
    });

    @if($errors->getBag('createSucursal')->any())
        document.addEventListener('DOMContentLoaded', function () {
            openBranchModal('createSucursalModal');
        });
    @endif

    @if($errors->getBag('updateSucursal')->any() && old('sucursal_id'))
        document.addEventListener('DOMContentLoaded', function () {
            openBranchModal('editSucursalModal{{ old('sucursal_id') }}');
        });
    @endif
</script>
@endsection
