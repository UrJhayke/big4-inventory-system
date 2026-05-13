<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class OrderController extends Controller
{
    // 1. LISTAHAN (Read)
    public function index()
    {
        $orders = Order::with('product')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    // 2. SHOW CREATE FORM
    public function create()
    {
        $products = Product::all();

        return view('orders.create', compact('products'));
    }

    // 3. SAVE (Create)
    public function store(Request $request)
    {
        // ✅ VALIDATION
        $data = $request->validate([
            'customer'   => 'required|string|max:255',
            'status'     => 'required|in:Pending,Completed',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        // 🔥 GET PRODUCT
        $product = Product::findOrFail($data['product_id']);

        // 🔥 COMPUTE TOTAL
        $total = $product->price * $data['quantity'];

        // 🔥 CREATE ORDER
        $order = new Order();

        $order->customer = $data['customer'];
        $order->product_id = $data['product_id'];
        $order->quantity = $data['quantity'];
        $order->total_price = $total;
        $order->status = $data['status'];

        $order->save();

        return redirect()->route('orders.index')
            ->with('success', 'Order added successfully!');
    }

    // 4. SHOW EDIT FORM
    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $products = Product::all();

        return view('orders.edit', compact('order', 'products'));
    }

    // 5. UPDATE ORDER
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $data = $request->validate([
            'customer'   => 'required|string|max:255',
            'status'     => 'required|in:Pending,Completed',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        // 🔥 GET PRODUCT
        $product = Product::findOrFail($data['product_id']);

        // 🔥 COMPUTE TOTAL
        $total = $product->price * $data['quantity'];

        // 🔥 UPDATE ORDER
        $order->customer = $data['customer'];
        $order->product_id = $data['product_id'];
        $order->quantity = $data['quantity'];
        $order->total_price = $total;
        $order->status = $data['status'];

        $order->save();

        return redirect()->route('orders.index')
            ->with('success', 'Order updated successfully!');
    }

    // 6. DELETE (Delete)
    public function destroy($id)
    {
        Order::destroy($id);

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully!');
    }
}