@extends('tahu.admin.layout')

@section('title', 'Kelola User')

@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <p class="text-uppercase text-danger fw-bold small mb-2">Administrasi</p>
            <h1 class="h2 fw-bolder mb-1">Kelola user</h1>
            <p class="text-gray-500 mb-0">Atur akun, akses, dan role pengguna website.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.users.create') }}">+ Tambah user</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->has('user'))
        <div class="alert alert-danger" role="alert">{{ $errors->first('user') }}</div>
    @endif

    <section class="admin-page-card p-3 p-md-4" aria-labelledby="user-list-title">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 id="user-list-title" class="h5 fw-bold mb-1">Semua akun</h2>
                <p class="text-gray-500 small mb-0">{{ $users->total() }} user terdaftar</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Username</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->isAdministrator())
                                    <span class="badge bg-danger">Admin</span>
                                @elseif ($user->isCourier())
                                    <span class="badge bg-info text-dark">Kurir</span>
                                @elseif ($user->isPartner())
                                    @if ($user->partner_status === \App\Models\User::PARTNER_STATUS_APPROVED)
                                        <span class="badge bg-warning text-dark">Mitra disetujui</span>
                                    @elseif ($user->partner_status === \App\Models\User::PARTNER_STATUS_REJECTED)
                                        <span class="badge bg-danger">Mitra ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">Mitra menunggu</span>
                                    @endif
                                @else
                                    <span class="badge bg-gray-200 text-gray-700">Pelanggan</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    @if ($user->isPartner() && $user->partner_status !== \App\Models\User::PARTNER_STATUS_APPROVED)
                                        <form method="POST" action="{{ route('admin.users.approve-partner', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-success" type="submit">Setujui</button>
                                        </form>
                                    @endif
                                    @if ($user->isPartner() && $user->partner_status === \App\Models\User::PARTNER_STATUS_PENDING)
                                        <form method="POST" action="{{ route('admin.users.reject-partner', $user) }}"
                                            onsubmit="return confirm('Tolak pendaftaran mitra ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Tolak</button>
                                        </form>
                                    @endif
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('admin.users.edit', $user) }}">
                                        <svg class="me-1" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4 11.5-11.5z"></path>
                                        </svg>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                        onsubmit="return confirm('Hapus akun user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            <svg class="me-1" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true" focusable="false">
                                                <path d="M3 6h18"></path>
                                                <path d="M8 6V4h8v2"></path>
                                                <path d="m19 6-1 14H6L5 6"></path>
                                                <path d="M10 11v6"></path>
                                                <path d="M14 11v6"></path>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-4 text-center text-gray-500" colspan="5">Belum ada user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links('pagination::bootstrap-5') }}
    </section>
@endsection
