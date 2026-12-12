<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);
        $productIds = array_keys($cart);
        $products = Product::with('category')->whereIn('id', $productIds)->get()->keyBy('id');

        $items = [];
        $subtotal = 0;

        foreach ($cart as $productId => $qty) {
            if (!isset($products[$productId])) {
                continue;
            }
            $product = $products[$productId];
            $lineTotal = (float) $product->price * $qty;
            $subtotal += $lineTotal;
            $items[] = [
                'product' => $product,
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        if ($product->stock <= 0) {
            return back()->with('error', "Sorry, \"{$product->name}\" is currently out of stock.");
        }

        $qty = max(1, min($product->stock, $request->integer('quantity', 1)));
        $cart = session('cart', []);
        $currentQty = $cart[$product->id] ?? 0;
        $cart[$product->id] = min($product->stock, $currentQty + $qty);
        session(['cart' => $cart]);

        return back()->with('success', "Added \"{$product->name}\" to your cart!");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $qty = $request->integer('quantity', 1);
        $cart = session('cart', []);

        if ($qty <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min(max(1, $product->stock), $qty);
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', "Removed \"{$product->name}\" from cart.");
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Shopping cart cleared.');
    }

    public function checkout(): RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $totalItems = array_sum($cart);
        $ref = 'VG-' . random_int(100000, 999999);
        session()->forget('cart');

        return redirect()
            ->route('products.index')
            ->with('success', "Order {$ref} placed for {$totalItems} item(s)! Thank you for shopping at VoltGrid.");
    }
}
