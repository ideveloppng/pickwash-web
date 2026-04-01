<x-admin-layout>
    <div class="p-6 lg:p-10 space-y-10">
        <!-- HEADER -->
        <header class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-[900] text-gray-900 tracking-tighter leading-none">Support Governance</h1>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest mt-2 italic">Active Abuja Customer Queue</p>
            </div>
            <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-3">
                <span class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-black text-gray-700 uppercase tracking-widest">Live Monitoring</span>
            </div>
        </header>

        <!-- TICKETS TABLE -->
        <div class="bg-white rounded-[44px] shadow-2xl border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                            <th class="px-8 py-6">Customer Identity</th>
                            <th class="px-8 py-6">Subject / Recent Message</th>
                            <th class="px-8 py-6 text-center">Status</th>
                            <th class="px-8 py-6 text-right">Concierge Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($tickets as $t)
                        <tr class="hover:bg-blue-50/20 transition-all group">
                            <!-- User -->
                            <td class="px-8 py-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-100 to-blue-50 text-[#1B85E7] flex items-center justify-center font-black text-sm shadow-inner">
                                        {{ substr($t->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-black text-gray-900 text-sm leading-none tracking-tight">{{ $t->user->name }}</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase mt-1">{{ $t->user->phone }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Subject & Snippet -->
                            <td class="px-8 py-6">
                                <p class="font-black text-gray-800 text-sm tracking-tight">{{ $t->subject }}</p>
                                <p class="text-xs text-gray-500 font-medium truncate max-w-[280px] mt-0.5">{{ $t->message }}</p>
                            </td>

                            <!-- Status -->
                            <td class="px-8 py-6 text-center">
                                <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest
                                    {{ $t->status == 'resolved' ? 'bg-green-100 text-green-600' : ($t->status == 'handled' ? 'bg-blue-100 text-blue-600' : 'bg-orange-100 text-orange-600') }}">
                                    {{ $t->status }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end space-x-3">
                                    <!-- View Chat Button -->
                                    <a href="{{ route('admin.support.view', $t->id) }}" class="flex items-center space-x-1 px-4 py-2 rounded-xl bg-blue-50 text-[#1B85E7] text-[10px] font-black uppercase hover:bg-[#1B85E7] hover:text-white transition-all">
                                        <ion-icon name="chatbubbles" class="text-lg"></ion-icon>
                                        <span>Chat</span>
                                    </a>

                                    @if($t->status == 'open')
                                    <form action="{{ route('admin.support.handled', $t->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 text-white text-[10px] font-black uppercase tracking-widest shadow-lg shadow-gray-200 active:scale-95 transition-all">
                                            Close Ticket
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($tickets->isEmpty())
            <div class="py-24 text-center">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <ion-icon name="happy-outline" class="text-4xl text-gray-200"></ion-icon>
                </div>
                <h3 class="text-xl font-black text-gray-900">Abuja Queue Clear</h3>
                <p class="text-gray-400 font-medium text-sm mt-1">No pending customer support requests.</p>
            </div>
            @endif
        </div>
    </div>
</x-admin-layout>