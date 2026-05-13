@extends('layouts.app')

@section('content')

<div class="p-6">

    <div class="max-w-2xl mx-auto bg-white text-black p-8 rounded shadow-sm border border-gray-200">

        <h1 class="text-2xl font-bold mb-6 text-gray-800">
            Edit Product
        </h1>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 border border-red-200 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST">

            @csrf
            @method('PUT')

            {{-- PRODUCT NAME --}}
            <div class="mb-4">

                <label class="block text-sm font-bold text-gray-700 mb-1">
                    Product Name
                </label>

                <input
                    type="text"
                    name="name"
                    class="w-full border border-gray-300 rounded shadow-sm p-2 text-black"
                    value="{{ old('name', $product->name) }}"
                    required
                >

            </div>

            {{-- CATEGORY DROPDOWN --}}
            <div class="mb-4">

                <label class="block text-sm font-bold text-gray-700 mb-1">
                    Category
                </label>

                <select
                    name="category_id"
                    class="w-full border border-gray-300 rounded shadow-sm p-2 text-black"
                >

                    <option value="">
                        -- Select Category --
                    </option>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

            </div>

            {{-- STOCK LEVEL --}}
            <div class="mb-4">

                <label class="block text-sm font-bold text-gray-700 mb-1">
                    Stock Level
                </label>

                <input
                    type="number"
                    name="stock_level"
                    class="w-full border border-gray-300 rounded shadow-sm p-2 text-black"
                    value="{{ old('stock_level', $product->stock_level) }}"
                    required
                >

            </div>

            {{-- THRESHOLD --}}
            <div class="mb-4">

                <label class="block text-sm font-bold text-gray-700 mb-1">
                    Threshold
                </label>

                <input
                    type="number"
                    name="threshold"
                    class="w-full border border-gray-300 rounded shadow-sm p-2 text-black"
                    value="{{ old('threshold', $product->threshold) }}"
                    required
                >

            </div>

            {{-- PRICE --}}
            <div class="mb-4">

                <label class="block text-sm font-bold text-gray-700 mb-1">
                    Price (₱)
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="price"
                    class="w-full border border-gray-300 rounded shadow-sm p-2 text-black"
                    value="{{ old('price', $product->price) }}"
                    required
                >

            </div>

            {{-- PRODUCT STATUS --}}
            <div class="mb-4">

                <label class="block text-sm font-bold text-gray-700 mb-1">
                    Product Status
                </label>

                <select
                    name="status"
                    class="w-full border border-gray-300 rounded shadow-sm p-2 text-black"
                >
                    <option value="In Stock"
                        {{ old('status', $product->status) == 'In Stock' ? 'selected' : '' }}>
                        In Stock
                    </option>

                    <option value="Low Stock"
                        {{ old('status', $product->status) == 'Low Stock' ? 'selected' : '' }}>
                        Low Stock
                    </option>

                    <option value="Out of Stock"
                        {{ old('status', $product->status) == 'Out of Stock' ? 'selected' : '' }}>
                        Out of Stock
                    </option>
                </select>

            </div>

            {{-- BUTTONS --}}
            <div class="mt-6 flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 text-white font-bold py-2 px-6 rounded hover:bg-blue-700"
                >
                    Update Product
                </button>

                <a
                    href="{{ route('products.index') }}"
                    class="bg-gray-500 text-white font-bold py-2 px-6 rounded hover:bg-gray-600"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection