@extends('layouts.app')

@section('content')

<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc ml-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h1 class="text-3xl font-bold mb-6 text-gray-800">
                ➕ Add New Product
            </h1>

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                {{-- PRODUCT NAME --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">
                        Product Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="w-full mt-1 border-gray-300 rounded-md shadow-sm"
                        required
                    >

                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- CATEGORY --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">
                        Category
                    </label>

                    <select
                        name="category_id"
                        class="w-full mt-1 border-gray-300 rounded-md shadow-sm"
                    >
                        <option value="">-- Select Category --</option>

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>
                </div>

                {{-- SKU --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">
                        SKU
                    </label>

                    <input
                        type="text"
                        name="sku"
                        value="{{ old('sku') }}"
                        class="w-full mt-1 border-gray-300 rounded-md shadow-sm"
                        required
                    >
                </div>

                {{-- STOCK + THRESHOLD --}}
                <div class="grid grid-cols-2 gap-4">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Stock Level
                        </label>

                        <input
                            type="number"
                            name="stock_level"
                            value="{{ old('stock_level') }}"
                            class="w-full mt-1 border-gray-300 rounded-md shadow-sm"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Threshold
                        </label>

                        <input
                            type="number"
                            name="threshold"
                            value="{{ old('threshold') }}"
                            class="w-full mt-1 border-gray-300 rounded-md shadow-sm"
                            required
                        >
                    </div>

                </div>

                {{-- PRICE --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">
                        Price (₱)
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="price"
                        value="{{ old('price') }}"
                        class="w-full mt-1 border-gray-300 rounded-md shadow-sm"
                        required
                    >
                </div>

                {{-- BUTTONS --}}
                <div class="flex items-center justify-end mt-4">

                    <a href="{{ route('products.index') }}"
                       class="text-gray-600 mr-4">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    >
                        Save Product
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@endsection