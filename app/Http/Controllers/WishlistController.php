<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = session()->get('wishlist', []);
        return view('wishlist.index', compact('wishlist'));
    }

    public function toggle(Product $product)
    {
        $wishlist = session()->get('wishlist', []);
        
        if (isset($wishlist[$product->id])) {
            unset($wishlist[$product->id]);
            $msg = 'Dihapus dari wishlist!';
        } else {
            $wishlist[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image
            ];
            $msg = 'Ditambahkan ke wishlist!';
        }
        
        session()->put('wishlist', $wishlist);
        return back()->with('success', $msg);
    }
}
