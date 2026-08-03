<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->get(['slug', 'updated_at']);
        $categories = Category::where('is_active', true)->get(['id', 'updated_at']);

        $content = view('sitemap', compact('products', 'categories'))->render();

        return Response::make($content, 200, ['Content-Type' => 'text/xml']);
    }
}
