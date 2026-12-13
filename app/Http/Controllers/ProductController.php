<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->latest()->get();

        return view('tahu.index', [
            'products' => $products,
        ]);
    }

    public function show(Product $product): View
    {
        return view('tahu.product-detail', [
            'product' => $product,
            'canPurchase' => auth()->user()?->role === User::ROLE_CUSTOMER,
        ]);
    }
}
