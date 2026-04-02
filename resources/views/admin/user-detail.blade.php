<x-admin-layout>
    <div class="p-6 lg:p-10 space-y-10">
        <!-- HEADER -->
        <header class="flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <a href="{{ route('admin.users') }}" class="w-12 h-12 bg-white text-gray-400 rounded-2xl flex items-center justify-center shadow-sm border border-gray-100 hover:text-[#1B85E7] transition-all">
                    <ion-icon name="arrow-back" class="text-2xl"></ion-icon>
                </a>
                <div>
                    <h1 class="text-3xl font-[900] text-gray-900 tracking-tighter leading-none">{{ $user->name }}</h1>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-2">Account ID: #USR-{{ $user->id + 1000 }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <span class="px-5 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest {{ $user->status == 'active' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                    {{ $user->status }} Account
                </span>
            </div>
        </header>

        <!-- BEHAVIOR METRICS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gradient-to-br from-[#1B85E7] to-blue-800 p-8 rounded-[40px] text-white shadow-xl relative overflow-hidden">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-60">Lifetime Value (LTV)</p>
                <h3 class="text-4xl font-black mt-2">₦{{ number_format($metrics['total_spent']) }}</h3>
                <p class="text-[10px] font-bold mt-4 bg-white/20 inline-block px-3 py-1 rounded-lg">High Frequency User</p>
                <ion-icon name="wallet" class="absolute -right-6 -bottom-6 text-9xl opacity-10"></ion-icon>
            </div>

            <div class="bg-white p-8 rounded-[40px] border border-gray-100 shadow-sm flex flex-col justify-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Total Abuja Orders</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2">{{ $user->orders->count() }} Orders</h3>
                <p class="text-[10px] text-[#1B85E7] font-bold mt-2 uppercase tracking-tighter">Avg Spend: ₦{{ number_format($metrics['avg_order']) }}</p>
            </div>

            <div class="bg-white p-8 rounded-[40px] border border-gray-100 shadow-sm flex flex-col justify-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Last Platform Activity</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2">{{ $metrics['last_active'] }}</h3>
                <p class="text-[10px] text-gray-300 font-bold mt-2 uppercase tracking-tighter">Member since {{ $user->created_at->format('M Y') }}</p>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-10">
            <!-- LEFT: DETAILS & ADDRESSES -->
            <div class="lg:col-span-1 space-y-10">
                <!-- Profile Image -->
                <div class="bg-white rounded-[40px] p-10 border border-gray-100 shadow-sm text-center">
                    <img src="{{ $user->profile_image ? asset('storage/'.$user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=1B85E7&color=fff' }}" 
                         class="w-32 h-32 rounded-[48px] object-cover mx-auto mb-6 border-4 border-gray-50 shadow-lg">
                    <h4 class="font-black text-gray-900">{{ $user->email }}</h4>
                    <p class="text-sm font-bold text-gray-400 mt-1">{{ $user->phone }}</p>
                </div>

                <!-- Saved Locations -->
                <div class="bg-white rounded-[40px] p-8 border border-gray-100 shadow-sm">
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6">Saved Abuja Locations</h3>
                    <div class="space-y-4">
                        @forelse($user->addresses as $addr)
                        <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-3xl">
                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-[#1B85E7] shadow-sm"><ion-icon name="location"></ion-icon></div>
                            <div>
                                <p class="text-xs font-black text-gray-900">{{ $addr->label }}</p>
                                <p class="text-[10px] text-gray-400 font-medium truncate max-w-[150px]">{{ $addr->address_line }}</p>
                            </div>
                        </div>
                        @empty
                        <p class="text-xs text-gray-300 italic">No saved addresses</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- RIGHT: ORDER HISTORY -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-[44px] shadow-2xl border border-gray-100 overflow-hidden">
                    <div class="p-8 border-b border-gray-50 flex justify-between items-center">
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Recent Abuja Orders</h3>
                        <span class="bg-blue-50 text-[#1B85E7] px-4 py-1.5 rounded-xl text-[10px] font-black uppercase">Fulfillment Log</span>
                    </div>
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                    <th class="px-8 py-5">Order ID</th>
                                    <th class="px-8 py-5">Laundromat</th>
                                    <th class="px-8 py-5">Amount</th>
                                    <th class="px-8 py-5 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($user->orders as $order)
                                <tr class="hover:bg-blue-50/20 transition-all">
                                    <td class="px-8 py-5 font-black text-gray-900 text-sm">#PW-{{ $order->id + 1000 }}</td>
                                    <td class="px-8 py-5 font-bold text-gray-600 text-xs uppercase">{{ $order->vendor->name }}</td>
                                    <td class="px-8 py-5 font-black text-[#1B85E7] text-sm">₦{{ number_format($order->total_amount) }}</td>
                                    <td class="px-8 py-5 text-right">
                                        <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-tighter
                                            {{ $order->status == 'delivered' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Support Ticket Summary -->
                <div class="bg-white rounded-[40px] p-8 border border-gray-100 shadow-sm">
                    <h3 class="text-xl font-black text-gray-900 mb-6 tracking-tight">Support Interaction History</h3>
                    <div class="space-y-4">
                        @foreach($user->supportMessages as $msg)
                        <div class="flex justify-between items-center p-5 bg-gray-50 rounded-3xl border border-gray-100">
                            <div>
                                <p class="text-sm font-black text-gray-800">{{ $msg->subject }}</p>
                                <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $msg->created_at->format('M d, Y') }}</p>
                            </div>
                            <a href="{{ route('admin.support.view', $msg->id) }}" class="text-[#1B85E7] text-xl active:scale-90 transition-all"><ion-icon name="chatbubbles"></ion-icon></a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>