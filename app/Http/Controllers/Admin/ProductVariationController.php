<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductVariationRequest;
use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Http\RedirectResponse;

class ProductVariationController extends Controller
{
    public function store(ProductVariationRequest $request, Product $product): RedirectResponse
    {
        $product->variations()->create($request->validated());

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Variasi produk berhasil ditambahkan.');
    }

    public function update(ProductVariationRequest $request, Product $product, ProductVariation $variation): RedirectResponse
    {
        abort_unless($variation->product_id === $product->id, 404);

        $variation->update($request->validated());

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Variasi produk berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductVariation $variation): RedirectResponse
    {
        abort_unless($variation->product_id === $product->id, 404);

        $variation->delete();

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Variasi produk berhasil dihapus.');
    }
}
