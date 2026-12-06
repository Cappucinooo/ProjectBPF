@extends('tahu.admin.layout')

@section('title', 'Tambah Produk')

@section('content')
    <div class="mb-4">
        <p class="text-uppercase text-danger fw-bold small mb-2">Administrasi</p>
        <h1 class="h2 fw-bolder mb-1">Tambah produk</h1>
        <p class="text-gray-500 mb-0">Produk yang disimpan akan langsung tersedia di katalog.</p>
    </div>

    <section class="admin-page-card p-3 p-md-4" aria-label="Form tambah produk">
        @include('tahu.admin.products.form')
    </section>
@endsection
