@extends('layouts.app')

@section('content')

<div class="container-fluid p-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div class="d-flex align-items-center gap-3">

            <div style="
                width: 70px;
                height: 70px;
                background: #DBEAFE;
                border-radius: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 34px;
            ">
                📊
            </div>

            <div>
                <h1 class="fw-bold mb-1" style="
                    font-size: 48px;
                    color: #111827;
                ">
                    Sales Report
                </h1>

                <p class="text-muted mb-0" style="
                    font-size: 18px;
                ">
                    View all sales transactions and revenue
                </p>
            </div>

        </div>

    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row g-4 mb-4">

        {{-- TOTAL REVENUE --}}
        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-5 p-4 h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted fw-semibold mb-2">
                            Total Revenue
                        </p>

                        <h2 class="fw-bold text-success mb-0">
                            ₱{{ number_format($sales->sum('total'), 2) }}
                        </h2>
                    </div>

                    <div style="
                        width: 70px;
                        height: 70px;
                        background: #DCFCE7;
                        border-radius: 20px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 32px;
                    ">
                        💰
                    </div>

                </div>

            </div>

        </div>

        {{-- TOTAL SALES --}}
        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-5 p-4 h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted fw-semibold mb-2">
                            Total Sales
                        </p>

                        <h2 class="fw-bold mb-0">
                            {{ $sales->count() }}
                        </h2>
                    </div>

                    <div style="
                        width: 70px;
                        height: 70px;
                        background: #DBEAFE;
                        border-radius: 20px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 32px;
                    ">
                        🧾
                    </div>

                </div>

            </div>

        </div>

        {{-- REPORT DATE --}}
        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-5 p-4 h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted fw-semibold mb-2">
                            Report Date
                        </p>

                        <h5 class="fw-bold mb-0">
                            {{ now()->format('F d, Y') }}
                        </h5>
                    </div>

                    <div style="
                        width: 70px;
                        height: 70px;
                        background: #FEF3C7;
                        border-radius: 20px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 32px;
                    ">
                        📅
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- SALES TABLE --}}
    <div class="card border-0 shadow-sm rounded-5 overflow-hidden">

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead style="background: #F9FAFB;">

                    <tr>

                        <th class="py-4 px-4 fw-bold text-uppercase text-secondary">
                            DATE
                        </th>

                        <th class="py-4 fw-bold text-uppercase text-secondary">
                            SALE ID
                        </th>

                        <th class="py-4 fw-bold text-uppercase text-secondary">
                            TOTAL REVENUE
                        </th>

                        <th class="py-4 fw-bold text-uppercase text-secondary">
                            STATUS
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($sales as $sale)

                    <tr>

                        <td class="px-4 py-4">
                            {{ $sale->created_at->format('Y-m-d') }}
                        </td>

                        <td class="py-4 fw-bold">
                            #{{ $sale->id }}
                        </td>

                        <td class="py-4 fw-bold">
                            ₱{{ number_format($sale->total, 2) }}
                        </td>

                        <td class="py-4">
                            <span class="badge rounded-pill bg-success px-3 py-2">
                                Success
                            </span>
                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4" class="text-center py-5 text-muted">
                            No sales recorded yet.
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection