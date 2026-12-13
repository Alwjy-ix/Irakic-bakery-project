<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\StoreSetting;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View|string
    {
        $store = StoreSetting::current();
        $categories = Category::query()->orderBy('name')->get();

        $featuredProducts = Product::query()
            ->with(['category', 'variations'])
            ->featured()
            ->latest()
            ->get();

        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category');
        $sort = (string) $request->query('sort', 'latest');

        $catalogQuery = Product::query()
            ->with(['category', 'variations'])
            ->active();

        if ($search !== '') {
            $catalogQuery->where('name', 'like', '%'.$search.'%');
        }

        if (filled($categoryId) && is_numeric($categoryId)) {
            $catalogQuery->where('category_id', (int) $categoryId);
        }

        match ($sort) {
            'price_asc' => $catalogQuery->orderBy('price', 'asc'),
            'price_desc' => $catalogQuery->orderBy('price', 'desc'),
            default => $catalogQuery->latest(),
        };

        $products = $catalogQuery->paginate(9)->withQueryString();

        if ($request->ajax()) {
            return view('landing.partials.catalog-grid', compact('products'))->render();
        }

        $promotions = Promotion::query()->active()->latest()->get();
        $testimonials = Testimonial::query()->latest()->get();

        return view('landing.index', compact(
            'store',
            'categories',
            'featuredProducts',
            'products',
            'promotions',
            'testimonials',
            'search',
            'categoryId',
            'sort'
        ));
    }
}
