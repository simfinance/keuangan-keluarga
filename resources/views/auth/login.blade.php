@extends('layouts.app')

@section('title', 'Login')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')
<div class="login-page">
    <div class="login-background">
        <div class="login-glow login-glow-one"></div>
        <div class="login-glow login-glow-two"></div>
        <div class="login-grid"></div>
    </div>

    <div class="login-container">

        <div class="login-brand">
            <div class="login-brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M4 10.5L12 4l8 6.5"></path>
                    <path d="M6.5 10.5V19h11v-8.5"></path>
                    <path d="M9.5 19v-5h5v5"></path>
                </svg>
            </div>

            <div class="login-brand-name">
                Keuangan Keluarga
            </div>
        </div>

        <div class="login-card">

            <div class="login-card-header">
                <h1>Selamat Datang</h1>
                <p>Masuk untuk melanjutkan</p>
            </div>

            @if ($errors->any())
                <div class="login-alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div class="login-field">
                    <label for="username">Username</label>

                    <div class="login-input-wrapper">
                        <span class="login-input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <circle cx="12" cy="8" r="3.5"></circle>
                                <path d="M5.5 20c.8-3.2 3-5 6.5-5s5.7 1.8 6.5 5"></path>
                            </svg>
                        </span>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            autofocus
                        >
                    </div>

                    @error('username')
                        <div class="login-field-error">
                            {{ $message }}
                        </div>
                    @enderror

                    <div id="usernameError" class="login-field-error"></div>
                </div>

                <div class="login-field">
                    <label for="password">Password</label>

                    <div class="login-input-wrapper">
                        <span class="login-input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                                <path d="M8 10V7.5a4 4 0 0 1 8 0V10"></path>
                            </svg>
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                        >

                        <button
                            type="button"
                            id="passwordToggle"
                            class="login-password-toggle"
                            aria-label="Tampilkan password"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M3.5 12s3.2-5 8.5-5 8.5 5 8.5 5-3.2 5-8.5 5-8.5-5-8.5-5z"></path>
                                <circle cx="12" cy="12" r="2.2"></circle>
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <div class="login-field-error">
                            {{ $message }}
                        </div>
                    @enderror

                    <div id="passwordError" class="login-field-error"></div>
                </div>

                <div class="login-options">
                    <label class="login-remember">
                        <input type="checkbox" name="remember" id="remember">

                        <span class="login-checkbox"></span>

                        <span>Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="login-forgot">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="login-button" id="loginButton">
                    <span class="login-button-text">Masuk</span>
                    <span class="login-button-loader"></span>
                </button>
            </form>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function()
{
    const loginForm = document.getElementById('loginForm');
    const username = document.getElementById('username');
    const password = document.getElementById('password');
    const usernameError = document.getElementById('usernameError');
    const passwordError = document.getElementById('passwordError');
    const passwordToggle = document.getElementById('passwordToggle');
    const loginButton = document.getElementById('loginButton');

    passwordToggle.addEventListener('click', function()
    {
        const showing = password.type === 'text';

        password.type = showing ? 'password' : 'text';

        passwordToggle.setAttribute(
            'aria-label',
            showing ? 'Tampilkan password' : 'Sembunyikan password'
        );

        passwordToggle.classList.toggle('is-visible', !showing);

        passwordToggle.innerHTML = showing
            ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3.5 12s3.2-5 8.5-5 8.5 5 8.5 5-3.2 5-8.5 5-8.5-5-8.5-5z"></path><circle cx="12" cy="12" r="2.2"></circle></svg>'
            : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3.5 12s3.2-5 8.5-5 8.5 5 8.5 5-3.2 5-8.5 5-8.5-5-8.5-5z"></path><circle cx="12" cy="12" r="2.2"></circle><path d="M4 4l16 16"></path></svg>';
    });

    loginForm.addEventListener('submit', function(event)
    {
        usernameError.innerText = '';
        passwordError.innerText = '';

        username.classList.remove('has-error');
        password.classList.remove('has-error');

        let valid = true;

        if (username.value.trim() === '')
        {
            usernameError.innerText = 'Username wajib diisi.';
            username.classList.add('has-error');
            valid = false;
        }

        if (password.value === '')
        {
            passwordError.innerText = 'Password wajib diisi.';
            password.classList.add('has-error');
            valid = false;
        }

        if (!valid)
        {
            event.preventDefault();
            return;
        }

        loginButton.disabled = true;
        loginButton.classList.add('is-loading');
    });
})();
</script>
@endsection