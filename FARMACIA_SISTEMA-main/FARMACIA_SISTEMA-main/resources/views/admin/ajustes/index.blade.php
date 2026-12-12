@extends('layouts.admin')

@section('content')
@php
    $storedConfig = $configuracion ?? null;
    $nombre = old('nombre', $storedConfig->nombre ?? '');
    $email = old('email', $storedConfig->email ?? '');
    $telefono = old('telefono', $storedConfig->telefono ?? '');
    $divisa = old('divisa', $storedConfig->divisa ?? 'PEN');
    $direccion = old('direccion', $storedConfig->direccion ?? '');
    $descripcion = old('descripcion', $storedConfig->descripcion ?? '');
    $web = old('web', $storedConfig->web ?? '');
    $existingLogo = $storedConfig && $storedConfig->logo ? asset('storage/' . $storedConfig->logo) : null;
@endphp

<div style="max-width: 1220px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
        <h1 style="margin: 0; font-size: 34px; line-height: 1.2; font-weight: 700; color: #1f3458;">Ajustes del sistema</h1>
    </div>

    @if(session('success'))
        <div style="background: #dff5e9; color: #0a5b3a; border: 1px solid #bfe6cf; border-radius: 8px; padding: 12px 14px; margin-bottom: 18px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.ajustes.store') }}" method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: 1.8fr 0.9fr; gap: 24px;">
        @csrf

        <div style="background: rgba(19, 28, 44, 0.08); border-radius: 12px; padding: 18px 20px 24px; box-sizing: border-box; border: 1px solid rgba(15, 22, 35, 0.04);">
            <h2 style="margin: 0 0 18px; font-size: 18px; color: #213759; font-weight: 700;">Configuración general</h2>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px 18px;">
                <div>
                    <label for="nombre" style="display: block; margin-bottom: 8px; color: #2b3d5d; font-weight: 600;">Nombre (*)</label>
                    <div style="display: flex; align-items: center; gap: 10px; background: #fff; border: 1px solid rgba(13, 19, 29, 0.12); border-radius: 10px; height: 48px; padding: 0 12px; box-sizing: border-box;">
                        <span style="color: #9ab0d1; font-size: 18px;">▣</span>
                        <input type="text" id="nombre" name="nombre" value="{{ $nombre }}" placeholder="Escriba aquí..." required style="flex: 1; border: none; background: transparent; outline: none; color: #1f2d3d; font-size: 16px;">
                    </div>
                </div>

                <div>
                    <label for="email" style="display: block; margin-bottom: 8px; color: #2b3d5d; font-weight: 600;">Email (*)</label>
                    <div style="display: flex; align-items: center; gap: 10px; background: #fff; border: 1px solid rgba(13, 19, 29, 0.12); border-radius: 10px; height: 48px; padding: 0 12px; box-sizing: border-box;">
                        <span style="color: #9ab0d1; font-size: 18px;">✉</span>
                        <input type="email" id="email" name="email" value="{{ $email }}" placeholder="correo@dominio.com" required style="flex: 1; border: none; background: transparent; outline: none; color: #1f2d3d; font-size: 16px;">
                    </div>
                </div>

                <div>
                    <label for="telefono" style="display: block; margin-bottom: 8px; color: #2b3d5d; font-weight: 600;">Teléfono (*)</label>
                    <div style="display: flex; align-items: center; gap: 10px; background: #fff; border: 1px solid rgba(13, 19, 29, 0.12); border-radius: 10px; height: 48px; padding: 0 12px; box-sizing: border-box;">
                        <span style="color: #9ab0d1; font-size: 18px;">☎</span>
                        <input type="text" id="telefono" name="telefono" value="{{ $telefono }}" placeholder="Escriba aquí..." required style="flex: 1; border: none; background: transparent; outline: none; color: #1f2d3d; font-size: 16px;">
                    </div>
                </div>

                <div>
                    <label for="divisa" style="display: block; margin-bottom: 8px; color: #2b3d5d; font-weight: 600;">Divisa (*)</label>
                    <div style="display: flex; align-items: center; gap: 10px; background: #fff; border: 1px solid rgba(13, 19, 29, 0.12); border-radius: 10px; height: 48px; padding: 0 12px; box-sizing: border-box;">
                        <span style="color: #9ab0d1; font-size: 18px;">◌</span>
                        <select id="divisa" name="divisa" required style="flex: 1; border: none; background: transparent; outline: none; color: #1f2d3d; font-size: 16px;">
                            <option value="PEN" {{ $divisa === 'PEN' ? 'selected' : '' }}>PEN - Sol Peruano (S/.)</option>
                            <option value="BOB" {{ $divisa === 'BOB' ? 'selected' : '' }}>BOB - Boliviano (Bs)</option>
                            <option value="USD" {{ $divisa === 'USD' ? 'selected' : '' }}>USD - Dólar Estadounidense ($)</option>
                        </select>
                    </div>
                </div>

                <div style="grid-column: 1 / -1;">
                    <label for="direccion" style="display: block; margin-bottom: 8px; color: #2b3d5d; font-weight: 600;">Dirección (*)</label>
                    <div style="display: flex; align-items: center; gap: 10px; background: #fff; border: 1px solid rgba(13, 19, 29, 0.12); border-radius: 10px; height: 48px; padding: 0 12px; box-sizing: border-box;">
                        <span style="color: #9ab0d1; font-size: 18px;">⌖</span>
                        <input type="text" id="direccion" name="direccion" value="{{ $direccion }}" placeholder="Escriba aquí..." required style="flex: 1; border: none; background: transparent; outline: none; color: #1f2d3d; font-size: 16px;">
                    </div>
                </div>

                <div style="grid-column: 1 / -1;">
                    <label for="descripcion" style="display: block; margin-bottom: 8px; color: #2b3d5d; font-weight: 600;">Descripción</label>
                    <div style="display: flex; align-items: flex-start; gap: 10px; background: #fff; border: 1px solid rgba(13, 19, 29, 0.12); border-radius: 10px; min-height: 90px; padding: 12px 12px; box-sizing: border-box;">
                        <span style="color: #9ab0d1; font-size: 18px; margin-top: 3px;">▤</span>
                        <textarea id="descripcion" name="descripcion" placeholder="Descripción opcional" style="flex: 1; border: none; background: transparent; outline: none; resize: vertical; min-height: 64px; color: #1f2d3d; font-size: 16px;">{{ $descripcion }}</textarea>
                    </div>
                </div>

                <div style="grid-column: 1 / -1;">
                    <label for="web" style="display: block; margin-bottom: 8px; color: #2b3d5d; font-weight: 600;">Sitio web</label>
                    <div style="display: flex; align-items: center; gap: 10px; background: #fff; border: 1px solid rgba(13, 19, 29, 0.12); border-radius: 10px; height: 48px; padding: 0 12px; box-sizing: border-box;">
                        <span style="color: #9ab0d1; font-size: 18px;">◌</span>
                        <input type="url" id="web" name="web" value="{{ $web }}" placeholder="https://tu-sitio.com" style="flex: 1; border: none; background: transparent; outline: none; color: #1f2d3d; font-size: 16px;">
                    </div>
                </div>
            </div>
        </div>

        <aside style="background: rgba(19, 28, 44, 0.08); border-radius: 12px; padding: 18px 20px 20px; box-sizing: border-box; border: 1px solid rgba(15, 22, 35, 0.04);">
            <h2 style="margin: 0 0 18px; font-size: 18px; color: #213759; font-weight: 700;">Logo</h2>

            <div style="margin-bottom: 16px;">
                <label for="logo" style="display: block; margin-bottom: 8px; color: #2b3d5d; font-weight: 600;">Cargar logo</label>
                <input type="file" id="logo" name="logo" accept="image/*" style="width: 100%; background: #fff; border: 1px dashed rgba(12, 19, 29, 0.14); border-radius: 10px; color: #1f2d3d; padding: 12px 14px; box-sizing: border-box;">
            </div>
@if(session('success'))
                <div style="background: #198754; color: #ffffff; border-radius: 6px; padding: 10px 14px; margin-bottom: 18px; font-weight: 500;">
                    {{ session('success') }}
                </div>
            @endif

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px 18px;">
                <div>
                    <label for="nombre" style="display: block; margin-bottom: 8px; color: #2b3d5d; font-weight: 600;">Nombre (*)</label>
            <div id="logoPreviewBox" style="border: 1px solid rgba(15, 22, 35, 0.08); background: rgba(255,255,255,0.35); border-radius: 10px; padding: 16px; min-height: 200px; display: flex; align-items: center; justify-content: center; text-align: center; color: #6e7e97; font-size: 14px; overflow: hidden;">
                <span id="logoPreviewText" style="{{ $existingLogo ? 'display: none;' : 'display: block;' }}">Aquí se mostrará la previsualización del logo.</span>
                <img id="logoPreview" src="{{ $existingLogo ?? '' }}" alt="Preview del logo" style="max-width: 100%; max-height: 200px; {{ $existingLogo ? 'display: block;' : 'display: none;' }}; object-fit: contain;">
            </div>

            <button type="submit" style="margin-top: 20px; width: 100%; border: none; background: linear-gradient(180deg, #3d6dd7 0%, #2d5f9f 100%); color: white; border-radius: 10px; height: 46px; font-weight: 700; cursor: pointer; font-size: 16px;">
                Guardar ajustes
            </button>
        </aside>
    </form>
</div>

<script>
    const logoInput = document.getElementById('logo');
    const logoPreview = document.getElementById('logoPreview');
    const logoPreviewText = document.getElementById('logoPreviewText');

    if (logoInput) {
        logoInput.addEventListener('change', function (event) {
            const file = event.target.files && event.target.files[0];
            if (!file) {
                if (logoPreview && logoPreview.src) {
                    logoPreview.style.display = 'block';
                } else {
                    logoPreview.style.display = 'none';
                }
                if (logoPreviewText) {
                    logoPreviewText.style.display = logoPreview && logoPreview.src ? 'none' : 'block';
                }
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                logoPreview.src = e.target.result;
                logoPreview.style.display = 'block';
                logoPreviewText.style.display = 'none';
            };
            reader.readAsDataURL(file);
        });
    }
</script>
@endsection