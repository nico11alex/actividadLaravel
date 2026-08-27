<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class CatalogoController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active',true)->with('category', 'brand', 'primaryImage')->paginate(12);

        return view('catalog.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load('category','brand','images');
        return view('catalog.show', compact('product'));
    }
}
