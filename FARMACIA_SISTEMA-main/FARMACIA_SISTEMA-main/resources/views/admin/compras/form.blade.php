@extends('layouts.admin')

@section('title', 'Nueva compra')

@section('content')
<style>
    .purchase-form-page { max-width: 1050px; margin: 0 auto; }
    .purchase-form-page h1 { margin: 0; color: #1d2b45; font-size: 1.45rem; font-weight: 800; }
    .purchase-card { margin-top: 16px; padding: 20px; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .purchase-lines { display: flex; flex-direction: column; gap: 10px; }
    .purchase-line { display: grid; grid-template-columns: 2fr .7fr .8fr 1fr auto; gap: 8px; align-items: end; padding: 12px; background: #f7f9fc; border: 1px solid #e7edf5; border-radius: 9px; }
    .purchase-footer { display: flex; justify-content: flex-end; gap: 8px; margin-top: 18px; }
    @media(max-width: 800px) { .purchase-line { grid-template-columns: 1fr 1fr; } .purchase-line .purchase-product { grid-column: 1 / -1; } }
</style>
<section class="purchase-form-page">
    <h1>Nueva compra</h1>
    <p class="text-muted small">Cada producto se recibe en un lote propio y actualiza las existencias en la ubicación elegida.</p>
    @if($proveedores->isEmpty())<div class="alert alert-warning">Primero registra un <a href="{{ route('admin.proveedores.index') }}">proveedor</a>.</div>@endif
    @if($productos->isEmpty())<div class="alert alert-warning">Primero registra productos en el <a href="{{ route('admin.productos.create') }}">catálogo</a>.</div>@endif
    @if($errors->getBag('purchase')->any())<div class="alert alert-danger">Revisa la información de la compra. {{ $errors->getBag('purchase')->first() }}</div>@endif
    <form method="POST" action="{{ route('admin.compras.store') }}" class="purchase-card">
        @csrf
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="purchase-supplier">Proveedor</label><select class="form-select @error('proveedor_id', 'purchase') is-invalid @enderror" name="proveedor_id" id="purchase-supplier" required><option value="">Selecciona un proveedor</option>@foreach($proveedores as $proveedor)<option value="{{ $proveedor->id }}" @selected(old('proveedor_id') == $proveedor->id)>{{ $proveedor->nombre }}</option>@endforeach</select>@error('proveedor_id', 'purchase')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="purchase-code">Número de factura/compra</label><input class="form-control" id="purchase-code" name="codigo" maxlength="60" value="{{ old('codigo') }}" required></div>
            <div class="col-md-4"><label class="form-label" for="purchase-date">Fecha de compra</label><input class="form-control" id="purchase-date" type="datetime-local" name="comprada_en" value="{{ old('comprada_en', now()->format('Y-m-d\TH:i')) }}" required></div>
            <div class="col-md-6"><label class="form-label" for="purchase-payment">Pago de la compra</label><select class="form-select @error('metodo_pago', 'purchase') is-invalid @enderror" id="purchase-payment" name="metodo_pago" required><option value="pendiente" @selected(old('metodo_pago', 'pendiente') === 'pendiente')>Pendiente / crédito</option><option value="efectivo" @selected(old('metodo_pago') === 'efectivo')>Efectivo (requiere caja abierta)</option><option value="tarjeta" @selected(old('metodo_pago') === 'tarjeta')>Tarjeta</option><option value="transferencia" @selected(old('metodo_pago') === 'transferencia')>Transferencia</option></select>@error('metodo_pago', 'purchase')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="purchase-location">Ubicación de almacenamiento</label><select class="form-select" id="purchase-location" name="ubicacion_fisica_id"><option value="">Stock sin ubicación asignada</option>@foreach($ubicaciones as $ubicacion)<option value="{{ $ubicacion->id }}" @selected(old('ubicacion_fisica_id') == $ubicacion->id)>{{ $ubicacion->sucursal->nombre }} — {{ $ubicacion->nombre }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label" for="purchase-note">Observación</label><input class="form-control" id="purchase-note" name="observacion" maxlength="1000" value="{{ old('observacion') }}"></div>
        </div>
        <hr>
        <div class="d-flex justify-content-between align-items-center mb-2"><h2 class="h6 mb-0">Productos recibidos</h2><button class="btn btn-outline-primary btn-sm" type="button" id="add-purchase-line">Agregar producto</button></div>
        <div id="purchase-lines" class="purchase-lines"></div>
        <template id="purchase-line-template">
            <div class="purchase-line">
                <div class="purchase-product"><label class="form-label">Producto</label><select class="form-select" data-field="id" required><option value="">Selecciona un producto</option>@foreach($productos as $producto)<option value="{{ $producto->id }}">{{ $producto->codigo_producto }} — {{ $producto->nombre_comercial }}</option>@endforeach</select></div>
                <div><label class="form-label">Cantidad</label><input class="form-control" type="number" min="0.001" step="0.001" data-field="cantidad" required></div>
                <div><label class="form-label">Costo unitario</label><input class="form-control" type="number" min="0.01" step="0.01" data-field="costo_unitario" required></div>
                <div><label class="form-label">Vencimiento</label><input class="form-control" type="date" min="{{ now()->addDay()->toDateString() }}" data-field="fecha_vencimiento" required></div>
                <button class="btn btn-outline-danger" type="button" data-remove-line aria-label="Quitar producto"><i class="bi bi-trash"></i></button>
            </div>
        </template>
        @error('productos')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        <div class="purchase-footer"><a href="{{ route('admin.compras.index') }}" class="btn btn-outline-secondary">Cancelar</a><button type="submit" class="btn btn-primary" @disabled($proveedores->isEmpty() || $productos->isEmpty())>Registrar compra e ingresar stock</button></div>
    </form>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('purchase-lines');
        const template = document.getElementById('purchase-line-template');
        function addLine() {
            const fragment = template.content.cloneNode(true);
            const row = fragment.querySelector('.purchase-line');
            const index = container.children.length;
            row.querySelectorAll('[data-field]').forEach(function (field) {
                field.name = 'productos[' + index + '][' + field.dataset.field + ']';
            });
            row.querySelector('[data-remove-line]').addEventListener('click', function () {
                row.remove();
                container.querySelectorAll('.purchase-line').forEach(function (line, newIndex) {
                    line.querySelectorAll('[data-field]').forEach(function (field) {
                        field.name = 'productos[' + newIndex + '][' + field.dataset.field + ']';
                    });
                });
            });
            container.appendChild(fragment);
        }
        document.getElementById('add-purchase-line').addEventListener('click', addLine);
        addLine();
    });
</script>
@endsection
