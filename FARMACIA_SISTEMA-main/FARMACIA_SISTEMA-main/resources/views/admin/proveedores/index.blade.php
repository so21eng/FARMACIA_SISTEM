@extends('layouts.admin')

@section('title', 'Proveedores')

@section('content')
<style>
    .providers-page { display: flex; flex-direction: column; gap: 16px; }
    .providers-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .providers-heading h1 { margin: 0; color: #1d2b45; font-size: 1.45rem; font-weight: 800; }
    .providers-heading p { margin: 4px 0 0; color: #8390a5; font-size: .8rem; }
    .providers-card { overflow: hidden; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .providers-card h2 { margin: 0; padding: 17px 19px 0; color: #293852; font-size: .93rem; font-weight: 800; }
    .providers-card-body { padding: 15px 19px 18px; }
    .providers-pagination { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 14px; color: #8390a5; font-size: .73rem; }
    .providers-pagination .pagination { margin: 0; }
    .provider-dialog { width: min(600px, calc(100% - 24px)); max-height: 90vh; padding: 0; overflow: auto; border: 0; border-radius: 13px; box-shadow: 0 20px 60px rgba(17, 24, 39, .25); }
    .provider-dialog::backdrop { background: rgba(15, 23, 42, .55); backdrop-filter: blur(2px); }
    .provider-dialog header { display: flex; align-items: center; justify-content: space-between; padding: 16px 19px; color: #fff; background: #3e67d6; }
    .provider-dialog header h2 { margin: 0; color: inherit; font-size: 1rem; font-weight: 800; }
    .provider-dialog header button { filter: invert(1); }
    .provider-dialog-body { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; padding: 19px; background: #fff; }
    .provider-dialog-body label { display: block; margin-bottom: 6px; color: #354765; font-size: .77rem; font-weight: 700; }
    .provider-dialog-wide { grid-column: 1 / -1; }
    .provider-dialog footer { display: flex; justify-content: flex-end; gap: 8px; padding: 0 19px 19px; background: #fff; }
    @media (max-width: 640px) {
        .providers-heading, .providers-pagination { align-items: flex-start; flex-direction: column; }
        .provider-dialog-body { grid-template-columns: 1fr; }
        .provider-dialog-wide { grid-column: auto; }
    }
</style>

<section class="providers-page">
    <header class="providers-heading">
        <div><h1>Proveedores</h1><p>Administra los proveedores vinculados a los lotes de productos.</p></div>
        <button type="button" class="btn btn-primary" data-open-provider-dialog="create-provider-dialog"><i class="bi bi-plus-lg"></i> Nuevo proveedor</button>
    </header>
    @if(session('success'))<div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger mb-0" role="alert">{{ session('error') }}</div>@endif
    @if($errors->getBag('createProveedor')->any() || $errors->getBag('updateProveedor')->any())<div class="alert alert-danger mb-0" role="alert">Revisa los campos indicados en el formulario.</div>@endif
    <section class="providers-card">
        <h2>Listado de proveedores</h2>
        <div class="providers-card-body">
            <form method="GET" action="{{ route('admin.proveedores.index') }}" class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar por proveedor, documento o contacto..." aria-label="Buscar proveedor">
                    <button class="btn btn-primary" type="submit">Buscar</button>
                    @if($search !== '')<a href="{{ route('admin.proveedores.index') }}" class="btn btn-outline-secondary">Limpiar</a>@endif
                </div>
            </form>
            <div class="text-muted mb-2" role="status">{{ $proveedores->total() }} {{ $proveedores->total() === 1 ? 'proveedor registrado' : 'proveedores registrados' }}</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Proveedor</th><th>Documento</th><th>Contacto</th><th>Teléfono</th><th>Correo</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        @forelse($proveedores as $proveedor)
                            <tr>
                                <td><strong>{{ $proveedor->nombre }}</strong></td>
                                <td>{{ $proveedor->documento ?: '—' }}</td>
                                <td>{{ $proveedor->contacto ?: '—' }}</td>
                                <td>{{ $proveedor->telefono ?: '—' }}</td>
                                <td>{{ $proveedor->email ?: '—' }}</td>
                                <td><div class="d-flex justify-content-end gap-1">
                                    <button type="button" class="btn btn-outline-primary btn-sm" data-open-provider-dialog="edit-provider-dialog-{{ $proveedor->id }}" aria-label="Editar {{ $proveedor->nombre }}"><i class="bi bi-pencil-square"></i></button>
                                    <form method="POST" action="{{ route('admin.proveedores.destroy', $proveedor) }}" onsubmit="return confirm('¿Eliminar este proveedor?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm" type="submit" aria-label="Eliminar {{ $proveedor->nombre }}"><i class="bi bi-trash"></i></button></form>
                                </div></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-4 text-center text-muted">{{ $search !== '' ? 'No se encontraron proveedores.' : 'Todavía no hay proveedores registrados.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="providers-pagination"><span>Mostrando {{ $proveedores->firstItem() ?? 0 }} a {{ $proveedores->lastItem() ?? 0 }} de {{ $proveedores->total() }} registros</span>{{ $proveedores->links('roles.pagination') }}</div>
        </div>
    </section>
</section>

@php
    $providerFields = [
        ['nombre', 'Nombre', true],
        ['documento', 'Documento fiscal', false],
        ['contacto', 'Persona de contacto', false],
        ['telefono', 'Teléfono', false],
        ['email', 'Correo electrónico', false],
        ['direccion', 'Dirección', false],
    ];
@endphp
<dialog class="provider-dialog" id="create-provider-dialog" aria-labelledby="create-provider-title">
    <form method="POST" action="{{ route('admin.proveedores.store') }}">
        @csrf
        <header><h2 id="create-provider-title">Nuevo proveedor</h2><button type="button" class="btn-close" data-close-provider-dialog aria-label="Cerrar"></button></header>
        <div class="provider-dialog-body">
            @foreach($providerFields as [$field, $label, $required])
                <div class="{{ in_array($field, ['direccion']) ? 'provider-dialog-wide' : '' }}">
                    <label for="create-provider-{{ $field }}">{{ $label }}</label>
                    @if($field === 'direccion')
                        <textarea id="create-provider-{{ $field }}" name="{{ $field }}" class="form-control @error($field, 'createProveedor') is-invalid @enderror" rows="2" maxlength="1000">{{ $errors->getBag('createProveedor')->any() ? old($field) : '' }}</textarea>
                    @else
                        <input id="create-provider-{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ $errors->getBag('createProveedor')->any() ? old($field) : '' }}" class="form-control @error($field, 'createProveedor') is-invalid @enderror" maxlength="{{ $field === 'nombre' ? 180 : ($field === 'email' ? 180 : 150) }}" @if($required) required @endif>
                    @endif
                    @error($field, 'createProveedor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach
        </div>
        <footer><button type="button" class="btn btn-outline-secondary" data-close-provider-dialog>Cancelar</button><button type="submit" class="btn btn-primary">Guardar proveedor</button></footer>
    </form>
</dialog>

@foreach($proveedores as $proveedor)
    @php $editingProvider = $errors->getBag('updateProveedor')->any() && (string) old('proveedor_id') === (string) $proveedor->id; @endphp
    <dialog class="provider-dialog" id="edit-provider-dialog-{{ $proveedor->id }}" aria-labelledby="edit-provider-title-{{ $proveedor->id }}">
        <form method="POST" action="{{ route('admin.proveedores.update', $proveedor) }}">
            @csrf @method('PUT')<input type="hidden" name="proveedor_id" value="{{ $proveedor->id }}">
            <header><h2 id="edit-provider-title-{{ $proveedor->id }}">Editar proveedor</h2><button type="button" class="btn-close" data-close-provider-dialog aria-label="Cerrar"></button></header>
            <div class="provider-dialog-body">
                @foreach($providerFields as [$field, $label, $required])
                    <div class="{{ in_array($field, ['direccion']) ? 'provider-dialog-wide' : '' }}">
                        <label for="edit-provider-{{ $proveedor->id }}-{{ $field }}">{{ $label }}</label>
                        @if($field === 'direccion')
                            <textarea id="edit-provider-{{ $proveedor->id }}-{{ $field }}" name="{{ $field }}" class="form-control @if($editingProvider && $errors->getBag('updateProveedor')->has($field)) is-invalid @endif" rows="2" maxlength="1000">{{ $editingProvider ? old($field) : $proveedor->{$field} }}</textarea>
                        @else
                            <input id="edit-provider-{{ $proveedor->id }}-{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ $editingProvider ? old($field) : $proveedor->{$field} }}" class="form-control @if($editingProvider && $errors->getBag('updateProveedor')->has($field)) is-invalid @endif" maxlength="{{ $field === 'nombre' ? 180 : ($field === 'email' ? 180 : 150) }}" @if($required) required @endif>
                        @endif
                        @if($editingProvider)@error($field, 'updateProveedor')<div class="invalid-feedback">{{ $message }}</div>@enderror @endif
                    </div>
                @endforeach
            </div>
            <footer><button type="button" class="btn btn-outline-secondary" data-close-provider-dialog>Cancelar</button><button type="submit" class="btn btn-primary">Guardar cambios</button></footer>
        </form>
    </dialog>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-open-provider-dialog]').forEach(function (button) {
            button.addEventListener('click', function () { document.getElementById(button.dataset.openProviderDialog)?.showModal(); });
        });
        document.querySelectorAll('[data-close-provider-dialog]').forEach(function (button) {
            button.addEventListener('click', function () { button.closest('dialog')?.close(); });
        });
        document.querySelectorAll('.provider-dialog').forEach(function (dialog) {
            dialog.addEventListener('click', function (event) { if (event.target === dialog) dialog.close(); });
        });
        @if($errors->getBag('createProveedor')->any()) document.getElementById('create-provider-dialog')?.showModal(); @endif
        @if($errors->getBag('updateProveedor')->any() && old('proveedor_id')) document.getElementById('edit-provider-dialog-{{ old('proveedor_id') }}')?.showModal(); @endif
    });
</script>
@endsection
