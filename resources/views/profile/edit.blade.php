@extends('layouts.admin')

@section('title', 'Pengaturan Profil')
@section('breadcrumb', 'Profil')

@section('content')
    <div class="admin-page-section">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-page-title">Pengaturan Profil</h1>
                <p class="admin-page-subtitle">Perbarui informasi akun, kata sandi, dan opsi keamanan Anda.</p>
            </div>
        </div>

        <div class="admin-settings-grid">
            <div class="admin-settings-card">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="admin-settings-card">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="admin-settings-card admin-settings-card-fullwidth">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
