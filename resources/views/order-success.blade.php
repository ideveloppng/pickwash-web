<x-app-layout>
    <!-- Confetti Logic -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <div class="min-h-screen bg-[#F8FAFC] flex flex-col items-center pt-8 px-8 select-none" 
         x-init="confetti({ particleCount: 150, spread: 70, origin: { y: 0.6 }, colors: ['#1B85E7', '#ffffff'] })">
        
        <div class="w-full flex justify-between items-center mb-10">
            <a href="{{ route('dashboard') }}" class="text-gray-900"><ion-icon name="arrow-back-outline" class="text-2xl"></ion-icon></a>
            <h2 class="text-lg font-black text-gray-900">Payment</h2>
            <span class="text-[#1B85E7] font-black text-lg tracking-tight">PickWash</span>
        </div>

        <!-- Success Visual -->
        <div class="relative mb-12">
            <div class="absolute -top-4 -right-4 text-[#1B85E7] text-3xl animate-pulse"><ion-icon name="sparkles"></ion-icon></div>
            <div class="w-64 h-64 rounded-[60px] overflow-hidden bg-white shadow-2xl shadow-blue-100 flex items-center justify-center p-6 border border-gray-50">
                <!-- Image Fix -->
                <img src="{{ $order->vendor->image ? asset('storage/' . $order->vendor->image) : 'https://images.unsplash.com/photo-1545173153-5d024eeaf3e7?auto=format&fit=crop&q=80&w=400' }}" 
                     class="w-full h-full object-cover rounded-[40px]">
            </div>
        </div>

        <div class="text-center mb-10">
            <h1 class="text-4xl font-[900] text-gray-900 tracking-tighter mb-4">Order Successfully Placed!</h1>
            <p class="text-gray-500 text-sm font-medium leading-relaxed px-4">
                Your laundry is in good hands. A driver will be at your location in <span class="text-[#1B85E7] font-black">30 minutes</span>.
            </p>
        </div>

        <!-- Order Detail Card -->
        <div class="w-full bg-white rounded-[40px] p-8 border border-gray-50 shadow-sm mb-12">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Order ID</p>
                    <h4 class="text-xl font-black text-gray-900 tracking-tight">#PW-{{ $order->id + 1000 }}</h4>
                </div>
                <div class="bg-[#1B85E7] text-white px-4 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest">
                    {{ strtoupper($order->payment_status) }}
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 border-t border-gray-50 pt-6">
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Pickup Schedule</p>
                    <div class="flex items-center text-sm font-black text-gray-900 space-x-2">
                        <ion-icon name="calendar" class="text-[#1B85E7]"></ion-icon>
                        <span>{{ $order->pickup_date }}</span>
                    </div>
                    <p class="text-[10px] font-bold text-gray-400 mt-1 uppercase tracking-tighter">{{ $order->pickup_time }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Total Paid</p>
                    <p class="text-2xl font-black text-[#1B85E7]">₦{{ number_format($order->total_amount) }}</p>
                </div>
            </div>
        </div>

        <!-- FINAL ACTIONS (FIXED BUTTON) -->
        <div class="w-full space-y-6">
            <!-- Functional Tracking Link -->
            <a href="{{ route('orders.track', $order->id) }}" class="w-full bg-[#1B85E7] text-white py-6 rounded-[32px] font-black text-lg flex items-center justify-center space-x-3 shadow-2xl shadow-blue-100 active:scale-[0.97] transition-all">
                <ion-icon name="map-outline" class="text-2xl"></ion-icon>
                <span>Track Order Progress</span>
            </a>
            <div class="text-center">
                <a href="{{ route('dashboard') }}" class="text-[#1B85E7] font-black text-base hover:underline">Back to Home</a>
            </div>
        </div>

        <p class="mt-12 text-[10px] font-bold text-gray-300 uppercase tracking-widest">Thank you for choosing PickWash Abuja</p>
    </div>
</x-app-layout>