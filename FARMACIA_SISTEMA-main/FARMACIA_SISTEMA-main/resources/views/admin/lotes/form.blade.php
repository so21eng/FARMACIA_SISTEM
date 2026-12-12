@extends('layouts.admin')

@section('title', 'Nuevo lote')

@section('content')
<style>
    .lot-form-page { max-width: 1050px; margin: 0 auto; }
    .lot-form-heading { margin-bottom: 17px; }
    .lot-form-heading h1 { margin: 0; color: #1d2b45; font-size: 1.45rem; font-weight: 800; }
    .lot-form-heading p { margin: 4px 0 0; color: #8390a5; font-size: .8rem; }
    .lot-form-card { padding: 22px; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .lot-main-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px; }
    .lot-main-fields label, .lot-products-heading { display: block; margin-bottom: 6px; color: #354765; font-size: .77rem; font-weight: 700; }
    .lot-field-wide { grid-column: 1 / -1; }
    .lot-products-section { margin-top: 21px; padding-top: 18px; border-top: 1px solid #edf0f5; }
    .lot-products-heading { margin-bottom: 4px; color: #293852; font-size: .95rem; }
    .lot-products-help { margin-bottom: 12px; color: #8390a5; font-size: .75rem; }
    .lot-product-list { display: flex; flex-direction: column; gap: 8px; }
    .lot-product-row { display: grid; grid-template-columns: minmax(220px, 1.5fr) minmax(110px, .55fr) minmax(120px, .6fr); align-items: center; gap: 10px; padding: 10px 12px; background: #f8f9fc; border: 1px solid #edf0f5; border-radius: 9px; }
    .lot-product-choice { display: flex; min-width: 0; align-items: flex-start; gap: 8px; color: #52617a; font-size: .78rem; }
    .lot-product-choice span { min-width: 0; }
    .lot-product-choice small { display: block; color: #94a0b1; font-size: .65rem; }
    .lot-product-row input[type="number"] { min-width: 0; }
    .lot-form-footer { display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #edf0f5; }
    @media (max-width: 700px) {
        .lot-form-card { padding: 16px; }
        .lot-main-fields { grid-template-columns: 1fr; }
        .lot-field-wide { grid-column: auto; }
        .lot-product-row { grid-template-columns: 1fr 1fr; }
        .lot-product-choice { grid-column: 1 / -1; }
    }
</style>

<section class="lot-form-page">
    <header class="lot-form-heading">
        <h1>Nuevo lote</h1>
        <p>Registra la fecha de vencimiento, proveedor y productos incluidos en este lote.</p>
    </header>

    @if($errors->getBag('lot')->any())
        <div class="alert alert-danger" role="alert">Revisa la información del lote y de sus productos.</div>
    @endif
    @if($proveedores->isEmpty())
        <div class="alert alert-warning" role="alert">
            Primero registra un proveedor para poder crear lotes.
            <a href="{{ route('admin.proveedores.index') }}" class="alert-link">Ir a proveedores</a>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.lotes.store') }}" class="lot-form-card">
        @csrf
        <div class="lot-main-fields">
            <div>
                <label for="proveedor_id">Proveedor <span class="text-danger">*</span></label>
                <select id="proveedor_id" name="proveedor_id" class="form-select @error('proveedor_id', 'lot') is-invalid @enderror" required>
                    <option value="">Selecciona un proveedor</option>
                    @foreach($proveedores as $proveedor)
                        <option value="{{ $proveedor->id }}" @selected(old('proveedor_id') == $proveedor->id)>{{ $proveedor->nombre }}</option>
                    @endforeach
                </select>
                @error('proveedor_id', 'lot')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="codigo">Código del lote <span class="text-danger">*</span></label>
                <input id="codigo" name="codigo" value="{{ old('codigo') }}" class="form-control @error('codigo', 'lot') is-invalid @enderror" maxlength="80" required>
                @error('codigo', 'lot')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="fecha_vencimiento">Fecha de vencimiento <span class="text-danger">*</span></label>
                <input id="fecha_vencimiento" type="date" name="fecha_vencimiento" value="{{ old('fecha_vencimiento') }}" class="form-control @error('fecha_vencimiento', 'lot') is-invalid @enderror" required>
                @error('fecha_vencimiento', 'lot')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="ubicacion_fisica_id">Ubicación de almacenamiento</label>
                <select id="ubicacion_fisica_id" name="ubicacion_fisica_id" class="form-select @error('ubicacion_fisica_id', 'lot') is-invalid @enderror">
                    <option value="">Sin ubicación asignada</option>
                    @foreach($ubicaciones as $ubicacion)
                        <option value="{{ $ubicacion->id }}" @selected(old('ubicacion_fisica_id') == $ubicacion->id)>{{ $ubicacion->sucursal->nombre }} — {{ $ubicacion->nombre }}</option>
                    @endforeach
                </select>
                @error('ubicacion_fisica_id', 'lot')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="descripcion">Descripción <span class="text-muted fw-normal">(opcional)</span></label>
                <input id="descripcion" name="descripcion" value="{{ old('descripcion') }}" class="form-control @error('descripcion', 'lot') is-invalid @enderror" maxlength="1000">
                @error('descripcion', 'lot')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <section class="lot-products-section">
            <h2 class="lot-products-heading">Productos del lote <span class="text-danger">*</span></h2>
            <p class="lot-products-help">Selecciona los productos y define cantidad y costo unitario para cada uno.</p>
            @error('productos', 'lot')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
            @if($productos->isEmpty())
                <div class="alert alert-light border mb-0">
                    No hay productos registrados.
                    <a href="{{ route('admin.productos.create') }}">Crear producto</a>
                </div>
            @else
                @php $oldProducts = old('productos', []); @endphp
                <div class="lot-product-list">
                    @foreach($productos as $producto)
                        @php
                            $oldItem = $oldProducts[$producto->id] ?? [];
                            $isSelected = isset($oldItem['id']);
                        @endphp
                        <div class="lot-product-row">
                            <label class="lot-product-choice" for="lot-product-{{ $producto->id }}">
                                <input id="lot-product-{{ $producto->id }}" type="checkbox" name="productos[{{ $producto->id }}][id]" value="{{ $producto->id }}" data-lot-product-toggle @checked($isSelected)>
                                <span>{{ $producto->nombre_comercial }}<small>{{ $producto->codigo_producto }}</small></span>
                            </label>
                            <div>
                                <label class="visually-hidden" for="lot-quantity-{{ $producto->id }}">Cantidad de {{ $producto->nombre_comercial }}</label>
                                <input id="lot-quantity-{{ $producto->id }}" type="number" name="productos[{{ $producto->id }}][cantidad]" value="{{ old('productos.'.$producto->id.'.cantidad') }}" class="form-control form-control-sm @error('productos.'.$producto->id.'.cantidad', 'lot') is-invalid @enderror" min="0.001" step="0.001" placeholder="Cantidad" data-lot-product-field @disabled(!$isSelected) @required($isSelected)>
                                @error('productos.'.$producto->id.'.cantidad', 'lot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label class="visually-hidden" for="lot-cost-{{ $producto->id }}">Costo unitario de {{ $producto->nombre_comercial }}</label>
                                <input id="lot-cost-{{ $producto->id }}" type="number" name="productos[{{ $producto->id }}][costo_unitario]" value="{{ old('productos.'.$producto->id.'.costo_unitario') }}" class="form-control form-control-sm @error('productos.'.$producto->id.'.costo_unitario', 'lot') is-invalid @enderror" min="0" step="0.01" placeholder="Costo unitario" data-lot-product-field @disabled(!$isSelected)>
                                @error('productos.'.$producto->id.'.costo_unitario', 'lot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <footer class="lot-form-footer">
            <a href="{{ route('admin.lotes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary" @disabled($proveedores->isEmpty() || $productos->isEmpty())>Crear lote</button>
        </footer>
    </form>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-lot-product-toggle]').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                checkbox.closest('.lot-product-row').querySelectorAll('[data-lot-product-field]').forEach(function (field) {
                    field.disabled = !checkbox.checked;
                    field.required = checkbox.checked && field.name.endsWith('[cantidad]');
                    if (!checkbox.checked) field.value = '';
                });
            });
        });
    });
</script>
@endsection
