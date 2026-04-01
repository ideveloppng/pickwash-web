<x-admin-layout>
    <div class="p-6 lg:p-10 space-y-10" x-data="{ 
        openAdd: false, 
        openEdit: false, 
        openSuspend: false,
        openDelete: false,
        openKyc: false,
        selectedVendor: { id: '', name: '', address: '', location_district: '', lat: '', lng: '', status: '' },
        
        initEdit(vendor) {
            this.selectedVendor = { ...vendor };
            this.openEdit = true;
        },
        initSuspend(vendor) {
            this.selectedVendor = { ...vendor };
            this.openSuspend = true;
        },
        initDelete(vendor) {
            this.selectedVendor = { ...vendor };
            this.openDelete = true;
        },
        initKyc(vendor) {
            this.selectedVendor = { ...vendor };
            this.openKyc = true;
        }
    }">
        
        <header class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-[900] text-gray-900 tracking-tighter leading-none">Vendor Management</h1>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest mt-2 italic">Control Center</p>
            </div>
            <button @click="openAdd = true" class="bg-[#1B85E7] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase shadow-xl shadow-blue-200 active:scale-95 transition-all flex items-center space-x-2">
                <ion-icon name="add-circle" class="text-xl"></ion-icon>
                <span>Add New Shop</span>
            </button>
        </header>

        <!-- MAIN TABLE -->
        <div class="bg-white rounded-[44px] shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left min-w-[1100px]">
                    <thead>
                        <tr class="bg-gray-50/50 text-[10px] font-[900] text-gray-400 uppercase tracking-widest">
                            <th class="px-8 py-6">Vendor Details</th>
                            <th class="px-8 py-6 text-center">KYC Docs</th>
                            <th class="px-8 py-6 text-center">Current Status</th>
                            <th class="px-8 py-6 text-right">Operations</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($vendors as $v)
                        <tr class="hover:bg-blue-50/10 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center space-x-4">
                                    <img src="{{ $v->image ? asset('storage/'.$v->image) : 'https://ui-avatars.com/api/?name='.urlencode($v->name) }}" class="w-14 h-14 rounded-2xl object-cover shadow-sm border-2 border-white">
                                    <div>
                                        <p class="font-black text-gray-900 text-base leading-tight">{{ $v->name }}</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase mt-1">{{ $v->location_district }} • {{ $v->owner->email ?? 'no-email' }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-8 py-6 text-center">
                                @if($v->kyc_document)
                                    <button @click="initKyc({{ json_encode($v) }})" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest bg-blue-50 text-[#1B85E7] hover:bg-[#1B85E7] hover:text-white transition-all">
                                        Review Docs
                                    </button>
                                @else
                                    <span class="text-[9px] font-black text-gray-300 uppercase tracking-widest italic">Not Uploaded</span>
                                @endif
                            </td>

                            <td class="px-8 py-6 text-center">
                                <span class="px-4 py-1.5 rounded-full text-[9px] font-[900] uppercase tracking-widest {{ $v->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $v->status }}
                                </span>
                            </td>

                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <button @click="initEdit({{ json_encode($v) }})" class="flex items-center space-x-1 px-4 py-2 rounded-xl bg-blue-50 text-[#1B85E7] text-[10px] font-black uppercase hover:bg-[#1B85E7] hover:text-white transition-all">
                                        <ion-icon name="create"></ion-icon><span>Edit</span>
                                    </button>
                                    
                                    <button @click="initSuspend({{ json_encode($v) }})" class="flex items-center space-x-1 px-4 py-2 rounded-xl text-[10px] font-black uppercase transition-all {{ $v->status == 'active' ? 'bg-orange-50 text-orange-600 hover:bg-orange-500 hover:text-white' : 'bg-green-50 text-green-600 hover:bg-green-600 hover:text-white' }}">
                                        <ion-icon name="power"></ion-icon><span>{{ $v->status == 'active' ? 'Suspend' : 'Resume' }}</span>
                                    </button>

                                    <button @click="initDelete({{ json_encode($v) }})" class="flex items-center space-x-1 px-4 py-2 rounded-xl bg-red-50 text-red-600 text-[10px] font-black uppercase hover:bg-red-600 hover:text-white transition-all">
                                        <ion-icon name="trash"></ion-icon><span>Delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL: ADD VENDOR -->
        <div x-show="openAdd" class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/60 backdrop-blur-sm" x-cloak x-transition>
            <div @click.away="openAdd = false" class="bg-white w-full max-w-2xl rounded-[44px] shadow-2xl p-10 overflow-y-auto max-h-[90vh]">
                <h3 class="text-2xl font-black text-gray-900 mb-8">Register Shop</h3>
                <form action="{{ route('admin.vendors.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-6">
                    @csrf
                    <div class="col-span-2 space-y-1"><label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Store Image</label><input type="file" name="image" class="w-full bg-gray-50 p-4 rounded-2xl border-none font-bold"></div>
                    <div class="col-span-2"><input type="text" name="name" placeholder="Official Store Name" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold" required></div>
                    <div class="col-span-1"><input type="email" name="email" placeholder="Login Email" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold" required></div>
                    <div class="col-span-1"><input type="text" name="phone" placeholder="Phone Number" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold" required></div>
                    <div class="col-span-2"><textarea name="address" placeholder="Physical Address" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold" required></textarea></div>
                    <div class="col-span-1"><input type="text" name="lat" placeholder="Latitude" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold"></div>
                    <div class="col-span-1"><input type="text" name="lng" placeholder="Longitude" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold"></div>
                    <div class="col-span-2"><input type="password" name="password" placeholder="Set Temporary Password" class="w-full bg-gray-100 border-none rounded-2xl p-4 font-bold" required></div>
                    <div class="col-span-2 flex space-x-4 pt-4"><button type="button" @click="openAdd = false" class="flex-1 py-4 text-gray-400 font-black uppercase text-xs">Cancel</button><button type="submit" class="flex-1 bg-[#1B85E7] text-white py-4 rounded-2xl font-black shadow-xl uppercase text-xs">Onboard Shop</button></div>
                </form>
            </div>
        </div>

        <!-- MODAL: EDIT VENDOR -->
        <div x-show="openEdit" class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/60 backdrop-blur-sm" x-cloak x-transition>
            <div @click.away="openEdit = false" class="bg-white w-full max-w-2xl rounded-[44px] shadow-2xl p-10 overflow-y-auto max-h-[90vh]">
                <h3 class="text-2xl font-black text-gray-900 mb-8">Edit: <span x-text="selectedVendor.name"></span></h3>
                <form :action="'{{ url('admin/vendors') }}/' + selectedVendor.id" method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-6">
                    @csrf @method('PATCH')
                    <div class="col-span-2 space-y-1"><label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Update Banner</label><input type="file" name="image" class="w-full bg-gray-50 p-4 rounded-2xl border-none"></div>
                    <div class="col-span-2"><input type="text" name="name" x-model="selectedVendor.name" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold"></div>
                    <div class="col-span-2"><input type="text" name="location_district" x-model="selectedVendor.location_district" placeholder="District" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold"></div>
                    <div class="col-span-2"><textarea name="address" x-model="selectedVendor.address" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold"></textarea></div>
                    <div class="col-span-1"><input type="text" name="lat" x-model="selectedVendor.lat" placeholder="Lat" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold"></div>
                    <div class="col-span-1"><input type="text" name="lng" x-model="selectedVendor.lng" placeholder="Lng" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold"></div>
                    <div class="col-span-2 flex space-x-4 pt-4"><button type="button" @click="openEdit = false" class="flex-1 py-4 text-gray-400 font-black uppercase text-xs">Discard</button><button type="submit" class="flex-1 bg-[#1B85E7] text-white py-4 rounded-2xl font-black shadow-xl uppercase text-xs">Update Shop</button></div>
                </form>
            </div>
        </div>

        <!-- FIXED ELITE SUSPEND MODAL -->
        <div x-show="openSuspend" class="fixed inset-0 z-[120] flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="openSuspend = false" class="bg-white w-full max-w-md rounded-[48px] shadow-[0_30px_100px_rgba(0,0,0,0.25)] overflow-hidden relative">
                <!-- Background Glow -->
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-orange-100 rounded-full opacity-40 blur-3xl"></div>
                
                <div class="p-12 text-center relative z-10">
                    <!-- Icon Section -->
                    <div class="w-24 h-24 bg-orange-50 rounded-[32px] flex items-center justify-center mx-auto mb-8 shadow-xl shadow-orange-100 border-2 border-white">
                        <ion-icon name="alert-circle" class="text-6xl text-orange-500"></ion-icon>
                    </div>
                    
                    <h3 class="text-3xl font-[900] text-gray-900 mb-4 tracking-tighter">Change Status?</h3>
                    <p class="text-gray-500 font-medium leading-relaxed mb-10 px-2">
                        You are about to modify the visibility for <span class="text-orange-600 font-black" x-text="selectedVendor.name"></span>. Suspended shops cannot receive new Abuja orders.
                    </p>

                    <div class="space-y-4">
                        <form :action="'{{ url('admin/vendors') }}/' + selectedVendor.id + '/status'" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-5 rounded-3xl font-[900] text-sm uppercase tracking-[0.2em] shadow-2xl shadow-orange-300/40 active:scale-95 transition-all">
                                Yes, Update Status
                            </button>
                        </form>
                        
                        <button @click="openSuspend = false" class="w-full py-4 text-gray-400 font-black text-[10px] uppercase tracking-[0.4em] hover:text-gray-900 transition-colors">
                            Dismiss Action
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: DELETE CONFIRMATION -->
        <div x-show="openDelete" class="fixed inset-0 z-[120] flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="openDelete = false" class="bg-white w-full max-w-md rounded-[48px] shadow-2xl overflow-hidden relative">
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-red-100 rounded-full opacity-40 blur-3xl"></div>
                <div class="p-12 text-center relative z-10">
                    <div class="w-24 h-24 bg-red-50 rounded-[32px] flex items-center justify-center mx-auto mb-8 shadow-xl shadow-red-100 border-2 border-white">
                        <ion-icon name="trash" class="text-6xl text-red-600"></ion-icon>
                    </div>
                    <h3 class="text-3xl font-[900] text-gray-900 mb-4 tracking-tighter">Erase Shop?</h3>
                    <p class="text-gray-500 font-medium leading-relaxed mb-10 px-2">
                        Deleting <span class="text-red-600 font-black" x-text="selectedVendor.name"></span> is permanent. This will remove all services, history, and owner records from Abuja.
                    </p>
                    <div class="space-y-4">
                        <form :action="'{{ url('admin/vendors') }}/' + selectedVendor.id" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white py-5 rounded-3xl font-[900] text-sm uppercase tracking-[0.2em] shadow-2xl shadow-red-400/40 active:scale-95 transition-all">
                                Permanently Erase
                            </button>
                        </form>
                        <button @click="openDelete = false" class="w-full py-4 text-gray-400 font-black text-[10px] uppercase tracking-[0.4em] hover:text-gray-900 transition-colors">
                            Abort Deletion
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>