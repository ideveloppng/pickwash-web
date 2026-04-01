<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PickWash</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <style> [x-cloak] { display: none !important; } body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#F8FAFC] antialiased">
    <div class="min-h-screen">
        <main class="pb-32">
            {{ $slot }}
        </main>

        <nav class="fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur-xl border-t border-white/20 px-4 py-4 flex justify-around items-center z-50 rounded-t-[40px] shadow-2xl">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center flex-1">
                <div class="px-5 py-2 rounded-2xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-[#E3F2FD] text-[#1B85E7]' : 'text-gray-400' }}">
                    <ion-icon name="{{ request()->routeIs('dashboard') ? 'home' : 'home-outline' }}" class="text-2xl"></ion-icon>
                </div>
                <span class="text-[10px] mt-1.5 font-bold {{ request()->routeIs('dashboard') ? 'text-[#1B85E7]' : 'text-gray-400' }}">Home</span>
            </a>

            <a href="{{ route('customer.orders') }}" class="flex flex-col items-center flex-1">
                <div class="px-5 py-2 rounded-2xl transition-all duration-300 {{ request()->routeIs('customer.orders') ? 'bg-[#E3F2FD] text-[#1B85E7]' : 'text-gray-400' }}">
                    <ion-icon name="{{ request()->routeIs('customer.orders') ? 'receipt' : 'receipt-outline' }}" class="text-2xl"></ion-icon>
                </div>
                <span class="text-[10px] mt-1.5 font-bold {{ request()->routeIs('customer.orders') ? 'text-[#1B85E7]' : 'text-gray-400' }}">Orders</span>
            </a>

            <a href="{{ route('support') }}" class="flex flex-col items-center flex-1">
                <div class="px-5 py-2 rounded-2xl transition-all duration-300 {{ request()->routeIs('support') ? 'bg-[#E3F2FD] text-[#1B85E7]' : 'text-gray-400' }}">
                    <ion-icon name="{{ request()->routeIs('support') ? 'chatbubbles' : 'chatbubbles-outline' }}" class="text-2xl"></ion-icon>
                </div>
                <span class="text-[10px] mt-1.5 font-bold {{ request()->routeIs('support') ? 'text-[#1B85E7]' : 'text-gray-400' }}">Support</span>
            </a>

            <a href="{{ route('account.edit') }}" class="flex flex-col items-center flex-1">
                <div class="px-5 py-2 rounded-2xl transition-all duration-300 {{ request()->routeIs('account.edit') ? 'bg-[#E3F2FD] text-[#1B85E7]' : 'text-gray-400' }}">
                    <ion-icon name="{{ request()->routeIs('account.edit') ? 'person' : 'person-outline' }}" class="text-2xl"></ion-icon>
                </div>
                <span class="text-[10px] mt-1.5 font-bold {{ request()->routeIs('account.edit') ? 'text-[#1B85E7]' : 'text-gray-400' }}">Account</span>
            </a>
        </nav>
    </div>
</body>
</html>