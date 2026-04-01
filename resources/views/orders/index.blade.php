<x-app-layout>
    <div class="p-6 space-y-10 pb-40">
        <header>
            <h1 class="text-3xl font-[900] text-gray-900 tracking-tighter">My Laundry</h1>
            <p class="text-gray-400 text-xs font-black uppercase tracking-[0.2em] mt-1">Track Progress</p>
        </header>

        <!-- ACTIVE ORDERS -->
        <div class="space-y-6">
            <h3 class="text-[10px] font-black text-[#1B85E7] uppercase tracking-[0.2em] ml-2">Active Cleaning</h3>
            @forelse($activeOrders as $order)
            <div class="bg-white rounded-[40px] p-8 shadow-xl shadow-blue-100/20 border border-gray-50 relative overflow-hidden">
                <div class="flex justify-between items-start mb-8">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-[#1B85E7]">
                            <ion-icon name="shirt" class="text-3xl"></ion-icon>
                        </div>
                        <div>
                            <h4 class="text-lg font-black text-gray-900 leading-none">{{ $order->vendor->name }}</h4>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">#PW-{{ $order->id + 1000 }}</p>
                        </div>
                    </div>
                    <span class="bg-blue-600 text-white px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-lg shadow-blue-200">
                        {{ str_replace('_', ' ', $order->status) }}
                    </span>
                </div>

                <!-- PROGRESS TRACKER -->
                <div class="relative px-2">
                    <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                        @php
                            $progress = match($order->status) {
                                'pending' => 25,
                                'picked_up' => 50,
                                'cleaning' => 75,
                                'out_for_delivery' => 90,
                                default => 10,
                            };
                        @endphp
                        <div class="h-full bg-gradient-to-r from-[#1B85E7] to-blue-400 transition-all duration-1000" style="width: {{ $progress }}%"></div>
                    </div>
                    <div class="flex justify-between mt-4">
                        <span class="text-[9px] font-black text-[#1B85E7] uppercase">Placed</span>
                        <span class="text-[9px] font-black {{ $progress >= 50 ? 'text-[#1B85E7]' : 'text-gray-300' }} uppercase">Picked</span>
                        <span class="text-[9px] font-black {{ $progress >= 75 ? 'text-[#1B85E7]' : 'text-gray-300' }} uppercase">Ready</span>
                    </div>
                </div>

                <!-- ACTIONS: TRACK & RECEIPT -->
                <div class="flex space-x-3 mt-8 pt-6 border-t border-gray-50">
                    <a href="{{ route('orders.track', $order->id) }}" class="flex-1 bg-[#1B85E7] text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest text-center shadow-lg shadow-blue-100 active:scale-95 transition-all">Track Order</a>
                    <a href="{{ route('receipt.view', $order->id) }}" class="flex-1 bg-white border border-gray-100 text-gray-400 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest text-center active:scale-95 transition-all">View Receipt</a>
                </div>
            </div>
            @empty
            <div class="py-12 text-center bg-white rounded-[40px] border-2 border-dashed border-gray-100">
                <ion-icon name="shirt-outline" class="text-4xl text-gray-200 mb-2"></ion-icon>
                <p class="text-gray-400 font-bold text-[10px] uppercase tracking-widest">No Active Laundry Jobs</p>
            </div>
            @endforelse
        </div>

        <!-- HISTORY SECTION -->
        <div class="space-y-4">
            <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">History</h3>
            @foreach($historyOrders as $order)
            <div class="bg-white/60 p-5 rounded-[32px] border border-gray-50 flex items-center justify-between opacity-80 group hover:opacity-100 transition-all">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-green-50 text-green-500 rounded-xl flex items-center justify-center">
                        <ion-icon name="checkmark-done" class="text-2xl"></ion-icon>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-700 text-sm leading-none">{{ $order->vendor->name }}</h4>
                        <p class="text-[10px] font-bold text-gray-400 mt-1 uppercase">{{ $order->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="font-black text-gray-900 text-sm">₦{{ number_format($order->total_amount) }}</p>
                        <p class="text-[8px] font-bold text-green-600 uppercase tracking-widest">Delivered</p>
                    </div>
                    <a href="{{ route('receipt.view', $order->id) }}" class="w-10 h-10 bg-white border border-gray-100 rounded-xl flex items-center justify-center text-gray-400 hover:text-[#1B85E7] hover:border-[#1B85E7]/30 transition-all">
                        <ion-icon name="receipt-outline" class="text-xl"></ion-icon>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>