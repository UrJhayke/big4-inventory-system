<x-app-layout>
    <div class="p-6">
        <h1 class="h3 mb-4 text-gray-800">Add New User</h1>

        <div class="bg-white p-6 shadow-sm rounded-lg">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="block font-medium text-gray-700">Name</label>
                    <input type="text" name="name" class="w-full mt-1 border-gray-300 rounded-md shadow-sm" value="{{ old('name') }}" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-3">
                    <label class="block font-medium text-gray-700">Email Address</label>
                    <input type="email" name="email" class="w-full mt-1 border-gray-300 rounded-md shadow-sm" value="{{ old('email') }}" required>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-3">
                    <label class="block font-medium text-gray-700">Password</label>
                    <input type="password" name="password" class="w-full mt-1 border-gray-300 rounded-md shadow-sm" required>
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-3">
                    <label class="block font-medium text-gray-700">Role</label>
                    <select name="role" class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="Admin">Admin</option>
                        <option value="Staff">Staff</option>
                    </select>
                </div>

                <div class="mt-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Save User</button>
                    <a href="{{ route('users.index') }}" class="ml-4 text-gray-600 hover:text-gray-900">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>