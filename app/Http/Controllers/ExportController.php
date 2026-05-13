<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ExportController extends Controller
{
    public function exportPDF()
    {
        $products = Product::all();

        return view('exports.products_pdf', compact('products'));
    }

    public function exportCSV()
    {
        $products = Product::all();

        $filename = "products-report.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
        ];

        $callback = function () use ($products) {

            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'ID',
                'Name',
                'Category',
                'Stock',
                'Price'
            ]);

            foreach ($products as $product) {

                fputcsv($file, [
                    $product->id,
                    $product->name,
                    $product->category->name ?? 'No Category',
                    $product->stock_level,
                    $product->price,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}