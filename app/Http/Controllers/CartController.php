<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Sepeti görüntüle
    public function index()
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]); // Sepeti al veya oluştur
        $items = $cart->items()->with('product')->get(); // Ürün ilişkisini yükle

        return view('cart.index', compact('items'));
    }

    // Sepete ürün ekle
    public function add(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($id);
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->quantity += $request->quantity;
            $item->save();
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity'   => $request->quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Ürün sepete eklendi.');
    }

    // Sepetten ürün çıkar
    public function remove($id)
    {
        $cart = Cart::where('user_id', Auth::id())->first();

        if ($cart) {
            $cart->items()->where('product_id', $id)->delete();
        }

        return redirect()->route('cart.index')->with('success', 'Ürün sepetten çıkarıldı.');
    }

    // Sepeti temizle
    public function clear()
    {
        $cart = Cart::where('user_id', Auth::id())->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return redirect()->route('cart.index')->with('success', 'Sepet temizlendi.');
    }
}