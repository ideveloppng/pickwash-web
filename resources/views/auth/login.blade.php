<x-guest-layout>
    <x-slot name="header">
        <div class="w-20 h-20 bg-[#1B85E7] rounded-full flex items-center justify-center text-white mb-4 shadow-xl shadow-blue-100">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2s-8 7.5-8 12c0 4.4 3.6 8 8 8s8-3.6 8-8c0-4.5-8-12-8-12z"/></svg>
        </div>
        <h1 class="text-3xl font-black text-[#0E68A8]">PickWash</h1>
        <p class="text-gray-500 font-medium mt-1">Your wardrobe, freshly reimagined.</p>
    </x-slot>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="name@example.com" 
                    class="block w-full pl-14 pr-4 py-5 bg-[#EBEBEB] border-none rounded-full focus:ring-2 focus:ring-[#1B85E7] transition">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div x-data="{ show: false }">
            <div class="flex justify-between items-center mb-2 px-1">
                <label class="text-sm font-bold text-gray-700">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#1B85E7]">Forgot Password?</a>
                @endif
            </div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </span>
                <input :type="show ? 'text' : 'password'" name="password" required placeholder="••••••••" 
                    class="block w-full pl-14 pr-14 py-5 bg-[#EBEBEB] border-none rounded-full focus:ring-2 focus:ring-[#1B85E7] transition">
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-5 flex items-center text-gray-400">
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 012.115-3.875m3.58-3.048A9.99 9.99 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21m-2.105-2.105l-3.9-3.9m-4.032 4.032l-1.097-1.1M9.88 9.88L4.621 4.621"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <button type="submit" class="w-full bg-[#1B85E7] text-white py-5 rounded-full font-bold text-lg shadow-xl shadow-blue-100 active:scale-95 transition-all">
            Login
        </button>
    </form>

    <x-slot name="footer">
        <p class="text-gray-600 font-medium">Don't have an account? <a href="{{ route('register') }}" class="text-[#1B85E7] font-extrabold">Create an Account</a></p>
    </x-slot>
</x-guest-layout>