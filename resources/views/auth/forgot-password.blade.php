<x-guest-layout>
    <x-slot name="header">
        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-[#1B85E7] mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <h2 class="text-2xl font-black text-gray-900">Forgot Password?</h2>
        <p class="text-gray-500 text-sm text-center mt-2 px-6">No worries, it happens. Enter your email and we'll send you a link to reset it.</p>
    </x-slot>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                class="block w-full px-5 py-4 bg-[#EBEBEB] border-none rounded-xl focus:ring-2 focus:ring-[#1B85E7]">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <button type="submit" class="w-full bg-[#1B85E7] text-white py-5 rounded-xl font-bold active:scale-95 transition-all">
            Send Reset Link
        </button>
    </form>

    <x-slot name="footer">
        <a href="{{ route('login') }}" class="text-[#1B85E7] font-bold">Back to Login</a>
    </x-slot>
</x-guest-layout>