<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->latest()->get();

        return view('tahu.index', [
            'categories' => [
                ['name' => 'Semua', 'count' => $products->count().' produk'],
            ],
            'products' => $products,
        ]);
    }

    public function favorites(): View
    {
        $products = Product::query()
            ->latest()
            ->get()
            ->map(static fn (Product $product): array => [
                'id' => (string) $product->getKey(),
                'name' => $product->name,
                'stock' => $product->stock,
                'price' => $product->price,
                'imageUrl' => Storage::disk('public')->url($product->image_path),
                'detailUrl' => route('products.show', $product),
            ])
            ->values();

        return view('tahu.favorites', [
            'products' => $products,
        ]);
    }

    public function show(Product $product): View
    {
        return view('tahu.product-detail', [
            'product' => $product,
        ]);
    }
}
