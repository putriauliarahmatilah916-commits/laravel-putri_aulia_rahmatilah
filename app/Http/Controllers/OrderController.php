<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // 📦 tampil semua order
    public function index()
    {
        $orders = Order::all();
        return view('orders.index', compact('orders'));
    }

    // 🛒 checkout (FIXED + SAFE)
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak cukup');
        }

        // 🔥 1. BUAT ORDER
        $order = Order::create([
            'invoice_number' => 'INV-' . time(),
            'user_id' => 1,
            'total_price' => $product->price * $request->quantity,
            'status' => 'pending',
        ]);

        // 🔥 2. BUAT ORDER ITEM (INI PENTING)
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'price' => $product->price,
        ]);

        // 🔥 3. KURANGI STOK
        $product->stock -= $request->quantity;
        $product->save();

        return redirect()->route('orders.index')->with('success', 'Checkout berhasil');
    }

    // 📄 DETAIL ORDER
    public function show(Order $order)
    {
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }
}