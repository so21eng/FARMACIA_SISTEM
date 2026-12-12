<style>
    .users-page {
        width: 100%;
        min-height: calc(100vh - 48px);
    }

    .users-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
    }

    .users-modal {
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

    .users-modal.show {
        display: flex;
    }

    .users-modal .modal-dialog {
        width: min(100%, 520px);
        margin: auto;
    }

    .users-modal .modal-content {
        display: flex;
        flex-direction: column;
        width: 100%;
        overflow: hidden;
        border: 1px solid rgba(20, 25, 35, 0.08);
        border-radius: 12px;
        background-color: #fff;
        color: #2a3b52;
        box-shadow: 0 16px 40px rgba(17, 24, 39, 0.2);
    }

    .users-modal .modal-body,
    .users-modal .modal-footer {
        background-color: #fff;
    }

    .users-modal .modal-body {
        padding: 18px 20px;
    }

    .users-modal .modal-footer {
        padding: 0 20px 20px;
    }

    #createUserModal .modal-header {
        color: #fff;
        background: #2d6fe8;
    }

    #createUserModal .modal-title,
    [id^="editUserModal"] .modal-title {
        color: #fff;
        font-weight: 700;
    }

    #createUserModal .btn-close,
    [id^="editUserModal"] .btn-close {
        filter: invert(1);
    }

    [id^="editUserModal"] .modal-header {
        color: #fff;
        background: #198754;
    }

    .users-form-label {
        display: block;
        margin-bottom: 8px;
        color: #354765;
        font-weight: 600;
    }

    .user-input-shell {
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

    .user-input-shell:focus-within {
        border-color: #3d6dd7;
        box-shadow: 0 0 0 0.15rem rgba(61, 109, 215, 0.15);
    }

    .user-input-shell.is-invalid {
        border-color: #dc3545;
    }

    .user-input-shell.is-invalid + .invalid-feedback {
        display: block;
    }

    .user-input-icon {
        flex: 0 0 20px;
        color: #9ab0d1;
        font-size: 17px;
        text-align: center;
    }

    .user-input-shell .form-control,
    .user-input-shell .form-select {
        min-width: 0;
        min-height: 42px;
        padding: 8px 0;
        border: 0;
        background-color: transparent;
        box-shadow: none;
    }

    .user-input-shell .form-control:focus,
    .user-input-shell .form-select:focus {
        border: 0;
        box-shadow: none;
    }

    .user-search-group .input-group-text {
        color: #9ab0d1;
        background: #fff;
    }

    .users-pagination {
        min-height: 34px;
    }

    .users-pagination-info {
        font-size: 0.8rem;
        white-space: nowrap;
    }

    .users-pagination nav {
        margin-left: auto;
    }

    .users-pagination .pagination {
        margin-bottom: 0;
    }

    @media (max-width: 575.98px) {
        .users-pagination {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 8px;
        }

        .users-pagination nav {
            margin-left: 0;
        }
    }
</style>

@extends('layouts.admin')

@section('content')
<div class="users-page">
    <div class="d-flex justify-content-between align-items-center mb-3" style="max-width: 950px;">
        <h1 class="mb-0" style="font-size: 28px; font-weight: 700; color: #1f3458;">Usuarios</h1>
        <button type="button" class="btn btn-primary" data-user-modal-target="createUserModal">+ Nuevo usuario</button>
    </div>

    @if(session('error'))
        <div class="alert alert-danger mt-2 mb-3" role="alert" style="max-width: 950px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-9 col-lg-8">
            <div class="card users-card">
                <div class="card-header" style="background: transparent; padding-bottom: 0;">
                    <h5 class="card-title" style="font-size: 16px; color: #555;">Listado de usuarios registrados</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.usuarios.index') }}" class="mb-3">
                        <div class="input-group user-search-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar por nombre o correo..." aria-label="Buscar usuario">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                            @if($search !== '')
                                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                            @endif
                        </div>
                    </form>

                    <div class="alert alert-info py-2 mb-3" role="status" aria-live="polite">
                        {{ $users->total() }} {{ $users->total() === 1 ? 'resultado encontrado' : 'resultados encontrados' }}
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Nombre</th>
                                    <th>Correo electrónico</th>
                                    <th>Rol</th>
                                    <th style="text-align: right; width: 120px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td>{{ $users->firstItem() + $loop->index }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->getRoleNames()->implode(', ') ?: 'Sin rol' }}</td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 4px;">
                                                <button type="button" class="btn btn-success btn-sm" data-user-modal-target="editUserModal{{ $user->id }}" title="Editar" style="padding: 4px 10px;">✎</button>
                                                @if(auth()->id() !== $user->id)
                                                    <form action="{{ route('admin.usuarios.destroy', $user) }}" method="POST" id="delete-user-form-{{ $user->id }}" style="margin: 0; display: inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-sm" title="Eliminar" style="padding: 4px 10px;" onclick="confirmUserDelete({{ $user->id }})">🗑</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            {{ $search !== '' ? 'No se encontraron usuarios con ese nombre o correo.' : 'No hay usuarios registrados.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 users-pagination">
                        <div class="text-muted users-pagination-info">
                            Mostrando {{ $users->firstItem() ?? 0 }} a {{ $users->lastItem() ?? 0 }} de {{ $users->total() }} registros
                        </div>
                        {{ $users->links('roles.pagination') }}
                    </div>

                    @foreach($users as $user)
                        @php
                            $isEditingUserWithErrors = $errors->getBag('updateUser')->any()
                                && (string) old('user_id') === (string) $user->id;
                        @endphp
                        <div class="users-modal fade" id="editUserModal{{ $user->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.usuarios.update', $user) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar usuario</h5>
                                            <button type="button" class="btn-close" data-user-modal-close="editUserModal{{ $user->id }}" aria-label="Cerrar"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="edit-user-name-{{ $user->id }}" class="users-form-label">Nombre</label>
                                                <div class="user-input-shell @if($isEditingUserWithErrors && $errors->getBag('updateUser')->has('name')) is-invalid @endif">
                                                    <span class="user-input-icon" aria-hidden="true"><i class="bi bi-person"></i></span>
                                                    <input id="edit-user-name-{{ $user->id }}" type="text" name="name" value="{{ $isEditingUserWithErrors ? old('name') : $user->name }}" class="form-control" placeholder="Nombre completo" required>
                                                </div>
                                                @if($isEditingUserWithErrors)
                                                    @error('name', 'updateUser')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label for="edit-user-email-{{ $user->id }}" class="users-form-label">Correo electrónico</label>
                                                <div class="user-input-shell @if($isEditingUserWithErrors && $errors->getBag('updateUser')->has('email')) is-invalid @endif">
                                                    <span class="user-input-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                                                    <input id="edit-user-email-{{ $user->id }}" type="email" name="email" value="{{ $isEditingUserWithErrors ? old('email') : $user->email }}" class="form-control" placeholder="correo@dominio.com" required>
                                                </div>
                                                @if($isEditingUserWithErrors)
                                                    @error('email', 'updateUser')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label for="edit-user-password-{{ $user->id }}" class="users-form-label">Nueva contraseña <small class="text-muted">(opcional)</small></label>
                                                <div class="user-input-shell @if($isEditingUserWithErrors && $errors->getBag('updateUser')->has('password')) is-invalid @endif">
                                                    <span class="user-input-icon" aria-hidden="true"><i class="bi bi-lock"></i></span>
                                                    <input id="edit-user-password-{{ $user->id }}" type="password" name="password" class="form-control" placeholder="Nueva contraseña" autocomplete="new-password">
                                                </div>
                                                @if($isEditingUserWithErrors)
                                                    @error('password', 'updateUser')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                @endif
                                            </div>
                                            <div>
                                                <label for="edit-user-password-confirmation-{{ $user->id }}" class="users-form-label">Confirmar nueva contraseña</label>
                                                <div class="user-input-shell">
                                                    <span class="user-input-icon" aria-hidden="true"><i class="bi bi-lock-fill"></i></span>
                                                    <input id="edit-user-password-confirmation-{{ $user->id }}" type="password" name="password_confirmation" class="form-control" placeholder="Repite la contraseña" autocomplete="new-password">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-user-modal-close="editUserModal{{ $user->id }}">Cancelar</button>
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

<div class="users-modal fade" id="createUserModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.usuarios.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Crear usuario</h5>
                    <button type="button" class="btn-close" data-user-modal-close="createUserModal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="new-user-name" class="users-form-label">Nombre</label>
                        <div class="user-input-shell @if($errors->getBag('createUser')->has('name')) is-invalid @endif">
                            <span class="user-input-icon" aria-hidden="true"><i class="bi bi-person"></i></span>
                            <input id="new-user-name" type="text" name="name" value="{{ $errors->getBag('createUser')->any() ? old('name') : '' }}" class="form-control" placeholder="Nombre completo" required>
                        </div>
                        @error('name', 'createUser')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="new-user-email" class="users-form-label">Correo electrónico</label>
                        <div class="user-input-shell @if($errors->getBag('createUser')->has('email')) is-invalid @endif">
                            <span class="user-input-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                            <input id="new-user-email" type="email" name="email" value="{{ $errors->getBag('createUser')->any() ? old('email') : '' }}" class="form-control" placeholder="correo@dominio.com" required>
                        </div>
                        @error('email', 'createUser')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="new-user-role" class="users-form-label">Rol</label>
                        <div class="user-input-shell @if($errors->getBag('createUser')->has('role_id')) is-invalid @endif">
                            <span class="user-input-icon" aria-hidden="true"><i class="bi bi-shield-lock"></i></span>
                            <select id="new-user-role" name="role_id" class="form-select" required>
                                <option value="">Selecciona un rol</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('role_id', 'createUser')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="new-user-password" class="users-form-label">Contraseña</label>
                        <div class="user-input-shell @if($errors->getBag('createUser')->has('password')) is-invalid @endif">
                            <span class="user-input-icon" aria-hidden="true"><i class="bi bi-lock"></i></span>
                            <input id="new-user-password" type="password" name="password" class="form-control" placeholder="Contraseña" autocomplete="new-password" required>
                        </div>
                        @error('password', 'createUser')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label for="new-user-password-confirmation" class="users-form-label">Confirmar contraseña</label>
                        <div class="user-input-shell">
                            <span class="user-input-icon" aria-hidden="true"><i class="bi bi-lock-fill"></i></span>
                            <input id="new-user-password-confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Repite la contraseña" autocomplete="new-password" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-user-modal-close="createUserModal">Cancelar</button>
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
    function openUserModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'flex';
            modal.classList.add('show');
        }
    }

    function closeUserModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
        }
    }

    function confirmUserDelete(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: '¿Deseas eliminar este usuario?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-user-form-' + id).submit();
            }
        });
    }

    document.querySelectorAll('[data-user-modal-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            openUserModal(this.dataset.userModalTarget);
        });
    });

    document.querySelectorAll('[data-user-modal-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            closeUserModal(this.dataset.userModalClose);
        });
    });

    document.querySelectorAll('.users-modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeUserModal(modal.id);
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.users-modal').forEach(function (modal) {
                closeUserModal(modal.id);
            });
        }
    });

    document.querySelectorAll('.users-modal form').forEach(function (form) {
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

    @if($errors->getBag('createUser')->any())
        document.addEventListener('DOMContentLoaded', function () {
            openUserModal('createUserModal');
        });
    @endif

    @if($errors->getBag('updateUser')->any() && old('user_id'))
        document.addEventListener('DOMContentLoaded', function () {
            openUserModal('editUserModal{{ old('user_id') }}');
        });
    @endif
</script>
@endsection
