<x-vendor-layout>
    <!-- MAIN CONTENT AREA -->
    <div class="p-6 lg:p-10 space-y-12 bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50/20 min-h-screen" 
         x-data="{ 
            openModal: false, 
            deleteModal: false,
            categoryToDeleteId: null,
            categoryToDeleteName: '',
            
            // Edit Matrix State
            serviceId: null,
            categoryName: '',
            rows: [{type: '', colored: '', white: ''}],

            imageUrl: '{{ $vendor->image ? asset('storage/' . $vendor->image) : 'https://ui-avatars.com/api/?name='.urlencode($vendor->name).'&background=1B85E7&color=fff' }}',
            expressEnabled: {{ $vendor->offers_express ? 'true' : 'false' }},
            
            // Function to trigger delete modal
            confirmDelete(id, name) {
                this.categoryToDeleteId = id;
                this.categoryToDeleteName = name;
                this.deleteModal = true;
            },

            // Function to pre-fill modal for editing
            editCategory(service) {
                this.serviceId = service.id;
                this.categoryName = service.name;
                this.rows = service.items.map(i => ({
                    type: i.clothing_type, 
                    colored: i.price_colored, 
                    white: i.price_white
                }));
                this.openModal = true;
            },

            resetModal() {
                this.serviceId = null;
                this.categoryName = '';
                this.rows = [{type: '', colored: '', white: ''}];
                this.openModal = false;
            }
         }">

        <!-- HEADER SECTION -->
        <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 rounded-3xl p-8 text-white shadow-2xl shadow-blue-500/25">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-black tracking-tight mb-2">Store Settings</h2>
                    <p class="text-blue-100 text-lg">Manage your shop branding, logistics and verification</p>
                </div>
                <div class="hidden lg:block text-5xl opacity-20">
                    <ion-icon name="settings-outline"></ion-icon>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-500 text-white p-5 rounded-3xl shadow-xl font-black uppercase text-xs tracking-widest animate-bounce">
                <ion-icon name="checkmark-circle" class="mr-2 text-xl align-middle"></ion-icon>
                {{ session('success') }}
            </div>
        @endif

        <!-- 1. KYC VERIFICATION STATUS -->
        <div class="bg-white rounded-3xl p-8 shadow-xl border border-gray-100/50">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl shadow-inner
                        @if($vendor->kyc_status == 'approved') bg-green-50 text-green-500 
                        @elseif($vendor->kyc_status == 'rejected') bg-red-50 text-red-500
                        @else bg-blue-50 text-blue-600 @endif">
                        <ion-icon name="{{ $vendor->kyc_status == 'approved' ? 'shield-checkmark' : ($vendor->kyc_status == 'rejected' ? 'close-circle' : 'document-text') }}"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight leading-none">Business Verification (KYC)</h3>
                        <p class="text-sm font-medium text-gray-500 mt-2">Status: 
                            <span class="font-black uppercase tracking-widest 
                                {{ $vendor->kyc_status == 'approved' ? 'text-green-500' : ($vendor->kyc_status == 'rejected' ? 'text-red-500' : 'text-blue-600') }}">
                                {{ $vendor->kyc_status ?? 'Not Started' }}
                            </span>
                        </p>
                    </div>
                </div>

                @if($vendor->kyc_status == 'rejected')
                <div class="bg-red-50 border border-red-100 p-4 rounded-2xl flex items-center space-x-3 max-w-sm">
                    <ion-icon name="warning" class="text-red-500 text-2xl"></ion-icon>
                    <p class="text-[10px] font-bold text-red-600 uppercase leading-relaxed">Verification failed. Please contact Abuja Support Hub to rectify your documents.</p>
                </div>
                @endif

                @if($vendor->kyc_status != 'approved')
                <form action="{{ route('vendor.kyc.upload') }}" method="POST" enctype="multipart/form-data" class="flex items-center space-x-3" x-data="{ kycName: '' }">
                    @csrf
                    <label class="bg-gray-50 text-gray-400 px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest cursor-pointer border-2 border-dashed hover:bg-gray-100 transition-all">
                        <span x-text="kycName || 'Choose ID (PNG/PDF)'"></span>
                        <input type="file" name="kyc_document" class="hidden" @change="kycName = $event.target.files[0].name" required>
                    </label>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg active:scale-95 transition-all">Submit Docs</button>
                </form>
                @else
                <div class="flex items-center space-x-2 text-green-600 font-black text-[10px] uppercase tracking-[0.2em] bg-green-50 px-6 py-3 rounded-2xl border border-green-100">
                    <ion-icon name="ribbon" class="text-lg"></ion-icon>
                    <span>Fully Verified Abuja Partner</span>
                </div>
                @endif
            </div>
        </div>

        <!-- 2. GLOBAL STORE PROFILE & LOGISTICS FORM -->
        <form action="{{ route('vendor.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-12">
            @csrf

            <!-- STORE PROFILE SECTION -->
            <div class="bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 border border-gray-100/50">
                <div class="flex items-center space-x-4 mb-10">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg text-white text-2xl">
                        <ion-icon name="business"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Basic Information</h3>
                        <p class="text-gray-600 text-sm font-medium">Manage your shop's public profile and branding</p>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-10">
                    <!-- Image Upload -->
                    <div class="space-y-4">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Store Banner</label>
                        <div class="relative group h-64 w-full rounded-3xl overflow-hidden bg-gray-100 border-2 border-dashed border-gray-200 transition-all hover:border-blue-500">
                            <img :src="imageUrl" class="w-full h-full object-cover">
                            <label class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white cursor-pointer transition-opacity">
                                <ion-icon name="camera" class="text-4xl mb-2"></ion-icon>
                                <span class="text-xs font-black uppercase">Change Photo</span>
                                <input type="file" name="image" class="hidden" @change="let file = $event.target.files[0]; if (file) { imageUrl = URL.createObjectURL(file) }">
                            </label>
                        </div>
                    </div>

                    <!-- Fields -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-700 ml-1">Store Display Name</label>
                            <input type="text" name="name" value="{{ old('name', $vendor->name) }}" placeholder="e.g. Regal Cleaners" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-bold text-lg focus:border-blue-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-700 ml-1">Physical Address</label>
                            <textarea name="address" rows="2" placeholder="Street Address..." class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-bold focus:border-blue-500">{{ old('address', $vendor->address) }}</textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-700 ml-1">Latitude</label>
                                <input type="text" name="lat" value="{{ old('lat', $vendor->lat) }}" placeholder="9.0778" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-mono font-bold text-blue-600">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-700 ml-1">Longitude</label>
                                <input type="text" name="lng" value="{{ old('lng', $vendor->lng) }}" placeholder="7.4950" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-mono font-bold text-blue-600">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LOGISTICS & EXPRESS SECTION -->
            <div class="grid lg:grid-cols-2 gap-8">
                <!-- Standard Delivery -->
                <div class="bg-white rounded-3xl p-8 shadow-xl border border-gray-100/50">
                    <div class="flex items-center space-x-4 mb-8">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg text-white text-2xl">
                            <ion-icon name="car"></ion-icon>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Standard Logistics</h3>
                    </div>
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-600">Base Pickup/Dropoff Fee (₦)</label>
                            <input type="number" name="delivery_base_fee" value="{{ $vendor->delivery_base_fee }}" placeholder="500" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-black text-lg">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-600">Fee Per Kilometer (₦)</label>
                            <input type="number" name="delivery_fee_per_km" value="{{ $vendor->delivery_fee_per_km }}" placeholder="100" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-black text-lg">
                        </div>
                    </div>
                </div>

                <!-- Express Delivery -->
                <div class="bg-white rounded-3xl p-8 shadow-xl border border-gray-100/50">
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-blue-700 rounded-2xl flex items-center justify-center shadow-lg text-white text-2xl">
                                <ion-icon name="rocket"></ion-icon>
                            </div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Express (24h)</h3>
                        </div>
                        <button type="button" @click="expressEnabled = !expressEnabled" class="w-14 h-8 flex items-center rounded-full p-1 transition-all duration-300" :class="expressEnabled ? 'bg-blue-600' : 'bg-gray-200'">
                            <div class="bg-white w-6 h-6 rounded-full shadow transform transition" :class="expressEnabled ? 'translate-x-6' : 'translate-x-0'"></div>
                            <input type="checkbox" name="offers_express" :checked="expressEnabled" class="hidden">
                        </button>
                    </div>
                    <div class="space-y-4">
                        <label class="text-xs font-bold text-gray-600">Express Surcharge (₦)</label>
                        <input type="number" name="express_fee" :disabled="!expressEnabled" value="{{ $vendor->express_fee }}" placeholder="1500" class="w-full bg-indigo-50 border-2 border-indigo-100 rounded-2xl p-4 font-black text-lg text-indigo-700 disabled:opacity-30">
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-2 leading-relaxed">Adds a 24h fast-track option for your customers</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-blue-600 text-white px-16 py-6 rounded-[28px] font-black uppercase text-sm shadow-2xl shadow-blue-500/40 active:scale-95 transition-all">Save Profile & Delivery</button>
            </div>
        </form>

        <!-- 3. SERVICE PRICING MATRIX -->
        <div class="bg-white rounded-3xl p-6 lg:p-10 shadow-xl shadow-gray-200/50 border border-gray-100/50">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-10 space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg text-white text-2xl">
                        <ion-icon name="shirt"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight leading-none">Pricing Matrix</h3>
                        <p class="text-gray-600 text-sm font-medium mt-2">Manage item-specific rates for your shop</p>
                    </div>
                </div>
                <button @click="resetModal(); openModal = true" class="bg-purple-600 text-white px-8 py-3 rounded-xl font-black text-xs uppercase shadow-lg active:scale-95 transition-all">+ Add Category</button>
            </div>

            <div class="space-y-8">
                @foreach($services as $service)
                <div class="border border-gray-100 rounded-[40px] overflow-hidden shadow-lg bg-white group">
                    <div class="bg-gray-50/80 px-8 py-6 flex justify-between items-center border-b border-gray-100">
                        <div>
                            <h4 class="font-black text-gray-900 uppercase text-sm tracking-tight">{{ $service->name }}</h4>
                            <p class="text-[9px] font-bold text-[#1B85E7] uppercase mt-1">{{ $service->items->count() }} Variants Defined</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <button @click='editCategory(@json($service))' class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                <ion-icon name="create"></ion-icon>
                            </button>
                            <button @click="confirmDelete('{{ $service->id }}', '{{ $service->name }}')" class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-xl hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                <ion-icon name="trash"></ion-icon>
                            </button>
                        </div>
                    </div>
                    <div class="p-8 overflow-x-auto no-scrollbar">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">
                                    <th class="pb-4 px-2">Clothing</th><th class="pb-4 px-2 text-center">Colored (₦)</th><th class="pb-4 px-2 text-center">White (₦)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($service->items as $item)
                                <tr class="border-b border-gray-50 last:border-0 hover:bg-slate-50 transition-colors">
                                    <td class="py-5 px-2 text-sm font-black text-gray-800">{{ $item->clothing_type }}</td>
                                    <td class="py-5 px-2 text-center font-bold text-blue-600">₦{{ number_format($item->price_colored) }}</td>
                                    <td class="py-5 px-2 text-center font-bold text-gray-900">₦{{ number_format($item->price_white) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- MODALS -->
        <!-- CREATE/EDIT MODAL -->
        <div x-show="openModal" class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="resetModal()" class="bg-white w-full max-w-4xl rounded-[44px] shadow-2xl overflow-hidden flex flex-col max-h-[85vh]">
                <div class="p-8 lg:p-10 border-b bg-white sticky top-0 z-10 flex justify-between items-center">
                    <h3 class="text-2xl font-black text-gray-900" x-text="serviceId ? 'Update Matrix' : 'New Category'"></h3>
                    <button @click="resetModal()" class="text-gray-400 text-3xl active:scale-90 transition-transform"><ion-icon name="close-circle"></ion-icon></button>
                </div>

                <div class="p-10 overflow-y-auto flex-1 bg-slate-50/30">
                    <form action="{{ route('vendor.service.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="service_id" :value="serviceId">
                        
                        <div class="mb-10">
                            <label class="text-[10px] font-black text-gray-400 uppercase block mb-3 ml-2 tracking-widest">Category Name</label>
                            <input type="text" name="service_name" x-model="categoryName" placeholder="e.g. Abuja Standard Wash" class="w-full bg-white border-2 border-gray-100 rounded-[24px] py-5 px-8 font-black text-lg focus:border-blue-600 shadow-sm" required>
                        </div>

                        <div class="space-y-4">
                            <template x-for="(row, index) in rows" :key="index">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-white p-6 rounded-[32px] relative border border-gray-100 shadow-sm group">
                                    <div>
                                        <label class="text-[9px] font-black text-gray-400 uppercase mb-2 block ml-1">Clothing Type</label>
                                        <input type="text" :name="'items['+index+'][type]'" x-model="row.type" placeholder="e.g. Suit" required class="w-full bg-gray-50 border-none rounded-xl py-3 px-4 font-bold">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-black text-gray-400 uppercase mb-2 block ml-1">Colored (₦)</label>
                                        <input type="number" :name="'items['+index+'][colored]'" x-model="row.colored" placeholder="0" class="w-full bg-gray-50 border-none rounded-xl py-3 px-4 font-bold text-blue-600">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-black text-gray-400 uppercase mb-2 block ml-1">White (₦)</label>
                                        <input type="number" :name="'items['+index+'][white]'" x-model="row.white" placeholder="0" class="w-full bg-gray-50 border-none rounded-xl py-3 px-4 font-bold text-gray-900">
                                    </div>
                                    <button type="button" @click="rows.length > 1 ? rows.splice(index, 1) : ''" class="absolute -top-2 -right-2 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center shadow-lg transition-opacity opacity-0 group-hover:opacity-100"><ion-icon name="close"></ion-icon></button>
                                </div>
                            </template>
                        </div>

                        <button type="button" @click="rows.push({type: '', colored: '', white: ''})" class="mt-8 text-blue-600 text-xs font-black uppercase tracking-widest flex items-center"><ion-icon name="add-circle" class="text-2xl mr-2"></ion-icon> Add Row</button>

                        <div class="mt-12 flex space-x-4">
                            <button type="button" @click="resetModal()" class="flex-1 py-4 text-gray-400 font-black uppercase text-xs">Cancel</button>
                            <button type="submit" class="flex-[2] bg-blue-600 text-white py-6 rounded-[28px] font-black shadow-xl uppercase tracking-widest">Save Matrix</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- DELETE VERIFICATION MODAL -->
        <div x-show="deleteModal" class="fixed inset-0 z-[110] flex items-center justify-center p-6 bg-black/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="deleteModal = false" class="bg-white w-full max-w-md rounded-[40px] p-10 shadow-2xl text-center">
                <div class="w-20 h-20 bg-red-50 text-red-500 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-lg shadow-red-100"><ion-icon name="alert-circle" class="text-5xl"></ion-icon></div>
                <h3 class="text-2xl font-black text-gray-900 mb-2 tracking-tight">Delete Category?</h3>
                <p class="text-gray-500 mb-8 italic leading-relaxed">Erase <span class="text-red-500 font-black" x-text="categoryToDeleteName"></span> permanently? This will remove all variants.</p>
                <div class="flex flex-col space-y-3">
                    <form :action="'{{ url('vendor/service') }}/' + categoryToDeleteId" method="POST">@csrf @method('DELETE')<button type="submit" class="w-full bg-red-600 text-white py-5 rounded-2xl font-black shadow-xl active:scale-95 transition-all">Yes, Confirm Erase</button></form>
                    <button @click="deleteModal = false" class="py-4 text-gray-400 font-black uppercase text-[10px]">Cancel Action</button>
                </div>
            </div>
        </div>
    </div>
</x-vendor-layout>