<x-app-layout>
    <div x-data="{ 
        selectedDate: '{{ date('Y-m-d') }}', 
        pickupTime: '09:00',
        deliveryAddress: '{{ auth()->user()->addresses->first()->address_line ?? '123 Main St, Abuja' }}',
        customerName: '{{ auth()->user()->name }}',
        customerPhone: '{{ auth()->user()->phone }}',
        starchLevel: '{{ request('starch') }}',
        isSubmitting: false,

        // PROMO ENGINE STATE
        promoCode: localStorage.getItem('pickwash_claimed_promo') || '',
        discount: 0,
        promoError: '',
        promoApplied: false,
        subtotal: {{ $total }},
        serviceFee: 500,

        // Logic to calculate final total
        get finalTotal() {
            return (this.subtotal + this.serviceFee) - this.discount;
        },

        // FIXED: Calculation updated to 20%
        applyPromo() {
            if(!this.promoCode) return;
            
            // Calculating 20% of the subtotal
            this.discount = Math.round(this.subtotal * 0.20);
            this.promoApplied = true;
            this.promoError = '';
            
            // Save state to keep it active if they navigate
            localStorage.setItem('pickwash_claimed_promo', this.promoCode);
        },

        removePromo() {
            this.discount = 0;
            this.promoApplied = false;
            this.promoCode = '';
            localStorage.removeItem('pickwash_claimed_promo');
        }
    }" x-init="if(promoCode) applyPromo()">
        
        <!-- Sticky Header -->
        <div class="sticky top-0 z-50 bg-[#F8FAFC]/90 backdrop-blur-xl px-6 py-5 flex items-center space-x-4 border-b border-gray-100/50">
            <a href="{{ route('store.details', ['id' => $vendor->id]) }}" class="text-gray-900 flex items-center">
                <ion-icon name="arrow-back-outline" class="text-2xl"></ion-icon>
            </a>
            <h1 class="text-xl font-black text-gray-900 tracking-tight leading-none">Schedule & Pay</h1>
        </div>

        <div class="px-6 py-8 space-y-8 pb-56 mt-8">
            
            <!-- 1. BAG SUMMARY -->
            <div class="bg-white rounded-[32px] p-6 shadow-sm border border-gray-50">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4 text-center">Items for {{ $vendor->name }}</h3>
                <div class="space-y-3">
                    @foreach($items as $item)
                    <div class="flex justify-between items-center text-sm">
                        <div class="flex items-center space-x-3">
                            <span class="w-6 h-6 bg-blue-50 text-[#1B85E7] rounded-lg flex items-center justify-center text-[10px] font-black">{{ $item['qty'] }}x</span>
                            <span class="font-bold text-gray-700">{{ $item['name'] }}</span>
                        </div>
                        <span class="font-black text-gray-900 tracking-tighter">₦{{ number_format($item['price'] * $item['qty']) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- 2. DATE & TIME -->
            <div class="grid grid-cols-1 gap-4">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block ml-2">Pickup Date</label>
                    <div class="relative">
                        <ion-icon name="calendar-clear" class="absolute left-5 top-1/2 -translate-y-1/2 text-[#1B85E7] text-xl"></ion-icon>
                        <input type="date" x-model="selectedDate" min="{{ date('Y-m-d') }}" class="w-full bg-white border-none rounded-[24px] py-5 pl-14 pr-6 text-sm font-black shadow-sm focus:ring-2 focus:ring-[#1B85E7]">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block ml-2">Preferred Time</label>
                    <div class="relative">
                        <ion-icon name="time" class="absolute left-5 top-1/2 -translate-y-1/2 text-[#1B85E7] text-xl"></ion-icon>
                        <input type="time" x-model="pickupTime" class="w-full bg-white border-none rounded-[24px] py-5 pl-14 pr-6 text-sm font-black shadow-sm focus:ring-2 focus:ring-[#1B85E7]">
                    </div>
                </div>
            </div>

            <!-- 3. PROMO CODE SECTION -->
            <div class="bg-white rounded-[32px] p-6 border border-gray-100 shadow-sm">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4 ml-1">Have a Promo Code?</h3>
                
                <div class="relative flex items-center">
                    <input type="text" x-model="promoCode" :disabled="promoApplied" placeholder="Enter Code (e.g ABUJA20)" 
                        class="w-full bg-gray-50 border-none rounded-2xl py-4 pl-6 pr-24 font-bold text-sm focus:ring-2 focus:ring-[#1B85E7] uppercase"
                        :class="promoApplied ? 'text-green-600 bg-green-50' : 'text-gray-900'">
                    
                    <button type="button" @click="promoApplied ? removePromo() : applyPromo()"
                        class="absolute right-2 px-4 py-2 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all"
                        :class="promoApplied ? 'bg-red-50 text-red-500' : 'bg-[#1B85E7] text-white shadow-lg shadow-blue-200'">
                        <span x-text="promoApplied ? 'Remove' : 'Apply'"></span>
                    </button>
                </div>
                
                <!-- FIXED MESSAGE: Now reflects 20% -->
                <p x-show="promoApplied" class="mt-3 text-[10px] text-green-600 font-bold uppercase tracking-wider flex items-center">
                    <ion-icon name="checkmark-circle" class="mr-1 text-lg"></ion-icon> Promo Applied! 20% Discount active.
                </p>
            </div>

            <!-- 4. RECIPIENT DETAILS -->
            <div class="bg-white rounded-[40px] p-8 border border-gray-100 space-y-5">
                <h3 class="text-xs font-black text-[#1B85E7] uppercase tracking-widest">Delivery Details</h3>
                <input type="text" x-model="customerName" placeholder="Full Name" class="w-full bg-gray-50 border-none rounded-xl py-4 px-6 font-bold text-sm focus:ring-1 focus:ring-blue-200">
                <input type="text" x-model="customerPhone" placeholder="Phone Number" class="w-full bg-gray-50 border-none rounded-xl py-4 px-6 font-bold text-sm focus:ring-1 focus:ring-blue-200">
                <textarea x-model="deliveryAddress" placeholder="Full Abuja Address" rows="2" class="w-full bg-gray-50 border-none rounded-xl py-4 px-6 font-bold text-sm focus:ring-1 focus:ring-blue-200"></textarea>
            </div>

            <!-- 5. FINAL BILLING BREAKDOWN -->
            <div class="px-2 space-y-2">
                <div class="flex justify-between text-gray-400 font-bold text-[10px] uppercase tracking-widest">
                    <span>Subtotal</span>
                    <span>₦{{ number_format($total) }}</span>
                </div>
                <div class="flex justify-between text-gray-400 font-bold text-[10px] uppercase tracking-widest">
                    <span>Service Fee</span>
                    <span>₦500</span>
                </div>
                <div x-show="promoApplied" class="flex justify-between text-green-500 font-bold text-[10px] uppercase tracking-widest">
                    <span>Discount (20% OFF)</span>
                    <span>-₦<span x-text="discount.toLocaleString()"></span></span>
                </div>
            </div>
        </div>

        <!-- 6. FINAL ACTION FORM -->
        <form action="{{ route('order.process') }}" method="POST" @submit="isSubmitting = true; localStorage.removeItem('pickwash_cart'); localStorage.removeItem('pickwash_claimed_promo');">
            @csrf
            <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
            <input type="hidden" name="items" value="{{ json_encode($items) }}">
            <input type="hidden" name="subtotal" :value="subtotal">
            <input type="hidden" name="discount" :value="discount">
            <input type="hidden" name="pickup_date" :value="selectedDate">
            <input type="hidden" name="pickup_time" :value="pickupTime">
            <input type="hidden" name="starch_level" :value="starchLevel">

            <div class="fixed bottom-0 left-0 right-0 p-6 bg-white/90 backdrop-blur-xl border-t border-gray-100 rounded-t-[40px] z-[60] shadow-2xl">
                <button type="submit" 
                    :disabled="isSubmitting"
                    class="w-full bg-[#1B85E7] text-white py-6 rounded-[32px] font-black text-lg flex items-center justify-center space-x-2 active:scale-[0.97] transition-all disabled:opacity-50">
                    
                    <template x-if="!isSubmitting">
                        <div class="flex items-center space-x-2">
                            <span>Confirm & Pay • ₦<span x-text="finalTotal.toLocaleString()"></span></span>
                            <ion-icon name="chevron-forward" class="text-xl"></ion-icon>
                        </div>
                    </template>
                    
                    <template x-if="isSubmitting">
                        <div class="flex items-center space-x-2">
                            <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                            <span>Processing...</span>
                        </div>
                    </template>
                </button>
            </div>
        </form>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</x-app-layout>