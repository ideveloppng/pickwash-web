<x-app-layout>
    <!-- GLOBAL DASHBOARD STATE -->
    <div x-data="{ 
        showToast: false, 
        toastMsg: '',
        claimPromo(code) {
            // 1. Copy to Clipboard
            navigator.clipboard.writeText(code);
            // 2. Save to LocalStorage for Checkout
            localStorage.setItem('pickwash_claimed_promo', code);
            // 3. Show Feedback
            this.toastMsg = `Promo ${code} claimed! Applied at checkout.`;
            this.showToast = true;
            setTimeout(() => this.showToast = false, 3000);
        }
    }">
        
        <!-- GEOLOCATION SCRIPT -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (!new URLSearchParams(window.location.search).has('lat')) {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(function(position) {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;
                            window.location.href = `{{ route('dashboard') }}?lat=${lat}&lng=${lng}`;
                        });
                    }
                }
            });
        </script>

        <!-- STICKY TOP HEADER -->
        <div class="sticky top-0 z-50 bg-[#F8FAFC]/90 backdrop-blur-xl pt-6 pb-4 border-b border-gray-100/50">
            <header class="px-6 flex justify-between items-center">
                <div>
                    @php
                        $hour = now()->hour;
                        $greeting = ($hour < 12) ? 'Good Morning' : (($hour < 17) ? 'Good Afternoon' : 'Good Evening');
                        $firstName = explode(' ', auth()->user()->name)[0];
                        $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
                    @endphp
                    <h2 class="text-2xl font-[900] text-gray-900 tracking-tight leading-none">
                        {{ $greeting }}, <span class="text-[#1B85E7]">{{ $firstName }}</span>
                    </h2>
                    <div class="flex items-center space-x-1 mt-2">
                        <ion-icon name="location" class="text-[#1B85E7] text-xs"></ion-icon>
                        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                            @if(request('lat')) Near Your Location @else Abuja, Nigeria @endif
                        </span>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <a href="{{ route('notifications') }}" class="relative w-11 h-11 rounded-full bg-white flex items-center justify-center text-gray-400 shadow-sm border border-gray-100 active:scale-90 transition-transform">
                        <ion-icon name="notifications-outline" class="text-2xl"></ion-icon>
                        @if($unreadCount > 0)
                            <span class="absolute top-3 right-3 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
                        @endif
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-11 h-11 rounded-full bg-red-50 flex items-center justify-center text-red-500 shadow-sm border border-red-100 active:scale-90 transition-transform">
                            <ion-icon name="log-out-outline" class="text-2xl"></ion-icon>
                        </button>
                    </form>
                </div>
            </header>

            <!-- SEARCH BAR -->
            <div class="px-6 mt-5">
                <form action="{{ route('dashboard') }}" method="GET" class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-300">
                        <ion-icon name="search-outline" class="text-xl"></ion-icon>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search shops or districts..." 
                        class="w-full bg-white border-none rounded-2xl py-4 pl-12 pr-12 shadow-sm focus:ring-2 focus:ring-[#1B85E7] transition-all text-sm font-medium">
                    <button type="submit" class="absolute inset-y-0 right-0 pr-4 flex items-center text-[#1B85E7]">
                        <ion-icon name="options-outline" class="text-xl"></ion-icon>
                    </button>
                </form>
            </div>
        </div>

        <!-- MAIN SCROLLABLE CONTENT -->
        <div class="mt-4 pb-10">
            
            <!-- DYNAMIC PROMO CAROUSEL -->
            <div class="flex overflow-x-auto space-x-4 px-6 pb-6 no-scrollbar scroll-smooth">
                @forelse($promos as $promo)
                <div class="min-w-[300px] bg-gradient-to-br {{ $promo->type == 'percentage' ? 'from-[#1B85E7] to-[#0D47A1]' : 'from-[#E67E22] to-[#D35400]' }} rounded-[32px] p-6 text-white relative overflow-hidden shadow-xl">
                    <div class="relative z-10">
                        <span class="bg-white/20 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest">Awoof Code: {{ $promo->code }}</span>
                        <h3 class="text-2xl font-[900] mt-4 leading-tight">
                            {{ $promo->type == 'percentage' ? (int)$promo->value.'%' : '₦'.number_format($promo->value) }} OFF<br>Your Next Bag
                        </h3>
                        <p class="text-[10px] font-bold text-white/60 mt-2 uppercase tracking-tighter">
                            Expires: {{ $promo->expires_at ? $promo->expires_at->format('M d') : 'Active Now' }}
                        </p>
                        <!-- FUNCTIONAL CLAIM BUTTON -->
                        <button @click="claimPromo('{{ $promo->code }}')" 
                                class="mt-4 bg-white {{ $promo->type == 'percentage' ? 'text-[#1B85E7]' : 'text-[#E67E22]' }} px-6 py-2 rounded-xl text-xs font-[900] shadow-lg active:scale-95 transition-transform uppercase tracking-widest">
                            Claim Now
                        </button>
                    </div>
                    <ion-icon name="pricetag" class="absolute -right-6 -bottom-6 text-9xl opacity-10"></ion-icon>
                </div>
                @empty
                <div class="min-w-[300px] bg-gradient-to-br from-[#1B85E7] to-indigo-800 rounded-[32px] p-6 text-white relative overflow-hidden shadow-xl">
                    <span class="bg-white/20 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest">Welcome to PickWash</span>
                    <h3 class="text-2xl font-[900] mt-4 leading-tight">Premium Abuja<br>Fabric Care</h3>
                    <p class="text-[10px] font-bold text-white/60 mt-2 uppercase">Professional laundry on your schedule</p>
                    <ion-icon name="sparkles" class="absolute -right-6 -bottom-6 text-9xl opacity-10"></ion-icon>
                </div>
                @endforelse
            </div>

            <!-- CATEGORIES -->
            <div class="px-6 mt-2 flex justify-between items-center text-center">
                @foreach(['Dry' => 'shirt', 'Wash' => 'water', 'Iron' => 'flash', 'Full' => 'basket'] as $key => $icon)
                <a href="{{ route('dashboard', ['category' => $key]) }}" class="flex flex-col items-center">
                    <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-[#1B85E7] mb-2 shadow-sm border border-gray-50 active:bg-blue-50 transition-colors">
                        <ion-icon name="{{ $icon }}-outline" class="text-2xl"></ion-icon>
                    </div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $key }}</span>
                </a>
                @endforeach
            </div>

            <!-- DYNAMIC LAUNDROMATS LIST -->
            <div class="px-6 mt-10">
                <div class="flex justify-between items-center mb-6 px-2">
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Shops Near You</h2>
                    <a href="{{ route('vendor.explore') }}" class="text-[#1B85E7] text-sm font-black uppercase tracking-widest hover:underline">See all</a>
                </div>

                <div class="space-y-6">
                    @foreach($vendors as $v)
                    <a href="{{ route('store.details', $v->id) }}" class="block bg-white rounded-[28px] overflow-hidden shadow-sm border border-gray-100 group active:scale-[0.98] transition-all">
                        <div class="relative h-44 w-full overflow-hidden">
                            <img src="{{ $v->image ? asset('storage/' . $v->image) : 'https://images.unsplash.com/photo-1545173153-5d024eeaf3e7?auto=format&fit=crop&q=80&w=600' }}" class="w-full h-full object-cover">
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-2xl flex items-center shadow-sm">
                                <ion-icon name="star" class="text-yellow-400 text-sm mr-1"></ion-icon>
                                <span class="text-xs font-black text-gray-900">{{ $v->rating }}</span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex justify-between items-center">
                                <h4 class="text-lg font-black text-gray-900 group-hover:text-[#1B85E7] transition-colors">{{ $v->name }}</h4>
                                @if(isset($v->distance))
                                <span class="text-[10px] font-black text-[#1B85E7] uppercase">{{ round($v->distance, 1) }} km away</span>
                                @endif
                            </div>
                            <div class="flex items-center text-gray-400 text-xs font-bold mt-1">
                                <ion-icon name="location-outline" class="text-[#1B85E7] mr-1"></ion-icon>
                                <span>{{ $v->location_district }}, Abuja</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ELITE TOAST NOTIFICATION -->
        <div x-show="showToast" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-20 opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-end="translate-y-20 opacity-0"
             class="fixed bottom-32 left-6 right-6 z-[100] pointer-events-none" x-cloak>
            <div class="bg-slate-900 text-white p-5 rounded-3xl shadow-2xl flex items-center space-x-4 border border-white/10 backdrop-blur-md">
                <div class="w-10 h-10 bg-[#1B85E7] rounded-xl flex items-center justify-center text-xl shadow-lg shadow-blue-500/40">
                    <ion-icon name="gift"></ion-icon>
                </div>
                <div class="flex-1">
                    <p class="text-xs font-black uppercase tracking-widest text-[#1B85E7]">Code Claimed</p>
                    <p class="text-sm font-bold text-gray-200" x-text="toastMsg"></p>
                </div>
            </div>
        </div>

    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</x-app-layout>