@extends('tahu.admin.layout')

@section('title', 'Edit User')

@section('content')
    <div class="mb-4">
        <a class="text-danger text-decoration-none fw-semibold" href="{{ route('admin.users.index') }}">← Kembali ke user</a>
        <h1 class="h2 fw-bolder mt-3 mb-1">Edit user</h1>
        <p class="text-gray-500 mb-0">Perbarui informasi atau role akun {{ $user->name }}.</p>
    </div>

    <section class="admin-page-card p-3 p-md-4" aria-labelledby="edit-user-title">
        <h2 id="edit-user-title" class="h5 fw-bold mb-4">Informasi akun</h2>
        @include('tahu.admin.users.form', [
            'user' => $user,
            'formAction' => route('admin.users.update', $user),
            'isEditing' => true,
            'submitLabel' => 'Simpan perubahan',
        ])
    </section>
@endsection
