<x-admin-layout>
    <div class="p-6 lg:p-10 space-y-10" x-data="{ 
        openSuspend: false,
        openDelete: false,
        selectedUser: { id: '', name: '', status: '' },
        
        initSuspend(user) {
            this.selectedUser = user;
            this.openSuspend = true;
        },
        initDelete(user) {
            this.selectedUser = user;
            this.openDelete = true;
        }
    }">
        
        <!-- HEADER -->
        <header class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-[900] text-gray-900 tracking-tighter">User Management</h1>
                <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1 italic">Customer Insights & Governance</p>
            </div>
            <div class="flex items-center space-x-4">
                <form action="{{ route('admin.users') }}" method="GET" class="relative hidden md:block">
                    <span class="absolute inset-y-0 left-4 flex items-center text-gray-400"><ion-icon name="search-outline"></ion-icon></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customers..." class="bg-white border-none rounded-2xl py-3 pl-10 pr-6 shadow-sm text-sm focus:ring-2 focus:ring-[#1B85E7]">
                </form>
            </div>
        </header>

        <!-- BEHAVIOR METRICS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100 flex items-center space-x-6">
                <div class="w-14 h-14 bg-blue-50 text-[#1B85E7] rounded-2xl flex items-center justify-center text-3xl"><ion-icon name="people"></ion-icon></div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900">{{ number_format($userStats['total']) }}</h3>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Customers</p>
                </div>
            </div>
            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100 flex items-center space-x-6">
                <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-3xl"><ion-icon name="checkmark-circle"></ion-icon></div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900">{{ number_format($userStats['active']) }}</h3>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Active Accounts</p>
                </div>
            </div>
            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100 flex items-center space-x-6 text-red-500">
                <div class="w-14 h-14 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-3xl"><ion-icon name="ban"></ion-icon></div>
                <div>
                    <h3 class="text-2xl font-black">{{ number_format($userStats['suspended']) }}</h3>
                    <p class="text-[10px] font-black uppercase tracking-widest">Suspended</p>
                </div>
            </div>
        </div>

        <!-- USERS LIST & BEHAVIOR TABLE -->
        <div class="bg-white rounded-[44px] shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left min-w-[1000px]">
                    <thead>
                        <tr class="bg-gray-50/50 text-[10px] font-[900] text-gray-400 uppercase tracking-[0.2em]">
                            <th class="px-8 py-6">Customer</th>
                            <th class="px-8 py-6 text-center">Frequency</th>
                            <th class="px-8 py-6 text-center">Lifetime Value</th>
                            <th class="px-8 py-6 text-center">Status</th>
                            <th class="px-8 py-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($users as $user)
                        <tr class="hover:bg-blue-50/10 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 rounded-full bg-blue-50 text-[#1B85E7] flex items-center justify-center font-black">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-black text-gray-900 text-sm leading-tight">{{ $user->name }}</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase mt-1">{{ $user->email }} • {{ $user->phone }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-8 py-6 text-center">
                                <div class="inline-flex flex-col">
                                    <span class="text-sm font-black text-gray-900">{{ $user->orders_count }} Orders</span>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase">Joined {{ $user->created_at->format('M Y') }}</span>
                                </div>
                            </td>

                            <td class="px-8 py-6 text-center">
                                <span class="text-base font-black text-[#1B85E7]">₦{{ number_format($user->orders_sum_total_amount ?? 0) }}</span>
                            </td>

                            <td class="px-8 py-6 text-center">
                                <span class="px-4 py-1.5 rounded-full text-[9px] font-[900] uppercase tracking-widest {{ $user->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $user->status }}
                                </span>
                            </td>

                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <button @click="initSuspend({{ json_encode($user) }})" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase transition-all {{ $user->status == 'active' ? 'bg-orange-50 text-orange-600' : 'bg-green-50 text-green-600' }}">
                                        {{ $user->status == 'active' ? 'Suspend' : 'Activate' }}
                                    </button>
                                    <button @click="initDelete({{ json_encode($user) }})" class="w-10 h-10 bg-red-50 text-red-400 rounded-xl flex items-center justify-center text-xl hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                        <ion-icon name="trash"></ion-icon>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL: SUSPEND USER -->
        <div x-show="openSuspend" class="fixed inset-0 z-[120] flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="openSuspend = false" class="bg-white w-full max-w-md rounded-[48px] shadow-2xl p-12 text-center">
                <div class="w-24 h-24 bg-orange-50 text-orange-500 rounded-[32px] flex items-center justify-center mx-auto mb-8 shadow-xl border-2 border-white"><ion-icon name="alert-circle" class="text-6xl"></ion-icon></div>
                <h3 class="text-2xl font-black text-gray-900 mb-2">Change User Access?</h3>
                <p class="text-gray-500 font-medium mb-10 leading-relaxed">Are you sure you want to toggle access for <span class="text-orange-600 font-black" x-text="selectedUser.name"></span>? Suspended users cannot place orders.</p>
                <form :action="'{{ url('admin/users') }}/' + selectedUser.id + '/status'" method="POST" class="space-y-3">
                    @csrf
                    <button type="submit" class="w-full bg-orange-500 text-white py-5 rounded-3xl font-black text-sm uppercase tracking-widest shadow-xl shadow-orange-100">Update Access Status</button>
                    <button type="button" @click="openSuspend = false" class="w-full py-4 text-gray-400 font-black text-[10px] uppercase">Cancel</button>
                </form>
            </div>
        </div>

        <!-- MODAL: DELETE USER -->
        <div x-show="openDelete" class="fixed inset-0 z-[120] flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="openDelete = false" class="bg-white w-full max-w-md rounded-[48px] shadow-2xl p-12 text-center">
                <div class="w-24 h-24 bg-red-50 text-red-600 rounded-[32px] flex items-center justify-center mx-auto mb-8 shadow-xl border-2 border-white"><ion-icon name="trash" class="text-6xl"></ion-icon></div>
                <h3 class="text-2xl font-black text-gray-900 mb-2">Delete Account?</h3>
                <p class="text-gray-500 font-medium mb-10 leading-relaxed">This will permanently remove <span class="text-red-600 font-black" x-text="selectedUser.name"></span> and all their order history. This action is irreversible.</p>
                <form :action="'{{ url('admin/users') }}/' + selectedUser.id" method="POST" class="space-y-3">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 text-white py-5 rounded-3xl font-black text-sm uppercase tracking-widest shadow-xl shadow-red-100">Confirm Deletion</button>
                    <button type="button" @click="openDelete = false" class="w-full py-4 text-gray-400 font-black text-[10px] uppercase">Abort</button>
                </form>
            </div>
        </div>

    </div>
</x-admin-layout>