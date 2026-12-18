<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('tahu.admin.products.index', [
            'products' => Product::query()->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('tahu.admin.products.create', [
            'product' => new Product,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'limited_stock_threshold' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'price' => ['required', 'integer', 'min:0', 'max:999999999999999'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        Product::create([
            'name' => $validated['name'],
            'stock' => $validated['stock'],
            'limited_stock_threshold' => $validated['limited_stock_threshold'],
            'price' => $validated['price'],
            'image_path' => $this->storePhoto($validated['photo']),
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('tahu.admin.products.edit', [
            'product' => $product,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'limited_stock_threshold' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'price' => ['required', 'integer', 'min:0', 'max:999999999999999'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $previousImagePath = $product->image_path;
        $product->fill([
            'name' => $validated['name'],
            'stock' => $validated['stock'],
            'limited_stock_threshold' => $validated['limited_stock_threshold'],
            'price' => $validated['price'],
        ]);

        if (isset($validated['photo'])) {
            $product->image_path = $this->storePhoto($validated['photo']);
        }

        $product->save();

        if (isset($validated['photo'])) {
            $this->deletePhoto($previousImagePath);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $imagePath = $product->image_path;
        $product->delete();
        $this->deletePhoto($imagePath);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil dihapus.');
    }

    private function storePhoto(UploadedFile $photo): string
    {
        $imagePath = $photo->storePublicly('products', 'public');

        if ($imagePath === false) {
            throw new RuntimeException('Foto produk gagal disimpan.');
        }

        return $imagePath;
    }

    private function deletePhoto(string $imagePath): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($imagePath) && ! $disk->delete($imagePath)) {
            throw new RuntimeException('Foto produk gagal dihapus dari penyimpanan.');
        }
    }
}
