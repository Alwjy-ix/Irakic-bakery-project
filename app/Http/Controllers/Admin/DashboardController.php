<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::query()->count();
        $activeProducts = Product::query()->where('publication_status', Product::STATUS_ACTIVE)->count();
        $inactiveProducts = $totalProducts - $activeProducts;
        $totalCategories = Category::query()->count();
        $totalTestimonials = Testimonial::query()->count();
        $totalPromotions = Promotion::query()->count();

        $categoriesWithCounts = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        $categoryChart = [
            'labels' => $categoriesWithCounts->pluck('name')->values()->all(),
            'counts' => $categoriesWithCounts->pluck('products_count')->values()->all(),
        ];

        $statusChart = [
            'labels' => ['Produk Aktif', 'Produk Tidak Aktif'],
            'counts' => [$activeProducts, $inactiveProducts],
        ];

        $recentProducts = Product::query()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'totalCategories',
            'totalTestimonials',
            'totalPromotions',
            'categoryChart',
            'statusChart',
            'recentProducts'
        ));
    }
}
