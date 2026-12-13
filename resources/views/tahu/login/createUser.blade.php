@extends('tahu.login.layout')

@section('title', 'Daftar akun')
@section('heading', 'Buat akun Anda')
@section('description', 'Isi detail berikut untuk membuat akun pelanggan.')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger auth-alert" role="alert">
            Periksa kembali data yang Anda masukkan.
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="auth-field">
            <label for="name" class="auth-label">Nama lengkap</label>
            <div class="auth-input-shell">
                <span class="auth-input-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="3.5"></circle>
                        <path d="M5 20a7 7 0 0 1 14 0"></path>
                    </svg>
                </span>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                    class="auth-input" autocomplete="name" placeholder="Nama lengkap" required>
            </div>
            @error('name')
                <span class="auth-invalid">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="username" class="auth-label">Username</label>
            <div class="auth-input-shell">
                <span class="auth-input-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="3.5"></circle>
                        <path d="M5 20a7 7 0 0 1 14 0"></path>
                    </svg>
                </span>
                <input id="username" type="text" name="username" value="{{ old('username') }}"
                    class="auth-input" autocomplete="username" placeholder="Username" required>
            </div>
            @error('username')
                <span class="auth-invalid">{{ $message }}</span>
            @enderror
        </div>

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
                    class="auth-input" autocomplete="email" placeholder="nama@email.com" required>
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
                    autocomplete="new-password" placeholder="Masukkan password" minlength="8" required>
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

        <div class="auth-field">
            <label for="password_confirmation" class="auth-label">Konfirmasi password</label>
            <div class="auth-input-shell">
                <span class="auth-input-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                    </svg>
                </span>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    class="auth-input" autocomplete="new-password" placeholder="Ulangi password"
                    minlength="8" required>
                <button class="auth-password-toggle" type="button"
                    data-password-toggle="password_confirmation" aria-label="Tampilkan password">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path>
                        <circle cx="12" cy="12" r="2.5"></circle>
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit" class="auth-submit">Buat akun</button>
    </form>

    <p class="auth-switch">
        Sudah punya akun?
        <a href="{{ route('login.index') }}" class="auth-link">Masuk</a>
    </p>
@endsection
