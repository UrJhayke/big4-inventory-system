<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        media="print"
        onload="this.media='all'"
    >
</head>

<body class="font-[Inter] antialiased bg-gray-100">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-white flex-shrink-0 shadow-lg relative">

        <!-- LOGO -->
        <div class="p-6 text-xl font-bold border-b border-slate-700 flex items-center gap-2">
            📦 <span>MPFS INVENTORY</span>
        </div>

        <!-- NAVIGATION -->
        <nav class="mt-4 space-y-1 text-sm">

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2 py-3 px-6 hover:bg-slate-700 transition rounded-l-full
               {{ request()->routeIs('dashboard') ? 'bg-slate-700' : '' }}">
                📊 Dashboard
            </a>

            <!-- USERS -->
            <a href="{{ route('users.index') }}"
               class="flex items-center gap-2 py-3 px-6 hover:bg-slate-700 transition rounded-l-full
               {{ request()->routeIs('users.*') ? 'bg-slate-700' : '' }}">
                👤 User Management
            </a>

            <!-- CATEGORIES -->
            <a href="{{ route('categories.index') }}"
               class="flex items-center gap-2 py-3 px-6 hover:bg-slate-700 transition rounded-l-full
               {{ request()->routeIs('categories.*') ? 'bg-slate-700' : '' }}">
                🗂 Categories
            </a>

            <!-- PRODUCTS -->
            <a href="{{ route('products.index') }}"
               class="flex items-center gap-2 py-3 px-6 hover:bg-slate-700 transition rounded-l-full
               {{ request()->routeIs('products.*') ? 'bg-slate-700' : '' }}">
                📦 Products
            </a>

            <!-- ORDERS -->
            <a href="{{ route('orders.index') }}"
               class="flex items-center gap-2 py-3 px-6 hover:bg-slate-700 transition rounded-l-full
               {{ request()->routeIs('orders.*') ? 'bg-slate-700' : '' }}">
                🧾 Orders
            </a>

            <!-- SALES REPORT -->
            <a href="{{ route('sales.index') }}"
               class="flex items-center gap-2 py-3 px-6 hover:bg-slate-700 transition rounded-l-full
               {{ request()->routeIs('sales.*') ? 'bg-slate-700' : '' }}">
                📈 Sales Report
            </a>

        </nav>

        <!-- FOOTER -->
        <div class="absolute bottom-0 w-full p-4 border-t border-slate-700 text-xs text-gray-400">

            <div class="mb-3">
                Logged in as <br>

                <span class="font-semibold text-white">
                    {{ Auth::user()->email ?? 'User' }}
                </span>
            </div>

            <!-- LOGOUT BUTTON -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg text-sm font-semibold transition">

                    🚪 Logout

                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col">

        <!-- TOP BAR -->
        <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">

            <h1 class="text-lg font-semibold text-gray-700">
                {{ ucfirst(request()->segment(1) ?? 'Dashboard') }}
            </h1>

            <div class="flex items-center gap-4">

                <!-- LOW STOCK BADGE -->
                @if(isset($lowStockCount) && $lowStockCount > 0)

                    <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs">
                        ⚠ {{ $lowStockCount }} Low Stock
                    </span>

                @endif

                <!-- USER -->
                <div class="text-sm text-gray-600">
                    {{ Auth::user()->name ?? 'User' }}
                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <main class="p-6">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>