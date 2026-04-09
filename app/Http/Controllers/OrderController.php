<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/menu')->with('error', 'Keranjang kosong! Silakan pilih menu terlebih dahulu.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'nullable|string',
            'location_id' => 'required|exists:locations,id',
            'table_number' => 'nullable|string|max:10',
            'payment_method' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $totalAmount = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        $order = DB::transaction(function () use ($validated, $cart, $totalAmount) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'location_id' => $validated['location_id'],
                'order_number' => Order::generateOrderNumber(),
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'] ?? null,
                'table_number' => $validated['table_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart as $menuId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menuId,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect('/orders/' . $order->id)->with('success', 'Pesanan berhasil dibuat! Nomor pesanan: ' . $order->order_number);
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $order->load('items.menu');
        
        $paymentInfo = \App\Models\PaymentMethod::where('provider_name', $order->payment_method)->first();

        return view('orders.show', compact('order', 'paymentInfo'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
            $order->update([
                'payment_proof' => $path,
                'status' => 'waiting_confirmation',
            ]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload!');
    }
}
