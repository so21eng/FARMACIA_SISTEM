@extends('layouts.admin')

@section('title', 'Clientes')

@section('content')
<style>
    .clients-page { display: flex; flex-direction: column; gap: 16px; }
    .clients-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .clients-heading h1 { margin: 0; color: #1d2b45; font-size: 1.45rem; font-weight: 800; }
    .clients-heading p { margin: 4px 0 0; color: #8390a5; font-size: .8rem; }
    .clients-card { overflow: hidden; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .clients-card h2 { margin: 0; padding: 17px 19px 0; color: #293852; font-size: .93rem; font-weight: 800; }
    .clients-card-body { padding: 15px 19px 18px; }
    .clients-table { min-width: 760px; }
    .clients-table thead th { color: #718099; background: #f7f9fc; font-size: .67rem; text-transform: uppercase; white-space: nowrap; }
    .clients-table td { color: #52617a; font-size: .75rem; vertical-align: middle; }
    .clients-table .client-name { color: #293852; font-weight: 700; }
    .clients-pagination { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 14px; color: #8390a5; font-size: .73rem; }
    .clients-pagination .pagination { margin: 0; }
    .client-actions { display: flex; justify-content: flex-end; gap: 4px; white-space: nowrap; }
    .client-actions .btn { width: 30px; height: 29px; padding: 0; }
    .client-dialog { width: min(600px, calc(100% - 24px)); max-height: 90vh; padding: 0; overflow: auto; border: 0; border-radius: 13px; box-shadow: 0 20px 60px rgba(17, 24, 39, .25); }
    .client-dialog::backdrop { background: rgba(15, 23, 42, .55); backdrop-filter: blur(2px); }
    .client-dialog header { display: flex; align-items: center; justify-content: space-between; padding: 16px 19px; color: #fff; background: #3e67d6; }
    .client-dialog header h2 { margin: 0; color: inherit; font-size: 1rem; font-weight: 800; }
    .client-dialog header button { filter: invert(1); }
    .client-dialog-body { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; padding: 19px; background: #fff; }
    .client-dialog-body label { display: block; margin-bottom: 6px; color: #354765; font-size: .77rem; font-weight: 700; }
    .client-dialog-wide { grid-column: 1 / -1; }
    .client-dialog footer { display: flex; justify-content: flex-end; gap: 8px; padding: 0 19px 19px; background: #fff; }
    .client-details { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; padding: 19px; }
    .client-details div { min-width: 0; }
    .client-details dt { margin-bottom: 3px; color: #8794a8; font-size: .68rem; }
    .client-details dd { margin: 0; overflow-wrap: anywhere; color: #293852; font-size: .8rem; font-weight: 700; }
    @media (max-width: 640px) {
        .clients-heading, .clients-pagination { align-items: flex-start; flex-direction: column; }
        .client-dialog-body, .client-details { grid-template-columns: 1fr; }
        .client-dialog-wide { grid-column: auto; }
    }
</style>

<section class="clients-page">
    <header class="clients-heading">
        <div><h1>Clientes</h1><p>Administra la información de tus clientes.</p></div>
        <button type="button" class="btn btn-primary" data-open-client-dialog="create-client-dialog"><i class="bi bi-plus-lg"></i> Nuevo cliente</button>
    </header>
    @if(session('success'))<div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>@endif
    @if($errors->getBag('createCliente')->any() || $errors->getBag('updateCliente')->any())<div class="alert alert-danger mb-0" role="alert">Revisa los campos indicados en el formulario.</div>@endif
    <section class="clients-card">
        <h2>Listado de clientes</h2>
        <div class="clients-card-body">
            <form method="GET" action="{{ route('admin.clientes.index') }}" class="mb-3">
                <div class="input-group">
                    <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="CI/NIT, nombre, teléfono o email" aria-label="Buscar cliente">
                    <button class="btn btn-primary" type="submit">Buscar</button>
                    @if($search !== '')<a href="{{ route('admin.clientes.index') }}" class="btn btn-outline-secondary">Limpiar</a>@endif
                </div>
            </form>
            <div class="text-muted mb-2" role="status" aria-live="polite">{{ $clientes->total() }} {{ $clientes->total() === 1 ? 'cliente registrado' : 'clientes registrados' }}</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 clients-table">
                    <thead><tr><th>#</th><th>CI/NIT</th><th>Nombres y apellidos</th><th>Teléfono</th><th>Email</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        @forelse($clientes as $cliente)
                            <tr>
                                <td>{{ $clientes->firstItem() + $loop->index }}</td>
                                <td>{{ $cliente->ci_nit }}</td>
                                <td class="client-name">{{ $cliente->nombres_apellidos }}</td>
                                <td>{{ $cliente->telefono ?: 'Sin teléfono' }}</td>
                                <td>{{ $cliente->email ?: 'Sin email' }}</td>
                                <td>
                                    <div class="client-actions">
                                        <button type="button" class="btn btn-outline-info btn-sm" data-open-client-dialog="view-client-dialog-{{ $cliente->id }}" aria-label="Ver {{ $cliente->nombres_apellidos }}" title="Ver cliente"><i class="bi bi-eye"></i></button>
                                        <button type="button" class="btn btn-outline-success btn-sm" data-open-client-dialog="edit-client-dialog-{{ $cliente->id }}" aria-label="Editar {{ $cliente->nombres_apellidos }}" title="Editar cliente"><i class="bi bi-pencil-square"></i></button>
                                        <form method="POST" action="{{ route('admin.clientes.destroy', $cliente) }}" onsubmit="return confirm('¿Eliminar este cliente?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm" type="submit" aria-label="Eliminar {{ $cliente->nombres_apellidos }}" title="Eliminar cliente"><i class="bi bi-trash"></i></button></form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-4 text-center text-muted">{{ $search !== '' ? 'No se encontraron clientes.' : 'Todavía no hay clientes registrados.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="clients-pagination"><span>Mostrando {{ $clientes->firstItem() ?? 0 }} a {{ $clientes->lastItem() ?? 0 }} de {{ $clientes->total() }} registros</span>{{ $clientes->links('roles.pagination') }}</div>
        </div>
    </section>
</section>

@php
    $clientFields = [
        ['ci_nit', 'CI/NIT', true],
        ['nombres_apellidos', 'Nombres y apellidos', true],
        ['telefono', 'Teléfono', false],
        ['email', 'Email', false],
    ];
@endphp
<dialog class="client-dialog" id="create-client-dialog" aria-labelledby="create-client-title">
    <form method="POST" action="{{ route('admin.clientes.store') }}">
        @csrf
        <header><h2 id="create-client-title">Nuevo cliente</h2><button type="button" class="btn-close" data-close-client-dialog aria-label="Cerrar"></button></header>
        <div class="client-dialog-body">
            @foreach($clientFields as [$field, $label, $required])
                <div class="{{ $field === 'nombres_apellidos' ? 'client-dialog-wide' : '' }}">
                    <label for="create-client-{{ $field }}">{{ $label }}</label>
                    <input id="create-client-{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ $errors->getBag('createCliente')->any() ? old($field) : '' }}" class="form-control @error($field, 'createCliente') is-invalid @enderror" maxlength="{{ $field === 'nombres_apellidos' ? 180 : ($field === 'email' ? 180 : 50) }}" @if($required) required @endif>
                    @error($field, 'createCliente')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach
        </div>
        <footer><button type="button" class="btn btn-outline-secondary" data-close-client-dialog>Cancelar</button><button type="submit" class="btn btn-primary">Guardar cliente</button></footer>
    </form>
</dialog>

@foreach($clientes as $cliente)
    @php $editingClient = $errors->getBag('updateCliente')->any() && (string) old('cliente_id') === (string) $cliente->id; @endphp
    <dialog class="client-dialog" id="edit-client-dialog-{{ $cliente->id }}" aria-labelledby="edit-client-title-{{ $cliente->id }}">
        <form method="POST" action="{{ route('admin.clientes.update', $cliente) }}">
            @csrf @method('PUT')<input type="hidden" name="cliente_id" value="{{ $cliente->id }}">
            <header><h2 id="edit-client-title-{{ $cliente->id }}">Editar cliente</h2><button type="button" class="btn-close" data-close-client-dialog aria-label="Cerrar"></button></header>
            <div class="client-dialog-body">
                @foreach($clientFields as [$field, $label, $required])
                    <div class="{{ $field === 'nombres_apellidos' ? 'client-dialog-wide' : '' }}">
                        <label for="edit-client-{{ $cliente->id }}-{{ $field }}">{{ $label }}</label>
                        <input id="edit-client-{{ $cliente->id }}-{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ $editingClient ? old($field) : $cliente->{$field} }}" class="form-control @if($editingClient && $errors->getBag('updateCliente')->has($field)) is-invalid @endif" maxlength="{{ $field === 'nombres_apellidos' ? 180 : ($field === 'email' ? 180 : 50) }}" @if($required) required @endif>
                        @if($editingClient)@error($field, 'updateCliente')<div class="invalid-feedback">{{ $message }}</div>@enderror @endif
                    </div>
                @endforeach
            </div>
            <footer><button type="button" class="btn btn-outline-secondary" data-close-client-dialog>Cancelar</button><button type="submit" class="btn btn-primary">Guardar cambios</button></footer>
        </form>
    </dialog>
    <dialog class="client-dialog" id="view-client-dialog-{{ $cliente->id }}" aria-labelledby="view-client-title-{{ $cliente->id }}">
        <header><h2 id="view-client-title-{{ $cliente->id }}">Información del cliente</h2><button type="button" class="btn-close" data-close-client-dialog aria-label="Cerrar"></button></header>
        <dl class="client-details">
            <div><dt>CI/NIT</dt><dd>{{ $cliente->ci_nit }}</dd></div>
            <div><dt>Nombres y apellidos</dt><dd>{{ $cliente->nombres_apellidos }}</dd></div>
            <div><dt>Teléfono</dt><dd>{{ $cliente->telefono ?: 'Sin teléfono' }}</dd></div>
            <div><dt>Email</dt><dd>{{ $cliente->email ?: 'Sin email' }}</dd></div>
        </dl>
    </dialog>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-open-client-dialog]').forEach(function (button) {
            button.addEventListener('click', function () { document.getElementById(button.dataset.openClientDialog)?.showModal(); });
        });
        document.querySelectorAll('[data-close-client-dialog]').forEach(function (button) {
            button.addEventListener('click', function () { button.closest('dialog')?.close(); });
        });
        document.querySelectorAll('.client-dialog').forEach(function (dialog) {
            dialog.addEventListener('click', function (event) { if (event.target === dialog) dialog.close(); });
        });
        @if($errors->getBag('createCliente')->any()) document.getElementById('create-client-dialog')?.showModal(); @endif
        @if($errors->getBag('updateCliente')->any() && old('cliente_id')) document.getElementById('edit-client-dialog-{{ old('cliente_id') }}')?.showModal(); @endif
    });
</script>
@endsection
