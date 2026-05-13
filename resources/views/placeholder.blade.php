@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ $title }}</h1>
        <button class="btn btn-primary" onclick="showAction('Add New', '{{ $title }}')">+ Add New</button>
    </div>

    <div class="card p-4 shadow-sm">
        <table class="table table-hover">
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th>{{ $header }}</th>
                    @endforeach
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="showAction('Edit', '{{ $title }}')">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="confirmDelete('{{ $title }}')">Delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Updated to use the module title dynamically
    function showAction(action, module) {
        Swal.fire({
            title: action + " " + module,
            text: "This opens the form to process data for " + module + ".",
            icon: "info",
            confirmButtonColor: "#8e44ad",
            confirmButtonText: "Got it"
        });
    }

    // Updated to ask for confirmation based on the specific module
    function confirmDelete(module) {
        Swal.fire({
            title: 'Delete from ' + module + '?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire('Deleted!', 'The record has been removed.', 'success');
            }
        });
    }
</script>
@endsection
