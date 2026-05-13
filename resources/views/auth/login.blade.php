<x-guest-layout>

<div class="flex items-center justify-center min-h-screen bg-gray-100">

    <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg">

        <!-- Title -->
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            🔐 Login to Inventory System
        </h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-green-600" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email"
                    class="block mt-1 w-full rounded-lg"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password"
                    class="block mt-1 w-full rounded-lg"
                    type="password"
                    name="password"
                    required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember -->
            <div class="flex items-center justify-between mt-4 text-sm">

                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="mr-2 rounded">
                    Remember me
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-blue-600 hover:underline">
                        Forgot?
                    </a>
                @endif

            </div>

            <!-- Buttons -->
            <div class="mt-6 space-y-3">

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-semibold transition">
                    Login
                </button>

                <a href="{{ route('register') }}"
                   class="block text-center text-sm text-gray-600 hover:underline">
                    Don’t have an account? Register
                </a>

            </div>

        </form>

    </div>

</div>

</x-guest-layout>