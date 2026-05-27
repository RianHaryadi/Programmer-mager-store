<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getOrCreateCart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => auth()->id()]);
    }

    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cart->load('items.product.category');
        return view('pages.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $product = Product::findOrFail($request->product_id);

        if (!$product->is_active) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        $cart = $this->getOrCreateCart();

        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)->first();

        if ($existing) {
            return back()->with('info', 'Produk sudah ada di keranjang.');
        }

        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => $product->effective_price,
        ]);

        return back()->with('success', '"' . $product->name . '" ditambahkan ke keranjang!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }
        $request->validate(['quantity' => 'required|integer|min:1|max:1']);
        // Digital products: quantity is always 1
        return back()->with('info', 'Produk digital quantity selalu 1.');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== auth()->id())
            abort(403);
        $name = $cartItem->product->name ?? 'Produk';
        $cartItem->delete();
        return back()->with('success', '"' . $name . '" dihapus dari keranjang.');
    }

    public function clear()
    {
        $cart = Cart::where('user_id', auth()->id())->first();
        if ($cart)
            $cart->items()->delete();
        return back()->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
