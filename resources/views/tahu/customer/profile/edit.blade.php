<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akun Saya - Tahu YR</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets-admin/img/brand/dark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/volt.css') }}">
    @include('tahu.partials.site-assets')
    <style>
        body {
            min-height: 100vh;
            background: #f7f6f3;
            color: #292a27;
            font-family: Inter, 'Instrument Sans', 'Segoe UI', sans-serif;
        }

        .profile-header {
            border-bottom: 1px solid #e8e6e1;
            background: #fff;
        }

        .profile-header .container {
            min-height: 68px;
        }

        .profile-brand {
            color: #292a27;
            font-weight: 700;
            text-decoration: none;
        }

        .profile-brand span {
            color: #a45b4e;
        }

        .profile-nav {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .profile-nav a {
            color: #545750;
            font-size: .9rem;
            text-decoration: none;
        }

        .profile-nav a:hover {
            color: #81463c;
        }

        .profile-heading {
            color: #292a27;
        }

        .profile-description,
        .profile-help {
            color: #5b5e57;
        }

        .profile-photo {
            display: flex;
            align-items: center;
            gap: 1rem;
            border-bottom: 1px solid #e8e6e1;
            padding-bottom: 1.25rem;
        }

        .profile-photo-preview {
            display: flex;
            width: 5rem;
            height: 5rem;
            flex: 0 0 5rem;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f5efeb;
            color: #81463c;
            font-size: 1.5rem;
            font-weight: 700;
            object-fit: cover;
        }

        .profile-field-label {
            color: #292a27;
            font-weight: 600;
        }

        @media (max-width: 767.98px) {
            .profile-nav {
                display: none;
            }
        }
    </style>
</head>

<body>
    @include('tahu.partials.site-header')

    <main class="container py-4 py-md-5">
        <div class="mb-4">
            <p class="text-uppercase fw-bold small mb-2" style="color: #81463c;">Profil pelanggan</p>
            <h1 class="profile-heading h2 fw-bolder mb-1">Akun Saya</h1>
            <p class="profile-description mb-0">Kelola informasi pribadi dan detail akun Anda.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
            class="card border-0 shadow-sm">
            @csrf
            @method('PUT')
            <div class="card-body p-3 p-md-4">
                <div class="profile-photo mb-4">
                    @if ($user->profile_photo_path)
                        <img class="profile-photo-preview" src="{{ asset('storage/' . $user->profile_photo_path) }}"
                            alt="Foto profil {{ $user->name }}">
                    @else
                        <span class="profile-photo-preview" aria-hidden="true">
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
                        </span>
                    @endif
                    <div>
                        <label for="profile_photo" class="profile-field-label form-label mb-1">Foto profil</label>
                        <input id="profile_photo" name="profile_photo" type="file" accept="image/jpeg,image/png"
                            class="form-control @error('profile_photo') is-invalid @enderror">
                        <div class="profile-help form-text">Format JPG atau PNG, maksimal 1 MB.</div>
                        @error('profile_photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="name" class="profile-field-label form-label">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                            class="form-control @error('name') is-invalid @enderror" autocomplete="name" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="username" class="profile-field-label form-label">Username</label>
                        <input id="username" name="username" type="text"
                            value="{{ $user->username_changed_at ? $user->username : old('username', $user->username) }}"
                            class="form-control @error('username') is-invalid @enderror" autocomplete="username"
                            @readonly($user->username_changed_at !== null) required>
                        <div class="profile-help form-text">
                            @if ($user->username_changed_at)
                                Username sudah diubah dan tidak dapat diubah kembali.
                            @else
                                Username hanya dapat diubah satu kali.
                            @endif
                        </div>
                        @error('username')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="email" class="profile-field-label form-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                            class="form-control @error('email') is-invalid @enderror" autocomplete="email" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="phone" class="profile-field-label form-label">Nomor telepon</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}"
                            class="form-control @error('phone') is-invalid @enderror" autocomplete="tel">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="gender" class="profile-field-label form-label">Gender</label>
                        <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                            <option value="">Pilih gender</option>
                            <option value="male" @selected(old('gender', $user->gender) === 'male')>Laki-laki</option>
                            <option value="female" @selected(old('gender', $user->gender) === 'female')>Perempuan</option>
                            <option value="other" @selected(old('gender', $user->gender) === 'other')>Lainnya</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="birth_date" class="profile-field-label form-label">Tanggal lahir</label>
                        <input id="birth_date" name="birth_date" type="date"
                            value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}"
                            class="form-control @error('birth_date') is-invalid @enderror">
                        @error('birth_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="current_password" class="profile-field-label form-label">Password saat ini</label>
                        <input id="current_password" name="current_password" type="password"
                            class="form-control @error('current_password') is-invalid @enderror"
                            autocomplete="current-password">
                        <div class="profile-help form-text">Wajib diisi jika email diubah.</div>
                        @error('current_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-primary px-4" type="submit">Simpan perubahan</button>
                </div>
            </div>
        </form>
    </main>

    @include('tahu.partials.site-footer')
</body>

</html>
