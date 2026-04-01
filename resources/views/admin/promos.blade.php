<x-admin-layout>
    <div class="p-6 lg:p-10 space-y-10" x-data="{ openAdd: false, promoType: 'percentage' }">
        
        <!-- HEADER -->
        <header class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-[900] text-gray-900 tracking-tighter leading-none">Promo Engine</h1>
                <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-2">Manage Voucher Performance</p>
            </div>
            <button @click="openAdd = true" class="bg-[#1B85E7] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase shadow-xl shadow-blue-100 active:scale-95 transition-all flex items-center space-x-2">
                <ion-icon name="add-circle" class="text-xl"></ion-icon>
                <span>Create New Code</span>
            </button>
        </header>

        <!-- ANALYTICS STRIP -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-8 rounded-[40px] text-white shadow-xl relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-60">Active Codes</p>
                    <h3 class="text-4xl font-black mt-2">{{ $promoStats['active_count'] }}</h3>
                    <p class="text-[10px] mt-4 font-bold uppercase tracking-widest bg-white/20 inline-block px-3 py-1 rounded-lg">Growth Tier</p>
                </div>
                <ion-icon name="pricetag" class="absolute -right-6 -bottom-6 text-9xl opacity-10 group-hover:scale-110 transition-transform duration-700"></ion-icon>
            </div>

            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100 flex flex-col justify-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Total Redemptions</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2">{{ number_format($promoStats['total_redemptions']) }}</h3>
                <p class="text-[10px] text-green-500 font-bold mt-2 uppercase tracking-tighter"><ion-icon name="stats-chart" class="mr-1"></ion-icon> Abuja Market Share</p>
            </div>

            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100 flex flex-col justify-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Popular Voucher</p>
                <h3 class="text-3xl font-black text-blue-600 mt-2">{{ $promoStats['most_popular'] }}</h3>
                <p class="text-[10px] text-gray-400 font-bold mt-2 uppercase tracking-tighter">Most used this month</p>
            </div>
        </div>

        <!-- PROMO LISTING -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($promos as $promo)
            <div class="bg-white rounded-[44px] p-10 border border-gray-100 shadow-xl shadow-gray-200/40 relative group flex flex-col justify-between">
                
                <!-- Status Toggle -->
                <div class="absolute top-8 right-8">
                    <form action="{{ route('admin.promos.toggle', $promo->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-10 h-10 rounded-2xl flex items-center justify-center transition-all 
                            {{ $promo->is_active ? 'bg-green-100 text-green-600 shadow-lg shadow-green-100' : 'bg-red-100 text-red-500 shadow-lg shadow-red-100' }}">
                            <ion-icon name="{{ $promo->is_active ? 'flash' : 'flash-off' }}" class="text-xl"></ion-icon>
                        </button>
                    </form>
                </div>

                <div class="mb-10">
                    <div class="w-16 h-16 bg-blue-50 text-[#1B85E7] rounded-[24px] flex items-center justify-center text-3xl mb-6 shadow-inner">
                        <ion-icon name="{{ $promo->type == 'percentage' ? 'backspace' : 'cash' }}"></ion-icon>
                    </div>
                    <h4 class="text-2xl font-black text-gray-900 tracking-tighter">{{ $promo->code }}</h4>
                    <p class="text-xs font-black text-[#1B85E7] mt-1 uppercase tracking-widest">
                        {{ $promo->type == 'percentage' ? $promo->value.'%' : '₦'.number_format($promo->value) }} Discount
                    </p>
                </div>

                <!-- USAGE PROGRESS BAR -->
                @if($promo->usage_limit)
                <div class="space-y-3 mb-8">
                    <div class="flex justify-between text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">
                        <span>Usage Track</span>
                        <span>{{ $promo->used_count }} / {{ $promo->usage_limit }}</span>
                    </div>
                    <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden p-0.5 border border-gray-50">
                        <div class="h-full bg-gradient-to-r from-blue-500 to-[#1B85E7] rounded-full transition-all duration-1000" 
                             style="width: {{ ($promo->used_count / $promo->usage_limit) * 100 }}%"></div>
                    </div>
                </div>
                @else
                <div class="mb-8 p-4 bg-gray-50 rounded-2xl text-center">
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em]">Unlimited Usage Plan</p>
                </div>
                @endif

                <div class="flex items-center justify-between pt-8 border-t border-gray-50">
                    <div>
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-tighter">Expires</p>
                        <p class="text-xs font-bold text-gray-700">{{ $promo->expires_at ? $promo->expires_at->format('M d, Y') : 'Life-Time' }}</p>
                    </div>
                    <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Delete this code?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-12 h-12 bg-red-50 text-red-400 rounded-2xl flex items-center justify-center text-xl hover:bg-red-500 hover:text-white transition-all shadow-sm">
                            <ion-icon name="trash"></ion-icon>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full py-24 text-center bg-white rounded-[44px] border-2 border-dashed border-gray-100">
                <ion-icon name="ticket-outline" class="text-6xl text-gray-200 mb-4"></ion-icon>
                <h3 class="text-xl font-black text-gray-400 uppercase tracking-widest">No Active Abuja Campaigns</h3>
            </div>
            @endforelse
        </div>

        <!-- MODAL: ADD PROMO -->
        <div x-show="openAdd" class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="openAdd = false" class="bg-white w-full max-w-lg rounded-[48px] shadow-2xl p-12 flex flex-col max-h-[90vh] relative overflow-hidden">
                <!-- Background Accent -->
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-50 rounded-full opacity-40 blur-3xl"></div>
                
                <h3 class="text-2xl font-black text-gray-900 mb-8 relative z-10">Generate Abuja Voucher</h3>
                
                <form action="{{ route('admin.promos.store') }}" method="POST" class="space-y-6 overflow-y-auto pr-2 relative z-10">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase ml-2 mb-2 block tracking-widest">Unique Voucher Code</label>
                        <input type="text" name="code" placeholder="e.g. ABUJA10" class="w-full bg-gray-50 border-none rounded-[24px] py-5 px-8 font-black text-xl text-[#1B85E7] focus:ring-4 focus:ring-blue-100 uppercase" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase ml-2 mb-2 block tracking-widest">Type</label>
                            <select name="type" x-model="promoType" class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 font-bold text-sm">
                                <option value="percentage">Percentage (%)</option>
                                <option value="flat">Fixed (₦)</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase ml-2 mb-2 block tracking-widest">Discount Value</label>
                            <input type="number" name="value" placeholder="e.g. 15" class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 font-bold" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase ml-2 mb-2 block tracking-widest">Usage Limit</label>
                            <input type="number" name="usage_limit" placeholder="No Limit" class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 font-bold">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase ml-2 mb-2 block tracking-widest">Expiry Date</label>
                            <input type="date" name="expires_at" class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 font-bold text-xs">
                        </div>
                    </div>

                    <div class="flex space-x-4 pt-8">
                        <button type="button" @click="openAdd = false" class="flex-1 py-5 text-gray-400 font-black uppercase text-[10px] tracking-widest hover:text-gray-600 transition-colors">Abort</button>
                        <button type="submit" class="flex-[2] bg-gradient-to-r from-blue-600 to-blue-700 text-white py-5 rounded-[28px] font-black shadow-xl shadow-blue-500/30 active:scale-95 transition-all">Launch Voucher</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-admin-layout>