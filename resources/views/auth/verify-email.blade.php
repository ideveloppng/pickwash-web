<x-guest-layout>
    <x-slot name="header">
        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center text-[#1B85E7] mb-4">
            <svg class="w-8 h-8 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <h2 class="text-2xl font-black text-gray-900">Verify Email</h2>
        <p class="text-gray-500 text-sm text-center mt-2">Thanks for signing up! Please verify your email by clicking the link we just sent you.</p>
    </x-slot>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-bold text-sm text-green-600 text-center">
            A new verification link has been sent!
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full bg-[#1B85E7] text-white py-4 rounded-xl font-bold active:scale-95 transition">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-gray-400 font-bold hover:text-red-500 transition">
                Log Out
            </button>
        </form>
    </div>
</x-guest-layout>