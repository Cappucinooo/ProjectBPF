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
            'showcaseProducts' => [
                [
                    'name' => 'Tahu Kuning',
                    'image' => asset('assets-admin/img/products/tahu-kuning.jpeg'),
                    'description' => 'Tahu kuning siap masak dengan campuran kunyit dan garam yang menghasilkan rasa nikmat. Cocok untuk camilan sore Anda.',
                ],
                [
                    'name' => 'Tahu Putih',
                    'image' => asset('assets-admin/img/products/tahu-putih.jpeg'),
                    'description' => 'Tahu putih orisinal tanpa campuran apa pun yang melengkapi masakan rumahan Anda menjadi lebih bervariasi.',
                ],
                [
                    'name' => 'Ampas Tahu',
                    'image' => asset('assets-admin/img/products/ampas-tahu.jpeg'),
                    'description' => 'Ampas tahu yang sehat dan tepat dijadikan berbagai jenis pakan ternak.',
                ],
                [
                    'name' => 'Susu Kedelai',
                    'image' => asset('assets-admin/img/products/susu-kedelai.jpeg'),
                    'description' => 'Susu kedelai orisinal siap minum bagi Anda yang menyukai rasa netral. Tingkat kemanisannya dapat diatur dengan menambahkan gula sesuai selera.',
                ],
            ],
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
