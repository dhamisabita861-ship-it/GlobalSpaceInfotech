<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::active()->orderBy('name')->paginate(6);

        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        abort_unless($product->status, 404);

        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->orderBy('name')
            ->take(3)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}
