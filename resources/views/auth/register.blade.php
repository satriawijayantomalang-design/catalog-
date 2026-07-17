<x-guest-layout>
    <div class="flex flex-col items-center mb-8">
        <div class="w-12 h-12 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg mb-3">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800 tracking-tight text-center">InventoriKu</h2>
        <h1 class="text-3xl font-extrabold text-gray-900 mt-6 text-center">Create your account</h1>
        <p class="text-gray-500 mt-2">Enter your details to register as a new member</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="w-full max-w-md">
        @csrf

        <div class="mb-5">
            <label for="name" class="block font-bold text-sm text-gray-700 mb-2">Full Name</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus placeholder="John Doe"
                class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mb-5">
            <label for="email" class="block font-bold text-sm text-gray-700 mb-2">Email address</label>
            <input id="email" type="email" name="email" :value="old('email')" required placeholder="email@example.com"
                class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-5">
            <label for="password" class="block font-bold text-sm text-gray-700 mb-2">Password</label>
            <input id="password" type="password" name="password" required placeholder="Min. 8 characters"
                class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-8">
            <label for="password_confirmation" class="block font-bold text-sm text-gray-700 mb-2">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Repeat your password"
                class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mb-8">
            <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-lg hover:bg-indigo-700 transition shadow-lg text-center">
                Register Now
            </button>
        </div>

        <div class="text-center text-sm font-bold text-gray-500">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-500">Log in</a>
        </div>
    </form>
</x-guest-layout>