@extends('layouts.app')

@section('content')

<div class="p-8">
    
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-4xl font-bold text-slate-900">
                Edit Order
            </h1>

            <p class="text-slate-500 mt-1">
                Update customer order details
            </p>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">

        <form action="{{ route('orders.update', $order->id) }}" method="POST">

            @csrf
            @method('PUT')

            <!-- CUSTOMER -->
            <div class="mb-5">
                <label class="block font-semibold mb-2">
                    Customer Name
                </label>

                <input 
                    type="text"
                    name="customer"
                    value="{{ $order->customer }}"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-violet-500"
                    required
                >
            </div>

            <!-- PRODUCT -->
            <div class="mb-5">
                <label class="block font-semibold mb-2">
                    Product
                </label>

                <select 
                    name="product_id"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-violet-500"
                    required
                >
                    @foreach($products as $product)

                        <option 
                            value="{{ $product->id }}"
                            {{ $order->product_id == $product->id ? 'selected' : '' }}
                        >
                            {{ $product->name }} (₱{{ number_format($product->price, 2) }})
                        </option>

                    @endforeach
                </select>
            </div>

            <!-- QUANTITY -->
            <div class="mb-5">
                <label class="block font-semibold mb-2">
                    Quantity
                </label>

                <input 
                    type="number"
                    name="quantity"
                    value="{{ $order->quantity }}"
                    min="1"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-violet-500"
                    required
                >
            </div>

            <!-- STATUS -->
            <div class="mb-8">
                <label class="block font-semibold mb-2">
                    Status
                </label>

                <select 
                    name="status"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-violet-500"
                    required
                >
                    <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>
                        Completed
                    </option>
                </select>
            </div>

            <!-- BUTTONS -->
            <div class="flex gap-4">

                <a href="{{ route('orders.index') }}"
                   class="bg-slate-200 hover:bg-slate-300 text-slate-800 px-6 py-3 rounded-xl font-semibold transition">
                    Cancel
                </a>

                <button 
    type="submit"
    class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-xl font-bold shadow-md transition duration-200"
>
    💾 Save Changes
</button>

            </div>

        </form>

    </div>

</div>

@endsection