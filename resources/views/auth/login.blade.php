<x-guest-layout>
        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img src="{{ asset('image/image.png') }}" alt="Logo" class="h-16 w-auto">
        </div>   

        <!-- Title -->
        <h2 class="text-2xl font-semibold text-center text-gray-800 mb-0 animate-fade-in-up leading-snug">
            Selamat Datang
        </h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 w-full max-w-md" :status="session('status')" />

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}" class="w-full max-w-md space-y-4 bg-white p-5 rounded-xl shadow-sm">
            @csrf

            <!-- Email -->
            <div class="space-y-1">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input
                    id="email"
                    class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <!-- Password -->
            <div class="space-y-1">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input
                    id="password"
                    class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg"
                    type="password"
                    name="password"
                    required
                />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <!-- Remember + Forgot -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox"
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        name="remember"
                    />
                    <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-indigo-600 hover:underline" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <!-- Button Login -->
            <x-primary-button class="w-full py-2 text-sm transition-transform hover:scale-[1.02]">
                {{ __('Log in') }}
            </x-primary-button>
        </form>

        <!-- Divider -->
        <div class="flex items-center w-full max-w-md my-4">
            <hr class="flex-1 border-gray-300" />
            <span class="px-3 text-gray-400 text-sm">atau</span>
            <hr class="flex-1 border-gray-300" />
        </div>

        <!-- Login Google -->
        <a href="{{ route('auth.google') }}"
           class="w-full max-w-md inline-flex items-center justify-center py-2 rounded-lg bg-white border border-gray-300 shadow-sm transition-transform hover:scale-[1.02]">
            <svg class="w-5 h-5 mr-2" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg">
                <path d="M533.5 278.4c0-18.5-1.5-36.4-4.3-53.7H272v101.7h146.9c-6.4 34.5-25.2 63.7-53.8 83.5v69.1h87c51.1-47.1 80.4-116.3 80.4-200.6z" fill="#4285F4"/>
                <path d="M272 544.3c72.4 0 133.3-23.9 177.8-64.9l-87-69.1c-24.2 16.2-55.1 25.8-90.8 25.8-69.7 0-128.9-47.1-150-110.2H32v69.4C76.6 485.3 167.4 544.3 272 544.3z" fill="#34A853"/>
                <path d="M122 324.8c-5.2-15.7-8.2-32.5-8.2-49.8s3-34.1 8.2-49.8V155.8H32C11.4 195.1 0 237.7 0 272s11.4 76.9 32 116.2l90-63.4z" fill="#FBBC05"/>
                <path d="M272 107.3c37.3 0 70.8 12.8 97.1 37.9l72.9-72.9C405.3 32.6 344.4 0 272 0 167.4 0 76.6 59 32 155.8l90 69.4c21.1-63.1 80.3-110.2 150-110.2z" fill="#EA4335"/>
            </svg>
            <span class="font-medium text-gray-700">Login dengan Google</span>
        </a>

        <!-- Register Link -->
        <p class="text-center mt-5 text-gray-600 animate-fade-in-up leading-snug text-sm">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-indigo-600 font-medium hover:underline">Daftar</a>
        </p>
  
</x-guest-layout>
