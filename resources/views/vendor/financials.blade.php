<x-vendor-layout>
    <!-- MAIN CONTENT -->
    <div class="p-6 lg:p-10 space-y-12 bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50/20 min-h-screen">

        <!-- HEADER SECTION -->
        <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 rounded-3xl p-8 text-white shadow-2xl shadow-blue-500/25">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-black tracking-tight mb-2">Financial Overview</h2>
                    <p class="text-blue-100 text-lg">Track your revenue, earnings, and transaction history</p>
                </div>
                <div class="hidden lg:block">
                    <div class="w-20 h-20 bg-white/10 rounded-full flex items-center justify-center backdrop-blur-sm">
                        <ion-icon name="wallet" class="text-4xl text-white"></ion-icon>
                    </div>
                </div>
            </div>
        </div>

        <!-- FINANCIAL SUMMARY CARDS -->
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Wallet Balance Card -->
            <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-8 rounded-3xl text-white shadow-2xl shadow-blue-500/25 relative overflow-hidden group transition-all duration-300 hover:scale-105">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                            <ion-icon name="wallet" class="text-2xl text-white"></ion-icon>
                        </div>
                        <div class="text-blue-100 text-[10px] font-black uppercase tracking-widest">Available</div>
                    </div>
                    <p class="text-blue-100 text-sm font-bold uppercase tracking-widest mb-2">Wallet Balance</p>
                    <h3 class="text-4xl font-black mb-6">₦{{ number_format($netEarning) }}</h3>
                    <button class="bg-white/20 hover:bg-white/30 backdrop-blur-md px-6 py-3 rounded-2xl text-xs font-black uppercase transition-all flex items-center space-x-2">
                        <ion-icon name="cash" class="text-lg"></ion-icon>
                        <span>Request Payout</span>
                    </button>
                </div>
            </div>

            <!-- Gross Revenue Card -->
            <div class="bg-gradient-to-br from-green-500 to-emerald-600 p-8 rounded-3xl text-white shadow-2xl shadow-green-500/25 relative overflow-hidden transition-all duration-300 hover:scale-105">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                            <ion-icon name="bar-chart" class="text-2xl text-white"></ion-icon>
                        </div>
                        <div class="text-green-100 text-[10px] font-black uppercase">Abuja Data</div>
                    </div>
                    <p class="text-green-100 text-sm font-bold uppercase tracking-widest mb-2">Gross Revenue</p>
                    <h3 class="text-4xl font-black mb-6">₦{{ number_format($totalRevenue) }}</h3>
                    <p class="text-green-200 text-xs font-black uppercase tracking-tighter flex items-center">
                        <ion-icon name="location-outline" class="mr-1"></ion-icon> Confirmed Payments
                    </p>
                </div>
            </div>

            <!-- Platform Fee Card -->
            <div class="bg-gradient-to-br from-orange-500 to-red-500 p-8 rounded-3xl text-white shadow-2xl shadow-orange-500/25 relative overflow-hidden transition-all duration-300 hover:scale-105">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                            <ion-icon name="calculator" class="text-2xl text-white"></ion-icon>
                        </div>
                        <div class="text-orange-100 text-[10px] font-black uppercase">10% Fee</div>
                    </div>
                    <p class="text-orange-100 text-sm font-bold uppercase tracking-widest mb-2">PickWash Fee</p>
                    <h3 class="text-4xl font-black mb-6">₦{{ number_format($platformFee) }}</h3>
                    <p class="text-orange-200 text-xs font-black uppercase tracking-tighter flex items-center">
                        <ion-icon name="shield-checkmark-outline" class="mr-1"></ion-icon> Maintenance
                    </p>
                </div>
            </div>
        </div>

        <!-- RECENT TRANSACTIONS -->
        <div class="bg-white rounded-[40px] shadow-2xl shadow-gray-200/50 border border-gray-100/50 overflow-hidden">
            <div class="p-8 lg:p-10 border-b border-gray-50">
                <div class="flex flex-col space-y-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-blue-50 text-[#1B85E7] rounded-2xl flex items-center justify-center shadow-sm">
                            <ion-icon name="receipt" class="text-2xl"></ion-icon>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight leading-none">Transaction History</h3>
                            <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mt-1">Total: {{ $orders->count() }} Orders Found</p>
                        </div>
                    </div>
                    <!-- FIXED BUTTON LOCATION: Under the text -->
                    <button class="bg-[#1B85E7] text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-200 active:scale-95 transition-all self-start flex items-center space-x-2">
                        <ion-icon name="download" class="text-sm"></ion-icon>
                        <span>Export Financial Statement (CSV)</span>
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left min-w-[800px]">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-10 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest">Order ID</th>
                            <th class="px-10 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest">Customer</th>
                            <th class="px-10 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest">Date</th>
                            <th class="px-10 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest">Amount</th>
                            <th class="px-10 py-6 text-right text-[11px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($orders as $order)
                        <tr class="hover:bg-blue-50/20 transition-colors">
                            <td class="px-10 py-6">
                                <span class="font-black text-gray-900">#PW-{{ $order->id + 1000 }}</span>
                            </td>
                            <td class="px-10 py-6">
                                <span class="font-bold text-gray-700">{{ $order->user->name }}</span>
                            </td>
                            <td class="px-10 py-6">
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-900 text-xs">{{ $order->created_at->format('M d, Y') }}</span>
                                    <span class="text-[10px] text-gray-400 font-bold">{{ $order->created_at->format('h:i A') }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-6">
                                <span class="font-black text-gray-900">₦{{ number_format($order->total_amount) }}</span>
                            </td>
                            <td class="px-10 py-6 text-right">
                                <span class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest
                                    @if($order->payment_status === 'paid') bg-green-100 text-green-600
                                    @elseif($order->payment_status === 'pending_verification') bg-orange-100 text-orange-600
                                    @else bg-gray-100 text-gray-500 @endif">
                                    {{ str_replace('_', ' ', $order->payment_status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-24 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                        <ion-icon name="receipt-outline" class="text-4xl text-gray-200"></ion-icon>
                                    </div>
                                    <p class="text-gray-400 font-bold uppercase tracking-widest text-[10px]">No Transactions Recorded</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-vendor-layout>