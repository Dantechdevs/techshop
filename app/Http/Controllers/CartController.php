<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    /**
     * Display cart page
     */
    public function index()
    {
        $cartItems = session('cart', []);
        $subtotal  = array_sum(array_map(
            fn($item) => $item['price'] * $item['quantity'],
            $cartItems
        ));

        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    /**
     * Add item to cart (AJAX-friendly)
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity'   => 'integer|min:1|max:99',
        ]);

        $product  = Product::findOrFail($request->product_id);
        $cart     = session('cart', []);
        $qty      = $request->quantity ?? 1;
        $id       = $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $qty;
        } else {
            $cart[$id] = [
                'id'       => $product->id,
                'name'     => $product->name,
                'slug'     => $product->slug,
                'price'    => $product->price,
                'image'    => $product->image ? asset('storage/' . $product->image) : null,
                'quantity' => $qty,
            ];
        }

        session(['cart' => $cart]);
        $this->updateCartMeta();

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'cart_count' => session('cart_count'),
                'cart_total' => session('cart_total'),
                'message'    => $product->name . ' added to cart!',
            ]);
        }

        return back()->with('success', $product->name . ' added to cart!');
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            session(['cart' => $cart]);
            $this->updateCartMeta();
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'cart_count' => session('cart_count')]);
        }
        return back();
    }

    /**
     * Remove item from cart
     */
    public function remove(Request $request, $id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        $this->updateCartMeta();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Item removed from cart.');
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        session()->forget(['cart', 'cart_count', 'cart_total']);
        return back()->with('success', 'Cart cleared.');
    }

    /**
     * Update cart count & total in session (used in nav)
     */
    private function updateCartMeta()
    {
        $cart  = session('cart', []);
        $count = array_sum(array_column($cart, 'quantity'));
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));
        session(['cart_count' => $count, 'cart_total' => $total]);
    }
}
