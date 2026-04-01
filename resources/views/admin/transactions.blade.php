<x-admin-layout>
    <div class="p-6 lg:p-10 space-y-10" x-data="{ openEdit: false, selectedOrder: {} }">
        
        <header class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-[900] text-gray-900 tracking-tighter leading-none">Global Transactions</h1>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest mt-2">Supreme Audit & Control</p>
            </div>
            <div class="flex items-center space-x-4">
                <form action="{{ route('admin.transactions') }}" method="GET" class="relative hidden md:block">
                    <span class="absolute inset-y-0 left-4 flex items-center text-gray-300 text-xl"><ion-icon name="search-outline"></ion-icon></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ID, Customer, or Shop..." class="bg-white border-none rounded-2xl py-3 pl-10 pr-6 shadow-sm text-sm focus:ring-2 focus:ring-[#1B85E7]">
                </form>
                <button class="bg-[#103A5C] text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg flex items-center space-x-2 active:scale-95 transition-all">
                    <ion-icon name="download" class="text-lg"></ion-icon>
                    <span>Export CSV</span>
                </button>
            </div>
        </header>

        <!-- FILTER TABS -->
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-6 shadow-xl border border-gray-100 flex overflow-x-auto space-x-3 no-scrollbar">
            @foreach(['all' => 'Global Activity', 'pending' => 'Pending', 'cleaning' => 'In Wash', 'delivered' => 'Delivered'] as $key => $label)
            <a href="{{ route('admin.transactions', ['status' => $key]) }}"
                class="px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all {{ $status == $key ? 'bg-[#1B85E7] text-white shadow-lg' : 'bg-gray-50 text-gray-400' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        <!-- GLOBAL AUDIT TABLE -->
        <div class="bg-white rounded-[44px] shadow-2xl border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left min-w-[1100px]">
                    <thead>
                        <tr class="bg-gray-50/50 text-[10px] font-[900] text-gray-400 uppercase tracking-widest">
                            <th class="px-8 py-6">Date & Time</th>
                            <th class="px-8 py-6">Transaction ID</th>
                            <th class="px-8 py-6">Abuja Vendor</th>
                            <th class="px-8 py-6">Customer</th>
                            <th class="px-8 py-6">Amount</th>
                            <th class="px-8 py-6 text-center">Payment</th>
                            <th class="px-8 py-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($orders as $t)
                        <tr class="hover:bg-blue-50/10 transition-colors group">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <p class="text-sm font-bold text-gray-700">{{ $t->created_at->format('M d, Y') }}</p>
                                <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $t->created_at->format('h:i A') }}</p>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap font-black text-[#1B85E7] text-xs">#PW-{{ $t->id + 1000 }}</td>
                            
                            <!-- ADMIN EXCLUSIVE: VENDOR COLUMN -->
                            <td class="px-8 py-6 whitespace-nowrap">
                                <p class="font-black text-gray-900 text-sm tracking-tight">{{ $t->vendor->name }}</p>
                                <p class="text-[9px] text-[#1B85E7] font-bold uppercase">{{ $t->vendor->location_district }}</p>
                            </td>

                            <td class="px-8 py-6 whitespace-nowrap">
                                <p class="font-black text-gray-800 text-sm leading-tight">{{ $t->user->name }}</p>
                                <p class="text-[10px] text-gray-400 font-medium">{{ $t->user->email }}</p>
                            </td>

                            <td class="px-8 py-6 whitespace-nowrap font-[900] text-gray-900 text-base">₦{{ number_format($t->total_amount) }}</td>
                            
                            <td class="px-8 py-6 text-center">
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest
                                    {{ $t->payment_status == 'paid' ? 'bg-green-500 text-white shadow-lg shadow-green-100' : 'bg-gray-100 text-gray-400' }}">
                                    {{ $t->payment_status }}
                                </span>
                            </td>

                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('receipt.view', $t->id) }}" target="_blank" class="w-11 h-11 bg-blue-50 text-[#1B85E7] rounded-xl flex items-center justify-center text-xl hover:bg-[#1B85E7] hover:text-white transition-all shadow-sm border border-blue-100">
                                        <ion-icon name="receipt-outline"></ion-icon>
                                    </a>
                                    <button @click="selectedOrder = {{ json_encode($t) }}; openEdit = true" class="w-11 h-11 bg-[#E3F2FD] text-[#1B85E7] rounded-xl flex items-center justify-center text-xl active:scale-90 transition-all">
                                        <ion-icon name="options-outline"></ion-icon>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-8 bg-gray-50/50 border-t border-gray-100">{{ $orders->links() }}</div>
        </div>

        <!-- GLOBAL OVERRIDE MODAL -->
        <div x-show="openEdit" class="fixed inset-0 z-[120] flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="openEdit = false" class="bg-white w-full max-w-lg rounded-[48px] shadow-2xl p-12 overflow-hidden relative">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-50 rounded-full opacity-50 blur-2xl"></div>
                <div class="relative z-10">
                    <h3 class="text-2xl font-[900] text-gray-900 tracking-tight mb-2">Override System State</h3>
                    <p class="text-gray-400 text-sm font-medium mb-10" x-text="'Adjusting Order #PW-' + (selectedOrder.id + 1000)"></p>
                    <form :action="'{{ url('admin/transactions') }}/' + selectedOrder.id + '/update'" method="POST" class="space-y-6 text-left">
                        @csrf
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1 mb-2 block">Laundry State</label>
                            <select name="order_status" x-model="selectedOrder.status" class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 font-bold text-sm text-gray-800">
                                <option value="pending">Pending Pickup</option>
                                <option value="picked_up">In Bag</option>
                                <option value="cleaning">In Wash</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1 mb-2 block">Payment State</label>
                            <select name="payment_status" x-model="selectedOrder.payment_status" class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 font-bold text-sm text-gray-800">
                                <option value="unpaid">Unpaid</option>
                                <option value="paid">Paid</option>
                                <option value="refunded">Refunded</option>
                            </select>
                        </div>
                        <div class="flex flex-col space-y-3 pt-4">
                            <button type="submit" class="w-full bg-[#1B85E7] text-white py-5 rounded-2xl font-black text-sm uppercase shadow-xl shadow-blue-200 active:scale-95 transition-all">Force System Sync</button>
                            <button type="button" @click="openEdit = false" class="py-2 text-gray-400 font-black text-[10px] uppercase">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>