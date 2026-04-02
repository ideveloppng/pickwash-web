<x-app-layout>
    <div x-data="{ 
        selectedDate: '{{ date('Y-m-d') }}', 
        pickupTime: '09:00',
        deliveryAddress: '{{ auth()->user()->addresses->first()->address_line ?? '123 Main St, Abuja' }}',
        customerName: '{{ auth()->user()->name }}', 
        customerPhone: '{{ auth()->user()->phone }}',
        isSubmitting: false,

        // CALCULATIONS
        distance: {{ $distance }}, 
        baseFee: {{ $vendor->delivery_base_fee }}, 
        perKmFee: {{ $vendor->delivery_fee_per_km }},
        
        get deliveryCharge() { 
            return Math.round(this.baseFee + (this.distance * this.perKmFee)); 
        },

        // PROMO & EXPRESS STATE
        promoCode: localStorage.getItem('pickwash_claimed_promo') || '', 
        discount: 0, 
        promoApplied: false,
        isExpress: false, 
        expressFee: {{ $vendor->express_fee ?? 0 }}, 
        subtotal: {{ $total }},

        get finalTotal() { 
            let base = (this.subtotal + this.deliveryCharge) - this.discount; 
            return this.isExpress ? base + this.expressFee : base; 
        },

        applyPromo() { 
            if(!this.promoCode) return; 
            // Fixed 20% logic as requested
            this.discount = Math.round(this.subtotal * 0.20); 
            this.promoApplied = true; 
        },
        
        removePromo() { 
            this.discount = 0; 
            this.promoApplied = false; 
            this.promoCode = ''; 
            localStorage.removeItem('pickwash_claimed_promo'); 
        }
    }" x-init="if(promoCode) applyPromo()">
        
        <header class="sticky top-0 z-50 bg-[#F8FAFC]/90 backdrop-blur-xl px-6 py-5 flex items-center justify-between border-b border-gray-100/50">
            <a href="{{ url()->previous() }}" class="text-gray-900 flex justify-center w-10 h-10 bg-white rounded-xl shadow-sm border">
                <ion-icon name="arrow-back-outline" class="text-2xl mt-1.5"></ion-icon>
            </a>
            <h1 class="text-lg font-black text-gray-900 uppercase tracking-widest">Finalize Order</h1>
            <div class="w-10"></div>
        </header>

        <div class="px-6 py-8 space-y-8 pb-56 mt-4">
            <!-- 1. DISTANCE DISPLAY -->
            <div class="bg-blue-600 text-white p-6 rounded-[32px] shadow-xl relative overflow-hidden">
                <p class="text-[10px] font-black uppercase opacity-60">Estimated Trip</p>
                <h3 class="text-2xl font-black"><span x-text="distance.toFixed(1)"></span> Kilometers</h3>
                <ion-icon name="navigate" class="absolute -right-4 -bottom-4 text-8xl opacity-10"></ion-icon>
            </div>

            <!-- 2. ITEMS SUMMARY -->
            <div class="bg-white rounded-[32px] p-6 shadow-sm border border-gray-50">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4 text-center">Bag Summary</h3>
                <div class="space-y-3">
                    @foreach($items as $item)
                    <div class="flex justify-between items-center text-sm">
                        <span class="font-bold text-gray-700">{{ $item['qty'] }}x {{ $item['name'] }}</span>
                        <span class="font-black text-gray-900">₦{{ number_format($item['price'] * $item['qty']) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- 3. DATE & TIME SELECTION -->
            <div class="grid grid-cols-1 gap-4">
                <div class="flex space-x-2">
                    <input type="date" x-model="selectedDate" min="{{ date('Y-m-d') }}" class="flex-1 bg-white border-none rounded-[20px] py-4 px-6 font-black shadow-sm text-sm focus:ring-2 focus:ring-blue-600">
                    <input type="time" x-model="pickupTime" class="flex-1 bg-white border-none rounded-[20px] py-4 px-6 font-black shadow-sm text-sm focus:ring-2 focus:ring-blue-600">
                </div>
                
                <!-- EXPRESS TOGGLE -->
                @if($vendor->offers_express)
                <div class="bg-white rounded-[32px] p-6 border-2 border-indigo-50 flex items-center justify-between shadow-sm transition-all" x-bind:class="isExpress ? 'border-indigo-500 bg-indigo-50/20' : ''">
                    <div class="flex items-center space-x-4">
                        <ion-icon name="rocket" class="text-3xl text-indigo-600"></ion-icon>
                        <div>
                            <h4 class="font-black text-gray-900 text-sm uppercase leading-none">Express Service</h4>
                            <p class="text-[10px] font-bold text-indigo-400 mt-1">+₦{{ number_format($vendor->express_fee) }} Fee</p>
                        </div>
                    </div>
                    <button type="button" @click="isExpress = !isExpress" class="w-14 h-8 rounded-full p-1 transition-all" x-bind:class="isExpress ? 'bg-indigo-600' : 'bg-gray-200'">
                        <div class="bg-white w-6 h-6 rounded-full transform transition" x-bind:class="isExpress ? 'translate-x-6' : 'translate-x-0'"></div>
                    </button>
                </div>
                @endif
            </div>

            <!-- 4. PROMO SECTION -->
            <div class="bg-white rounded-[32px] p-6 border border-gray-100 shadow-sm">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Promo Voucher</h3>
                <div class="relative flex items-center">
                    <input type="text" x-model="promoCode" x-bind:disabled="promoApplied" placeholder="ABUJA20" class="w-full bg-gray-50 border-none rounded-2xl py-4 pl-6 pr-24 font-bold text-sm uppercase tracking-widest">
                    <button type="button" @click="promoApplied ? removePromo() : applyPromo()" 
                        class="absolute right-2 px-4 py-2 rounded-xl font-black text-[10px] uppercase transition-all"
                        x-bind:class="promoApplied ? 'bg-red-50 text-red-500' : 'bg-blue-600 text-white shadow-lg'">
                        <span x-text="promoApplied ? 'Remove' : 'Apply'"></span>
                    </button>
                </div>
                <div x-show="promoApplied" x-transition class="mt-3 text-[9px] text-green-600 font-black uppercase flex items-center">
                    <ion-icon name="checkmark-circle" class="mr-1 text-lg"></ion-icon> 20% Discount Applied
                </div>
            </div>

            <!-- 5. DELIVERY DETAILS -->
            <div class="bg-white rounded-[40px] p-8 border border-gray-50 space-y-5 shadow-sm">
                <h3 class="text-xs font-black text-blue-600 uppercase tracking-widest leading-none">Abuja Delivery Details</h3>
                <input type="text" x-model="customerName" class="w-full bg-gray-50 border-none rounded-xl py-4 px-6 font-bold text-sm" placeholder="Full Name">
                <input type="text" x-model="customerPhone" class="w-full bg-gray-50 border-none rounded-xl py-4 px-6 font-bold text-sm" placeholder="Phone Number">
                <textarea x-model="deliveryAddress" class="w-full bg-gray-50 border-none rounded-xl py-4 px-6 font-bold text-sm" placeholder="Street Address"></textarea>
            </div>

            <!-- 6. BILLING BREAKDOWN -->
            <div class="bg-white rounded-[32px] p-8 space-y-4 border border-gray-100 shadow-sm">
                <div class="flex justify-between text-gray-400 font-bold text-[10px] uppercase"><span>Subtotal</span><span>₦{{ number_format($total) }}</span></div>
                <div class="flex justify-between text-blue-600 font-bold text-[10px] uppercase"><span>Delivery Fee</span><span>+₦<span x-text="deliveryCharge.toLocaleString()"></span></span></div>
                <div x-show="isExpress" class="flex justify-between text-indigo-500 font-bold text-[10px] uppercase"><span>Express Upgrade</span><span>+₦{{ number_format($vendor->express_fee ?? 0) }}</span></div>
                <div x-show="promoApplied" class="flex justify-between text-green-500 font-bold text-[10px] uppercase"><span>Promo (20% OFF)</span><span>-₦<span x-text="discount.toLocaleString()"></span></span></div>
            </div>
        </div>

        <!-- 7. FORM SUBMISSION -->
        <form action="{{ route('order.process') }}" method="POST" @submit="isSubmitting = true; localStorage.removeItem('pickwash_cart'); localStorage.removeItem('pickwash_claimed_promo');">
            @csrf
            <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
            <input type="hidden" name="items" value="{{ json_encode($items) }}">
            <input type="hidden" name="subtotal" x-bind:value="subtotal">
            <input type="hidden" name="distance" x-bind:value="distance">
            <input type="hidden" name="discount" x-bind:value="discount">
            <input type="hidden" name="is_express" x-bind:value="isExpress">
            <input type="hidden" name="express_amount" x-bind:value="expressFee">
            <input type="hidden" name="pickup_date" x-bind:value="selectedDate">
            <input type="hidden" name="pickup_time" x-bind:value="pickupTime">

            <div class="fixed bottom-0 left-0 right-0 p-6 bg-white/90 backdrop-blur-xl border-t border-gray-100 rounded-t-[40px] z-[60] shadow-2xl">
                <button type="submit" x-bind:disabled="isSubmitting" class="w-full bg-blue-600 text-white py-6 rounded-[32px] font-black text-lg flex items-center justify-center active:scale-[0.97] transition-all disabled:opacity-50 uppercase tracking-widest">
                    <span x-show="!isSubmitting">Proceed to Pay • ₦<span x-text="finalTotal.toLocaleString()"></span></span>
                    <span x-show="isSubmitting">Processing...</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>