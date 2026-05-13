@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-5">

        <div class="flex items-center gap-3">
            <div class="text-3xl">📂</div>

            <h1 class="text-2xl font-bold text-slate-900">
                Categories
            </h1>
        </div>

        <!-- ADD BUTTON -->
        <a href="{{ route('categories.create') }}"
           class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-5 py-2 rounded-xl shadow transition text-sm">
            + Add New Category
        </a>
    </div>


    <!-- SUCCESS -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-2 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif


    <!-- SEARCH -->
    <div class="mb-5">
        <input type="text"
               id="searchInput"
               placeholder="Search categories..."
               class="w-full md:w-[350px] border border-gray-300 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
    </div>


    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b">

                    <tr class="text-left text-gray-700 text-sm">

                        <th class="px-6 py-4 font-bold">ID</th>

                        <th class="px-6 py-4 font-bold">
                            CATEGORY NAME
                        </th>

                        <th class="px-6 py-4 font-bold">
                            PRODUCTS COUNT
                        </th>

                        <th class="px-6 py-4 font-bold text-center">
                            ACTIONS
                        </th>

                    </tr>

                </thead>

                <tbody id="categoryTable">

                    @forelse($categories as $category)

                    <tr class="border-b hover:bg-gray-50 transition text-sm">

                        <!-- ID -->
                        <td class="px-6 py-4 text-slate-800">
                            {{ $category->id }}
                        </td>

                        <!-- NAME -->
                        <td class="px-6 py-4 font-semibold text-slate-900">
                            {{ $category->name }}
                        </td>

                        <!-- COUNT -->
                        <td class="px-6 py-4">

                            <span class="bg-blue-100 text-blue-700 font-bold px-3 py-1 rounded-xl text-xs">
                                {{ $category->products_count }}
                            </span>

                        </td>

                        <!-- ACTIONS -->
                        <td class="px-6 py-4">

                            <div class="flex justify-center gap-2">

                                <!-- EDIT -->
                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white font-semibold px-4 py-2 rounded-lg transition text-xs">
                                    Edit
                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      id="delete-form-{{ $category->id }}">

                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                            onclick="confirmDelete('{{ $category->id }}')"
                                            class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg transition text-xs">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-10 text-gray-500 text-sm">

                            No categories found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- SWEET ALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    function confirmDelete(id) {

        Swal.fire({
            title: 'Delete Category?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it'
        }).then((result) => {

            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }

        });
    }


    // SEARCH
    document.getElementById('searchInput').addEventListener('keyup', function() {

        let value = this.value.toLowerCase();

        let rows = document.querySelectorAll('#categoryTable tr');

        rows.forEach(row => {

            row.style.display =
                row.innerText.toLowerCase().includes(value)
                ? ''
                : 'none';

        });

    });

</script>

@endsection