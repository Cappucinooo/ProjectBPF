<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CustomerCart
{
    /**
     * @return array<int, int>
     */
    public function contents(Request $request, User $customer): array
    {
        $storedItems = $request->session()->get($this->sessionKey($customer), []);

        if (! \is_array($storedItems)) {
            return [];
        }

        $items = [];

        foreach ($storedItems as $productId => $quantity) {
            if (
                filter_var($productId, FILTER_VALIDATE_INT) === false
                || (int) $productId < 1
                || filter_var($quantity, FILTER_VALIDATE_INT) === false
                || (int) $quantity < 1
            ) {
                continue;
            }

            $items[(int) $productId] = (int) $quantity;
        }

        return $items;
    }

    /**
     * @return Collection<int, array{product: Product, quantity: int, line_total: int}>
     */
    public function lines(Request $request, User $customer): Collection
    {
        $contents = $this->contents($request, $customer);

        if ($contents === []) {
            return collect();
        }

        $products = Product::query()
            ->whereKey(array_keys($contents))
            ->get()
            ->keyBy('id');
        $lines = [];
        $availableContents = [];

        foreach ($contents as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product instanceof Product) {
                continue;
            }

            $lines[] = $this->line($product, $quantity);
            $availableContents[$productId] = $quantity;
        }

        if ($availableContents !== $contents) {
            $request->session()->put($this->sessionKey($customer), $availableContents);
        }

        return collect($lines);
    }

    /**
     * @return array{product: Product, quantity: int, line_total: int}
     */
    public function line(Product $product, int $quantity): array
    {
        if ($product->price > 0 && $quantity > intdiv(PHP_INT_MAX, $product->price)) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah pembelian menghasilkan total harga yang terlalu besar.',
            ]);
        }

        return [
            'product' => $product,
            'quantity' => $quantity,
            'line_total' => $product->price * $quantity,
        ];
    }

    /**
     * @param  Collection<int, array{product: Product, quantity: int, line_total: int}>  $lines
     */
    public function total(Collection $lines): int
    {
        $total = 0;

        foreach ($lines as $line) {
            if ($line['line_total'] > PHP_INT_MAX - $total) {
                throw ValidationException::withMessages([
                    'items' => 'Total harga keranjang terlalu besar untuk diproses.',
                ]);
            }

            $total += $line['line_total'];
        }

        return $total;
    }

    public function add(Request $request, User $customer, Product $product, int $quantity): void
    {
        $items = $this->contents($request, $customer);
        $currentQuantity = $items[$product->getKey()] ?? 0;

        if ($quantity > $product->stock - $currentQuantity) {
            throw ValidationException::withMessages([
                'quantity' => 'Stok '.$product->name.' tersisa '.$product->stock.' unit.',
            ]);
        }

        $newQuantity = $currentQuantity + $quantity;
        $this->line($product, $newQuantity);
        $items[$product->getKey()] = $newQuantity;

        $request->session()->put($this->sessionKey($customer), $items);
    }

    public function update(Request $request, User $customer, Product $product, int $quantity): void
    {
        $items = $this->contents($request, $customer);
        abort_unless(\array_key_exists($product->getKey(), $items), 404);

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => 'Stok '.$product->name.' tersisa '.$product->stock.' unit.',
            ]);
        }

        $this->line($product, $quantity);
        $items[$product->getKey()] = $quantity;

        $request->session()->put($this->sessionKey($customer), $items);
    }

    public function remove(Request $request, User $customer, Product $product): void
    {
        $items = $this->contents($request, $customer);
        unset($items[$product->getKey()]);

        $request->session()->put($this->sessionKey($customer), $items);
    }

    public function clear(Request $request, User $customer): void
    {
        $request->session()->forget($this->sessionKey($customer));
    }

    private function sessionKey(User $customer): string
    {
        return 'customer_cart_'.$customer->getKey();
    }
}
