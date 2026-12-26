<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Top Branding Bar -->
    <div class="border-b border-[#CBD5E1] bg-[#0F172A] height-14">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between height-full">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <svg class="text-[00A8E8] opacity-80" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 1C5.94 1 1 5.94 1 12s4.94 11 11 11 11-4.94 11-11S18.06 1 12 1zm0 2C7.01 2 2 7.01 2 12s5.01 10 11 10-5.99-10-11-10S2 9.01 2 12zM4.98 17L7 20.02L15 6.95L17 8.96L13.99 15.97L4.98 17zM15 13L13.99 15.97L7 20.02L5 16.96L3.01 12L5 7.04L7 3.98L13.99 9.95L15 13z"/>
                </svg>
                <span class="text-xl font-bold text-[#F8FAFC]">APERTURE LABORATORIES</span>
            </a>
            <div class="text-right">
                <span class="text-xs text-slate-400/60">
                    MARITIME ASSET & MAINTENANCE DIVISION
                </span>
            </div>
        </div>
    </div>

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
