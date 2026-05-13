<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $lowStock = Product::where('stock_level', '<=', 5)->count();

        // 🔥 CHECK DATABASE + SALES
        $dbName = DB::connection()->getDatabaseName();
        $salesCount = DB::table('sales')->count();
        $salesSum = DB::table('sales')->sum('total');

     
        // ✅ ACTUAL VALUE
        $totalSales = (float) $salesSum;

        $lowStockProducts = Product::where('stock_level', '<=', 5)->get();

        $productNames = Product::pluck('name');
        $stocks = Product::pluck('stock_level');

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