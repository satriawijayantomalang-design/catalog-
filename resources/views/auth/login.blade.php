<x-guest-layout>
    <div class="flex flex-col items-center mb-8">
        <div class="w-12 h-12 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg mb-3">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800 tracking-tight">InventoriKu</h2>
        <h1 class="text-3xl font-extrabold text-gray-900 mt-6">Log in to your account</h1>
        <p class="text-gray-500 mt-2">Enter your email and password below to log in</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="w-full max-w-md">
        @csrf

        <div class="mb-5">
            <label for="email" class="block font-bold text-sm text-gray-700 mb-2">Email address</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="email@example.com"
                class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-5">
            <div class="flex justify-between mb-2">
                <label for="password" class="block font-bold text-sm text-gray-700">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-sm font-bold text-indigo-600 hover:text-indigo-500" href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required placeholder="Password"
                class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mb-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm font-bold text-gray-600">Remember me</span>
            </label>
        </div>

        <div class="mb-8">
            <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-lg hover:bg-indigo-700 transition shadow-lg">
                Log in
            </button>
        </div>

        <div class="text-center text-sm font-bold text-gray-500">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-500">Sign up</a>
        </div>
    </form>
</x-guest-layout>