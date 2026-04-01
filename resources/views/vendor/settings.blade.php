<x-vendor-layout>
    <!-- MAIN CONTENT -->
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

            imageUrl: '{{ $vendor->image ? asset('storage/' . $vendor->image) : 'https://images.unsplash.com/photo-1545173153-5d024eeaf3e7?auto=format&fit=crop&q=80&w=800' }}',
            
            confirmDelete(id, name) {
                this.categoryToDeleteId = id;
                this.categoryToDeleteName = name;
                this.deleteModal = true;
            },

            // FUNCTION TO PRE-FILL MODAL FOR EDITING
            editCategory(service) {
                this.serviceId = service.id;
                this.categoryName = service.name;
                // Map the database items into the Alpine rows array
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
                    <p class="text-blue-100 text-lg">Configure your Abuja shop branding and pricing</p>
                </div>
                <div class="hidden lg:block text-5xl opacity-20">
                    <ion-icon name="settings-outline"></ion-icon>
                </div>
            </div>
        </div>

        <!-- 1. STORE PROFILE FORM -->
        <form action="{{ route('vendor.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-12">
            @csrf
            <div class="bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 border border-gray-100/50">
                <div class="flex items-center space-x-4 mb-10">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg text-white text-2xl">
                        <ion-icon name="business"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Basic Information</h3>
                        <p class="text-gray-600 text-sm font-medium">Manage your shop's public profile</p>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-10">
                    <!-- Image Upload -->
                    <div class="space-y-4">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Store Banner</label>
                        <div class="relative group h-64 w-full rounded-3xl overflow-hidden bg-gray-100 border-2 border-dashed border-gray-200 transition-all hover:border-[#1B85E7]">
                            <img :src="imageUrl" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center flex-col text-white cursor-pointer">
                                <ion-icon name="camera" class="text-4xl mb-2"></ion-icon>
                                <span class="text-xs font-black uppercase">Upload Photo</span>
                            </div>
                            <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer" @change="let file = $event.target.files[0]; if (file) { imageUrl = URL.createObjectURL(file) }">
                        </div>
                    </div>

                    <!-- Details Fields -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Store Name</label>
                            <input type="text" name="name" value="{{ $vendor->name }}" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-bold text-lg focus:border-[#1B85E7] focus:ring-0 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Physical Address</label>
                            <textarea name="address" rows="2" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-bold focus:border-[#1B85E7] transition-all">{{ $vendor->address }}</textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Latitude</label>
                                <input type="text" name="lat" value="{{ $vendor->lat }}" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-mono font-bold text-[#1B85E7]">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Longitude</label>
                                <input type="text" name="lng" value="{{ $vendor->lng }}" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-mono font-bold text-[#1B85E7]">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. DELIVERY CONFIG -->
            <div class="bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 border border-gray-100/50">
                <div class="flex items-center space-x-4 mb-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg text-white text-2xl">
                        <ion-icon name="car"></ion-icon>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 tracking-tight">Delivery Logistics</h3>
                </div>
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Base Fee (₦)</label>
                        <input type="number" name="delivery_base_fee" value="{{ $vendor->delivery_base_fee }}" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-black text-xl">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Fee Per KM (₦)</label>
                        <input type="number" name="delivery_fee_per_km" value="{{ $vendor->delivery_fee_per_km }}" class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl p-4 font-black text-xl">
                    </div>
                </div>
                <div class="mt-10 flex justify-end">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white px-12 py-5 rounded-[24px] font-black text-sm uppercase shadow-xl active:scale-95 transition-all">Update Store & Delivery</button>
                </div>
            </div>
        </form>

        <!-- 3. SERVICE MATRIX -->
        <div class="bg-white rounded-3xl p-6 lg:p-10 shadow-xl shadow-gray-200/50 border border-gray-100/50">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-10 space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg text-white text-2xl">
                        <ion-icon name="shirt"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Service Pricing Matrix</h3>
                        <p class="text-gray-600 text-sm font-medium">Manage categories and item-specific rates</p>
                    </div>
                </div>
                <button @click="resetModal(); openModal = true" class="bg-gradient-to-r from-purple-500 to-purple-600 text-white px-8 py-3 rounded-2xl font-black text-xs uppercase shadow-lg active:scale-95 transition-all">+ Add Category</button>
            </div>

            <div class="space-y-8">
                @foreach($services as $service)
                <div class="border border-gray-100 rounded-[40px] overflow-hidden shadow-lg bg-white group">
                    <div class="bg-gradient-to-r from-slate-50 to-white px-8 py-6 flex justify-between items-center border-b border-gray-100">
                        <div>
                            <h4 class="font-black text-gray-900 uppercase text-sm tracking-tight">{{ $service->name }}</h4>
                            <p class="text-[9px] font-bold text-[#1B85E7] uppercase mt-1">{{ $service->items->count() }} Item Types Defined</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <!-- EDIT BUTTON: Triggers pre-filled modal -->
                            <button @click='editCategory(@json($service))' class="w-12 h-12 bg-blue-50 text-[#1B85E7] rounded-2xl flex items-center justify-center text-xl hover:bg-[#1B85E7] hover:text-white transition-all shadow-sm">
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
                                    <th class="pb-4 px-2">Clothing Item</th>
                                    <th class="pb-4 px-2 text-center">Colored (₦)</th>
                                    <th class="pb-4 px-2 text-center">White (₦)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($service->items as $item)
                                <tr class="border-b border-gray-50 last:border-0 hover:bg-slate-50 transition-colors">
                                    <td class="py-5 px-2 text-sm font-black text-gray-800">{{ $item->clothing_type }}</td>
                                    <td class="py-5 px-2 text-center font-bold text-[#1B85E7]">₦{{ number_format($item->price_colored) }}</td>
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

        <!-- SHARED MODAL (CREATE & EDIT) -->
        <div x-show="openModal" class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="resetModal()" class="bg-white w-full max-w-4xl rounded-[44px] shadow-2xl overflow-hidden flex flex-col max-h-[85vh]">
                <div class="p-8 lg:p-10 border-b border-gray-50 flex justify-between items-center bg-white sticky top-0 z-10">
                    <h3 class="text-2xl font-black text-gray-900" x-text="serviceId ? 'Edit Service Category' : 'New Service Category'"></h3>
                    <button @click="resetModal()" class="text-gray-400 text-3xl active:scale-90 transition-transform"><ion-icon name="close-circle"></ion-icon></button>
                </div>

                <div class="p-10 overflow-y-auto flex-1 bg-slate-50/30">
                    <form action="{{ route('vendor.service.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="service_id" :value="serviceId">
                        
                        <div class="mb-10">
                            <label class="text-[10px] font-black text-gray-400 uppercase block mb-3 ml-2 tracking-widest">Category Name (e.g. Dry Cleaning)</label>
                            <input type="text" name="service_name" x-model="categoryName" placeholder="Enter name..." class="w-full bg-white border-2 border-gray-100 rounded-[24px] py-5 px-8 font-black text-lg focus:border-[#1B85E7] shadow-sm" required>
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
                                        <input type="number" :name="'items['+index+'][colored]'" x-model="row.colored" placeholder="0" class="w-full bg-gray-50 border-none rounded-xl py-3 px-4 font-bold text-[#1B85E7]">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-black text-gray-400 uppercase mb-2 block ml-1">White (₦)</label>
                                        <input type="number" :name="'items['+index+'][white]'" x-model="row.white" placeholder="0" class="w-full bg-gray-50 border-none rounded-xl py-3 px-4 font-bold text-gray-900">
                                    </div>
                                    
                                    <button type="button" @click="rows.length > 1 ? rows.splice(index, 1) : ''" class="absolute -top-2 -right-2 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center shadow-lg active:scale-90 transition-all opacity-0 group-hover:opacity-100">
                                        <ion-icon name="close"></ion-icon>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <button type="button" @click="rows.push({type: '', colored: '', white: ''})" class="mt-8 w-full py-5 border-2 border-dashed border-gray-200 rounded-[24px] text-[#1B85E7] text-xs font-black uppercase tracking-widest flex items-center justify-center hover:bg-blue-50 transition-all">
                            <ion-icon name="add-circle" class="text-2xl mr-2"></ion-icon> Add Clothing Item Row
                        </button>

                        <div class="mt-12 flex items-center space-x-6">
                            <button type="button" @click="resetModal()" class="text-gray-400 font-black uppercase text-[10px] tracking-widest">Cancel Action</button>
                            <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-6 rounded-[28px] font-black text-sm uppercase tracking-widest shadow-xl active:scale-95 transition-all">
                                <span x-text="serviceId ? 'Update Matrix' : 'Create Matrix'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- DELETE MODAL -->
        <div x-show="deleteModal" class="fixed inset-0 z-[110] flex items-center justify-center p-6 bg-black/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="deleteModal = false" class="bg-white w-full max-w-md rounded-[40px] p-10 shadow-2xl text-center">
                <div class="w-20 h-20 bg-red-50 text-red-500 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-lg shadow-red-100">
                    <ion-icon name="alert-circle" class="text-5xl"></ion-icon>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-2">Delete Category?</h3>
                <p class="text-gray-500 font-medium mb-8 leading-relaxed">Are you sure you want to remove <span class="text-red-500 font-black" x-text="categoryToDeleteName"></span>? This cannot be undone.</p>
                <div class="flex flex-col space-y-3">
                    <form :action="'{{ url('vendor/service') }}/' + categoryToDeleteId" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl active:scale-95 transition-all">Confirm Deletion</button>
                    </form>
                    <button @click="deleteModal = false" class="py-4 text-gray-400 font-black uppercase text-[10px]">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</x-vendor-layout>