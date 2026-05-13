@extends('layouts.app')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">👤 User Management</h1>

        <a href="{{ route('users.create') }}"
           class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded text-sm shadow">
            + Add New User
        </a>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 p-4 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if(session('error'))
        <div class="bg-red-100 border border-red-200 text-red-700 p-4 mb-4 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

        <table class="w-full text-left text-sm text-gray-600">

            <!-- TABLE HEAD -->
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr class="text-xs font-bold text-gray-500 uppercase">
                    <th class="px-6 py-4">ID</th>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4">Registered</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>

            <!-- TABLE BODY -->
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4 text-gray-500">
                            {{ $user->id }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-gray-800">
                            {{ $user->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $user->email }}
                        </td>

                        <!-- ROLE -->
                        <td class="px-6 py-4">
                            @if($user->role === 'admin')
                                <span class="px-2 py-1 text-xs font-bold text-red-700 bg-red-100 rounded-full">
                                    Admin
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-bold text-green-700 bg-green-100 rounded-full">
                                    Staff
                                </span>
                            @endif
                        </td>

                        <!-- DATE -->
                        <td class="px-6 py-4 text-gray-500">
                            {{ $user->created_at ? $user->created_at->format('M d, Y') : '-' }}
                        </td>

                        <!-- ACTIONS -->
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-3">

                                <!-- EDIT BUTTON -->
                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs">
                                    Edit
                                </a>

                                <!-- DELETE (prevent deleting yourself) -->
                                @if(auth()->id() !== $user->id)
                                <form action="{{ route('users.destroy', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                        Delete
                                    </button>
                                </form>
                                @endif

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection