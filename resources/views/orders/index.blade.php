@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <div class="flex items-center gap-3">

            <div class="text-3xl">🧾</div>

            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Order Management
                </h1>

                <p class="text-gray-500 text-sm">
                    Manage and track all customer orders
                </p>
            </div>

        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex gap-3">

            <!-- PDF -->
            <a href="{{ route('admin.export.pdf') }}"
               class="bg-red-500 hover:bg-red-600 text-white font-semibold px-5 py-2 rounded-xl shadow transition text-sm">
                PDF
            </a>

            <!-- EXCEL -->
            <a href="{{ route('admin.export.csv') }}"
               class="bg-green-500 hover:bg-green-600 text-white font-semibold px-5 py-2 rounded-xl shadow transition text-sm">
                Excel
            </a>

            <!-- ADD ORDER -->
            <a href="{{ route('orders.create') }}"
               class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-5 py-2 rounded-xl shadow transition text-sm">
                + Add Order
            </a>

        </div>

    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl mb-5 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-3xl shadow-md overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <!-- TABLE HEAD -->
                <thead class="bg-gray-50 border-b">

                    <tr class="text-left text-gray-700 text-sm">

                        <th class="px-6 py-4 font-bold">
                            ORDER ID
                        </th>

                        <th class="px-6 py-4 font-bold">
                            CUSTOMER
                        </th>

                        <!-- 🔥 NEW PRODUCT COLUMN -->
                        <th class="px-6 py-4 font-bold">
                            PRODUCT
                        </th>

                        <th class="px-6 py-4 font-bold">
                            TOTAL
                        </th>

                        <th class="px-6 py-4 font-bold">
                            STATUS
                        </th>

                        <th class="px-6 py-4 font-bold text-center">
                            ACTIONS
                        </th>

                    </tr>

                </thead>

                <!-- TABLE BODY -->
                <tbody>

                    @forelse($orders as $order)

                    <tr class="border-b hover:bg-gray-50 transition text-sm">

                        <!-- ID -->
                        <td class="px-6 py-5 font-semibold text-slate-900">
                            #{{ $order->id }}
                        </td>

                        <!-- CUSTOMER -->
                        <td class="px-6 py-5">
                            <div class="font-semibold text-slate-900">
                                {{ $order->customer ?? 'No Name' }}
                            </div>

                            <small class="text-gray-500">
                                Customer
                            </small>
                        </td>

                        <!-- 🔥 PRODUCT -->
                        <td class="px-6 py-5">
                            <div class="font-semibold text-slate-900">
                                {{ $order->product->name ?? 'No Product' }}
                            </div>

                            <small class="text-gray-500">
                                Product
                            </small>
                        </td>

                        <!-- TOTAL -->
                        <td class="px-6 py-5 font-bold text-slate-900">
                            ₱{{ number_format($order->total_price, 2) }}
                        </td>

                        <!-- STATUS -->
                        <td class="px-6 py-5">

                            @if(strtolower($order->status) === 'completed')

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-xl text-xs font-bold">
                                    ✔ Completed
                                </span>

                            @elseif(strtolower($order->status) === 'pending')

                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-xl text-xs font-bold">
                                    ⏳ Pending
                                </span>

                            @else

                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-xl text-xs font-bold">
                                    {{ $order->status }}
                                </span>

                            @endif

                        </td>

                        <!-- ACTIONS -->
                        <td class="px-6 py-5">

                            <div class="flex justify-center gap-2">



                            <!-- EDIT -->
<a href="{{ route('orders.edit', $order->id) }}"
   class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg transition text-xs">
    Edit
</a>
                        

                                <!-- DELETE -->
                                <form action="{{ route('orders.destroy', $order->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this order?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg transition text-xs">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <!-- EMPTY STATE -->
                    <tr>

                        <td colspan="6"
                            class="text-center py-10 text-gray-500 text-sm">

                            No orders found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection