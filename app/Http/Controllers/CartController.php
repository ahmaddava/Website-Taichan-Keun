<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

use App\Models\PaymentMethod;
use App\Models\Location;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        $locations = Location::active()->get();
        return view('orders.create', compact('cart', 'total', 'paymentMethods', 'locations'));
    }

    public function add(Request $request, Menu $menu)
    {
        $cart = session()->get('cart', []);
        $qty = max(1, intval($request->input('quantity', 1)));

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity'] += $qty;
        } else {
            $cart[$menu->id] = [
                'name' => $menu->name,
                'price' => $menu->price,
                'quantity' => $qty,
                'image' => $menu->image,
                'unit' => $menu->unit,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', $menu->name . ' ditambahkan ke keranjang!');
    }

    public function update(Request $request, $menuId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$menuId])) {
            $qty = max(1, intval($request->input('quantity', 1)));
            $cart[$menuId]['quantity'] = $qty;
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Keranjang diperbarui!');
    }

    public function remove($menuId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$menuId])) {
            unset($cart[$menuId]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Item dihapus dari keranjang!');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Keranjang dikosongkan!');
    }
}
