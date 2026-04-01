<x-vendor-layout>
    <!-- MAIN CONTENT -->
    <div class="p-6 lg:p-10 space-y-12 bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50/20 min-h-screen">

        <!-- HEADER SECTION -->
        <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 rounded-3xl p-8 text-white shadow-2xl shadow-blue-500/25">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-black tracking-tight mb-2">Order History</h2>
                    <p class="text-blue-100 text-lg">Detailed overview of your Abuja shop performance</p>
                </div>
                <div class="hidden lg:block">
                    <div class="w-20 h-20 bg-white/10 rounded-full flex items-center justify-center backdrop-blur-sm">
                        <ion-icon name="list" class="text-4xl text-white"></ion-icon>
                    </div>
                </div>
            </div>
        </div>

        <!-- FILTER TABS & SUMMARY -->
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-gray-100/50 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex overflow-x-auto space-x-3 no-scrollbar">
                <a href="{{ route('vendor.orders', ['status' => 'all']) }}"
                    class="px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all hover:scale-105 {{ $status == 'all' ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg' : 'bg-gray-50 text-gray-500 border border-gray-100' }}">
                    All
                </a>
                <a href="{{ route('vendor.orders', ['status' => 'pending']) }}"
                    class="px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all hover:scale-105 {{ $status == 'pending' ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg' : 'bg-gray-50 text-gray-500 border border-gray-100' }}">
                    Pending
                </a>
                <a href="{{ route('vendor.orders', ['status' => 'delivered']) }}"
                    class="px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all hover:scale-105 {{ $status == 'delivered' ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'bg-gray-50 text-gray-500 border border-gray-100' }}">
                    Completed
                </a>
            </div>
            <div class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] bg-gray-50 px-4 py-2 rounded-xl border border-gray-100">
                Found {{ $orders->count() }} Results
            </div>
        </div>

        <!-- ORDERS TABLE -->
        <div class="bg-white rounded-[40px] shadow-2xl shadow-gray-200/50 border border-gray-100/50 overflow-hidden">
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left border-collapse min-w-[900px]">
                    <thead>
                        <tr class="bg-gradient-to-r from-gray-50 to-white">
                            <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">Order ID</th>
                            <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">Customer</th>
                            <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">Bag Items</th>
                            <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">Pickup Date</th>
                            <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">Revenue</th>
                            <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100 text-center">Status</th>
                            <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($orders as $order)
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <td class="px-8 py-6 whitespace-nowrap"><span class="font-black text-gray-900">#PW-{{ $order->id + 1000 }}</span></td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-100 to-blue-50 text-[#1B85E7] flex items-center justify-center font-black text-xs">{{ substr($order->user->name, 0, 1) }}</div>
                                    <div><p class="text-sm font-black text-gray-800 leading-none">{{ $order->user->name }}</p><p class="text-[10px] text-gray-400 font-bold mt-1 uppercase">{{ $order->user->phone ?? 'No Phone' }}</p></div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="bg-[#E3F2FD] text-[#1B85E7] px-3 py-1 rounded-lg text-[10px] font-black uppercase border border-white">{{ collect($order->items)->sum('qty') }} Items</span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap"><div class="flex items-center text-gray-600 font-bold text-xs"><ion-icon name="calendar-outline" class="mr-2 text-blue-500 text-base"></ion-icon>{{ $order->pickup_date }}</div></td>
                            <td class="px-8 py-6 whitespace-nowrap"><p class="text-sm font-black text-gray-900 leading-none">₦{{ number_format($order->total_amount) }}</p><p class="text-[9px] text-[#1B85E7] font-black uppercase mt-1">{{ str_replace('_', ' ', $order->payment_method) }}</p></td>
                            <td class="px-8 py-6 whitespace-nowrap text-center">
                                <span class="inline-flex px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest
                                    @if($order->status == 'delivered') bg-green-100 text-green-600
                                    @elseif($order->status == 'pending') bg-orange-100 text-orange-600
                                    @else bg-blue-100 text-[#1B85E7] @endif">
                                    {{ str_replace('_', ' ', $order->status) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end space-x-2">
                                    <!-- RECEIPT BUTTON -->
                                    <a href="{{ route('receipt.view', $order->id) }}" target="_blank" class="w-10 h-10 bg-blue-50 text-[#1B85E7] rounded-xl flex items-center justify-center hover:bg-[#1B85E7] hover:text-white transition-all shadow-sm border border-blue-50">
                                        <ion-icon name="receipt-outline" class="text-xl"></ion-icon>
                                    </a>
                                    <!-- TRACK BUTTON -->
                                    <button class="w-10 h-10 bg-gray-50 text-gray-400 rounded-xl flex items-center justify-center hover:bg-gray-200 transition-all">
                                        <ion-icon name="eye-outline" class="text-xl"></ion-icon>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="py-20 text-center"><p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No matching orders</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-vendor-layout>