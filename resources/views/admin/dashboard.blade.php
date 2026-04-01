<x-admin-layout>
    <!-- SEARCH & STATUS (Desktop Only) -->
    <div class="hidden lg:flex px-10 pt-8 justify-between items-center mb-8">
        <div class="relative w-full max-w-xl">
            <span class="absolute inset-y-0 left-5 flex items-center text-gray-300 text-xl"><ion-icon name="search-outline"></ion-icon></span>
            <input type="text" placeholder="Search Vendors, Users, or Order IDs" class="w-full bg-white border-none rounded-2xl py-4 pl-14 shadow-sm text-sm font-medium focus:ring-2 focus:ring-[#1B85E7]">
        </div>
        <div class="flex items-center space-x-6">
            <button class="text-2xl text-gray-400 relative"><ion-icon name="notifications-outline"></ion-icon><span class="absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-[#F8FAFC]"></span></button>
            <button class="text-2xl text-gray-400"><ion-icon name="help-circle-outline"></ion-icon></button>
            <div class="pl-6 border-l border-gray-100 flex items-center space-x-3">
                <div class="text-right"><p class="text-sm font-black text-gray-900 leading-none tracking-tight">Admin Profile</p><p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest mt-1 italic">Active Session</p></div>
                <div class="w-10 h-10 rounded-full border-2 border-white shadow-sm overflow-hidden bg-gray-200">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=1B85E7&color=fff">
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN DASHBOARD CONTENT -->
    <div class="p-6 lg:p-10 space-y-12">
        
        <!-- HEADER HEADING -->
        <div class="flex justify-between items-center">
            <h2 class="text-3xl font-[900] text-gray-900 tracking-tighter">Overview</h2>
            <button class="text-[#1B85E7] text-xs font-black uppercase tracking-widest hover:underline">Live Updates</button>
        </div>

        <!-- 1. SUMMARY CARDS -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Revenue -->
            <div class="bg-white p-6 lg:p-8 rounded-[32px] shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-xl transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-50 text-[#1B85E7] rounded-2xl flex items-center justify-center text-xl shadow-inner"><ion-icon name="cash"></ion-icon></div>
                    <span class="bg-green-50 text-green-500 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter">+12%</span>
                </div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Total Platform Revenue</p>
                <h3 class="text-2xl lg:text-3xl font-[900] text-gray-900 mt-1">₦{{ number_format($stats['total_revenue']) }}</h3>
                <p class="text-[9px] text-gray-400 font-bold mt-2 italic uppercase">Vs. last month</p>
            </div>

            <!-- Users -->
            <div class="bg-white p-6 lg:p-8 rounded-[32px] shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-50 text-[#1B85E7] rounded-2xl flex items-center justify-center text-xl"><ion-icon name="people"></ion-icon></div>
                    <span class="bg-green-50 text-green-500 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter">+8.2%</span>
                </div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Total Users</p>
                <h3 class="text-2xl lg:text-3xl font-[900] text-gray-900 mt-1">{{ number_format($stats['user_count']) }}</h3>
                <p class="text-[9px] text-gray-400 font-bold mt-2 uppercase tracking-tight">Across Abuja Districts</p>
            </div>

            <!-- Orders -->
            <div class="bg-white p-6 lg:p-8 rounded-[32px] shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-50 text-[#1B85E7] rounded-2xl flex items-center justify-center text-xl"><ion-icon name="cart"></ion-icon></div>
                    <span class="bg-blue-50 text-[#1B85E7] px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter">Stable</span>
                </div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Total Orders</p>
                <h3 class="text-2xl lg:text-3xl font-[900] text-gray-900 mt-1">8,241</h3>
                <p class="text-[9px] text-gray-400 font-bold mt-2 uppercase">Processed this year</p>
            </div>

            <!-- Vendors -->
            <div class="bg-white p-6 lg:p-8 rounded-[32px] shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-50 text-[#1B85E7] rounded-2xl flex items-center justify-center text-xl"><ion-icon name="business"></ion-icon></div>
                    <span class="bg-green-50 text-green-500 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter">84 Active</span>
                </div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Total Vendors</p>
                <h3 class="text-2xl lg:text-3xl font-[900] text-gray-900 mt-1">{{ $stats['vendor_count'] }}</h3>
                <p class="text-[9px] text-gray-400 font-bold mt-2 uppercase tracking-tight">Verified Partners</p>
            </div>
        </div>

        <!-- 2. PLATFORM HEALTH (MAP SECTION) -->
        <div class="space-y-6">
            <h3 class="text-2xl font-black text-gray-900 tracking-tight">Platform Health</h3>
            <div class="bg-slate-900 rounded-[44px] overflow-hidden relative shadow-2xl h-72 lg:h-96">
                <!-- Placeholder for Map -->
                <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&q=80&w=1200" class="w-full h-full object-cover opacity-40 grayscale">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
                
                <div class="absolute bottom-8 left-8">
                    <h4 class="text-xl font-black text-white leading-tight">Vendor Distribution</h4>
                    <p class="text-slate-400 text-xs font-medium uppercase tracking-widest mt-1">Abuja Central Coverage</p>
                </div>

                <div class="absolute bottom-8 right-8">
                    <button class="bg-white/10 backdrop-blur-md text-white px-8 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest border border-white/20 active:scale-95 transition-all">Expand Map</button>
                </div>
            </div>
        </div>

        <!-- 3. QUICK ACTIONS (MOBILE SCROLL) -->
        <div class="space-y-6">
            <h3 class="text-2xl font-black text-gray-900 tracking-tight">Quick Actions</h3>
            <div class="flex overflow-x-auto space-x-6 no-scrollbar pb-2">
                <button class="min-w-[200px] bg-[#005596] p-8 rounded-[40px] text-white flex flex-col items-start shadow-xl active:scale-95 transition-all">
                    <ion-icon name="megaphone" class="text-4xl mb-8"></ion-icon>
                    <span class="font-black text-lg text-left leading-tight">Broadcast<br>Message</span>
                </button>
                <button class="min-w-[200px] bg-[#AECDFD] p-8 rounded-[40px] text-[#005596] flex flex-col items-start shadow-xl active:scale-95 transition-all">
                    <ion-icon name="bar-chart" class="text-4xl mb-8"></ion-icon>
                    <span class="font-black text-lg text-left leading-tight">Generate<br>Reports</span>
                </button>
                <button class="min-w-[200px] bg-[#E3E7EB] p-8 rounded-[40px] text-gray-800 flex flex-col items-start shadow-xl active:scale-95 transition-all border border-gray-200">
                    <ion-icon name="shield-checkmark" class="text-4xl mb-8"></ion-icon>
                    <span class="font-black text-lg text-left leading-tight">Review<br>Shop KYC</span>
                </button>
            </div>
        </div>

        <!-- 4. TOP VENDORS & RECENT TRANSACTIONS (Unified for Design) -->
        <div class="grid lg:grid-cols-2 gap-10">
            <!-- Top Vendors -->
            <div class="bg-white rounded-[40px] p-8 lg:p-10 shadow-xl border border-gray-100 flex flex-col">
                <div class="flex justify-between items-center mb-10">
                    <h3 class="text-xl font-black text-gray-900 tracking-tight">Top Vendors</h3>
                    <a href="{{ route('admin.vendors') }}" class="text-[#1B85E7] text-xs font-black uppercase tracking-widest">View All</a>
                </div>
                <div class="space-y-6 flex-1">
                    @foreach($vendors->take(3) as $v)
                    <div class="flex items-center justify-between group">
                        <div class="flex items-center space-x-4">
                            <div class="w-14 h-14 bg-blue-50 text-[#1B85E7] rounded-2xl flex items-center justify-center text-2xl shadow-inner"><ion-icon name="business"></ion-icon></div>
                            <div><p class="text-base font-black text-gray-900 leading-tight group-hover:text-[#1B85E7] transition-colors">{{ $v->name }}</p><p class="text-xs text-gray-400 font-bold uppercase tracking-tighter mt-1">{{ $v->orders_count }} Orders Today</p></div>
                        </div>
                        <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest {{ $v->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $v->status }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white rounded-[40px] p-8 lg:p-10 shadow-xl border border-gray-100">
                <div class="flex justify-between items-center mb-10">
                    <h3 class="text-xl font-black text-gray-900 tracking-tight">Recent Transactions</h3>
                    <a href="#" class="text-[#1B85E7] text-xs font-black uppercase tracking-widest">View All</a>
                </div>
                <div class="space-y-6">
                    @foreach($recentTransactions->take(3) as $t)
                    <div class="bg-gray-50/50 p-6 rounded-[32px] border border-gray-100 flex justify-between items-center hover:bg-white hover:shadow-lg transition-all duration-500">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-gray-400 shadow-sm"><ion-icon name="document-text" class="text-2xl"></ion-icon></div>
                            <div><p class="text-base font-black text-gray-900 leading-tight">#TRX-{{ 9000 + $t->id }}</p><p class="text-xs text-gray-400 font-bold uppercase tracking-tighter mt-1">{{ $t->created_at->diffForHumans() }}</p></div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-black text-gray-900 tracking-tighter">₦{{ number_format($t->total_amount) }}</p>
                            <span class="text-[9px] font-[900] uppercase tracking-widest {{ $t->payment_status == 'paid' ? 'text-green-500' : 'text-red-400' }}">{{ $t->payment_status == 'paid' ? 'Success' : 'Failed' }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    <!-- GLOBAL FLOATING PLUS BUTTON (Desktop Only as per screenshot) -->
    <button class="hidden lg:flex fixed bottom-12 right-12 w-16 h-16 bg-[#1B85E7] text-white rounded-full shadow-2xl items-center justify-center text-4xl hover:scale-110 active:scale-95 transition-all border-4 border-white z-50">
        <ion-icon name="add"></ion-icon>
    </button>

</x-admin-layout>