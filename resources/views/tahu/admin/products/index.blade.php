@extends('tahu.admin.layout')

@section('title', 'Kelola Produk')

@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <p class="text-uppercase text-danger fw-bold small mb-2">Administrasi</p>
            <h1 class="h2 fw-bolder mb-1">Kelola produk</h1>
            <p class="text-gray-500 mb-0">Atur foto, nama, stok, dan harga produk di katalog.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.products.create') }}">+ Tambah produk</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <section class="admin-page-card p-3 p-md-4" aria-labelledby="product-list-title">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 id="product-list-title" class="h5 fw-bold mb-1">Semua produk</h2>
                <p class="text-gray-500 small mb-0">{{ $products->total() }} produk terdaftar</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Foto</th>
                        <th scope="col">Nama produk</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Harga</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}"
                                    alt="{{ $product->name }}" width="64" height="52"
                                    class="rounded object-fit-cover">
                            </td>
                            <td class="fw-semibold">{{ $product->name }}</td>
                            <td>{{ $product->stock }} unit</td>
                            <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('admin.products.edit', $product) }}">
                                        <svg class="me-1" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4 11.5-11.5z"></path>
                                        </svg>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                        onsubmit="return confirm('Hapus produk ini?')">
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
                            <td class="py-4 text-center text-gray-500" colspan="5">
                                Belum ada produk. Tambahkan produk pertama untuk menampilkannya di website.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->links('pagination::bootstrap-5') }}
    </section>
@endsection
