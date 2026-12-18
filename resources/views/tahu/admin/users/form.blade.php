<form method="POST" action="{{ $formAction }}">
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                class="form-control @error('name') is-invalid @enderror" autocomplete="name" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        @if ($isEditing && $user->isPartner())
            <div class="col-md-6">
                <label for="partner_status" class="form-label fw-semibold">Status persetujuan mitra</label>
                <select id="partner_status" name="partner_status"
                    class="form-select @error('partner_status') is-invalid @enderror">
                    <option value="{{ \App\Models\User::PARTNER_STATUS_PENDING }}"
                        @selected(old('partner_status', $user->partner_status) === \App\Models\User::PARTNER_STATUS_PENDING)>
                        Menunggu persetujuan
                    </option>
                    <option value="{{ \App\Models\User::PARTNER_STATUS_APPROVED }}"
                        @selected(old('partner_status', $user->partner_status) === \App\Models\User::PARTNER_STATUS_APPROVED)>
                        Disetujui
                    </option>
                    <option value="{{ \App\Models\User::PARTNER_STATUS_REJECTED }}"
                        @selected(old('partner_status', $user->partner_status) === \App\Models\User::PARTNER_STATUS_REJECTED)>
                        Ditolak
                    </option>
                </select>
                @error('partner_status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        @endif

        <div class="col-md-6">
            <label for="username" class="form-label fw-semibold">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}"
                class="form-control @error('username') is-invalid @enderror" autocomplete="username" required>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                class="form-control @error('email') is-invalid @enderror" autocomplete="email" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="role" class="form-label fw-semibold">Role</label>
            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                <option value="{{ \App\Models\User::ROLE_CUSTOMER }}"
                    @selected(old('role', $user->role ?: \App\Models\User::ROLE_CUSTOMER) === \App\Models\User::ROLE_CUSTOMER)>
                    Pelanggan
                </option>
                <option value="{{ \App\Models\User::ROLE_PARTNER }}"
                    @selected(old('role', $user->role) === \App\Models\User::ROLE_PARTNER)>
                    Mitra
                </option>
                <option value="{{ \App\Models\User::ROLE_ADMINISTRATOR }}"
                    @selected(old('role', $user->role) === \App\Models\User::ROLE_ADMINISTRATOR)>
                    Admin
                </option>
                <option value="{{ \App\Models\User::ROLE_COURIER }}"
                    @selected(old('role', $user->role) === \App\Models\User::ROLE_COURIER)>
                    Kurir
                </option>
            </select>
            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="password" class="form-label fw-semibold">
                Password {{ $isEditing ? '(opsional)' : '' }}
            </label>
            <input id="password" name="password" type="password"
                class="form-control @error('password') is-invalid @enderror" autocomplete="new-password"
                minlength="8" @required(! $isEditing)>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if ($isEditing)
                <div class="form-text">Kosongkan jika tidak ingin mengganti password.</div>
            @endif
        </div>

        <div class="col-md-6">
            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                class="form-control @error('password_confirmation') is-invalid @enderror" autocomplete="new-password"
                minlength="8" @required(! $isEditing)>
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
        <a class="btn btn-light" href="{{ route('admin.users.index') }}">Batal</a>
        <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
    </div>
</form>
