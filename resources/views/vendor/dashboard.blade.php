<x-vendor-layout>
    <!-- MAIN CONTENT AREA -->
    <div class="p-6 lg:p-10 space-y-12 bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50/20 min-h-screen">

        <!-- WELCOME SECTION -->
        <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 rounded-3xl p-8 text-white shadow-2xl shadow-blue-500/25">
            <div class="flex items-center justify-between">
                <div>
                    @php
                        $hour = now()->hour;
                        $greeting = ($hour < 12) ? 'Good Morning' : (($hour < 17) ? 'Good Afternoon' : 'Good Evening');
                    @endphp
                    <h2 class="text-3xl font-black tracking-tight mb-2">{{ $greeting }}, {{ $vendor->name }}!</h2>
                    <p class="text-blue-100 text-lg">Ready to serve Abuja today? Here is your shop's performance.</p>
                </div>
                <div class="hidden lg:block text-5xl opacity-20">
                    <ion-icon name="sparkles-outline"></ion-icon>
                </div>
            </div>
        </div>

        <!-- 1. ANALYTICS -->
        <div class="space-y-6">
            <h3 class="text-2xl font-black text-gray-900 tracking-tight">Real-time Performance</h3>
            <div class="flex lg:grid lg:grid-cols-4 overflow-x-auto space-x-6 lg:space-x-0 lg:gap-8 no-scrollbar pb-4">
                <!-- Revenue -->
                <div class="min-w-[220px] lg:min-w-0 flex-1 bg-gradient-to-br from-green-500 to-emerald-600 p-8 rounded-3xl shadow-xl text-white transition-all hover:scale-105">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center mb-4"><ion-icon name="cash" class="text-xl"></ion-icon></div>
                    <p class="text-green-100 text-[10px] font-black uppercase tracking-widest mb-1">Revenue</p>
                    <h3 class="text-3xl font-black">₦{{ number_format($stats['revenue']) }}</h3>
                </div>
                <!-- Orders -->
                <div class="min-w-[220px] lg:min-w-0 flex-1 bg-gradient-to-br from-blue-500 to-blue-600 p-8 rounded-3xl shadow-xl text-white transition-all hover:scale-105">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center mb-4"><ion-icon name="bag-handle" class="text-xl"></ion-icon></div>
                    <p class="text-blue-100 text-[10px] font-black uppercase tracking-widest mb-1">Total Orders</p>
                    <h3 class="text-3xl font-black">{{ $stats['total_orders'] }}</h3>
                </div>
                <!-- Customers -->
                <div class="min-w-[220px] lg:min-w-0 flex-1 bg-gradient-to-br from-purple-500 to-purple-600 p-8 rounded-3xl shadow-xl text-white transition-all hover:scale-105">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center mb-4"><ion-icon name="people" class="text-xl"></ion-icon></div>
                    <p class="text-purple-100 text-[10px] font-black uppercase tracking-widest mb-1">Customers</p>
                    <h3 class="text-3xl font-black">{{ $stats['new_customers'] }}</h3>
                </div>
                <!-- Pending -->
                <div class="min-w-[220px] lg:min-w-0 flex-1 bg-gradient-to-br from-orange-500 to-orange-600 p-8 rounded-3xl shadow-xl text-white transition-all hover:scale-105">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center mb-4"><ion-icon name="time" class="text-xl"></ion-icon></div>
                    <p class="text-orange-100 text-[10px] font-black uppercase tracking-widest mb-1">Pending</p>
                    <h3 class="text-3xl font-black">{{ $stats['pending_pickups'] }}</h3>
                </div>
            </div>
        </div>

        <!-- 2. PIPELINE SECTION -->
        <div x-data="{ active: 'pending' }" class="space-y-8">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Active Job Pipeline</h2>
                <a href="{{ route('vendor.orders') }}" class="text-[#1B85E7] text-xs font-black uppercase tracking-widest">Manage All →</a>
            </div>

            <!-- Tabs -->
            <div class="flex overflow-x-auto space-x-4 no-scrollbar pb-6 sticky top-[88px] lg:top-0 bg-transparent z-30 pt-2 -mx-6 px-6">
                @foreach(['pending' => 'Pending', 'picked_up' => 'In Bag', 'cleaning' => 'In Wash', 'out_for_delivery' => 'Dispatch'] as $key => $label)
                <button @click="active = '{{ $key }}'"
                    :class="active === '{{ $key }}' ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-xl' : 'bg-white/80 text-gray-600 border border-gray-200/50'"
                    class="px-8 py-4 rounded-2xl text-sm font-black transition-all whitespace-nowrap">
                    {{ $label }}
                </button>
                @endforeach
            </div>

            <!-- List -->
            <div class="space-y-6">
                @foreach($pipeline as $status => $orders)
                <div x-show="active === '{{ $status }}'" x-transition class="space-y-6">
                    @forelse($orders as $order)
                    <div class="bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 border border-gray-100/50 transition-all duration-300">
                        <div class="flex justify-between items-start mb-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-[#1B85E7] flex items-center justify-center font-black text-lg shadow-inner">
                                    {{ substr($order->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="text-lg font-black text-gray-900 leading-none">{{ $order->user->name }}</h4>
                                    <p class="text-[11px] font-bold text-gray-400 mt-2"><ion-icon name="time-outline" class="align-middle mr-1"></ion-icon> {{ $order->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <h4 class="text-xl font-black text-blue-600">₦{{ number_format($order->total_amount) }}</h4>
                                <p class="text-[10px] font-black text-gray-400 uppercase">#PW-{{ $order->id + 1000 }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3 mb-8">
                            @foreach($order->items as $item)
                            <span class="bg-gray-100 text-gray-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase">{{ $item['qty'] }}x {{ $item['name'] }}</span>
                            @endforeach
                        </div>

                        <form action="{{ route('vendor.order.status', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-[#1B85E7] text-white py-5 rounded-2xl font-black text-sm uppercase shadow-lg shadow-blue-100 active:scale-[0.98] transition-all flex items-center justify-center space-x-2">
                                <span>{{ $status === 'pending' ? 'Accept Order' : ($status === 'picked_up' ? 'Move to Wash' : ($status === 'cleaning' ? 'Ready for Delivery' : 'Mark Delivered')) }}</span>
                                <ion-icon name="chevron-forward-circle" class="text-xl"></ion-icon>
                            </button>
                        </form>
                    </div>
                    @empty
                    <div class="py-20 text-center bg-white/50 rounded-3xl border-2 border-dashed border-gray-100">
                        <ion-icon name="sparkles-outline" class="text-4xl text-gray-200 mb-2"></ion-icon>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">No active jobs in this category</p>
                    </div>
                    @endforelse
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-vendor-layout>