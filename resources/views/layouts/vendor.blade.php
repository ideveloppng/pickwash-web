<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>Vendor Portal | PickWash</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style> 
        [x-cloak] { display: none !important; } 
        body { font-family: 'Inter', sans-serif; }
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#F8FAFC] antialiased">
    <div class="flex min-h-screen">
        <!-- DESKTOP SIDEBAR -->
        <aside class="hidden lg:flex flex-col w-80 bg-gradient-to-b from-white via-blue-50/30 to-indigo-50/20 border-r border-gray-100/50 sticky top-0 h-screen shadow-xl shadow-blue-500/5 backdrop-blur-sm">
            <!-- HEADER SECTION -->
            <div class="p-8 pb-12">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25">
                        <ion-icon name="business" class="text-2xl text-white"></ion-icon>
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-gray-900 tracking-tight">PickWash</h1>
                        <p class="text-xs font-bold text-blue-600 uppercase tracking-widest">Vendor Portal</p>
                    </div>
                </div>

                <!-- Welcome Message -->
                <div class="bg-gradient-to-r from-blue-500/10 to-indigo-500/10 rounded-2xl p-4 border border-blue-100/50">
                    <p class="text-sm font-medium text-gray-700">Welcome back, <span class="font-bold text-blue-700">{{ auth()->user()->vendor->name ?? 'Vendor' }}</span></p>
                    <p class="text-xs text-gray-500 mt-1">Ready to serve your customers</p>
                </div>
            </div>

            <!-- NAVIGATION SECTION -->
            <nav class="flex-1 px-6 space-y-3">
                <div class="mb-8">
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4 px-2">Main Menu</h3>
                    <div class="space-y-2">
                        <a href="{{ route('vendor.dashboard') }}" class="group flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('vendor.dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg shadow-blue-500/25' : 'text-gray-600 hover:bg-white hover:shadow-lg hover:shadow-gray-200/50 hover:scale-105' }}">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ request()->routeIs('vendor.dashboard') ? 'bg-white/20' : 'bg-blue-50 group-hover:bg-blue-100' }} transition-colors">
                                <ion-icon name="grid" class="text-xl {{ request()->routeIs('vendor.dashboard') ? 'text-white' : 'text-blue-600' }}"></ion-icon>
                            </div>
                            <div>
                                <span class="font-bold text-sm">Dashboard</span>
                                <p class="text-xs {{ request()->routeIs('vendor.dashboard') ? 'text-blue-100' : 'text-gray-400' }} font-medium">Overview & Analytics</p>
                            </div>
                        </a>

                        <a href="{{ route('vendor.orders') }}" class="group flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('vendor.orders') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg shadow-blue-500/25' : 'text-gray-600 hover:bg-white hover:shadow-lg hover:shadow-gray-200/50 hover:scale-105' }}">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ request()->routeIs('vendor.orders') ? 'bg-white/20' : 'bg-purple-50 group-hover:bg-purple-100' }} transition-colors">
                                <ion-icon name="bag-handle" class="text-xl {{ request()->routeIs('vendor.orders') ? 'text-white' : 'text-purple-600' }}"></ion-icon>
                            </div>
                            <div>
                                <span class="font-bold text-sm">Orders</span>
                                <p class="text-xs {{ request()->routeIs('vendor.orders') ? 'text-blue-100' : 'text-gray-400' }} font-medium">Manage Orders</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4 px-2">Business</h3>
                    <div class="space-y-2">
                        <a href="{{ route('vendor.settings') }}" class="group flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('vendor.settings') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg shadow-blue-500/25' : 'text-gray-600 hover:bg-white hover:shadow-lg hover:shadow-gray-200/50 hover:scale-105' }}">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ request()->routeIs('vendor.settings') ? 'bg-white/20' : 'bg-green-50 group-hover:bg-green-100' }} transition-colors">
                                <ion-icon name="settings" class="text-xl {{ request()->routeIs('vendor.settings') ? 'text-white' : 'text-green-600' }}"></ion-icon>
                            </div>
                            <div>
                                <span class="font-bold text-sm">Store Settings</span>
                                <p class="text-xs {{ request()->routeIs('vendor.settings') ? 'text-blue-100' : 'text-gray-400' }} font-medium">Configure Store</p>
                            </div>
                        </a>

                        <a href="{{ route('vendor.financials') }}" class="group flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('vendor.financials') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg shadow-blue-500/25' : 'text-gray-600 hover:bg-white hover:shadow-lg hover:shadow-gray-200/50 hover:scale-105' }}">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ request()->routeIs('vendor.financials') ? 'bg-white/20' : 'bg-orange-50 group-hover:bg-orange-100' }} transition-colors">
                                <ion-icon name="wallet" class="text-xl {{ request()->routeIs('vendor.financials') ? 'text-white' : 'text-orange-600' }}"></ion-icon>
                            </div>
                            <div>
                                <span class="font-bold text-sm">Financials</span>
                                <p class="text-xs {{ request()->routeIs('vendor.financials') ? 'text-blue-100' : 'text-gray-400' }} font-medium">Revenue & Payouts</p>
                            </div>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- BOTTOM SECTION -->
            <div class="p-6 border-t border-gray-100/50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full group flex items-center space-x-4 p-4 rounded-2xl text-red-500 hover:bg-red-50 hover:text-red-600 transition-all duration-300 hover:shadow-lg hover:shadow-red-100/50 hover:scale-105">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-red-50 group-hover:bg-red-100 transition-colors">
                            <ion-icon name="log-out" class="text-xl"></ion-icon>
                        </div>
                        <div>
                            <span class="font-bold text-sm">Sign Out</span>
                            <p class="text-xs text-red-400 group-hover:text-red-500 font-medium">Secure logout</p>
                        </div>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <!-- FIX: Removed overflow-auto to allow sticky header to work with window scroll -->
        <main class="flex-1 min-w-0 pb-32 lg:pb-8 relative">
            
            <!-- STICKY MOBILE HEADER (Fixed Store Name + Bell + Logout) -->
            <header class="lg:hidden sticky top-0 z-50 bg-white/95 backdrop-blur-xl px-6 py-5 flex justify-between items-center shadow-md border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/20">
                        {{ substr(auth()->user()->vendor->name ?? 'P', 0, 1) }}
                    </div>
                    <div>
                        <h1 class="text-lg font-black text-gray-900 tracking-tight leading-none">
                            {{ auth()->user()->vendor->name ?? 'PickWash Vendor' }}
                        </h1>
                        <p class="text-[9px] font-bold text-blue-600 uppercase tracking-widest mt-1">Live Store</p>
                    </div>
                </div>
                <div class="flex items-center space-x-1">
                    <!-- Notifications -->
                    <button class="relative text-gray-400 text-2xl active:scale-90 transition-all p-2 rounded-full hover:bg-gray-50">
                        <ion-icon name="notifications-outline"></ion-icon>
                        <span class="absolute top-2.5 right-2.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
                    </button>
                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-400 text-2xl active:scale-90 transition-all p-2 rounded-full hover:bg-red-50">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </button>
                    </form>
                </div>
            </header>

            {{ $slot }}
        </main>

        <!-- MOBILE BOTTOM NAV -->
        <nav class="lg:hidden fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-2xl border-t border-gray-200/50 px-4 py-3 flex justify-around items-center z-50 shadow-2xl">
            <!-- Dashboard -->
            <a href="{{ route('vendor.dashboard') }}" class="flex flex-col items-center group relative">
                <div class="relative p-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('vendor.dashboard') ? 'bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-lg shadow-blue-500/25' : 'text-gray-400 hover:bg-gray-100 hover:text-blue-500' }}">
                    <ion-icon name="grid" class="text-xl"></ion-icon>
                </div>
                <span class="text-[10px] mt-1 font-bold transition-colors {{ request()->routeIs('vendor.dashboard') ? 'text-blue-600' : 'text-gray-400' }}">Home</span>
            </a>

            <!-- Orders -->
            <a href="{{ route('vendor.orders') }}" class="flex flex-col items-center group relative">
                <div class="relative p-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('vendor.orders') ? 'bg-gradient-to-br from-purple-500 to-purple-600 text-white shadow-lg shadow-purple-500/25' : 'text-gray-400 hover:bg-gray-100 hover:text-purple-500' }}">
                    <ion-icon name="bag-handle" class="text-xl"></ion-icon>
                </div>
                <span class="text-[10px] mt-1 font-bold transition-colors {{ request()->routeIs('vendor.orders') ? 'text-purple-600' : 'text-gray-400' }}">Orders</span>
            </a>

            <!-- Financials -->
            <a href="{{ route('vendor.financials') }}" class="flex flex-col items-center group relative">
                <div class="relative p-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('vendor.financials') ? 'bg-gradient-to-br from-green-500 to-green-600 text-white shadow-lg shadow-green-500/25' : 'text-gray-400 hover:bg-gray-100 hover:text-green-500' }}">
                    <ion-icon name="wallet" class="text-xl"></ion-icon>
                </div>
                <span class="text-[10px] mt-1 font-bold transition-colors {{ request()->routeIs('vendor.financials') ? 'text-green-600' : 'text-gray-400' }}">Money</span>
            </a>

            <!-- Settings -->
            <a href="{{ route('vendor.settings') }}" class="flex flex-col items-center group relative">
                <div class="relative p-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('vendor.settings') ? 'bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-lg shadow-orange-500/25' : 'text-gray-400 hover:bg-gray-100 hover:text-orange-500' }}">
                    <ion-icon name="settings" class="text-xl"></ion-icon>
                </div>
                <span class="text-[10px] mt-1 font-bold transition-colors {{ request()->routeIs('vendor.settings') ? 'text-orange-600' : 'text-gray-400' }}">Settings</span>
            </a>
        </nav>
    </div>
</body>
</html>