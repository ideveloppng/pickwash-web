<x-app-layout>
    <div class="p-6 space-y-10 pb-40">
        <header>
            <h1 class="text-3xl font-[900] text-gray-900 tracking-tighter leading-none">My Laundry</h1>
            <p class="text-gray-400 text-xs font-black uppercase mt-1">Abuja Progress Tracker</p>
        </header>

        <!-- ACTIVE ORDERS -->
        <div class="space-y-6">
            <h3 class="text-[10px] font-black text-[#1B85E7] uppercase tracking-[0.2em] ml-2">Live Activity</h3>
            @forelse($activeOrders as $order)
            <div class="bg-white rounded-[40px] p-8 shadow-xl shadow-blue-100/20 border border-gray-50 relative overflow-hidden">
                <div class="flex justify-between items-start mb-8">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-[#1B85E7] text-3xl">
                            <ion-icon name="shirt"></ion-icon>
                        </div>
                        <div>
                            <h4 class="text-lg font-black text-gray-900 leading-none">{{ $order->vendor->name }}</h4>
                            <p class="text-[10px] font-bold text-gray-400 uppercase mt-2">#PW-{{ $order->id + 1000 }}</p>
                        </div>
                    </div>
                    <span class="bg-blue-600 text-white px-4 py-1.5 rounded-xl text-[9px] font-black uppercase">{{ $order->status }}</span>
                </div>
                
                @php $progress = match($order->status) { 'pending' => 25, 'picked_up' => 50, 'cleaning' => 75, 'out_for_delivery' => 90, default => 10 }; @endphp
                <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#1B85E7] to-blue-400 transition-all duration-1000" style="width: {{ $progress }}%"></div>
                </div>
                <div class="flex justify-between mt-4">
                    <span class="text-[9px] font-black text-[#1B85E7] uppercase">Placed</span>
                    <span class="text-[9px] font-black {{ $progress >= 50 ? 'text-[#1B85E7]' : 'text-gray-300' }} uppercase">Picked</span>
                    <span class="text-[9px] font-black {{ $progress >= 75 ? 'text-[#1B85E7]' : 'text-gray-300' }} uppercase">Ready</span>
                </div>

                <div class="flex space-x-3 mt-8 pt-6 border-t border-gray-50">
                    <a href="{{ route('orders.track', $order->id) }}" class="flex-1 bg-[#1B85E7] text-white py-3 rounded-2xl font-black text-[10px] uppercase text-center shadow-lg active:scale-95 transition-all">Track</a>
                    <a href="{{ route('receipt.view', $order->id) }}" class="flex-1 bg-white border border-gray-100 text-gray-400 py-3 rounded-2xl font-black text-[10px] uppercase text-center active:scale-95 transition-all">Receipt</a>
                </div>
            </div>
            @empty
            <div class="py-12 text-center bg-white rounded-[40px] border-2 border-dashed border-gray-100 font-bold text-gray-300 uppercase text-[10px]">No active jobs</div>
            @endforelse
        </div>

        <!-- HISTORY SECTION -->
        <div class="space-y-4">
            <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">History</h3>
            @foreach($historyOrders as $order)
            <div class="bg-white/60 p-6 rounded-[32px] border border-gray-50 flex flex-col space-y-4 opacity-90">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-green-50 text-green-500 rounded-xl flex items-center justify-center text-2xl"><ion-icon name="checkmark-done"></ion-icon></div>
                        <div>
                            <h4 class="font-black text-gray-700 text-sm leading-none">{{ $order->vendor->name }}</h4>
                            <p class="text-[10px] font-bold text-gray-400 mt-1 uppercase">{{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('receipt.view', $order->id) }}" class="w-10 h-10 bg-white border border-gray-100 rounded-xl flex items-center justify-center text-gray-400 hover:text-[#1B85E7] transition-all">
                        <ion-icon name="receipt-outline" class="text-xl"></ion-icon>
                    </a>
                </div>
                
                @if(!$order->review)
                <a href="{{ route('orders.rate', $order->id) }}" class="w-full bg-[#E3F2FD] text-[#1B85E7] py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest text-center shadow-sm active:scale-95 transition-all">Rate this Service</a>
                @else
                <div class="flex items-center space-x-1 text-yellow-400 px-1">
                    @for($i=1; $i<=5; $i++)
                        <ion-icon name="{{ $i <= $order->review->rating ? 'star' : 'star-outline' }}"></ion-icon>
                    @endfor
                    <span class="text-[9px] text-gray-400 font-bold ml-2 uppercase">Your Review Submitted</span>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>