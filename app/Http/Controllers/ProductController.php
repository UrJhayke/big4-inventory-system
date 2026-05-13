<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();

        $lowStock = Product::whereColumn(
            'stock_level',
            '<=',
            'threshold'
        )->count();

        $inventoryValue = Product::all()->sum(function ($product) {
            return $product->price * $product->stock_level;
        });

        // LOAD CATEGORY RELATIONSHIP
        $products = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'lowStock',
            'inventoryValue',
            'products'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PRODUCT LIST
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // SEARCH FEATURE
        if ($request->search) {
            $query->where(
                'name',
                'like',
                '%' . $request->search . '%'
            );
        }

        // GET PRODUCTS
        $products = $query->latest()->get();

        return view('products.index', compact('products'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE PRODUCT PAGE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        // GET ALL CATEGORIES
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE PRODUCT
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:products,sku',
            'stock_level' => 'required|integer',
            'threshold' => 'required|integer',
            'price' => 'required|numeric',
            'status' => 'required|string|max:50',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $product = Product::create($validated);

        // SEND DISCORD NOTIFICATION
        $this->sendDiscordNotification(
            "📦 New product added: **{$product->name}** (SKU: {$product->sku})"
        );

        return redirect()->route('products.index')
            ->with('success', 'Product added successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT PRODUCT PAGE
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        // GET ALL CATEGORIES
        $categories = Category::all();

        return view('products.edit', compact(
            'product',
            'categories'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PRODUCT
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'stock_level' => 'required|integer',
            'threshold' => 'required|integer',
            'price' => 'required|numeric',
            'status' => 'required|string|max:50',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $product->update($validated);

        // DISCORD ALERT
        $this->sendDiscordNotification(
            "✏️ Product updated: **{$product->name}**. New Stock: {$validated['stock_level']}"
        );

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE PRODUCT
    |--------------------------------------------------------------------------
    */
    public function destroy(Product $product)
    {
        // DISCORD ALERT
        $this->sendDiscordNotification(
            "🗑️ Product deleted: **{$product->name}**"
        );

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted!');
    }

    /*
    |--------------------------------------------------------------------------
    | RESTOCK PRODUCT
    |--------------------------------------------------------------------------
    */
    public function restock(Product $product)
    {
        $product->increment('stock_level');

        // DISCORD ALERT
        $this->sendDiscordNotification(
            "🔄 Restocked: **{$product->name}**. New Qty: {$product->stock_level}"
        );

        return redirect()->back()
            ->with('success', 'Product restocked!');
    }

    /*
    |--------------------------------------------------------------------------
    | BUY PRODUCT
    |--------------------------------------------------------------------------
    */
    public function buy($id)
    {
        $product = Product::findOrFail($id);

        // PREVENT NEGATIVE STOCK
        if ($product->stock_level <= 0) {
            return back()->with('error', 'Out of stock!');
        }

        // DEDUCT STOCK
        $product->stock_level -= 1;
        $product->save();

        // RECORD SALE
        Sale::create([
            'product_id' => $product->id,
            'quantity' => 1,
            'total' => $product->price
        ]);

        // LOW STOCK ALERT
        if ($product->stock_level <= $product->threshold) {

            $this->sendDiscordNotification(
                "⚠️ Low Stock Alert: **{$product->name}** is now at {$product->stock_level} items!"
            );
        }

        return back()->with('success', 'Product purchased!');
    }

    /*
    |--------------------------------------------------------------------------
    | SALES REPORT
    |--------------------------------------------------------------------------
    */
    public function sales()
    {
        $sales = Sale::latest()->get();

        return view('sales.index', compact('sales'));
    }

    /*
    |--------------------------------------------------------------------------
    | AI ANALYSIS
    |--------------------------------------------------------------------------
    */
    public function analyze()
    {
        $lowStockProducts = Product::whereColumn(
            'stock_level',
            '<=',
            'threshold'
        )->count();

        $topProducts = Product::orderBy(
            'stock_level',
            'desc'
        )->take(3)->pluck('name');

        return response()->json([
            'message' => 'AI Inventory Analysis',
            'low_stock_products' => $lowStockProducts,
            'top_products' => $topProducts,
            'recommendation' =>
                'Consider restocking low-stock products soon.'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DISCORD WEBHOOK
    |--------------------------------------------------------------------------
    */
    private function sendDiscordNotification($message)
    {
        $url = env('DISCORD_WEBHOOK_URL');

        // PREVENT CRASH IF WEBHOOK IS INVALID
        if ($url && $url !== 'YOUR_DISCORD_WEBHOOK_URL_HERE') {

            try {

                Http::post($url, [
                    'content' => $message,
                ]);

            } catch (\Exception $e) {

                // PREVENT APP CRASH
            }
        }
    }
}