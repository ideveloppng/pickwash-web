<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>PickWash Admin | Superuser</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <style> body { font-family: 'Inter', sans-serif; } .no-scrollbar::-webkit-scrollbar { display: none; } </style>
</head>
<body class="bg-[#F8FAFC] antialiased">
    <div class="flex min-h-screen">
        <!-- SIDEBAR -->
        <aside class="hidden lg:flex flex-col w-80 bg-white border-r border-gray-100 sticky top-0 h-screen p-8 shadow-sm">
            <div class="mb-12 flex items-center space-x-3">
                <div class="w-10 h-10 bg-[#1B85E7] rounded-xl flex items-center justify-center text-white text-2xl font-black shadow-lg">P</div>
                <div>
                    <h1 class="text-xl font-black text-gray-900 tracking-tighter">PickWash Admin</h1>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">Super Admin</p>
                </div>
            </div>

            <nav class="flex-1 space-y-2">
                @foreach([
                    'dashboard' => ['Dashboard', 'grid'],
                    'vendors' => ['Vendors', 'business'],
                    'users' => ['Users', 'people'],
                    'promos' => ['Promos', 'pricetag'],
                    'transactions' => ['Transactions', 'list'],
                    'support' => ['Support Hub', 'chatbubbles'] // ADDED SUPPORT TAB
                ] as $route => $data)
                <a href="{{ route('admin.'.$route) }}" class="flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('admin.'.$route) ? 'bg-blue-50 text-[#1B85E7]' : 'text-gray-400 hover:bg-gray-50' }}">
                    <ion-icon name="{{ $data[1] }}{{ request()->routeIs('admin.'.$route) ? '' : '-outline' }}" class="text-xl"></ion-icon>
                    <span class="font-black text-sm uppercase tracking-wide">{{ $data[0] }}</span>
                </a>
                @endforeach
            </nav>

            <div class="pt-8 border-t border-gray-50">
                <!-- SETTINGS TAB REMOVED AS REQUESTED -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-4 p-4 text-red-400 font-black text-sm uppercase tracking-widest hover:bg-red-50 rounded-2xl transition-colors">
                        <ion-icon name="log-out-outline" class="text-xl"></ion-icon>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 min-w-0 overflow-auto pb-32 lg:pb-8 relative">
            <header class="lg:hidden sticky top-0 z-50 bg-white/95 backdrop-blur-xl px-6 py-4 flex justify-between items-center border-b border-gray-100 shadow-sm">
                <div class="flex items-center space-x-3">
                    <button class="text-gray-800 text-3xl"><ion-icon name="menu-outline"></ion-icon></button>
                    <h1 class="text-lg font-black text-gray-900 tracking-tight">PickWash Admin</h1>
                </div>
                <div class="w-10 h-10 rounded-full bg-[#1B85E7] flex items-center justify-center text-white font-bold">AD</div>
            </header>

            {{ $slot }}
        </main>
    </div>
</body>
</html>