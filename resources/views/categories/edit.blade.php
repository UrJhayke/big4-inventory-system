@extends('layouts.app')

@section('content')

<div class="container-fluid p-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div class="d-flex align-items-center gap-3">

            <div style="
                width: 60px;
                height: 60px;
                background: #FEF3C7;
                border-radius: 18px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 28px;
            ">
                📂
            </div>

            <div>
                <h1 class="fw-bold mb-1" style="
                    font-size: 42px;
                    color: #111827;
                ">
                    Categories
                </h1>

                <p class="text-muted mb-0" style="
                    font-size: 18px;
                ">
                    Edit and update category information
                </p>
            </div>

        </div>

    </div>

    {{-- CARD --}}
    <div class="card border-0 shadow-sm rounded-5 p-5" style="
        background: white;
    ">

        {{-- ERROR ALERT --}}
        @if ($errors->any())
            <div class="alert alert-danger rounded-4 mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM --}}
        <form action="{{ route('categories.update', $category->id) }}" method="POST">

            @csrf
            @method('PUT')

            {{-- CATEGORY NAME --}}
            <div class="mb-4">

                <label class="fw-bold mb-3 d-block" style="
                    font-size: 18px;
                    color: #374151;
                ">
                    Category Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    class="form-control border-0 shadow-sm rounded-4"
                    placeholder="Enter category name"
                    required
                    style="
                        height: 65px;
                        font-size: 18px;
                        background: #F9FAFB;
                        padding-left: 20px;
                    "
                >

            </div>

            {{-- BUTTONS --}}
            <div class="d-flex gap-3 mt-5">

                <button
                    type="submit"
                    class="btn text-white fw-bold rounded-4 shadow-sm"
                    style="
                        background: linear-gradient(135deg, #A855F7, #7C3AED);
                        border: none;
                        height: 55px;
                        padding: 0 30px;
                        font-size: 16px;
                    "
                >
                    Update Category
                </button>

                <a
                    href="{{ route('categories.index') }}"
                    class="btn fw-bold rounded-4"
                    style="
                        background: #E5E7EB;
                        color: #374151;
                        height: 55px;
                        padding: 0 30px;
                        font-size: 16px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        text-decoration: none;
                    "
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection