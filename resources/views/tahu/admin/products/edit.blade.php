@extends('tahu.admin.layout')

@section('title', 'Edit Produk')

@section('content')
    <div class="mb-4">
        <p class="text-uppercase text-danger fw-bold small mb-2">Administrasi</p>
        <h1 class="h2 fw-bolder mb-1">Edit produk</h1>
        <p class="text-gray-500 mb-0">Perbarui informasi {{ $product->name }}.</p>
    </div>

    <section class="admin-page-card p-3 p-md-4" aria-label="Form edit produk">
        @include('tahu.admin.products.form')
    </section>
@endsection
