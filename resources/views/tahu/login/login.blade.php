@extends('tahu.login.layout')

@section('title', 'Masuk')
@section('heading', 'Masuk ke akun Anda')
@section('description', 'Silakan masukkan detail akun Anda untuk melanjutkan.')

@section('content')
    @if (session('status'))
        <div class="alert alert-success auth-alert" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger auth-alert" role="alert">
            Periksa kembali email dan password Anda.
        </div>
    @endif

    <form method="POST" action="{{ route('login.authenticate') }}">
        @csrf

        <div class="auth-field">
            <label for="email" class="auth-label">Email</label>
            <div class="auth-input-shell">
                <span class="auth-input-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                        <path d="m4 7 8 6 8-6"></path>
                    </svg>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="auth-input" placeholder="nama@email.com" autocomplete="username" required autofocus>
            </div>
            @error('email')
                <span class="auth-invalid">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password" class="auth-label">Password</label>
            <div class="auth-input-shell">
                <span class="auth-input-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                    </svg>
                </span>
                <input id="password" type="password" name="password" class="auth-input"
                    placeholder="Masukkan password" autocomplete="current-password" required>
                <button class="auth-password-toggle" type="button" data-password-toggle="password"
                    aria-label="Tampilkan password">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path>
                        <circle cx="12" cy="12" r="2.5"></circle>
                    </svg>
                </button>
            </div>
            @error('password')
                <span class="auth-invalid">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-options">
            <label for="remember" class="auth-remember">
                <input id="remember" type="checkbox" name="remember" value="1">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="auth-submit">Masuk</button>
    </form>

    <p class="auth-switch">
        Belum punya akun?
        <a href="{{ route('login.create') }}" class="auth-link">Daftar akun</a>
    </p>
@endsection
