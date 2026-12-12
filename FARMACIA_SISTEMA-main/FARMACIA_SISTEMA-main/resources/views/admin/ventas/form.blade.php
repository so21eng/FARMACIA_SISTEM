@extends('layouts.admin')

@section('title', 'Nueva venta')

@section('content')
<style>
    .sale-form-page { max-width: 1100px; margin: 0 auto; }
    .sale-form-page h1 { margin: 0; color: #1d2b45; font-size: 1.45rem; font-weight: 800; }
    .sale-card { margin-top: 16px; padding: 20px; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .sale-line { display: grid; grid-template-columns: 2fr .8fr .8fr .8fr auto; gap: 9px; align-items: end; padding: 12px; background: #f7f9fc; border: 1px solid #e7edf5; border-radius: 9px; }
    .sale-lines { display: flex; flex-direction: column; gap: 9px; }
    .sale-total { color: #1d2b45; font-size: 1.2rem; font-weight: 800; }
    @media(max-width:800px) { .sale-line { grid-template-columns: 1fr 1fr; } .sale-line .sale-product { grid-column: 1 / -1; } }
</style>
<section class="sale-form-page">
    <h1>Nueva venta</h1>
    <p class="text-muted small">La venta descuenta los lotes disponibles priorizando los que vencen primero.</p>
    @if(!$sesionAbierta)
        <div class="alert alert-warning">Debes <a href="{{ route('admin.cajas.index') }}" class="alert-link">abrir una caja</a> antes de registrar ventas.</div>
    @endif
    @if($productos->isEmpty())
        <div class="alert alert-warning">Todavía no hay productos en el <a href="{{ route('admin.productos.index') }}" class="alert-link">catálogo</a>.</div>
    @elseif($productosVendibles->isEmpty())
        <div class="alert alert-warning">Los productos del catálogo no tienen precio de venta. Complétalo en el <a href="{{ route('admin.productos.index') }}" class="alert-link">catálogo de productos</a> para poder venderlos.</div>
    @elseif($productos->count() > $productosVendibles->count())
        <div class="alert alert-info">Los productos sin precio aparecen deshabilitados. Completa su precio en el <a href="{{ route('admin.productos.index') }}" class="alert-link">catálogo</a>. Para vender, también deben tener existencias registradas en <a href="{{ route('admin.compras.create') }}" class="alert-link">Compras</a>.</div>
    @endif
    @if($errors->getBag('sale')->any())<div class="alert alert-danger">No se pudo completar la venta. {{ $errors->getBag('sale')->first() }}</div>@endif
    <form method="POST" action="{{ route('admin.ventas.store') }}" class="sale-card">
        @csrf
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="sale-customer">Cliente (opcional)</label><select class="form-select" id="sale-customer" name="cliente_id"><option value="">Cliente general</option>@foreach($clientes as $cliente)<option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>{{ $cliente->ci_nit }} — {{ $cliente->nombres_apellidos }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label" for="sale-location">Ubicación que entrega el producto</label><select class="form-select" id="sale-location" name="ubicacion_fisica_id">@foreach($locationOptions as $location)<option value="{{ $location['id'] ?? '' }}" @selected((string) old('ubicacion_fisica_id', '') === (string) ($location['id'] ?? ''))>{{ $location['label'] }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label" for="sale-payment">Método de pago</label><select class="form-select" id="sale-payment" name="metodo_pago" required><option value="efectivo" @selected(old('metodo_pago') === 'efectivo')>Efectivo</option><option value="tarjeta" @selected(old('metodo_pago') === 'tarjeta')>Tarjeta</option><option value="transferencia" @selected(old('metodo_pago') === 'transferencia')>Transferencia</option></select></div>
        </div>
        <hr>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h6 mb-0">Productos</h2>
            <button type="button" id="add-sale-line" class="btn btn-outline-primary btn-sm" @disabled(!$productosVendibles->isNotEmpty())>+ Agregar producto</button>
        </div>
        <div id="sale-lines" class="sale-lines"></div>
        <div id="sale-stock-warning" class="small text-danger mt-2" role="status" hidden></div>
        <p class="form-text mb-0">Al elegir un producto, si no has cambiado la ubicación y hay stock en otra, se seleccionará automáticamente. Si no hay existencias, registra una <a href="{{ route('admin.compras.create') }}">compra</a>.</p>
        <template id="sale-line-template">
            <div class="sale-line">
                <div class="sale-product"><label class="form-label">Producto</label><select class="form-select" data-field="id" required><option value="">Selecciona un producto</option>@foreach($productos as $producto)@php($hasSalePrice = (float) $producto->precio_venta > 0)<option value="{{ $producto->id }}" data-price="{{ $producto->precio_venta ?? '' }}" @disabled(!$hasSalePrice)>{{ $producto->codigo_producto }} — {{ $producto->nombre_comercial }}@unless($hasSalePrice) (Falta precio de venta)@endunless</option>@endforeach</select></div>
                <div><label class="form-label">Disponible</label><input class="form-control" data-available readonly value="0"></div>
                <div><label class="form-label">Cantidad</label><input class="form-control" type="number" min="0.001" step="0.001" placeholder="Ej. 1" data-field="cantidad" required></div>
                <div><label class="form-label">Subtotal</label><input class="form-control" data-subtotal readonly value="0.00"></div>
                <button class="btn btn-outline-danger" type="button" data-remove-line aria-label="Quitar producto"><i class="bi bi-trash"></i></button>
            </div>
        </template>
        <div class="d-flex justify-content-end align-items-center gap-3 mt-3"><span>Total:</span><strong class="sale-total" id="sale-total">0.00</strong></div>
        <div class="d-flex justify-content-end gap-2 mt-3"><a class="btn btn-outline-secondary" href="{{ route('admin.ventas.index') }}">Cancelar</a>@if(!$sesionAbierta)<a class="btn btn-warning" href="{{ route('admin.cajas.index') }}">Abrir caja</a>@endif<button id="register-sale" type="submit" class="btn btn-primary" disabled>Registrar venta</button></div>
    </form>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('sale-lines');
        const template = document.getElementById('sale-line-template');
        const locationSelect = document.getElementById('sale-location');
        const addLineButton = document.getElementById('add-sale-line');
        const submitButton = document.getElementById('register-sale');
        const stockWarning = document.getElementById('sale-stock-warning');
        const cashOpen = @json((bool) $sesionAbierta);
        const hasProducts = @json($productosVendibles->isNotEmpty());
        const availability = @json($availability);
        let locationManuallySelected = false;

        function allRows() {
            return Array.from(container.querySelectorAll('.sale-line'));
        }

        function selectedRows() {
            return allRows().filter(function (row) {
                return Boolean(row.querySelector('[data-field="id"]').value);
            });
        }

        function hasEmptyRow() {
            return allRows().some(function (row) {
                return !row.querySelector('[data-field="id"]').value;
            });
        }

        function updateTotals() {
            let total = 0;
            allRows().forEach(function (row) {
                const select = row.querySelector('[data-field="id"]');
                const quantity = Number(row.querySelector('[data-field="cantidad"]').value || 0);
                const option = select.options[select.selectedIndex];
                const price = option && option.value ? Number(option.dataset.price || 0) : 0;
                const subtotal = quantity * price;
                row.querySelector('[data-subtotal]').value = subtotal.toFixed(2);
                total += subtotal;
            });
            document.getElementById('sale-total').textContent = total.toFixed(2);
            updateWarnings();
            updateSubmitState();
        }

        function updateWarnings() {
            const warnings = new Set();
            selectedRows().forEach(function (row) {
                const productSelect = row.querySelector('[data-field="id"]');
                const available = Number(row.querySelector('[data-available]').value || 0);
                const quantityInput = row.querySelector('[data-field="cantidad"]');
                const quantity = Number(quantityInput.value || 0);
                const productName = productSelect.options[productSelect.selectedIndex].text;
                if (available <= 0) {
                    warnings.add(productName + ': no hay existencias en la ubicación seleccionada.');
                } else if (quantity <= 0) {
                    warnings.add(productName + ': indica una cantidad mayor que cero para habilitar la venta.');
                } else if (quantity > available) {
                    warnings.add(productName + ': la cantidad supera las existencias disponibles.');
                } else if (quantityInput.validity.stepMismatch) {
                    warnings.add(productName + ': la cantidad admite como máximo tres decimales.');
                }
            });
            stockWarning.hidden = warnings.size === 0;
            stockWarning.textContent = Array.from(warnings).join(' ');
        }

        function refreshAvailability(row) {
            const productId = row.querySelector('[data-field="id"]').value;
            const key = locationSelect.value || 'none';
            const available = productId ? Number(availability[productId]?.[key] || 0) : 0;
            row.querySelector('[data-available]').value = available.toFixed(3);
            row.querySelector('[data-field="cantidad"]').max = available;
            updateWarnings();
            updateSubmitState();
        }

        function selectLocationWithStock(productId) {
            const productAvailability = availability[productId] || {};
            const currentKey = locationSelect.value || 'none';
            if (Number(productAvailability[currentKey] || 0) > 0 || locationManuallySelected) {
                return false;
            }

            const stockedLocation = Object.keys(productAvailability).find(function (key) {
                return key !== 'none' && Number(productAvailability[key]) > 0;
            });
            if (!stockedLocation) {
                return false;
            }

            locationSelect.value = stockedLocation;
            return true;
        }

        function updateSubmitState() {
            const rows = selectedRows();
            const validQuantities = rows.length > 0 && rows.every(function (row) {
                const quantityInput = row.querySelector('[data-field="cantidad"]');
                const quantity = Number(quantityInput.value || 0);
                const available = Number(row.querySelector('[data-available]').value || 0);
                return quantity > 0 && quantity <= available && quantityInput.validity.valid;
            });
            submitButton.disabled = !cashOpen || !hasProducts || !validQuantities;
        }

        function syncLineNames() {
            let index = 0;
            allRows().forEach(function (row) {
                const product = row.querySelector('[data-field="id"]');
                const quantity = row.querySelector('[data-field="cantidad"]');
                const removeButton = row.querySelector('[data-remove-line]');
                const isSelected = Boolean(product.value);
                product.required = isSelected;
                quantity.required = isSelected;
                quantity.disabled = !isSelected;
                removeButton.hidden = !isSelected;
                if (isSelected) {
                    product.name = 'productos[' + index + '][id]';
                    quantity.name = 'productos[' + index + '][cantidad]';
                    index++;
                } else {
                    product.removeAttribute('name');
                    quantity.removeAttribute('name');
                }
            });
        }

        function mergeDuplicateProduct(currentRow, productId) {
            const existingRow = selectedRows().find(function (row) {
                return row !== currentRow && row.querySelector('[data-field="id"]').value === productId;
            });
            if (!existingRow) {
                return false;
            }

            const existingQtyInput = existingRow.querySelector('[data-field="cantidad"]');
            const currentQty = Number(currentRow.querySelector('[data-field="cantidad"]').value || 1);
            const available = Number(existingRow.querySelector('[data-available]').value || 0);
            const newQty = Number(existingQtyInput.value || 0) + (currentQty > 0 ? currentQty : 1);

            existingQtyInput.value = available > 0 ? Math.min(newQty, available) : newQty;

            if (allRows().length > 1) {
                currentRow.remove();
            } else {
                currentRow.querySelector('[data-field="id"]').value = '';
                currentRow.querySelector('[data-field="cantidad"]').value = '';
                currentRow.querySelector('[data-available]').value = '0';
                currentRow.querySelector('[data-subtotal]').value = '0.00';
            }

            return true;
        }

        function addLine() {
            const fragment = template.content.cloneNode(true);
            const row = fragment.querySelector('.sale-line');
            const productSelect = row.querySelector('[data-field="id"]');
            const quantityInput = row.querySelector('[data-field="cantidad"]');
            productSelect.required = false;
            quantityInput.required = false;
            quantityInput.disabled = true;
            row.querySelector('[data-remove-line]').hidden = true;

            productSelect.addEventListener('change', function () {
                let locationChanged = false;
                if (productSelect.value) {
                    locationChanged = selectLocationWithStock(productSelect.value);
                    quantityInput.disabled = false;

                    const merged = mergeDuplicateProduct(row, productSelect.value);
                    if (!merged) {
                        const key = locationSelect.value || 'none';
                        const available = Number(availability[productSelect.value]?.[key] || 0);
                        if (!quantityInput.value && available > 0) {
                            quantityInput.value = available >= 1 ? 1 : available;
                        }
                        if (!hasEmptyRow()) {
                            addLine();
                        }
                    }
                } else {
                    quantityInput.value = '';
                    const hasAnotherEmptyLine = allRows().some(function (line) {
                        return line !== row && !line.querySelector('[data-field="id"]').value;
                    });
                    if (hasAnotherEmptyLine) {
                        row.remove();
                    }
                }
                syncLineNames();
                if (locationChanged) {
                    allRows().forEach(refreshAvailability);
                } else if (row.isConnected) {
                    refreshAvailability(row);
                }
                updateTotals();
            });

            quantityInput.addEventListener('input', function () { updateTotals(); });

            row.querySelector('[data-remove-line]').addEventListener('click', function () {
                row.remove();
                if (!hasEmptyRow()) {
                    addLine();
                }
                syncLineNames();
                updateTotals();
            });

            container.appendChild(fragment);
            return row;
        }

        if (addLineButton) {
            addLineButton.addEventListener('click', function () {
                if (!hasEmptyRow()) {
                    const newRow = addLine();
                    newRow.querySelector('[data-field="id"]').focus();
                } else {
                    const emptyRow = allRows().find(function (line) {
                        return !line.querySelector('[data-field="id"]').value;
                    });
                    emptyRow?.querySelector('[data-field="id"]').focus();
                }
            });
        }

        locationSelect.addEventListener('change', function () {
            locationManuallySelected = true;
            allRows().forEach(refreshAvailability);
            updateSubmitState();
        });

        addLine();
    });
</script>
@endsection