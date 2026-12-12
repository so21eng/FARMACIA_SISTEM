@extends('layouts.admin')

@php
    $hideSidebar = true;
@endphp

@section('content')
<style>
    body {
        background: #e6edf4;
        font-family: Arial, sans-serif;
    }

    #auth {
        min-height: 100vh;
        background: #e6edf4;
        display: flex;
        align-items: flex-start;
        justify-content: center;
    }

    .auth-shell {
        width: min(100%, 1200px);
        margin: 0 auto;
        padding: 18px 0 0;
    }

    .auth-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 42px 0;
    }

    .brand-mark {
        width: 70px;
        height: 42px;
        border-radius: 18px 18px 18px 18px;
        background: linear-gradient(135deg, #7dc7ef, #4d7de0);
        position: relative;
        box-shadow: inset 0 0 0 1px rgba(255,255,255,0.2);
    }

    .brand-mark::before {
        content: "";
        position: absolute;
        width: 36px;
        height: 20px;
        left: 14px;
        top: 11px;
        border-radius: 18px;
        background: rgba(255,255,255,0.18);
    }

    .brand-name {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        line-height: 1;
        font-weight: 800;
        letter-spacing: -0.04em;
        color: #3d64d9;
    }

    .auth-form-wrap {
        max-width: 920px;
        margin-left: 0;
    }

    .auth-title {
        margin: 0;
        font-size: clamp(2.1rem, 3vw, 4rem);
        line-height: 1.1;
        font-weight: 800;
        color: #1f1f27;
    }

    .auth-subtitle {
        margin: 14px 0 30px;
        font-size: 1.1rem;
        color: #4a5565;
        font-weight: 400;
    }

    .field {
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;
        width: 100%;
        height: 62px;
        border-radius: 14px;
        background: rgba(16, 28, 42, 0.92);
        border: 2px solid rgba(255,255,255,0.0);
        box-sizing: border-box;
        overflow: hidden;
        margin-bottom: 18px;
    }

    .field.field-error {
        border-color: #eb4d63;
        box-shadow: 0 0 0 1px rgba(235, 77, 99, 0.3);
    }

    .field-icon {
        width: 46px;
        text-align: center;
        font-size: 1.6rem;
        color: #dfe8f8;
        opacity: 0.9;
        flex-shrink: 0;
    }

    .field input {
        flex: 1;
        height: 100%;
        border: none;
        outline: none;
        background: transparent;
        color: #edf4ff;
        font-size: 1.15rem;
        padding-right: 16px;
    }

    .field input::placeholder {
        color: rgba(226, 235, 249, 0.7);
    }

    .field-error-badge {
        width: 26px;
        height: 26px;
        min-width: 26px;
        border-radius: 50%;
        background: #f5f5f5;
        border: 2px solid #eb4d63;
        color: #eb4d63;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-right: 12px;
        font-size: 0.95rem;
    }

    .error-text {
        color: #eb4d63;
        font-size: 1.02rem;
        line-height: 1.5;
        margin: -8px 0 18px;
        font-weight: 600;
    }

    .remember {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #2d2d2d;
        font-size: 1rem;
        margin: 12px 0 26px;
    }

    .remember input {
        width: 20px;
        height: 20px;
        accent-color: #3b5ad7;
    }

    .btn-login {
        width: 100%;
        height: 62px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(180deg, #3f6bd7 0%, #2d60c9 100%);
        color: #fff;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 10px 20px rgba(61, 103, 214, 0.2);
    }

    .btn-login:hover {
        opacity: 0.98;
    }

    @media (max-width: 768px) {
        .auth-shell {
            padding: 20px 20px 0;
        }
        .brand-name {
            font-size: clamp(1.5rem, 6vw, 2.2rem);
        }
    }
</style>

<div id="auth">
    <div class="auth-shell">
        <div class="auth-brand">
            <div class="brand-mark"></div>
            <div class="brand-name">Sis de Farmacia</div>
        </div>

        <div class="auth-form-wrap">
            <h1 class="auth-title">Iniciar sesión</h1>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field @error('email') field-error @enderror">
                    <span class="field-icon">◌</span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="kargasmgrovejo@gmail.com" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="field-error-badge">!</span>
                    @enderror
                </div>
                @error('email')
                    <div class="error-text" role="alert">{{ $message }}</div>
                @enderror

                <div class="field @error('password') field-error @enderror">
                    <span class="field-icon">◈</span>
                    <input type="password" name="password" placeholder="Contraseña" required autocomplete="current-password">
                    @error('password')
                        <span class="field-error-badge">!</span>
                    @enderror
                </div>
                @error('password')
                    <div class="error-text" role="alert">{{ $message }}</div>
                @enderror

                <label class="remember" for="remember-me">
                    <input id="remember-me" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Mantenme conectado
                </label>

                <button class="btn-login" type="submit">Iniciar sesión</button>
            </form>
        </div>
    </div>
</div>
@endsection