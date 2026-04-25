<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $terbaru = Product::orderBy('id', 'desc')->take(6)->get();
        $terlaris = Product::orderBy('rating', 'desc')->take(6)->get();
        return view('welcome', compact('terbaru', 'terlaris'));
    }

    public function catalog(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }
        if ($request->filled('brand') && $request->brand != 'Semua') {
            $query->where('brand', $request->brand);
        }
        if ($request->filled('ram') && $request->ram != 'Semua') {
            $query->where('ram', $request->ram);
        }

        $products = $query->paginate(12);
        $brands = Product::select('brand')->distinct()->pluck('brand');
        $rams = Product::select('ram')->distinct()->pluck('ram')->sort();
        
        return view('catalog', compact('products', 'brands', 'rams'));
    }

    public function show(Product $product)
    {
        return view('product.show', compact('product'));
    }
}
