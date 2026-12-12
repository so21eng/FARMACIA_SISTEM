@extends('layouts.admin')

@section('title', $producto->exists ? 'Editar producto' : 'Nuevo producto')

@section('content')
<style>
    .product-form-page {
        max-width: 1040px;
        margin: 0 auto;
    }

    .product-form-heading {
        margin-bottom: 17px;
    }

    .product-form-heading h1 {
        margin: 0;
        color: #1d2b45;
        font-size: 1.45rem;
        font-weight: 800;
    }

    .product-form-heading p {
        margin: 4px 0 0;
        color: #8390a5;
        font-size: .8rem;
    }

    .product-form-card {
        padding: 22px;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 12px;
        box-shadow: 0 7px 22px rgba(40, 62, 100, .045);
    }

    .product-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .product-form-field label {
        display: block;
        margin-bottom: 6px;
        color: #354765;
        font-size: .77rem;
        font-weight: 700;
    }

    .product-form-field-wide {
        grid-column: 1 / -1;
    }

    .product-image-preview {
        display: block;
        width: min(240px, 100%);
        max-height: 180px;
        margin-top: 10px;
        object-fit: contain;
        border: 1px solid #e7edf5;
        border-radius: 8px;
        background: #f7f9fc;
    }

    .product-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #edf0f5;
    }

    @media (max-width: 620px) {
        .product-form-card {
            padding: 16px;
        }

        .product-form-grid {
            grid-template-columns: 1fr;
        }

        .product-form-field-wide {
            grid-column: auto;
        }
    }
</style>

<section class="product-form-page">
    <header class="product-form-heading">
        <h1>{{ $producto->exists ? 'Editar producto' : 'Nuevo producto' }}</h1>
        <p>Completa la información del producto farmacéutico.</p>
    </header>

    @if($errors->getBag('product')->any())
        <div class="alert alert-danger" role="alert">Revisa los campos indicados antes de guardar.</div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $producto->exists ? route('admin.productos.update', $producto) : route('admin.productos.store') }}" class="product-form-card">
        @csrf
        @if($producto->exists)
            @method('PUT')
        @endif
        <div class="product-form-grid">
            <div class="product-form-field">
                <label for="codigo_producto">Código del producto <span class="text-danger">*</span></label>
                <input id="codigo_producto" name="codigo_producto" value="{{ old('codigo_producto', $producto->codigo_producto) }}" class="form-control @error('codigo_producto', 'product') is-invalid @enderror" maxlength="50" required>
                @error('codigo_producto', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field">
                <label for="codigo_barra">Código de barras</label>
                <input id="codigo_barra" name="codigo_barra" value="{{ old('codigo_barra', $producto->codigo_barra) }}" class="form-control @error('codigo_barra', 'product') is-invalid @enderror" maxlength="50">
                @error('codigo_barra', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field">
                <label for="nombre_comercial">Nombre comercial <span class="text-danger">*</span></label>
                <input id="nombre_comercial" name="nombre_comercial" value="{{ old('nombre_comercial', $producto->nombre_comercial) }}" class="form-control @error('nombre_comercial', 'product') is-invalid @enderror" maxlength="255" required>
                @error('nombre_comercial', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field">
                <label for="nombre_generico">Nombre genérico <span class="text-danger">*</span></label>
                <input id="nombre_generico" name="nombre_generico" value="{{ old('nombre_generico', $producto->nombre_generico) }}" class="form-control @error('nombre_generico', 'product') is-invalid @enderror" maxlength="255" required>
                @error('nombre_generico', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field">
                <label for="categoria_id">Categoría <span class="text-danger">*</span></label>
                <select id="categoria_id" name="categoria_id" class="form-select @error('categoria_id', 'product') is-invalid @enderror" required>
                    <option value="">Selecciona una categoría</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria_id', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field">
                <label for="laboratorio_id">Laboratorio</label>
                <select id="laboratorio_id" name="laboratorio_id" class="form-select @error('laboratorio_id', 'product') is-invalid @enderror">
                    <option value="">Sin laboratorio</option>
                    @foreach($laboratorios as $laboratorio)
                        <option value="{{ $laboratorio->id }}" @selected(old('laboratorio_id', $producto->laboratorio_id) == $laboratorio->id)>{{ $laboratorio->nombre }}</option>
                    @endforeach
                </select>
                @error('laboratorio_id', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field">
                <label for="forma_farmaceutica_id">Forma farmacéutica</label>
                <select id="forma_farmaceutica_id" name="forma_farmaceutica_id" class="form-select @error('forma_farmaceutica_id', 'product') is-invalid @enderror">
                    <option value="">Sin especificar</option>
                    @foreach($formas as $forma)
                        <option value="{{ $forma->id }}" @selected(old('forma_farmaceutica_id', $producto->forma_farmaceutica_id) == $forma->id)>{{ $forma->nombre }}</option>
                    @endforeach
                </select>
                @error('forma_farmaceutica_id', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field">
                <label for="presentacion_id">Presentación</label>
                <select id="presentacion_id" name="presentacion_id" class="form-select @error('presentacion_id', 'product') is-invalid @enderror">
                    <option value="">Sin especificar</option>
                    @foreach($presentaciones as $presentacion)
                        <option value="{{ $presentacion->id }}" @selected(old('presentacion_id', $producto->presentacion_id) == $presentacion->id)>
                            {{ $presentacion->nombre }}{{ $presentacion->unidad ? ' · ' . $presentacion->unidad : '' }}
                        </option>
                    @endforeach
                </select>
                @error('presentacion_id', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field">
                <label for="concentracion">Concentración</label>
                <input id="concentracion" name="concentracion" value="{{ old('concentracion', $producto->concentracion) }}" class="form-control @error('concentracion', 'product') is-invalid @enderror" maxlength="100" placeholder="Ej. 500 mg">
                @error('concentracion', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field">
                <label for="unidad_medida">Unidad de medida</label>
                <input id="unidad_medida" name="unidad_medida" value="{{ old('unidad_medida', $producto->unidad_medida) }}" class="form-control @error('unidad_medida', 'product') is-invalid @enderror" maxlength="50" placeholder="Ej. tableta, ml">
                @error('unidad_medida', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field">
                <label for="precio_venta">Precio de venta</label>
                <input id="precio_venta" name="precio_venta" type="number" min="0" step="0.01" value="{{ old('precio_venta', $producto->precio_venta) }}" class="form-control @error('precio_venta', 'product') is-invalid @enderror" placeholder="Ej. 25.00">
                <div class="form-text">Necesario para registrar ventas.</div>
                @error('precio_venta', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field product-form-field-wide">
                <label for="accion_terapeutica">Acción terapéutica</label>
                <textarea id="accion_terapeutica" name="accion_terapeutica" class="form-control @error('accion_terapeutica', 'product') is-invalid @enderror" rows="2" maxlength="255">{{ old('accion_terapeutica', $producto->accion_terapeutica) }}</textarea>
                @error('accion_terapeutica', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="product-form-field product-form-field-wide">
                <label for="imagen">Imagen del producto</label>
                <input id="imagen" name="imagen" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control @error('imagen', 'product') is-invalid @enderror">
                <div class="form-text">Formatos JPG, PNG o WEBP. Tamaño máximo: 2 MB.</div>
                @error('imagen', 'product')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if($producto->imagen)
                    <img src="{{ Storage::disk('public')->url($producto->imagen) }}" alt="Imagen actual de {{ $producto->nombre_comercial }}" class="product-image-preview">
                    <div class="form-text">Sube otra imagen para reemplazar la actual.</div>
                @endif
            </div>
            <div class="product-form-field product-form-field-wide">
                <label class="form-check">
                    <input type="hidden" name="usa_receta" value="0">
                    <input class="form-check-input" type="checkbox" name="usa_receta" value="1" @checked(old('usa_receta', $producto->usa_receta))>
                    <span class="form-check-label">Requiere receta médica</span>
                </label>
            </div>
        </div>
        <footer class="product-form-footer">
            <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">{{ $producto->exists ? 'Guardar cambios' : 'Crear producto' }}</button>
        </footer>
    </form>
</section>
@endsection
