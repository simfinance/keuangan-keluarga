@extends('layouts.dashboard')

@section('title', 'Profil')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}?v={{ filemtime(public_path('css/profile.css')) }}">
@endsection

@section('content')
<div class="profile-page">
    <header class="profile-page-header">
        <div>
            <div class="profile-eyebrow">PENGATURAN AKUN</div>
            <h1>Profil Saya</h1>
            <p>Kelola informasi dan keamanan akun Anda.</p>
        </div>
        <div class="profile-header-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <circle cx="12" cy="8" r="3"></circle>
                <path d="M5.5 20c.8-3.2 3-5 6.5-5s5.7 1.8 6.5 5"></path>
            </svg>
        </div>
    </header>

    @if(session('success'))
        <div class="profile-alert profile-alert-success" role="status">
            <span class="profile-alert-icon">✓</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="profile-alert profile-alert-error" role="alert">
            <span class="profile-alert-icon">!</span>
            <div>
                <strong>Periksa kembali data Anda.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <section class="profile-identity-card">
        <div class="profile-avatar">
            <span>{{ strtoupper(mb_substr($user->nama ?: $user->username ?: 'U', 0, 1)) }}</span>
        </div>
        <div class="profile-identity-info">
            <span class="profile-identity-label">AKUN KELUARGA</span>
            <h2>{{ $user->nama ?: 'Nama belum diatur' }}</h2>
            <p>{{ '@' . ($user->username ?: 'username') }}</p>
        </div>
        <div class="profile-identity-status">
            <span class="profile-status-dot"></span>
            Aktif
        </div>
    </section>

    <form action="{{ route('profile.update') }}" method="POST" class="profile-form" autocomplete="on">
        @csrf
        @method('PUT')

        <section class="profile-card">
            <div class="profile-card-heading">
                <div class="profile-card-icon profile-icon-cyan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="8" r="3"></circle>
                        <path d="M5.5 20c.8-3.2 3-5 6.5-5s5.7 1.8 6.5 5"></path>
                    </svg>
                </div>
                <div>
                    <h2>Informasi profil</h2>
                    <p>Informasi dasar akun Anda.</p>
                </div>
            </div>

            <div class="profile-fields-grid">
                <div class="profile-field">
                    <label for="nama">Nama lengkap</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $user->nama) }}"
                           maxlength="255" autocomplete="name" required>
                    @error('nama') <small class="profile-field-error">{{ $message }}</small> @enderror
                </div>

                <div class="profile-field">
                    <label for="username">Username</label>
                    <div class="profile-input-prefix">
                        <span>@</span>
                        <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}"
                               maxlength="255" autocomplete="username" required>
                    </div>
                    @error('username') <small class="profile-field-error">{{ $message }}</small> @enderror
                </div>

                <div class="profile-field profile-field-full">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}"
                           maxlength="255" autocomplete="email" required>
                    @error('email') <small class="profile-field-error">{{ $message }}</small> @enderror
                </div>
            </div>
        </section>

        <section class="profile-card">
            <div class="profile-card-heading">
                <div class="profile-card-icon profile-icon-gold">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="5" y="10" width="14" height="11" rx="2"></rect>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"></path>
                    </svg>
                </div>
                <div>
                    <h2>Keamanan akun</h2>
                    <p>Kosongkan bagian ini jika tidak ingin mengganti password.</p>
                </div>
            </div>

            <div class="profile-security-note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 11v5M12 7h.01"></path>
                </svg>
                Untuk mengganti password, masukkan password saat ini dan password baru.
            </div>

            <div class="profile-fields-grid">
                <div class="profile-field profile-field-full">
                    <label for="current_password">Password saat ini</label>
                    <div class="profile-password-wrap">
                        <input id="current_password" type="password" name="current_password"
                               autocomplete="current-password">
                        <button type="button" class="profile-password-toggle" data-password-toggle="current_password"
                                aria-label="Tampilkan password saat ini" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    @error('current_password') <small class="profile-field-error">{{ $message }}</small> @enderror
                </div>

                <div class="profile-field">
                    <label for="password">Password baru</label>
                    <div class="profile-password-wrap">
                        <input id="password" type="password" name="password"
                               autocomplete="new-password">
                        <button type="button" class="profile-password-toggle" data-password-toggle="password"
                                aria-label="Tampilkan password baru" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <small class="profile-field-hint">Minimal 8 karakter.</small>
                    @error('password') <small class="profile-field-error">{{ $message }}</small> @enderror
                </div>

                <div class="profile-field">
                    <label for="password_confirmation">Konfirmasi password baru</label>
                    <div class="profile-password-wrap">
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               autocomplete="new-password">
                        <button type="button" class="profile-password-toggle" data-password-toggle="password_confirmation"
                                aria-label="Tampilkan konfirmasi password" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <div class="profile-form-actions">
            <span class="profile-save-hint">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M12 3 5 6v5c0 4.5 2.8 7.8 7 10 4.2-2.2 7-5.5 7-10V6l-7-3Z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
                Perubahan disimpan dengan aman.
            </span>
            <button type="submit" class="profile-save-button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M5 3h12l4 4v14H3V3h2Z"></path>
                    <path d="M7 3v6h10V3M7 21v-8h10v8"></path>
                </svg>
                Simpan perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/profile.js') }}?v={{ filemtime(public_path('js/profile.js')) }}" defer></script>
@endsection
