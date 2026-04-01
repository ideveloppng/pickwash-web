<x-guest-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 mb-6">
            <div class="w-8 h-8 bg-[#1B85E7] rounded-md flex items-center justify-center text-white">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-6 18c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4z"/></svg>
            </div>
            <span class="text-2xl font-black text-[#0E68A8]">PickWash</span>
        </div>
        <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Join the Fresh Side</h2>
        <p class="text-gray-500 text-center text-sm px-4">Experience the luxury of professional garment care delivered to your door.</p>
    </x-slot>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1.5">Full Name</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </span>
                <input id="name" type="text" name="name" :value="old('name')" required autofocus placeholder="John Doe" 
                    class="block w-full pl-12 pr-4 py-4 bg-[#EBEBEB] border-none rounded-xl focus:ring-2 focus:ring-[#1B85E7] transition">
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1.5">Email Address</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <input id="email" type="email" name="email" :value="old('email')" required placeholder="hello@example.com" 
                    class="block w-full pl-12 pr-4 py-4 bg-[#EBEBEB] border-none rounded-xl focus:ring-2 focus:ring-[#1B85E7] transition">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Phone Number (RESTORED) -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1.5">Phone Number</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </span>
                <input id="phone" type="text" name="phone" :value="old('phone')" required placeholder="0801 234 5678" 
                    class="block w-full pl-12 pr-4 py-4 bg-[#EBEBEB] border-none rounded-xl focus:ring-2 focus:ring-[#1B85E7] transition">
            </div>
            <x-input-error :messages="$errors->get('phone')" class="mt-1" />
        </div>

        <!-- Password -->
        <div x-data="{ show: false }">
            <label class="block text-sm font-bold text-gray-700 mb-1.5">Password</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </span>
                <input :type="show ? 'text' : 'password'" name="password" required placeholder="••••••••" 
                    class="block w-full pl-12 pr-12 py-4 bg-[#EBEBEB] border-none rounded-xl focus:ring-2 focus:ring-[#1B85E7] transition">
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400">
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </button>
            </div>
        </div>

        <!-- Confirm Password -->
        <div x-data="{ show: false }">
            <label class="block text-sm font-bold text-gray-700 mb-1.5">Confirm Password</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </span>
                <input :type="show ? 'text' : 'password'" name="password_confirmation" required placeholder="••••••••" 
                    class="block w-full pl-12 pr-12 py-4 bg-[#EBEBEB] border-none rounded-xl focus:ring-2 focus:ring-[#1B85E7] transition">
            </div>
        </div>

        <!-- Agreement -->
        <div class="flex items-start space-x-3 py-1">
            <input id="terms" type="checkbox" name="terms" required class="w-5 h-5 rounded-full border-gray-300 text-[#1B85E7] focus:ring-[#1B85E7] mt-0.5">
            <label for="terms" class="text-[11px] text-gray-600 leading-tight">
                I agree to the <a href="#" class="text-[#1B85E7] font-bold">Terms & Conditions</a> and <a href="#" class="text-[#1B85E7] font-bold">Privacy Policy</a>
            </label>
        </div>

        <button type="submit" class="w-full bg-[#1B85E7] text-white py-5 rounded-xl font-bold text-lg shadow-lg active:scale-95 transition-all flex items-center justify-center">
            Register <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </form>

    <x-slot name="footer">
        <p class="text-gray-600 font-medium">Already have an account? <a href="{{ route('login') }}" class="text-[#1B85E7] font-extrabold">Login</a></p>
    </x-slot>
</x-guest-layout>