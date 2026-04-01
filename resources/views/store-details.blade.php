<x-app-layout>
    <div x-data="{ 
        cart: [], 
        init() {
            const saved = localStorage.getItem('pickwash_cart');
            if(saved) this.cart = JSON.parse(saved);
        },
        save() { localStorage.setItem('pickwash_cart', JSON.stringify(this.cart)); },
        
        addItem(id, name, price, variant) {
            // id is service_item id, variant is 'colored' or 'white'
            let item = this.cart.find(i => i.id === id && i.variant === variant);
            if(item) { item.qty++; } 
            else { this.cart.push({id, name, price, variant, qty: 1}); }
            this.save();
        },
        removeItem(id, variant) {
            let item = this.cart.find(i => i.id === id && i.variant === variant);
            if(item && item.qty > 0) {
                item.qty--;
                if(item.qty === 0) this.cart = this.cart.filter(i => !(i.id === id && i.variant === variant));
            }
            this.save();
        },
        getQty(id, variant) { 
            return (this.cart.find(i => i.id === id && i.variant === variant))?.qty || 0; 
        },
        get total() { return this.cart.reduce((sum, i) => sum + (i.price * i.qty), 0); },
        get count() { return this.cart.reduce((sum, i) => sum + i.qty, 0); }
    }">
        <!-- 1. STICKY HEADER -->
        <div class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-6 py-4 bg-white/10 backdrop-blur-md border-b border-white/20">
            <a href="{{ route('dashboard') }}" class="text-gray-900 bg-white/50 w-10 h-10 rounded-xl flex items-center justify-center shadow-sm active:scale-90 transition-all">
                <ion-icon name="arrow-back-outline" class="text-2xl"></ion-icon>
            </a>
            <h2 class="text-lg font-[900] text-gray-900 tracking-tight">Store Details</h2>
            <div class="w-10"></div>
        </div>

        <!-- 2. HERO SECTION -->
        <div class="w-full h-64 relative">
            <img src="{{ $vendor->image ? asset('storage/' . $vendor->image) : 'https://images.unsplash.com/photo-1545173153-5d024eeaf3e7?auto=format&fit=crop&q=80&w=800' }}" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#F8FAFC] via-transparent to-transparent"></div>
        </div>

        <!-- 3. STORE INFO OVERLAY -->
        <div class="px-6 -mt-12 relative z-10">
            <div class="bg-white rounded-[32px] p-6 shadow-xl border border-gray-50">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-2xl font-[900] text-gray-900 tracking-tight">{{ $vendor->name }}</h1>
                        <div class="flex items-center space-x-2 text-gray-400 text-[11px] font-bold uppercase tracking-widest mt-1">
                            <ion-icon name="location" class="text-[#1B85E7]"></ion-icon>
                            <span>{{ $vendor->address }}</span>
                        </div>
                    </div>
                    <div class="bg-[#E3F2FD] text-[#1B85E7] px-3 py-1.5 rounded-2xl flex items-center space-x-1 shadow-sm border border-blue-50">
                        <ion-icon name="star" class="text-yellow-400 text-sm"></ion-icon>
                        <span class="text-xs font-black">{{ $vendor->rating }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. GROUPED SERVICES ENGINE -->
        <div class="px-6 mt-10 pb-56 space-y-10">
            @foreach($vendor->services as $service)
            <div class="bg-white rounded-[40px] shadow-2xl shadow-blue-100/30 border border-gray-100 overflow-hidden">
                <!-- Category Header -->
                <div class="bg-gradient-to-r from-[#1B85E7]/5 to-transparent px-8 py-6 border-b border-gray-50 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-[900] text-gray-900 uppercase tracking-tight">{{ $service->name }}</h3>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1">Select clothing and fabric type</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 text-[#1B85E7] rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                        <ion-icon name="shirt-outline"></ion-icon>
                    </div>
                </div>

                <!-- Pricing Matrix Table -->
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-50/50">
                                <th class="pl-8 py-4">Item Type</th>
                                <th class="px-4 py-4 text-center">Colored (₦)</th>
                                <th class="pr-8 py-4 text-center">White (₦)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($service->items as $item)
                            <tr class="hover:bg-blue-50/10 transition-colors">
                                <!-- Name -->
                                <td class="pl-8 py-6">
                                    <span class="font-black text-gray-800 text-sm tracking-tight">{{ $item->clothing_type }}</span>
                                </td>

                                <!-- Colored Column -->
                                <td class="px-4 py-6">
                                    <div class="flex flex-col items-center space-y-2">
                                        <span class="text-[10px] font-black text-[#1B85E7]">₦{{ number_format($item->price_colored) }}</span>
                                        <div class="flex items-center bg-gray-100 p-1 rounded-xl">
                                            <button @click="removeItem({{ $item->id }}, 'colored')" class="w-6 h-6 rounded-lg flex items-center justify-center transition-all" :class="getQty({{ $item->id }}, 'colored') > 0 ? 'bg-white shadow-sm text-gray-900' : 'text-gray-300'"><ion-icon name="remove"></ion-icon></button>
                                            <span class="px-2 font-black text-xs min-w-[20px] text-center" x-text="getQty({{ $item->id }}, 'colored')"></span>
                                            <button @click="addItem({{ $item->id }}, '{{ $item->clothing_type }}', {{ $item->price_colored }}, 'colored')" class="w-6 h-6 bg-[#1B85E7] text-white rounded-lg flex items-center justify-center shadow-md"><ion-icon name="add"></ion-icon></button>
                                        </div>
                                    </div>
                                </td>

                                <!-- White Column -->
                                <td class="pr-8 py-6 text-center">
                                    <div class="flex flex-col items-center space-y-2">
                                        <span class="text-[10px] font-black text-gray-900">₦{{ number_format($item->price_white) }}</span>
                                        <div class="flex items-center bg-gray-100 p-1 rounded-xl">
                                            <button @click="removeItem({{ $item->id }}, 'white')" class="w-6 h-6 rounded-lg flex items-center justify-center transition-all" :class="getQty({{ $item->id }}, 'white') > 0 ? 'bg-white shadow-sm text-gray-900' : 'text-gray-300'"><ion-icon name="remove"></ion-icon></button>
                                            <span class="px-2 font-black text-xs min-w-[20px] text-center" x-text="getQty({{ $item->id }}, 'white')"></span>
                                            <button @click="addItem({{ $item->id }}, '{{ $item->clothing_type }}', {{ $item->price_white }}, 'white')" class="w-6 h-6 bg-gray-900 text-white rounded-lg flex items-center justify-center shadow-md"><ion-icon name="add"></ion-icon></button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach
        </div>

        <!-- 5. STICKY BASKET FOOTER -->
        <div class="fixed bottom-0 left-0 right-0 p-6 bg-white/90 backdrop-blur-2xl border-t border-gray-100 z-[60] rounded-t-[44px] shadow-[0_-20px_50px_rgba(0,0,0,0.1)] transition-all duration-500"
             x-show="count > 0" x-transition:enter="transition ease-out duration-300 translate-y-0" x-transition:enter-start="translate-y-full">
            
            <div class="flex justify-between items-center mb-6 px-4">
                <div>
                    <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.3em] leading-none mb-2">Total Amount</p>
                    <h3 class="text-3xl font-[900] text-gray-900">₦<span x-text="total.toLocaleString()"></span></h3>
                </div>
                <div class="bg-[#1B85E7] text-white px-5 py-2.5 rounded-2xl flex items-center space-x-2 shadow-xl shadow-blue-500/20">
                    <span class="text-xs font-black uppercase tracking-widest"><span x-text="count"></span> Bags</span>
                    <ion-icon name="basket-outline" class="text-lg"></ion-icon>
                </div>
            </div>

            <form action="{{ route('schedule') }}" method="GET">
                <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
                <input type="hidden" name="items" :value="JSON.stringify(cart)">
                <input type="hidden" name="total" :value="total">
                
                <button type="submit" class="w-full bg-gradient-to-r from-[#1B85E7] to-blue-700 text-white py-6 rounded-[32px] font-black text-sm uppercase tracking-[0.2em] shadow-2xl shadow-blue-500/30 active:scale-[0.97] transition-all flex items-center justify-center space-x-3">
                    <span>Finalize Selection</span>
                    <ion-icon name="chevron-forward-circle" class="text-2xl"></ion-icon>
                </button>
            </form>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</x-app-layout>