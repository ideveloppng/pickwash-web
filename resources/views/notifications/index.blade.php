<x-app-layout>
    <div class="p-6 space-y-8">
        <header class="flex justify-between items-center">
            <h1 class="text-3xl font-[900] text-gray-900 tracking-tighter">Activity</h1>
            <ion-icon name="notifications-outline" class="text-3xl text-gray-300"></ion-icon>
        </header>

        <div class="space-y-4">
            @forelse($notifications as $n)
            <div class="bg-white p-6 rounded-[32px] border border-gray-50 flex items-start space-x-4 shadow-sm {{ !$n->is_read ? 'border-l-4 border-l-[#1B85E7]' : '' }}">
                <div class="w-10 h-10 bg-blue-50 text-[#1B85E7] rounded-xl flex items-center justify-center shrink-0">
                    <ion-icon name="flash" class="text-xl"></ion-icon>
                </div>
                <div>
                    <h4 class="font-black text-gray-900 text-sm">{{ $n->title }}</h4>
                    <p class="text-xs text-gray-500 font-medium mt-1 leading-relaxed">{{ $n->message }}</p>
                    <span class="text-[9px] font-bold text-gray-300 uppercase mt-2 block">{{ $n->created_at->diffForHumans() }}</span>
                </div>
            </div>
            @empty
            <div class="py-20 text-center opacity-40">
                <ion-icon name="notifications-off-outline" class="text-6xl mb-2"></ion-icon>
                <p class="font-bold uppercase text-[10px] tracking-widest">No Activity Recorded</p>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>