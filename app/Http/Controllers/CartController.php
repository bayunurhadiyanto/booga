<?php
// app/Http/Controllers/CartController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Menampilkan cart
    public function index()
    {
        $cart = Cart::getCart();
        if (!$cart) {
            $cart = Cart::create(['user_id' => auth()->id()]);
        }
        $cart->load('items.product');

        $total = 0;
        foreach ($cart->items as $item) {
            $total += $item->product->price * $item->quantity;
        }

        return view('cart', [
            'cart' => $cart,
            'items' => $cart->items,
            'total' => $total
        ]);
    }

    // Menambahkan produk ke cart
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'size' => 'required'
        ]);

        $userId = Auth::id();
        $cart = Cart::firstOrCreate([
            'user_id' => $userId
        ]);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('size', $request->size)
            ->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'user_id' => $userId, 
                'product_id' => $product->id,
                'size' => $request->size,
                'quantity' => 1,
            ]);
        }

        if ($request->redirect === 'checkout') {
            return redirect()->route('checkout');
        }

        return back()->with('success', 'Product added to cart');
    }

    // Checkout
    public function checkout()
    {
        $cart = Cart::getCart();
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return view('checkout', [
                'products' => [],
                'subtotal' => 0,
                'shipping' => 0,
                'cart_empty' => true
            ]);
        }

        $subtotal = 0;
        $products = [];
        foreach ($cart->items as $item) {
            $products[] = [
                'product' => $item->product,
                'quantity' => $item->quantity,
                'size' => $item->size,
                'cart_item_id' => $item->id
            ];
            $subtotal += $item->product->price * $item->quantity;
        }

        $shipping = 15000;

        return view('checkout', [
            'products' => $products,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping
        ]);
    }

    // Proses order
    public function processOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'shipment_method' => 'required|string|in:jne,jnt',
            'payment_method' => 'required|string|in:mandiri,bri,bca,alfamart,indomaret',
        ]);

        $cart = Cart::getCart();
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('checkout')->with('error', 'Your cart is empty!');
        }

        // Validasi stok
        foreach ($cart->items as $item) {
            if (!$item->product->hasStock($item->quantity)) {
                return redirect()->route('checkout')->with('error', 'Insufficient stock for ' . $item->product->name);
            }
        }

        // Hitung total
        $subtotal = 0;
        foreach ($cart->items as $item) {
            $subtotal += $item->product->price * $item->quantity;
        }

        $shipping = 15000;
        $total = $subtotal + $shipping;

        // Buat order
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => auth()->id(),
            'customer_name' => $request->name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'customer_address' => $request->address,
            'customer_city' => $request->city,
            'customer_postal_code' => $request->postal_code,
            'shipment_method' => $request->shipment_method,
            'payment_method' => $request->payment_method,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'total' => $total,
            'status' => 'delivered',
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_price' => $item->product->price,
                'size' => $item->size,
                'quantity' => $item->quantity,
                'subtotal' => $item->product->price * $item->quantity,
            ]);

            $item->product->decreaseStock($item->quantity);
        }

        // Hapus cart
        $cart->items()->delete();

        // Redirect ke checkout dengan session success
        return redirect()->route('checkout')->with([
            'order_success' => true,
            'order_success_data' => [
                'order_number' => $order->order_number,
                'customer_email' => $order->customer_email,
                'total' => $order->total
            ]
        ]);
    }

    public function update($itemId, $change)
    {
        $item = CartItem::where('id', $itemId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $newQty = $item->quantity + $change;

        // minimal 1
        if ($newQty < 1) {
            return redirect()->back();
        }

        $item->quantity = $newQty;
        $item->save();

        return redirect()->back();
    }

    public static function cartCount()
    {
        if (!auth()->check())
            return 0;

        return \App\Models\CartItem::where('user_id', auth()->id())
            ->sum('quantity');
    }

    public function remove($itemId)
    {
        CartItem::where('id', $itemId)
            ->where('user_id', auth()->id())
            ->delete();

        return redirect()->back()->with('success', 'Item removed');
    }
}