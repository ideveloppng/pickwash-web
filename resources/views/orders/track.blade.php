<x-app-layout>
    <div class="p-6 space-y-8">
        <header class="flex items-center space-x-4">
            <a href="{{ route('customer.orders') }}" class="text-gray-900 text-2xl"><ion-icon name="arrow-back"></ion-icon></a>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Track Order</h1>
        </header>

        <div class="bg-white rounded-[40px] p-8 shadow-xl shadow-blue-100/20 border border-gray-50 text-center">
            <div class="w-20 h-20 bg-blue-50 text-[#1B85E7] rounded-3xl flex items-center justify-center mx-auto mb-4 text-4xl shadow-inner">
                <ion-icon name="shirt"></ion-icon>
            </div>
            <h2 class="text-xl font-black text-gray-900">{{ $order->vendor->name }}</h2>
            <p class="text-[10px] font-black text-[#1B85E7] uppercase tracking-[0.2em]">#PW-{{ $order->id + 1000 }}</p>
        </div>

        <!-- TRACKING STEPPER -->
        <div class="px-4 space-y-10 relative">
            <div class="absolute left-9 top-4 bottom-4 w-1 bg-gray-100 -z-10 rounded-full">
                <div class="bg-[#1B85E7] w-full rounded-full transition-all duration-1000" 
                    style="height: {{ $order->status == 'pending' ? '10%' : ($order->status == 'picked_up' ? '40%' : ($order->status == 'cleaning' ? '70%' : '100%')) }}%">
                </div>
            </div>

            @foreach([
                'pending' => ['label' => 'Order Placed', 'icon' => 'checkmark-circle'],
                'picked_up' => ['label' => 'Picked Up', 'icon' => 'car'],
                'cleaning' => ['label' => 'In Cleaning', 'icon' => 'water'],
                'delivered' => ['label' => 'Delivered', 'icon' => 'home']
            ] as $key => $step)
            <div class="flex items-center space-x-6">
                <div class="w-10 h-10 rounded-full flex items-center justify-center border-4 border-[#F8FAFC] shadow-sm
                    {{ $order->status == $key || ($loop->index < array_search($order->status, array_keys($pipeline ?? []))) ? 'bg-[#1B85E7] text-white' : 'bg-white text-gray-300' }}">
                    <ion-icon name="{{ $step['icon'] }}" class="text-xl"></ion-icon>
                </div>
                <div>
                    <h4 class="font-black text-sm {{ $order->status == $key ? 'text-gray-900' : 'text-gray-400' }}">{{ $step['label'] }}</h4>
                    <p class="text-[9px] font-bold text-gray-300 uppercase">Abuja Logistics Hub</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>