@extends('layouts.admin')

@section('title', 'Ubicaciones físicas')

@section('content')
<style>
    .locations-page {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .locations-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .locations-heading h1 {
        margin: 0;
        color: #1d2b45;
        font-size: 1.45rem;
        font-weight: 800;
    }

    .locations-heading p {
        margin: 4px 0 0;
        color: #8390a5;
        font-size: .8rem;
    }

    .locations-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 12px;
        box-shadow: 0 7px 22px rgba(40, 62, 100, .045);
    }

    .locations-card-heading {
        padding: 17px 19px 0;
    }

    .locations-card-heading h2 {
        margin: 0;
        color: #293852;
        font-size: .93rem;
        font-weight: 800;
    }

    .locations-card-body {
        padding: 15px 19px 18px;
    }

    .locations-filter {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }

    .locations-filter .input-group {
        min-width: 0;
    }

    .locations-filter .form-control {
        min-width: 0;
    }

    .locations-count {
        margin-bottom: 11px;
        color: #8290a5;
        font-size: .72rem;
    }

    .locations-table {
        margin-bottom: 0;
    }

    .locations-table thead th {
        padding-top: 10px;
        padding-bottom: 10px;
        font-size: .68rem;
        white-space: nowrap;
    }

    .locations-table td {
        font-size: .76rem;
    }

    .locations-branch {
        color: #52617a;
        font-weight: 700;
    }

    .locations-description {
        max-width: 390px;
        color: #8390a5;
    }

    .locations-actions {
        display: flex;
        justify-content: flex-end;
        gap: 5px;
        white-space: nowrap;
    }

    .locations-actions .btn {
        width: 31px;
        height: 30px;
        padding: 0;
    }

    .locations-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 14px;
        color: #8390a5;
        font-size: .73rem;
    }

    .locations-pagination .pagination {
        margin: 0;
    }

    .location-dialog {
        width: min(520px, calc(100% - 24px));
        max-height: min(90vh, 700px);
        padding: 0;
        overflow: auto;
        border: 0;
        border-radius: 13px;
        color: #2a3b52;
        box-shadow: 0 20px 60px rgba(17, 24, 39, .25);
    }

    .location-dialog::backdrop {
        background: rgba(15, 23, 42, .55);
        backdrop-filter: blur(2px);
    }

    .location-dialog-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 19px;
        color: #fff;
        background: #3e67d6;
    }

    .location-dialog-header h2 {
        margin: 0;
        color: inherit;
        font-size: 1rem;
        font-weight: 800;
    }

    .location-dialog-header button {
        color: #fff;
        filter: invert(1);
    }

    .location-dialog-body {
        display: flex;
        flex-direction: column;
        gap: 13px;
        padding: 19px;
        background: #fff;
    }

    .location-dialog-body label {
        display: block;
        margin-bottom: 6px;
        color: #354765;
        font-size: .78rem;
        font-weight: 700;
    }

    .location-dialog-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 0 19px 19px;
        background: #fff;
    }

    @media (max-width: 620px) {
        .locations-heading {
            align-items: flex-start;
        }

        .locations-filter {
            flex-wrap: wrap;
        }

        .locations-filter .input-group {
            flex-basis: 100%;
        }

        .locations-pagination {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<section class="locations-page">
    <header class="locations-heading">
        <div>
            <h1>Ubicaciones físicas</h1>
            <p>Organiza las áreas de almacenamiento dentro de cada sucursal.</p>
        </div>
        <button type="button" class="btn btn-primary" data-open-location-dialog="create-location-dialog">
            <i class="bi bi-plus-lg"></i> Nueva ubicación física
        </button>
    </header>

    @if(session('success'))
        <div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->getBag('createUbicacion')->any() || $errors->getBag('updateUbicacion')->any())
        <div class="alert alert-danger mb-0" role="alert">
            Revisa los campos indicados en el formulario.
        </div>
    @endif

    <section class="locations-card">
        <div class="locations-card-heading">
            <h2>Listado de ubicaciones físicas</h2>
        </div>
        <div class="locations-card-body">
            <form method="GET" action="{{ route('admin.ubicaciones.index') }}" class="locations-filter">
                <div class="input-group">
                    <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar sucursal, nombre o descripción..." aria-label="Buscar ubicación física">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </div>
                @if($search !== '')
                    <a href="{{ route('admin.ubicaciones.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif
            </form>

            <div class="locations-count" role="status" aria-live="polite">
                {{ $ubicaciones->total() }} {{ $ubicaciones->total() === 1 ? 'ubicación registrada' : 'ubicaciones registradas' }}
            </div>

            <div class="table-responsive">
                <table class="table table-hover locations-table">
                    <thead>
                        <tr>
                            <th style="width: 55px;">#</th>
                            <th>Sucursal</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th class="text-end" style="width: 100px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ubicaciones as $ubicacion)
                            <tr>
                                <td>{{ $ubicaciones->firstItem() + $loop->index }}</td>
                                <td class="locations-branch">{{ $ubicacion->sucursal->nombre }}</td>
                                <td>{{ $ubicacion->nombre }}</td>
                                <td class="locations-description">{{ $ubicacion->descripcion ?: 'Sin descripción' }}</td>
                                <td>
                                    <div class="locations-actions">
                                        <button type="button" class="btn btn-outline-primary btn-sm" data-open-location-dialog="edit-location-dialog-{{ $ubicacion->id }}" aria-label="Editar {{ $ubicacion->nombre }}" title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form method="POST" action="{{ route('admin.ubicaciones.destroy', $ubicacion) }}" onsubmit="return confirm('¿Eliminar la ubicación {{ $ubicacion->nombre }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Eliminar {{ $ubicacion->nombre }}" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-muted">
                                    {{ $search !== '' ? 'No se encontraron ubicaciones con esos datos.' : 'Todavía no hay ubicaciones físicas registradas.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="locations-pagination">
                <span>Mostrando {{ $ubicaciones->firstItem() ?? 0 }} a {{ $ubicaciones->lastItem() ?? 0 }} de {{ $ubicaciones->total() }} registros</span>
                {{ $ubicaciones->links('roles.pagination') }}
            </div>
        </div>
    </section>
</section>

<dialog class="location-dialog" id="create-location-dialog" aria-labelledby="create-location-title">
    <form method="POST" action="{{ route('admin.ubicaciones.store') }}">
        @csrf
        <header class="location-dialog-header">
            <h2 id="create-location-title">Nueva ubicación física</h2>
            <button type="button" class="btn-close" data-close-location-dialog aria-label="Cerrar"></button>
        </header>
        <div class="location-dialog-body">
            <div>
                <label for="create-location-branch">Sucursal</label>
                <select id="create-location-branch" name="sucursal_id" class="form-select @error('sucursal_id', 'createUbicacion') is-invalid @enderror" required>
                    <option value="">Selecciona una sucursal</option>
                    @foreach($sucursales as $sucursal)
                        <option value="{{ $sucursal->id }}" @selected((string) old('sucursal_id') === (string) $sucursal->id)>{{ $sucursal->nombre }}</option>
                    @endforeach
                </select>
                @error('sucursal_id', 'createUbicacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="create-location-name">Nombre</label>
                <input id="create-location-name" type="text" name="nombre" value="{{ $errors->getBag('createUbicacion')->any() ? old('nombre') : '' }}" class="form-control @error('nombre', 'createUbicacion') is-invalid @enderror" maxlength="150" placeholder="Ej. Bodega Central" required>
                @error('nombre', 'createUbicacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="create-location-description">Descripción <span class="text-muted fw-normal">(opcional)</span></label>
                <textarea id="create-location-description" name="descripcion" class="form-control @error('descripcion', 'createUbicacion') is-invalid @enderror" rows="3" maxlength="1000" placeholder="Describe esta área">{{ $errors->getBag('createUbicacion')->any() ? old('descripcion') : '' }}</textarea>
                @error('descripcion', 'createUbicacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <footer class="location-dialog-footer">
            <button type="button" class="btn btn-outline-secondary" data-close-location-dialog>Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar ubicación</button>
        </footer>
    </form>
</dialog>

@foreach($ubicaciones as $ubicacion)
    @php
        $isEditingWithErrors = $errors->getBag('updateUbicacion')->any()
            && (string) old('ubicacion_id') === (string) $ubicacion->id;
    @endphp
    <dialog class="location-dialog" id="edit-location-dialog-{{ $ubicacion->id }}" aria-labelledby="edit-location-title-{{ $ubicacion->id }}">
        <form method="POST" action="{{ route('admin.ubicaciones.update', $ubicacion) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="ubicacion_id" value="{{ $ubicacion->id }}">
            <header class="location-dialog-header">
                <h2 id="edit-location-title-{{ $ubicacion->id }}">Editar ubicación física</h2>
                <button type="button" class="btn-close" data-close-location-dialog aria-label="Cerrar"></button>
            </header>
            <div class="location-dialog-body">
                <div>
                    <label for="edit-location-branch-{{ $ubicacion->id }}">Sucursal</label>
                    <select id="edit-location-branch-{{ $ubicacion->id }}" name="sucursal_id" class="form-select @if($isEditingWithErrors && $errors->getBag('updateUbicacion')->has('sucursal_id')) is-invalid @endif" required>
                        @foreach($sucursales as $sucursal)
                            <option value="{{ $sucursal->id }}" @selected(($isEditingWithErrors ? old('sucursal_id') : $ubicacion->sucursal_id) == $sucursal->id)>{{ $sucursal->nombre }}</option>
                        @endforeach
                    </select>
                    @if($isEditingWithErrors)
                        @error('sucursal_id', 'updateUbicacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @endif
                </div>
                <div>
                    <label for="edit-location-name-{{ $ubicacion->id }}">Nombre</label>
                    <input id="edit-location-name-{{ $ubicacion->id }}" type="text" name="nombre" value="{{ $isEditingWithErrors ? old('nombre') : $ubicacion->nombre }}" class="form-control @if($isEditingWithErrors && $errors->getBag('updateUbicacion')->has('nombre')) is-invalid @endif" maxlength="150" required>
                    @if($isEditingWithErrors)
                        @error('nombre', 'updateUbicacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @endif
                </div>
                <div>
                    <label for="edit-location-description-{{ $ubicacion->id }}">Descripción <span class="text-muted fw-normal">(opcional)</span></label>
                    <textarea id="edit-location-description-{{ $ubicacion->id }}" name="descripcion" class="form-control @if($isEditingWithErrors && $errors->getBag('updateUbicacion')->has('descripcion')) is-invalid @endif" rows="3" maxlength="1000">{{ $isEditingWithErrors ? old('descripcion') : $ubicacion->descripcion }}</textarea>
                    @if($isEditingWithErrors)
                        @error('descripcion', 'updateUbicacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @endif
                </div>
            </div>
            <footer class="location-dialog-footer">
                <button type="button" class="btn btn-outline-secondary" data-close-location-dialog>Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </footer>
        </form>
    </dialog>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-open-location-dialog]').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById(button.dataset.openLocationDialog)?.showModal();
            });
        });

        document.querySelectorAll('[data-close-location-dialog]').forEach(function (button) {
            button.addEventListener('click', function () {
                button.closest('dialog')?.close();
            });
        });

        document.querySelectorAll('.location-dialog').forEach(function (dialog) {
            dialog.addEventListener('click', function (event) {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        });

        @if($errors->getBag('createUbicacion')->any())
            document.getElementById('create-location-dialog')?.showModal();
        @endif

        @if($errors->getBag('updateUbicacion')->any() && old('ubicacion_id'))
            document.getElementById('edit-location-dialog-{{ old('ubicacion_id') }}')?.showModal();
        @endif
    });
</script>
@endsection
