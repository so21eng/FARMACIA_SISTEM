
<style>
    body {
        background: #edf1f5;
        font-family: Arial, sans-serif;
    }

    .roles-page {
        width: 100%;
        min-height: calc(100vh - 48px);
        background: transparent;
    }

    .roles-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 0 0 22px;
    }

    .roles-title {
        font-size: 2.15rem;
        line-height: 1.2;
        font-weight: 700;
        color: #2f2f35;
        margin: 0;
    }

    .btn-new {
        background: #2d6fe8;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 0.98rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 8px 18px rgba(45, 111, 232, 0.18);
    }

    .btn-new:hover {
        background: #255fd0;
    }

    .table-shell {
        background: rgba(255,255,255,0.55);
        border-radius: 14px;
        border: 1px solid rgba(39, 48, 63, 0.1);
        overflow: hidden;
    }

    .roles-table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(255,255,255,0.18);
    }

    .roles-table thead th {
        background: rgba(222, 225, 230, 0.45);
        color: #3c495e;
        font-size: 0.92rem;
        font-weight: 700;
        text-align: left;
        padding: 16px 18px;
        border-bottom: 1px solid rgba(39,48,63,0.08);
    }

    .roles-table tbody td {
        padding: 14px 18px;
        background: rgba(255,255,255,0.08);
        border-bottom: 1px solid rgba(39,48,63,0.05);
        color: #2a3445;
        font-weight: 500;
    }

    .roles-table tbody tr:last-child td {
        border-bottom: none;
    }

    .role-pill {
        display: inline-block;
        min-width: 140px;
        padding: 10px 12px;
        background: rgba(240, 245, 250, 0.7);
        border-radius: 8px;
        border: 1px solid rgba(39,48,63,0.05);
        font-weight: 700;
        letter-spacing: 0.02em;
        color: #2d3d53;
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        color: white;
        font-size: 0.95rem;
        font-weight: 700;
    }

    .icon-btn.edit {
        background: #f5d04f;
        color: #fff;
    }

    .icon-btn.delete {
        background: #ef5d5d;
    }

    .modal {
        position: fixed;
        inset: 0;
        z-index: 1050;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(17, 24, 39, 0.38);
        padding: 16px;
    }

    .modal.show {
        display: flex;
    }

    .modal-dialog {
        width: min(100%, 520px);
        position: relative;
        margin: 0 auto;
    }

    .modal-content {
        border-radius: 12px;
        border: 1px solid rgba(20,25,35,0.08);
        background: #fff;
        overflow: hidden;
    }

    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid rgba(20,25,35,0.08);
    }

    .modal-close-btn {
        border: none;
        background: transparent;
        font-size: 1.5rem;
        line-height: 1;
        color: #6b7280;
        cursor: pointer;
    }

    .modal-body {
        padding: 18px 20px;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 0 20px 20px;
    }

    .modal-title {
        font-weight: 700;
        color: #2d3d53;
    }

    #createRoleModal .modal-header {
        background-color: #2d6fe8;
        color: #fff;
    }

    #createRoleModal .modal-title {
        color: #fff;
    }

    #createRoleModal .btn-close {
        filter: invert(1);
    }

    [id^="editRoleModal"] .modal-header {
        background-color: #198754;
        color: #fff;
    }

    [id^="editRoleModal"] .modal-title {
        color: #fff;
    }

    [id^="editRoleModal"] .btn-close {
        filter: invert(1);
    }

    .form-label {
        font-weight: 600;
        color: #354765;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        height: 44px;
        border-radius: 8px;
        border: 1px solid rgba(38,50,69,0.16);
        padding: 10px 12px;
        width: 100%;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #3d6dd7;
        box-shadow: 0 0 0 0.15rem rgba(61, 109, 215, 0.15);
        outline: none;
    }

    .btn-primary-custom {
        background: #2d6fe8;
        border: none;
        border-radius: 8px;
        color: white;
        padding: 10px 18px;
        font-weight: 600;
    }

    .btn-primary-custom:hover {
        background: #255fd0;
    }

    .btn-secondary-custom {
        background: #e8edf6;
        border: none;
        border-radius: 8px;
        color: #324563;
        padding: 10px 18px;
        font-weight: 600;
    }

    .roles-pagination {
        min-height: 34px;
    }

    .roles-pagination-info {
        font-size: 0.8rem;
        white-space: nowrap;
    }

    .roles-pagination nav {
        margin-left: auto;
    }

    .roles-pagination .pagination {
        margin-bottom: 0;
    }

    @media (max-width: 575.98px) {
        .roles-pagination {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 8px;
        }

        .roles-pagination nav {
            margin-left: 0;
        }
    }
</style>
@extends('layouts.admin')

@section('content')
<div class="roles-page">
    <!-- Encabezado con el título a la izquierda y el botón a la derecha -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; max-width: 950px;">
        <h1 style="margin: 0; font-size: 28px; font-weight: 700; color: #1f3458;">Roles</h1>
        <button type="button" class="btn btn-primary" data-role-modal-target="createRoleModal">
            + Nuevo rol
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-2 mb-3" role="alert" style="max-width: 950px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Fila y columna de 6 para limitar el ancho de la tabla como en tu captura -->
    <div class="row">
        <div class="col-md-7">
            <div class="card" style="border-radius: 10px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                <div class="card-header" style="background-color: transparent; padding-bottom: 0;">
                    <h5 class="card-title" style="font-size: 16px; color: #555;">Listado de roles registrados</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.roles.index') }}" class="mb-3">
                        <div class="input-group">
                            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar rol..." aria-label="Buscar rol">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                            @if($search !== '')
                                <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                            @endif
                        </div>
                    </form>
                    <div class="alert alert-info py-2 mb-3" role="status" aria-live="polite">
                        {{ $roles->total() }} {{ $roles->total() === 1 ? 'resultado encontrado' : 'resultados encontrados' }}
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
                                @forelse($roles as $role)
                                    <tr>
                                        <td>{{ $roles->firstItem() + $loop->index }}</td>
                                        <td>{{ strtoupper($role->name) }}</td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 4px;">
                                                <button type="button" class="btn btn-success btn-sm" data-role-modal-target="editRoleModal{{ $role->id }}" title="Editar" style="padding: 4px 10px;">
                                                    ✎
                                                </button>
                                                <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" id="delete-form-{{ $role->id }}" style="margin: 0; display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm" title="Eliminar" style="padding: 4px 10px;" onclick="confirmDelete({{ $role->id }})">
                                                        🗑
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #64748b; padding: 20px;">
                                            {{ $search !== '' ? 'No se encontraron roles con ese nombre.' : 'No hay roles registrados.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3 roles-pagination">
                        <div class="text-muted roles-pagination-info">
                            Mostrando {{ $roles->firstItem() ?? 0 }} a {{ $roles->lastItem() ?? 0 }} de {{ $roles->total() }} registros
                        </div>
                        {{ $roles->links('roles.pagination') }}
                    </div>
                    @foreach($roles as $role)
                        <div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1" aria-hidden="true" style="display: none; background: rgba(0,0,0,0.5);">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar rol</h5>
                                            <button type="button" class="btn-close" data-close-target="editRoleModal{{ $role->id }}" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="edit-name-{{ $role->id }}" class="form-label">Nombre</label>
                                                <input id="edit-name-{{ $role->id }}" type="text" name="name" value="{{ old('name', $role->name) }}" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-close-target="editRoleModal{{ $role->id }}">Cancelar</button>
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

<!-- Modal de Creación -->
<div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true" style="display: none; background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.roles.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo rol</h5>
                    <button type="button" class="btn-close" data-close-target="createRoleModal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="role-name" class="form-label">Nombre</label>
                        <input id="role-name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Ej. Administrador" required>
                        @error('name')
                            <div class="invalid-feedback d-block" role="alert">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-close-target="createRoleModal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            title: 'Mensaje',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#435ebe' // Color azul acorde al tema Mazer
        });
    });
</script>
@endif
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¿Deseas eliminar este rol?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    @if($errors->has('name'))
        document.addEventListener('DOMContentLoaded', function () {
            openRoleModal('createRoleModal');
        });
    @endif

    function openRoleModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.style.display = 'block';
        modal.classList.add('show');
    }

    function closeRoleModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.style.display = 'none';
        modal.classList.remove('show');
    }

    document.querySelectorAll('[data-role-modal-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            openRoleModal(this.dataset.roleModalTarget);
        });
    });

    document.querySelectorAll('[data-close-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            closeRoleModal(this.dataset.closeTarget);
        });
    });

    document.querySelectorAll('#createRoleModal form').forEach(function (form) {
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

    document.querySelectorAll('.modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeRoleModal(modal.id);
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal').forEach(function (modal) {
                closeRoleModal(modal.id);
            });
        }
    });
</script>

@endsection