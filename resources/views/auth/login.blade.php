<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Quick Login Buttons for Demo -->
    <div class="mb-4 p-4 border rounded-md bg-gray-50 flex flex-col items-center">
        <span class="text-sm text-gray-600 mb-2 font-semibold">Demo: Quick Login Options</span>
        <div class="flex gap-2 w-full justify-center">
            <button type="button" onclick="quickLogin('admin@example.com', 'password')" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700 font-semibold shadow-sm transition">Login as Admin</button>
            <button type="button" onclick="quickLogin('manager@example.com', 'password')" class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 font-semibold shadow-sm transition">Login as Manager</button>
            <button type="button" onclick="quickLogin('user@example.com', 'password')" class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 font-semibold shadow-sm transition">Login as User</button>
        </div>
    </div>

    <script>
        function quickLogin(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
            document.querySelector('form').submit();
        }
    </script>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
