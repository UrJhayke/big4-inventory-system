@extends('layouts.app')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">

        <h1 class="text-2xl font-bold text-gray-800">
            📦 Product Inventory
        </h1>

        <div class="flex gap-3">

            <a href="{{ route('products.analyze') }}"
               class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold py-2 px-4 rounded-lg shadow">
                🤖 Analyze
            </a>

            <a href="{{ route('products.create') }}"
               class="bg-purple-700 hover:bg-purple-800 text-white font-bold py-2 px-4 rounded-lg shadow">
                + Add Product
            </a>

        </div>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR -->
    @if(session('error'))
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- SEARCH -->
    <form method="GET" class="mb-5">

        <input
            type="text"
            name="search"
            placeholder="Search products..."
            value="{{ request('search') }}"
            class="w-full md:w-1/3 border border-gray-300 rounded-lg px-4 py-2"
        >

    </form>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-gray-50 border-b">

                <tr class="text-gray-600 text-sm uppercase">

                    <th class="px-6 py-4">ID</th>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Category</th>
                    <th class="px-6 py-4">Stock</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Price</th>
                    <th class="px-6 py-4 text-center">Actions</th>

                </tr>

            </thead>

            <tbody>

                @forelse($products as $product)

                <tr class="border-b hover:bg-gray-50">

                    <td class="px-6 py-4">
                        {{ $product->id }}
                    </td>

                    <td class="px-6 py-4 font-semibold">
                        {{ $product->name }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $product->category->name ?? 'No Category' }}
                    </td>

                    <td class="px-6 py-4">

                        <span class="px-3 py-1 rounded-full text-xs font-bold
                            {{ $product->stock_level <= 5
                                ? 'bg-red-100 text-red-600'
                                : 'bg-green-100 text-green-700' }}">

                            {{ $product->stock_level }}

                        </span>

                    </td>

                    <td class="px-6 py-4">

                        @if($product->stock_level <= 5)

                            <span class="bg-red-500 text-white text-xs px-3 py-1 rounded-full">
                                ⚠ Low Stock
                            </span>

                        @else

                            <span class="bg-green-500 text-white text-xs px-3 py-1 rounded-full">
                                In Stock
                            </span>

                        @endif

                    </td>

                    <td class="px-6 py-4 font-semibold">
                        ₱{{ number_format($product->price, 2) }}
                    </td>

                    <td class="px-6 py-4">

                        <div class="flex gap-2 justify-center">

                            <!-- EDIT -->
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs">
                                Edit
                            </a>

                            <!-- RESTOCK -->
                            <form action="{{ route('products.restock', $product->id) }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs">
                                    +1
                                </button>

                            </form>

                            <!-- BUY -->
                            <form action="{{ route('products.buy', $product->id) }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs">
                                    Buy
                                </button>

                            </form>

                            <!-- DELETE -->
                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Delete this product?')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center py-10 text-gray-400">
                        No products found.
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection