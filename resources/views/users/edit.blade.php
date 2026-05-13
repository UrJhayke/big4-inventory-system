<x-app-layout>
    <div class="p-6">

        <!-- HEADER -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">✏️ Edit User</h1>
        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 p-4 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-200 text-red-700 p-4 mb-4 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 max-w-xl">

            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- NAME -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Name</label>
                    <input type="text" name="name"
                        value="{{ old('name', $user->name) }}"
                        class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>

                <!-- EMAIL -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email"
                        value="{{ old('email', $user->email) }}"
                        class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>

                <!-- PASSWORD (OPTIONAL) -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Password <span class="text-gray-400">(leave blank to keep current)</span>
                    </label>
                    <input type="password" name="password"
                        class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <!-- ROLE -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Role</label>

                    <select name="role"
                        class="w-full border border-gray-300 rounded px-3 py-2"
                        {{ auth()->id() === $user->id ? 'disabled' : '' }}>

                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>
                            Staff
                        </option>
                    </select>

                    @if(auth()->id() === $user->id)
                        <p class="text-xs text-gray-400 mt-1">
                            You cannot change your own role.
                        </p>
                    @endif
                </div>

                <!-- BUTTONS -->
                <div class="flex justify-between">
                    <a href="{{ route('users.index') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                        Cancel
                    </a>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        Update User
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>