<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function index()
    {
        $ids = session('compare', []);
        $products = Product::with('category')->whereIn('id', $ids)->get();

        return view('shop.compare', compact('products'));
    }

    public function add(Product $product)
    {
        $compare = session('compare', []);

        if (count($compare) >= 4) {
            return back()->with('error', 'You can compare maximum 4 products at once.');
        }

        if (!in_array($product->id, $compare)) {
            $compare[] = $product->id;
            session(['compare' => $compare]);
        }

        return back()->with('success', 'Added to compare.');
    }

    public function remove(Product $product)
    {
        $compare = session('compare', []);
        $compare = array_diff($compare, [$product->id]);
        session(['compare' => array_values($compare)]);

        return back()->with('success', 'Removed from compare.');
    }
}
