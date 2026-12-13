<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Services\CustomerCart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request, CustomerCart $cart): View
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);
        $items = $cart->lines($request, $customer);

        return view('tahu.customer.cart.index', [
            'items' => $items,
            'subtotal' => $cart->total($items),
            'canCheckout' => $items->isNotEmpty()
                && $items->every(
                    fn (array $item): bool => $item['quantity'] <= $item['product']->stock,
                ),
        ]);
    }

    public function store(Request $request, Product $product, CustomerCart $cart): RedirectResponse
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart->add($request, $customer, $product, (int) $validated['quantity']);

        return redirect()
            ->to(route('products.index').'#menu-unggulan')
            ->with('status', $product->name.' berhasil dimasukkan ke keranjang.');
    }

    public function update(Request $request, Product $product, CustomerCart $cart): RedirectResponse
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart->update($request, $customer, $product, (int) $validated['quantity']);

        return back()->with('status', 'Jumlah produk di keranjang berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product, CustomerCart $cart): RedirectResponse
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);
        $cart->remove($request, $customer, $product);

        return back()->with('status', $product->name.' dihapus dari keranjang.');
    }
}
