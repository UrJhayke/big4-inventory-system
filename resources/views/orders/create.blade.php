@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="fw-bold text-dark mb-1" style="font-size: 55px;">
                🧾 Create New Order
            </h1>
            <p class="text-muted mb-0 fs-5">
                Fill in the details to create a new order
            </p>
        </div>

        <a href="{{ route('orders.index') }}"
           class="btn btn-light border shadow-sm rounded-4 px-4 py-3 fw-semibold">
            ← Back
        </a>
    </div>

    <!-- ERROR ALERT -->
    @if ($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm border-0 mb-4">
            <strong>⚠ Please fix the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM CARD -->
    <div class="card border-0 shadow-lg rounded-5">
        <div class="card-body p-5">

            <style>
                .form-spacing{
                    margin-bottom: 24px;
                }

                .custom-input{
                    height: 58px;
                    border-radius: 18px;
                    padding: 12px 18px;
                    font-size: 17px;
                }

                .custom-label{
                    font-weight: 600;
                    margin-bottom: 10px;
                    color: #1e293b;
                    font-size: 16px;
                }

                .save-btn{
                    background: linear-gradient(135deg, #9333ea, #7c3aed);
                    border: none;
                    border-radius: 16px;
                    padding: 14px 30px;
                    font-weight: 600;
                    color: white;
                    transition: 0.3s ease;
                }

                .save-btn:hover{
                    transform: translateY(-2px);
                    box-shadow: 0 10px 20px rgba(124,58,237,0.25);
                }

                .cancel-btn{
                    border-radius: 16px;
                    padding: 14px 26px;
                    font-weight: 600;
                }
            </style>

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf

                <div class="row">

                    <!-- PRODUCT -->
                    <div class="col-md-6 form-spacing">
                        <label class="custom-label">Select Product</label>

                        <select name="product_id"
                                id="product"
                                class="form-select custom-input shadow-sm border @error('product_id') is-invalid @enderror"
                                required>

                            <option value="">-- Choose a Product --</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-price="{{ $product->price }}">
                                    {{ $product->name }}
                                    (₱{{ number_format($product->price,2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- QUANTITY -->
                    <div class="col-md-6 form-spacing">
                        <label class="custom-label">Quantity</label>

                        <input type="number"
                               name="quantity"
                               id="quantity"
                               value="1"
                               min="1"
                               required
                               class="form-control custom-input shadow-sm border @error('quantity') is-invalid @enderror">
                    </div>

                    <!-- CUSTOMER -->
                    <!-- CUSTOMER -->
<div class="col-md-6 form-spacing">
    <label class="custom-label">Customer Name</label>

    <input type="text"
           name="customer"
           id="customer"
           value="{{ old('customer') }}"
           placeholder="Enter customer name"
           autocomplete="off"
           required
           class="form-control custom-input shadow-sm border @error('customer') is-invalid @enderror">

    @error('customer')
        <div class="text-danger mt-2 small">
            {{ $message }}
        </div>
    @enderror
</div>
                    <!-- TOTAL -->
                    <div class="col-md-6 form-spacing">
                        <label class="custom-label">Total Amount</label>

                        <input type="number"
                               name="total"
                               id="total"
                               step="0.01"
                               readonly
                               value="0.00"
                               class="form-control custom-input shadow-sm border bg-light">
                    </div>

                    <!-- STATUS -->
                    <div class="col-md-6 form-spacing">
                        <label class="custom-label">Status</label>

                        <select name="status"
                                class="form-select custom-input shadow-sm border">

                            <option value="Pending">Pending</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>

                </div>

                <!-- BUTTONS -->
                <div class="d-flex gap-3 mt-4">

                    <a href="{{ route('orders.index') }}"
                       class="btn btn-light border shadow-sm cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="save-btn shadow">
                        💾 Save Order
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<!-- AUTO TOTAL SCRIPT -->
<script>
    const productSelect = document.getElementById('product');
    const quantityInput = document.getElementById('quantity');
    const totalInput = document.getElementById('total');

    function calculateTotal() {

        const selected = productSelect.options[productSelect.selectedIndex];

        const price = selected.getAttribute('data-price');

        const qty = quantityInput.value;

        if (price && qty) {
            totalInput.value = (price * qty).toFixed(2);
        } else {
            totalInput.value = "0.00";
        }
    }

    productSelect.addEventListener('change', calculateTotal);

    quantityInput.addEventListener('input', calculateTotal);
</script>

@endsection