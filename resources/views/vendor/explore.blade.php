<x-app-layout>
    <!-- STICKY HEADER -->
    <div class="sticky top-0 z-50 bg-[#F8FAFC]/90 backdrop-blur-xl px-6 py-5 border-b border-gray-100/50 flex items-center space-x-4">
        <a href="{{ route('dashboard') }}" class="text-gray-900 flex items-center justify-center w-10 h-10 bg-white rounded-xl shadow-sm border border-gray-100">
            <ion-icon name="arrow-back-outline" class="text-xl"></ion-icon>
        </a>
        <h1 class="text-xl font-black text-gray-900 tracking-tight">Explore Shops</h1>
    </div>

    <div class="p-6 space-y-8 pb-32">
        
        <!-- SORTING TABS -->
        <div class="flex overflow-x-auto space-x-3 no-scrollbar py-2">
            <a href="{{ route('vendor.explore', ['sort' => 'all']) }}" 
                class="px-6 py-3 rounded-full text-[10px] font-black uppercase tracking-widest transition-all {{ request('sort') == 'all' || !request('sort') ? 'bg-[#1B85E7] text-white shadow-lg shadow-blue-200' : 'bg-white text-gray-400 border border-gray-100' }}">
                All Shops
            </a>
            <a href="{{ route('vendor.explore', ['sort' => 'rating']) }}" 
                class="px-6 py-3 rounded-full text-[10px] font-black uppercase tracking-widest transition-all {{ request('sort') == 'rating' ? 'bg-[#1B85E7] text-white shadow-lg shadow-blue-200' : 'bg-white text-gray-400 border border-gray-100' }}">
                Top Rated
            </a>
            <a href="{{ route('vendor.explore', ['sort' => 'newest']) }}" 
                class="px-6 py-3 rounded-full text-[10px] font-black uppercase tracking-widest transition-all {{ request('sort') == 'newest' ? 'bg-[#1B85E7] text-white shadow-lg shadow-blue-200' : 'bg-white text-gray-400 border border-gray-100' }}">
                Newest
            </a>
        </div>

        <!-- FULL LIST -->
        <div class="space-y-6">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Total {{ $vendors->count() }} Vendors in Abuja</p>
            
            @foreach($vendors as $vendor)
            <a href="{{ route('store.details', $vendor->id) }}" class="block bg-white rounded-[28px] overflow-hidden shadow-sm border border-gray-100 active:scale-[0.98] transition-all group">
                <div class="relative h-48 w-full overflow-hidden">
                    <img src="{{ $vendor->image ?? 'https://images.unsplash.com/photo-1545173153-5d024eeaf3e7?auto=format&fit=crop&q=80&w=600' }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-2xl flex items-center space-x-1 shadow-sm border border-white/50">
                        <ion-icon name="star" class="text-yellow-400 text-sm"></ion-icon>
                        <span class="text-xs font-[900] text-gray-900">{{ $vendor->rating }}</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h4 class="text-lg font-black text-gray-900 group-hover:text-[#1B85E7] transition-colors">{{ $vendor->name }}</h4>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest flex items-center mt-1">
                                <ion-icon name="navigate" class="mr-1 text-[#1B85E7]"></ion-icon>
                                {{ $vendor->location_district }}, Abuja
                            </p>
                        </div>
                        <span class="bg-[#E3F2FD] text-[#1B85E7] px-3 py-1.5 rounded-xl text-[10px] font-black uppercase">Starts ₦{{ number_format($vendor->services->min('price') ?? 500) }}</span>
                    </div>

                    <div class="flex flex-wrap gap-2 mt-4">
                        @foreach($vendor->services->take(4) as $service)
                        <span class="bg-gray-50 text-gray-500 px-3 py-1.5 rounded-xl text-[9px] font-black uppercase border border-gray-100">{{ $service->name }}</span>
                        @endforeach
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</x-app-layout>