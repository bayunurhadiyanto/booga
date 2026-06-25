<?php
// app/Http/Controllers/OrderController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    // Proses order
    public function process(Request $request)
    {
        // Validasi data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        // Ambil data cart
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        // Hitung total
        $subtotal = 0;
        foreach ($cart as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            if ($product) {
                $subtotal += $product->price * $item['quantity'];
            }
        }

        $shipping = 15000;
        $tax = $subtotal * 0.1;
        $total = $subtotal + $shipping + $tax;

        // Simpan order ke database
        $order = Order::create([
            'order_number' => 'ORD-' . time(),
            'customer_name' => $request->name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'customer_address' => $request->address,
            'customer_city' => $request->city,
            'customer_postal_code' => $request->postal_code,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'tax' => $tax,
            'total' => $total,
            'status' => 'pending',
        ]);

        // Simpan order items
        foreach ($cart as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            if ($product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_price' => $product->price,
                    'quantity' => $item['quantity'],
                    'size' => $item['size'],
                    'total' => $product->price * $item['quantity'],
                ]);
            }
        }

        // Hapus cart dari session
        session()->forget('cart');

        // Redirect ke halaman sukses
        return redirect()->route('order.success', ['order_id' => $order->id]);
    }

    // Halaman sukses
    public function success($order_id)
    {
        $order = Order::findOrFail($order_id);
        return view('order.success', compact('order'));
    }
}