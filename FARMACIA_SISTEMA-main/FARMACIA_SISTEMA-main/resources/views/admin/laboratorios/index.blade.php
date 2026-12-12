<style>
    .laboratories-page {
        width: 100%;
        min-height: calc(100vh - 48px);
    }

    .laboratories-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
    }

    .laboratories-modal {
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

    .laboratories-modal.show {
        display: flex;
    }

    .laboratories-modal .modal-dialog {
        width: min(100%, 520px);
        margin: auto;
    }

    .laboratories-modal .modal-content {
        overflow: hidden;
        border: 1px solid rgba(20, 25, 35, 0.08);
        border-radius: 12px;
        background: #fff;
        color: #2a3b52;
        box-shadow: 0 16px 40px rgba(17, 24, 39, 0.2);
    }

    .laboratories-modal .modal-body,
    .laboratories-modal .modal-footer {
        background: #fff;
    }

    .laboratories-modal .modal-body {
        padding: 18px 20px;
    }

    .laboratories-modal .modal-footer {
        padding: 0 20px 20px;
    }

    #createLaboratorioModal .modal-header {
        color: #fff;
        background: #2d6fe8;
    }

    #createLaboratorioModal .modal-title,
    [id^="editLaboratorioModal"] .modal-title {
        color: #fff;
        font-weight: 700;
    }

    #createLaboratorioModal .btn-close,
    [id^="editLaboratorioModal"] .btn-close {
        filter: invert(1);
    }

    [id^="editLaboratorioModal"] .modal-header {
        color: #fff;
        background: #198754;
    }

    .laboratory-form-label {
        display: block;
        margin-bottom: 8px;
        color: #354765;
        font-weight: 600;
    }

    .laboratory-input-shell {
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

    .laboratory-input-shell:focus-within {
        border-color: #3d6dd7;
        box-shadow: 0 0 0 0.15rem rgba(61, 109, 215, 0.15);
    }

    .laboratory-input-shell.is-invalid {
        border-color: #dc3545;
    }

    .laboratory-input-icon {
        flex: 0 0 20px;
        color: #9ab0d1;
        font-size: 17px;
        text-align: center;
    }

    .laboratory-input-shell .form-control {
        min-width: 0;
        min-height: 42px;
        padding: 8px 0;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .laboratory-input-shell .form-control:focus {
        border: 0;
        box-shadow: none;
    }

    .laboratories-pagination {
        min-height: 34px;
    }

    .laboratories-pagination-info {
        font-size: 0.8rem;
        white-space: nowrap;
    }

    .laboratories-pagination nav {
        margin-left: auto;
    }

    .laboratories-pagination .pagination {
        margin-bottom: 0;
    }

    @media (max-width: 575.98px) {
        .laboratories-pagination {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 8px;
        }

        .laboratories-pagination nav {
            margin-left: 0;
        }
    }
</style>

@extends('layouts.admin')

@section('content')
<div class="laboratories-page">
    <div class="d-flex justify-content-between align-items-center mb-3" style="max-width: 1100px;">
        <h1 class="mb-0" style="font-size: 28px; font-weight: 700; color: #1f3458;">Laboratorios</h1>
        <button type="button" class="btn btn-primary" data-laboratory-modal-target="createLaboratorioModal">+ Nuevo laboratorio</button>
    </div>

    <div class="row">
        <div class="col-md-10 col-lg-9">
            <div class="card laboratories-card">
                <div class="card-header" style="background: transparent; padding-bottom: 0;">
                    <h5 class="card-title" style="font-size: 16px; color: #555;">Listado de laboratorios registrados</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.laboratorios.index') }}" class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar laboratorio..." aria-label="Buscar laboratorio">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                            @if($search !== '')
                                <a href="{{ route('admin.laboratorios.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                            @endif
                        </div>
                    </form>

                    <div class="alert alert-info py-2 mb-3" role="status" aria-live="polite">
                        {{ $laboratorios->total() }} {{ $laboratorios->total() === 1 ? 'resultado encontrado' : 'resultados encontrados' }}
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
                                @forelse($laboratorios as $laboratorio)
                                    <tr>
                                        <td>{{ $laboratorios->firstItem() + $loop->index }}</td>
                                        <td>{{ $laboratorio->nombre }}</td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 4px;">
                                                <button type="button" class="btn btn-success btn-sm" data-laboratory-modal-target="editLaboratorioModal{{ $laboratorio->id }}" title="Editar" style="padding: 4px 10px;"><i class="bi bi-pencil-fill"></i></button>
                                                <form action="{{ route('admin.laboratorios.destroy', $laboratorio) }}" method="POST" id="delete-laboratorio-form-{{ $laboratorio->id }}" style="margin: 0; display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm" title="Eliminar" style="padding: 4px 10px;" onclick="confirmLaboratorioDelete({{ $laboratorio->id }})"><i class="bi bi-trash-fill"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            {{ $search !== '' ? 'No se encontraron laboratorios con ese nombre.' : 'No hay laboratorios registrados.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 laboratories-pagination">
                        <div class="text-muted laboratories-pagination-info">
                            Mostrando {{ $laboratorios->firstItem() ?? 0 }} a {{ $laboratorios->lastItem() ?? 0 }} de {{ $laboratorios->total() }} registros
                        </div>
                        {{ $laboratorios->links('roles.pagination') }}
                    </div>

                    @foreach($laboratorios as $laboratorio)
                        @php
                            $isEditingLaboratorioWithErrors = $errors->getBag('updateLaboratorio')->any()
                                && (string) old('laboratorio_id') === (string) $laboratorio->id;
                        @endphp
                        <div class="laboratories-modal" id="editLaboratorioModal{{ $laboratorio->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.laboratorios.update', $laboratorio) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="laboratorio_id" value="{{ $laboratorio->id }}">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar laboratorio</h5>
                                            <button type="button" class="btn-close" data-laboratory-modal-close="editLaboratorioModal{{ $laboratorio->id }}" aria-label="Cerrar"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label for="edit-laboratorio-name-{{ $laboratorio->id }}" class="laboratory-form-label">Nombre</label>
                                            <div class="laboratory-input-shell @if($isEditingLaboratorioWithErrors && $errors->getBag('updateLaboratorio')->has('nombre')) is-invalid @endif">
                                                <span class="laboratory-input-icon" aria-hidden="true"><i class="bi bi-box"></i></span>
                                                <input id="edit-laboratorio-name-{{ $laboratorio->id }}" type="text" name="nombre" value="{{ $isEditingLaboratorioWithErrors ? old('nombre') : $laboratorio->nombre }}" class="form-control" maxlength="150" placeholder="Nombre del laboratorio" required>
                                            </div>
                                            @if($isEditingLaboratorioWithErrors)
                                                @error('nombre', 'updateLaboratorio')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-laboratory-modal-close="editLaboratorioModal{{ $laboratorio->id }}">Cancelar</button>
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

<div class="laboratories-modal" id="createLaboratorioModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.laboratorios.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Crear laboratorio</h5>
                    <button type="button" class="btn-close" data-laboratory-modal-close="createLaboratorioModal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <label for="new-laboratorio-name" class="laboratory-form-label">Nombre</label>
                    <div class="laboratory-input-shell @if($errors->getBag('createLaboratorio')->has('nombre')) is-invalid @endif">
                        <span class="laboratory-input-icon" aria-hidden="true"><i class="bi bi-box"></i></span>
                        <input id="new-laboratorio-name" type="text" name="nombre" value="{{ $errors->getBag('createLaboratorio')->any() ? old('nombre') : '' }}" class="form-control" maxlength="150" placeholder="Nombre del laboratorio" required>
                    </div>
                    @error('nombre', 'createLaboratorio')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-laboratory-modal-close="createLaboratorioModal">Cancelar</button>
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
    function openLaboratorioModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeLaboratorioModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function confirmLaboratorioDelete(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: '¿Deseas eliminar este laboratorio?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(function (result) {
            if (result.isConfirmed) {
                document.getElementById('delete-laboratorio-form-' + id).submit();
            }
        });
    }

    document.querySelectorAll('[data-laboratory-modal-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            openLaboratorioModal(this.dataset.laboratoryModalTarget);
        });
    });

    document.querySelectorAll('[data-laboratory-modal-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            closeLaboratorioModal(this.dataset.laboratoryModalClose);
        });
    });

    document.querySelectorAll('.laboratories-modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeLaboratorioModal(modal.id);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.laboratories-modal.show').forEach(function (modal) {
                closeLaboratorioModal(modal.id);
            });
        }
    });

    @if($errors->getBag('createLaboratorio')->any())
        openLaboratorioModal('createLaboratorioModal');
    @endif

    @if($errors->getBag('updateLaboratorio')->any() && old('laboratorio_id'))
        openLaboratorioModal('editLaboratorioModal{{ old('laboratorio_id') }}');
    @endif
</script>
@endsection
