<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::with(['category', 'reviews'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::where('is_active', true)->withCount('products')->get(); // take(6) mucho felo
        $banners = \App\Models\Banner::where('is_active', true)->orderBy('sort_order')->get();

        $latestProducts = Product::with(['category', 'reviews'])
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        // Trending: sobcheye beshi dekha hoyeche
        $trendingProducts = Product::with(['category', 'reviews'])
            ->where('is_active', true)
            ->orderByDesc('views_count')
            ->take(8)
            ->get();

        // Best Selling: order items theke sobcheye beshi bikri hoyeche
        $bestSellingProducts = Product::with(['category', 'reviews'])
            ->where('is_active', true)
            ->withSum('orderItems as total_sold', 'quantity')
            ->orderByDesc('total_sold')
            ->take(8)
            ->get();

        // Best Deal: sobcheye beshi discount percentage
        $bestDealProducts = Product::with(['category', 'reviews'])
            ->where('is_active', true)
            ->whereNotNull('discount_price')
            ->get()
            ->sortByDesc(function ($product) {
                return (($product->price - $product->discount_price) / $product->price) * 100;
            })
            ->take(8);

        return view('shop.home', compact(
            'featuredProducts',
            'categories',
            'latestProducts',
            'trendingProducts',
            'bestSellingProducts',
            'bestDealProducts',
            'banners'
        ));
    }
    public function productList(Request $request)
    {


        $query = Product::with(['category', 'reviews'])->where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_low' => $query->orderBy('price', 'asc'),
                'price_high' => $query->orderBy('price', 'desc'),
                'newest' => $query->latest(),
                default => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->get();

        return view('shop.products', compact('products', 'categories'));
    }

    public function productDetails($slug)
    {
        $product = Product::with(['category', 'brand', 'images', 'reviews.user', 'variants'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $product->increment('views_count');

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('shop.product-details', compact('product', 'relatedProducts'));
    }
}
