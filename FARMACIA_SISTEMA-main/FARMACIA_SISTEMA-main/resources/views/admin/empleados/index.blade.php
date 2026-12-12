<style>
    .employees-card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,.02); }
    .employees-modal { position: fixed; inset: 0; z-index: 1050; display: none; align-items: center; justify-content: center; overflow-y: auto; padding: 16px; background: rgba(0,0,0,.5); }
    .employees-modal.show { display: flex; }
    .employees-modal .modal-dialog { width: min(100%, 680px); margin: auto; }
    .employees-modal .modal-content { display: flex; flex-direction: column; width: 100%; overflow: hidden; border: 1px solid rgba(20,25,35,.08); border-radius: 12px; background: #fff; color: #2a3b52; box-shadow: 0 16px 40px rgba(17,24,39,.2); }
    .employees-modal .modal-body, .employees-modal .modal-footer { background: #fff; }
    .employees-modal .modal-body { padding: 18px 20px; }
    .employees-modal .modal-footer { padding: 0 20px 20px; }
    #createEmpleadoModal .modal-header { color: #fff; background: #2d6fe8; }
    #createEmpleadoModal .modal-title, [id^="editEmpleadoModal"] .modal-title { color: #fff; font-weight: 700; }
    #createEmpleadoModal .btn-close, [id^="editEmpleadoModal"] .btn-close { filter: invert(1); }
    [id^="editEmpleadoModal"] .modal-header { color: #fff; background: #198754; }
    .employee-label { display: block; margin-bottom: 8px; color: #354765; font-weight: 600; }
    .employee-input-shell { display: flex; align-items: center; gap: 10px; min-height: 44px; padding: 0 12px; border: 1px solid rgba(38,50,69,.16); border-radius: 8px; background: #fff; box-sizing: border-box; }
    .employee-input-shell:focus-within { border-color: #3d6dd7; box-shadow: 0 0 0 .15rem rgba(61,109,215,.15); }
    .employee-input-shell.is-invalid { border-color: #dc3545; }
    .employee-input-icon { flex: 0 0 20px; color: #9ab0d1; font-size: 17px; text-align: center; }
    .employee-input-shell .form-control, .employee-input-shell .form-select { min-width: 0; min-height: 42px; padding: 8px 0; border: 0; background-color: transparent; box-shadow: none; }
    .employee-input-shell .form-control:focus, .employee-input-shell .form-select:focus { border: 0; box-shadow: none; }
    .employee-input-shell textarea.form-control { min-height: 74px; resize: vertical; }
    .employee-textarea-shell { align-items: flex-start; padding-top: 8px; }
    .employee-avatar { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; }
    .employees-pagination nav { margin-left: auto; }
    .employees-pagination .pagination { margin-bottom: 0; }
    @media (max-width: 575.98px) { .employees-pagination { align-items: flex-start !important; flex-direction: column; gap: 8px; } .employees-pagination nav { margin-left: 0; } }
</style>

@extends('layouts.admin')

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-3" style="max-width: 1250px;">
        <h1 class="mb-0" style="font-size: 28px; font-weight: 700; color: #1f3458;">Empleados</h1>
        <button type="button" class="btn btn-primary" data-employee-modal-target="createEmpleadoModal">+ Nuevo empleado</button>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card employees-card">
                <div class="card-header" style="background: transparent; padding-bottom: 0;">
                    <h5 class="card-title" style="font-size: 16px; color: #555;">Listado de empleados registrados</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.empleados.index') }}" class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Buscar por nombre, correo, documento, teléfono o sucursal..." aria-label="Buscar empleado">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                            @if($search !== '')
                                <a href="{{ route('admin.empleados.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                            @endif
                        </div>
                    </form>

                    <div class="alert alert-info py-2 mb-3" role="status" aria-live="polite">
                        {{ $empleados->total() }} {{ $empleados->total() === 1 ? 'resultado encontrado' : 'resultados encontrados' }}
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th><th>Empleado</th><th>Correo</th><th>Documento</th><th>Teléfono</th><th>Sucursal</th><th>Estado</th><th style="text-align:right;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($empleados as $empleado)
                                    <tr>
                                        <td>{{ $empleados->firstItem() + $loop->index }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($empleado->avatar)
                                                    <img class="employee-avatar" src="{{ asset('storage/' . $empleado->avatar) }}" alt="Avatar de {{ $empleado->nombres }}">
                                                @endif
                                                <span>{{ $empleado->nombres }} {{ $empleado->apellidos }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $empleado->usuario->email }}</td>
                                        <td>{{ $empleado->tipo_doc }}: {{ $empleado->numero_doc }}</td>
                                        <td>{{ $empleado->telefono }}</td>
                                        <td>{{ $empleado->sucursal->nombre }}</td>
                                        <td><span class="badge {{ $empleado->estado === 'activo' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($empleado->estado) }}</span></td>
                                        <td style="text-align:right; white-space:nowrap;">
                                            <button type="button" class="btn btn-success btn-sm" data-employee-modal-target="editEmpleadoModal{{ $empleado->id }}" title="Editar">✎</button>
                                            <form action="{{ route('admin.empleados.destroy', $empleado) }}" method="POST" id="delete-empleado-form-{{ $empleado->id }}" style="display:inline-block; margin:0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm" title="Eliminar" onclick="confirmEmpleadoDelete({{ $empleado->id }})">🗑</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center text-muted py-4">{{ $search !== '' ? 'No se encontraron empleados con esos datos.' : 'No hay empleados registrados.' }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 employees-pagination">
                        <div class="text-muted" style="font-size:.8rem; white-space:nowrap;">
                            Mostrando {{ $empleados->firstItem() ?? 0 }} a {{ $empleados->lastItem() ?? 0 }} de {{ $empleados->total() }} registros
                        </div>
                        {{ $empleados->links('roles.pagination') }}
                    </div>

                    @foreach($empleados as $empleado)
                        @php
                            $isEditingEmpleadoWithErrors = $errors->getBag('updateEmpleado')->any()
                                && (string) old('empleado_id') === (string) $empleado->id;
                        @endphp
                        <div class="employees-modal" id="editEmpleadoModal{{ $empleado->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.empleados.update', $empleado) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="empleado_id" value="{{ $empleado->id }}">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar empleado</h5>
                                            <button type="button" class="btn-close" data-employee-modal-close="editEmpleadoModal{{ $empleado->id }}" aria-label="Cerrar"></button>
                                        </div>
                                        <div class="modal-body">
                                            @include('admin.empleados.partials.fields', ['prefix' => 'edit-' . $empleado->id, 'empleado' => $empleado, 'bag' => 'updateEmpleado', 'editing' => $isEditingEmpleadoWithErrors])
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-employee-modal-close="editEmpleadoModal{{ $empleado->id }}">Cancelar</button>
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

<div class="employees-modal" id="createEmpleadoModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.empleados.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Crear empleado</h5>
                    <button type="button" class="btn-close" data-employee-modal-close="createEmpleadoModal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    @include('admin.empleados.partials.fields', ['prefix' => 'new', 'empleado' => null, 'bag' => 'createEmpleado', 'editing' => $errors->getBag('createEmpleado')->any()])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-employee-modal-close="createEmpleadoModal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({ title: 'Mensaje', text: @json(session('success')), icon: 'success', confirmButtonText: 'Aceptar', confirmButtonColor: '#435ebe' });
        });
    </script>
@endif

<script>
    function openEmpleadoModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'flex';
            modal.classList.add('show');
        }
    }

    function closeEmpleadoModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
        }
    }

    function confirmEmpleadoDelete(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: '¿Deseas eliminar este empleado?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) document.getElementById('delete-empleado-form-' + id).submit();
        });
    }

    document.querySelectorAll('[data-employee-modal-target]').forEach(function (button) {
        button.addEventListener('click', function () { openEmpleadoModal(this.dataset.employeeModalTarget); });
    });

    document.querySelectorAll('[data-employee-modal-close]').forEach(function (button) {
        button.addEventListener('click', function () { closeEmpleadoModal(this.dataset.employeeModalClose); });
    });

    document.querySelectorAll('.employees-modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeEmpleadoModal(modal.id);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.employees-modal').forEach(function (modal) { closeEmpleadoModal(modal.id); });
        }
    });

    document.querySelectorAll('.employees-modal form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }
            form.dataset.submitting = 'true';
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.textContent = 'Guardando...';
            }
        });
    });

    @if($errors->getBag('createEmpleado')->any())
        document.addEventListener('DOMContentLoaded', function () { openEmpleadoModal('createEmpleadoModal'); });
    @endif

    @if($errors->getBag('updateEmpleado')->any() && old('empleado_id'))
        document.addEventListener('DOMContentLoaded', function () { openEmpleadoModal('editEmpleadoModal{{ old('empleado_id') }}'); });
    @endif
</script>
@endsection
