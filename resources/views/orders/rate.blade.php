<x-app-layout>
    <div class="p-6 space-y-10" x-data="{ rating: 5 }">
        <header class="flex items-center space-x-4">
            <a href="{{ route('customer.orders') }}" class="text-gray-900 text-2xl"><ion-icon name="arrow-back"></ion-icon></a>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Rate Experience</h1>
        </header>

        <!-- Shop Info -->
        <div class="bg-white rounded-[40px] p-8 shadow-xl shadow-blue-100/20 border border-gray-50 text-center">
            <div class="w-20 h-20 bg-blue-50 text-[#1B85E7] rounded-3xl flex items-center justify-center mx-auto mb-4 text-4xl shadow-inner">
                <ion-icon name="star"></ion-icon>
            </div>
            <h2 class="text-xl font-black text-gray-900">{{ $order->vendor->name }}</h2>
            <p class="text-gray-400 text-xs font-medium px-4">How was your Abuja laundry experience today?</p>
        </div>

        <!-- STAR SELECTOR -->
        <form action="{{ route('orders.rate.store', $order->id) }}" method="POST" class="space-y-10">
            @csrf
            <input type="hidden" name="rating" :value="rating">
            
            <div class="flex justify-center space-x-4 text-5xl">
                <template x-for="i in [1,2,3,4,5]">
                    <button type="button" @click="rating = i" 
                        class="transition-all duration-300 active:scale-75"
                        :class="rating >= i ? 'text-yellow-400' : 'text-gray-200'">
                        <ion-icon :name="rating >= i ? 'star' : 'star-outline'"></ion-icon>
                    </button>
                </template>
            </div>

            <div class="space-y-4">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Share your thoughts</h3>
                <textarea name="comment" rows="4" placeholder="Mention the starch level, scent, or delivery speed..." 
                    class="w-full bg-white border-none rounded-[32px] p-6 shadow-sm focus:ring-2 focus:ring-[#1B85E7] font-medium text-sm"></textarea>
            </div>

            <button type="submit" class="w-full bg-[#1B85E7] text-white py-6 rounded-[32px] font-black text-lg shadow-2xl shadow-blue-200 active:scale-95 transition-all">
                Submit Abuja Review
            </button>
        </form>
    </div>
</x-app-layout>