<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ TOTAL PRODUCTS
        $totalProducts = Product::count();

        // ⚠️ IMPORTANT: use correct column (quantity vs stock)
        $lowStock = Product::where('quantity', '<=', 5)->count();

        // 💰 TOTAL SALES (safe)
        $totalSales = Sale::sum('total') ?? 0;

        // 📉 LOW STOCK PRODUCTS
        $lowStockProducts = Product::where('quantity', '<=', 5)->get();

        // 📊 CHART DATA
        $productNames = Product::pluck('name');
        $stocks = Product::pluck('quantity');

        // 🔥 OPTIONAL (for navbar badge)
        $lowStockCount = $lowStock;

        return view('dashboard', compact(
            'totalProducts',
            'lowStock',
            'totalSales',
            'lowStockProducts',
            'productNames',
            'stocks',
            'lowStockCount'
        ));
    }
}