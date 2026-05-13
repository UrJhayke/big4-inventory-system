@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Add New Category</h1>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>

    @include('partials.form', [
        'route' => route('categories.store'),
        'fields' => [
            'name' => 'Category Name',
            'products_count' => 'Products Count'
        ]
    ])
</div>
@endsection