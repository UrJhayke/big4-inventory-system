@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">📊 Dashboard Overview</h1>

<!-- 🔥 STATS CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

    <!-- Total Products -->
    <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
        <div>
            <h2 class="text-gray-500 text-sm">Total Products</h2>
            <p class="text-3xl font-bold">{{ $totalProducts ?? 0 }}</p>
        </div>
        <div class="text-blue-500 text-3xl">📦</div>
    </div>

    <!-- Low Stock -->
    <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
        <div>
            <h2 class="text-gray-500 text-sm">Low Stock Items</h2>
            <p class="text-3xl font-bold text-red-500">{{ $lowStock ?? 0 }}</p>
        </div>
        <div class="text-red-500 text-3xl">⚠️</div>
    </div>

    <!-- 🔥 TOTAL SALES (FINAL FIX) -->
    <div class="bg-white p-5 rounded-xl shadow flex items-center justify-between">
        <div>
            <h2 class="text-gray-500 text-sm">Total Sales</h2>
            <p class="text-3xl font-bold">
                ₱{{ number_format((float) ($totalSales ?? 0), 2) }}
            </p>
        </div>
        <div class="text-green-500 text-3xl">💰</div>
    </div>

</div>

<!-- 🔥 CHART + LOW STOCK LIST -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Chart -->
    <div class="bg-white p-5 rounded-xl shadow">
        <h2 class="text-lg font-semibold mb-4">📈 Inventory Overview</h2>
        <canvas id="chart"></canvas>
    </div>

    <!-- Low Stock List -->
    <div class="bg-white p-5 rounded-xl shadow">
        <h2 class="text-lg font-semibold mb-4 text-red-500">⚠ Low Stock Products</h2>

        <div class="space-y-3 max-h-64 overflow-y-auto">
            @forelse($lowStockProducts ?? [] as $product)
                <div class="flex justify-between items-center border-b pb-2">
                    <span class="font-medium">{{ $product->name }}</span>

                    <!-- ✅ FIXED FIELD -->
                    <span class="bg-red-500 text-white px-2 py-1 rounded text-xs">
                        {{ $product->stock_level ?? 0 }} left
                    </span>
                </div>
            @empty
                <p class="text-gray-400">No low stock items 🎉</p>
            @endforelse
        </div>
    </div>

</div>

<!-- 🔥 CHART SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chart').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($productNames ?? []) !!},
            datasets: [{
                label: 'Stock Levels',
                data: {!! json_encode($stocks ?? []) !!},
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

@endsection