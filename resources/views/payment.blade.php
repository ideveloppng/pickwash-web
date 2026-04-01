<x-app-layout>
    <div x-data="{ method: 'paystack', fileName: '' }">
        <!-- 1. STICKY HEADER -->
        <div class="sticky top-0 z-50 bg-[#F8FAFC]/90 backdrop-blur-xl px-6 py-5 flex items-center justify-between border-b border-gray-100/50">
            <a href="{{ url()->previous() }}" class="text-gray-900 flex items-center justify-center w-10 h-10 bg-white rounded-xl shadow-sm border border-gray-100 active:scale-90 transition-transform">
                <ion-icon name="arrow-back-outline" class="text-xl"></ion-icon>
            </a>
            <h2 class="text-lg font-[900] text-gray-900 tracking-tight">Checkout</h2>
            <div class="w-10"></div>
        </div>

        <div class="px-6 py-8 space-y-8 pb-64">
            <!-- 2. ORDER SUMMARY -->
            <div class="bg-white rounded-[40px] p-8 shadow-xl shadow-blue-100/10 border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Bag Contents</h3>
                    <span class="text-[10px] font-black text-[#1B85E7] uppercase tracking-widest">{{ $order->vendor->name }}</span>
                </div>
                
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-50 text-[#1B85E7] rounded-lg flex items-center justify-center text-[10px] font-black">{{ $item['qty'] }}x</div>
                            <span class="text-sm font-bold text-gray-700">{{ $item['name'] }}</span>
                        </div>
                        <span class="text-sm font-black text-gray-900">₦{{ number_format($item['price'] * $item['qty']) }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="mt-6 pt-6 border-t border-gray-50 space-y-3">
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-sm font-black text-gray-900 uppercase tracking-tighter">Total to Pay</span>
                        <span class="text-2xl font-[900] text-[#1B85E7]">₦{{ number_format($order->total_amount) }}</span>
                    </div>
                </div>
            </div>

            <!-- 3. PAYMENT METHODS -->
            <div class="space-y-4">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Choose Payment Method</h3>
                
                <!-- PAYSTACK -->
                <label @click="method = 'paystack'" class="block bg-white p-6 rounded-[32px] border-2 cursor-pointer transition-all shadow-sm" :class="method === 'paystack' ? 'border-[#1B85E7] bg-blue-50/20' : 'border-gray-50'">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-[#1B85E7]"><ion-icon name="card" class="text-2xl"></ion-icon></div>
                            <h4 class="font-black text-gray-900">Paystack (Online)</h4>
                        </div>
                        <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center" :class="method === 'paystack' ? 'border-[#1B85E7]' : 'border-gray-200'">
                            <div x-show="method === 'paystack'" class="w-3 h-3 bg-[#1B85E7] rounded-full"></div>
                        </div>
                    </div>
                </label>

                <!-- BANK TRANSFER -->
                <label @click="method = 'bank_transfer'" class="block bg-white p-6 rounded-[32px] border-2 cursor-pointer transition-all shadow-sm" :class="method === 'bank_transfer' ? 'border-[#1B85E7] bg-blue-50/20' : 'border-gray-50'">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center text-orange-600"><ion-icon name="business" class="text-2xl"></ion-icon></div>
                            <h4 class="font-black text-gray-900">Bank Transfer</h4>
                        </div>
                        <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center" :class="method === 'bank_transfer' ? 'border-[#1B85E7]' : 'border-gray-200'">
                            <div x-show="method === 'bank_transfer'" class="w-3 h-3 bg-[#1B85E7] rounded-full"></div>
                        </div>
                    </div>
                    <div x-show="method === 'bank_transfer'" x-transition class="mt-6 pt-6 border-t border-blue-100 space-y-4">
                        <div class="bg-white p-4 rounded-2xl border border-blue-50">
                            <p class="text-[10px] font-black text-gray-400 uppercase">GTBank Abuja</p>
                            <p class="text-sm font-black text-gray-900 uppercase">PickWash Hub • 0123456789</p>
                        </div>
                        <label class="w-full h-14 bg-gray-50 rounded-2xl border-2 border-dashed flex items-center justify-center cursor-pointer">
                            <input type="file" name="proof" form="payment-form" class="hidden" @change="fileName = $event.target.files[0].name">
                            <span class="text-xs font-black text-gray-400 uppercase" x-text="fileName || 'Upload Transfer Receipt'"></span>
                        </label>
                    </div>
                </label>

                <!-- CASH -->
                <label @click="method = 'cash'" class="block bg-white p-6 rounded-[32px] border-2 cursor-pointer transition-all shadow-sm" :class="method === 'cash' ? 'border-[#1B85E7] bg-blue-50/20' : 'border-gray-50'">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-green-600"><ion-icon name="cash" class="text-2xl"></ion-icon></div>
                            <h4 class="font-black text-gray-900">Cash on Delivery</h4>
                        </div>
                        <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center" :class="method === 'cash' ? 'border-[#1B85E7]' : 'border-gray-200'">
                            <div x-show="method === 'cash'" class="w-3 h-3 bg-[#1B85E7] rounded-full"></div>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        <!-- 4. FIXED ACTION FOOTER -->
        <div class="fixed bottom-0 left-0 right-0 p-6 bg-white/90 backdrop-blur-2xl border-t border-gray-100 z-[60] rounded-t-[44px] shadow-2xl">
            <form id="payment-form" action="{{ route('payment.complete', $order->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="payment_method" :value="method">
                <button type="submit" class="w-full bg-[#1B85E7] text-white py-6 rounded-[32px] font-[900] text-lg flex items-center justify-center space-x-3 shadow-xl active:scale-[0.97] transition-all">
                    <span x-text="method === 'paystack' ? 'Proceed to Paystack' : (method === 'bank_transfer' ? 'Upload & Confirm' : 'Place Abuja Order')"></span>
                    <ion-icon name="arrow-forward-circle" class="text-2xl"></ion-icon>
                </button>
            </form>
        </div>
    </div>
</x-app-layout>