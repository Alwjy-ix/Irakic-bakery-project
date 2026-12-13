<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $status = $request->query('publication_status');

        $query = Product::query()->with(['category', 'variations']);

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        if (filled($categoryId) && is_numeric($categoryId)) {
            $query->where('category_id', (int) $categoryId);
        }

        if (in_array($status, [Product::STATUS_ACTIVE, Product::STATUS_INACTIVE], true)) {
            $query->where('publication_status', $status);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'search', 'categoryId', 'status'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data): void {
            $imagePath = $this->imageUploadService->store($request->file('image'), 'products');

            $product = Product::query()->create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'image' => $imagePath,
                'description' => $data['description'],
                'price' => $data['price'],
                'shopee_url' => $data['shopee_url'],
                'publication_status' => $data['publication_status'],
                'availability_status' => $data['availability_status'],
                'is_featured' => $request->boolean('is_featured'),
            ]);

            foreach ($data['variations'] ?? [] as $variation) {
                $product->variations()->create([
                    'name' => $variation['name'],
                    'price' => $variation['price'],
                ]);
            }
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $product->load('variations');
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $product, $data): void {
            $imagePath = $product->image;

            if ($request->hasFile('image')) {
                $imagePath = $this->imageUploadService->replace(
                    $request->file('image'),
                    $product->image,
                    'products'
                );
            }

            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'image' => $imagePath,
                'description' => $data['description'],
                'price' => $data['price'],
                'shopee_url' => $data['shopee_url'],
                'publication_status' => $data['publication_status'],
                'availability_status' => $data['availability_status'],
                'is_featured' => $request->boolean('is_featured'),
            ]);
        });

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->imageUploadService->delete($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function togglePublication(Product $product): RedirectResponse
    {
        $product->update([
            'publication_status' => $product->isActive()
                ? Product::STATUS_INACTIVE
                : Product::STATUS_ACTIVE,
        ]);

        return back()->with('success', 'Status publikasi produk diperbarui.');
    }

    public function toggleAvailability(Product $product): RedirectResponse
    {
        $product->update([
            'availability_status' => $product->isAvailable()
                ? Product::AVAILABILITY_UNAVAILABLE
                : Product::AVAILABILITY_AVAILABLE,
        ]);

        return back()->with('success', 'Status ketersediaan produk diperbarui.');
    }

    public function toggleFeatured(Product $product): RedirectResponse
    {
        $product->update([
            'is_featured' => ! $product->is_featured,
        ]);

        return back()->with('success', 'Status produk unggulan diperbarui.');
    }
}
