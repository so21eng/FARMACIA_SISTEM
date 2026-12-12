@php
    $values = [
        'email' => $editing ? old('email') : ($empleado->usuario->email ?? ''),
        'sucursal_id' => $editing ? old('sucursal_id') : ($empleado->sucursal_id ?? ''),
        'nombres' => $editing ? old('nombres') : ($empleado->nombres ?? ''),
        'apellidos' => $editing ? old('apellidos') : ($empleado->apellidos ?? ''),
        'tipo_doc' => $editing ? old('tipo_doc') : ($empleado->tipo_doc ?? ''),
        'numero_doc' => $editing ? old('numero_doc') : ($empleado->numero_doc ?? ''),
        'telefono' => $editing ? old('telefono') : ($empleado->telefono ?? ''),
        'direccion' => $editing ? old('direccion') : ($empleado->direccion ?? ''),
        'profesion' => $editing ? old('profesion') : ($empleado->profesion ?? ''),
        'fecha_nacimiento' => $editing ? old('fecha_nacimiento') : ($empleado?->fecha_nacimiento?->format('Y-m-d') ?? ''),
        'genero' => $editing ? old('genero') : ($empleado->genero ?? ''),
        'estado' => $editing ? old('estado') : ($empleado->estado ?? 'activo'),
    ];
    $errorBag = $errors->getBag($bag);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="{{ $prefix }}-email" class="employee-label">Correo electrónico</label>
        <div class="employee-input-shell @if($errorBag->has('email')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-envelope"></i></span>
            <input id="{{ $prefix }}-email" type="email" name="email" value="{{ $values['email'] }}" class="form-control" maxlength="255" placeholder="correo@dominio.com" required>
        </div>
        @error('email', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-sucursal" class="employee-label">Sucursal</label>
        <div class="employee-input-shell @if($errorBag->has('sucursal_id')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-shop"></i></span>
            <select id="{{ $prefix }}-sucursal" name="sucursal_id" class="form-select" required>
                <option value="">Selecciona una sucursal</option>
                @foreach($sucursales as $sucursal)
                    <option value="{{ $sucursal->id }}" @selected((string) $values['sucursal_id'] === (string) $sucursal->id)>{{ $sucursal->nombre }}</option>
                @endforeach
            </select>
        </div>
        @error('sucursal_id', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-nombres" class="employee-label">Nombres</label>
        <div class="employee-input-shell @if($errorBag->has('nombres')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-person-vcard"></i></span>
            <input id="{{ $prefix }}-nombres" type="text" name="nombres" value="{{ $values['nombres'] }}" class="form-control" maxlength="255" placeholder="Nombres" required>
        </div>
        @error('nombres', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-apellidos" class="employee-label">Apellidos</label>
        <div class="employee-input-shell @if($errorBag->has('apellidos')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-person-vcard"></i></span>
            <input id="{{ $prefix }}-apellidos" type="text" name="apellidos" value="{{ $values['apellidos'] }}" class="form-control" maxlength="255" placeholder="Apellidos" required>
        </div>
        @error('apellidos', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-tipo-doc" class="employee-label">Tipo de documento</label>
        <div class="employee-input-shell @if($errorBag->has('tipo_doc')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-card-text"></i></span>
            <select id="{{ $prefix }}-tipo-doc" name="tipo_doc" class="form-select" required>
                <option value="">Selecciona un tipo</option>
                @foreach(['CI', 'DNI', 'RUC', 'PASAPORTE', 'OTRO'] as $tipo)
                    <option value="{{ $tipo }}" @selected($values['tipo_doc'] === $tipo)>{{ $tipo }}</option>
                @endforeach
            </select>
        </div>
        @error('tipo_doc', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-numero-doc" class="employee-label">Número de documento</label>
        <div class="employee-input-shell @if($errorBag->has('numero_doc')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-card-heading"></i></span>
            <input id="{{ $prefix }}-numero-doc" type="text" name="numero_doc" value="{{ $values['numero_doc'] }}" class="form-control" maxlength="50" placeholder="Número de documento" required>
        </div>
        @error('numero_doc', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-telefono" class="employee-label">Teléfono</label>
        <div class="employee-input-shell @if($errorBag->has('telefono')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-telephone"></i></span>
            <input id="{{ $prefix }}-telefono" type="text" name="telefono" value="{{ $values['telefono'] }}" class="form-control" maxlength="50" placeholder="Teléfono" required>
        </div>
        @error('telefono', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-profesion" class="employee-label">Profesión</label>
        <div class="employee-input-shell @if($errorBag->has('profesion')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-briefcase"></i></span>
            <input id="{{ $prefix }}-profesion" type="text" name="profesion" value="{{ $values['profesion'] }}" class="form-control" maxlength="150" placeholder="Profesión" required>
        </div>
        @error('profesion', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="{{ $prefix }}-direccion" class="employee-label">Dirección</label>
        <div class="employee-input-shell employee-textarea-shell @if($errorBag->has('direccion')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-geo-alt"></i></span>
            <textarea id="{{ $prefix }}-direccion" name="direccion" class="form-control" placeholder="Dirección" required>{{ $values['direccion'] }}</textarea>
        </div>
        @error('direccion', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-fecha-nacimiento" class="employee-label">Fecha de nacimiento</label>
        <div class="employee-input-shell @if($errorBag->has('fecha_nacimiento')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-calendar-event"></i></span>
            <input id="{{ $prefix }}-fecha-nacimiento" type="date" name="fecha_nacimiento" value="{{ $values['fecha_nacimiento'] }}" class="form-control" required>
        </div>
        @error('fecha_nacimiento', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-genero" class="employee-label">Género</label>
        <div class="employee-input-shell @if($errorBag->has('genero')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-person"></i></span>
            <select id="{{ $prefix }}-genero" name="genero" class="form-select" required>
                <option value="">Selecciona</option>
                <option value="M" @selected($values['genero'] === 'M')>Masculino</option>
                <option value="F" @selected($values['genero'] === 'F')>Femenino</option>
            </select>
        </div>
        @error('genero', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-estado" class="employee-label">Estado</label>
        <div class="employee-input-shell @if($errorBag->has('estado')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-toggle-on"></i></span>
            <select id="{{ $prefix }}-estado" name="estado" class="form-select" required>
                <option value="activo" @selected($values['estado'] === 'activo')>Activo</option>
                <option value="inactivo" @selected($values['estado'] === 'inactivo')>Inactivo</option>
            </select>
        </div>
        @error('estado', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $prefix }}-avatar" class="employee-label">Avatar <small class="text-muted">(opcional)</small></label>
        <div class="employee-input-shell @if($errorBag->has('avatar')) is-invalid @endif">
            <span class="employee-input-icon"><i class="bi bi-image"></i></span>
            <input id="{{ $prefix }}-avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="form-control">
        </div>
        @error('avatar', $bag)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</div>
