@extends('layouts.admin')

@section('title', 'Mi perfil')

@section('content')
<section class="profile-page">
    <div class="profile-heading">
        <span class="profile-heading-icon"><i class="bi bi-person-circle"></i></span>
        <div>
            <span class="profile-eyebrow">MI CUENTA</span>
            <h1>Mi perfil</h1>
            <p>Consulta la información de tu cuenta en el sistema.</p>
        </div>
    </div>

    <div class="profile-card">
        <div class="profile-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</div>
        <div class="profile-details">
            <div class="profile-field">
                <span>Nombre</span>
                <strong>{{ auth()->user()->name }}</strong>
            </div>
            <div class="profile-field">
                <span>Correo electrónico</span>
                <strong>{{ auth()->user()->email }}</strong>
            </div>
            <div class="profile-field">
                <span>Rol</span>
                <strong>{{ auth()->user()->getRoleNames()->join(', ') ?: 'Sin rol asignado' }}</strong>
            </div>
            <div class="profile-field">
                <span>Miembro desde</span>
                <strong>{{ auth()->user()->created_at?->format('d/m/Y') ?? 'No disponible' }}</strong>
            </div>
        </div>
    </div>
</section>

<style>
    .profile-page {
        max-width: 860px;
    }

    .profile-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 20px;
    }

    .profile-heading-icon {
        display: grid;
        width: 44px;
        height: 44px;
        place-items: center;
        color: #3e67d6;
        background: #e9efff;
        border-radius: 12px;
        font-size: 1.2rem;
    }

    .profile-eyebrow {
        color: #8794a8;
        font-size: .63rem;
        font-weight: 800;
        letter-spacing: .1em;
    }

    .profile-heading h1 {
        margin: 2px 0;
        color: #1d2b45;
        font-size: 1.5rem;
        font-weight: 800;
    }

    .profile-heading p {
        margin: 0;
        color: #8390a5;
        font-size: .82rem;
    }

    .profile-card {
        display: flex;
        align-items: flex-start;
        gap: 24px;
        padding: 26px;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 14px;
        box-shadow: 0 7px 22px rgba(40, 62, 100, .045);
    }

    .profile-avatar {
        display: grid;
        flex: 0 0 64px;
        width: 64px;
        height: 64px;
        place-items: center;
        color: #fff;
        background: linear-gradient(145deg, #4d79ef, #315bd5);
        border-radius: 50%;
        font-size: 1.5rem;
        font-weight: 800;
    }

    .profile-details {
        display: grid;
        flex: 1;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .profile-field {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 5px;
    }

    .profile-field span {
        color: #8794a8;
        font-size: .72rem;
    }

    .profile-field strong {
        overflow-wrap: anywhere;
        color: #293852;
        font-size: .87rem;
    }

    @media (max-width: 560px) {
        .profile-card {
            flex-direction: column;
            padding: 20px;
        }

        .profile-details {
            width: 100%;
            grid-template-columns: 1fr;
            gap: 15px;
        }
    }
</style>
@endsection
