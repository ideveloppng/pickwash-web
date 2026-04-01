<x-admin-layout>
    <div class="max-w-4xl mx-auto space-y-8">
        <header class="flex items-center space-x-4">
            <a href="{{ route('admin.support') }}" class="text-2xl text-gray-400"><ion-icon name="arrow-back"></ion-icon></a>
            <h1 class="text-3xl font-black text-gray-900 tracking-tighter">Chat with {{ $ticket->user->name }}</h1>
        </header>

        <div class="bg-white rounded-[40px] shadow-2xl border border-gray-100 flex flex-col h-[70vh] overflow-hidden">
            <!-- Message List -->
            <div class="flex-1 overflow-y-auto p-10 space-y-6 no-scrollbar bg-slate-50/30">
                <div class="flex justify-start">
                    <div class="bg-white border border-gray-100 p-6 rounded-[32px] rounded-tl-none max-w-[70%] shadow-sm">
                        <p class="text-gray-400 text-[10px] font-black uppercase mb-2">Customer Question</p>
                        <p class="text-gray-800 font-bold leading-relaxed">{{ $ticket->message }}</p>
                    </div>
                </div>

                @foreach($ticket->replies as $reply)
                <div class="flex {{ $reply->user_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                    <div class="{{ $reply->user_id == Auth::id() ? 'bg-[#1B85E7] text-white rounded-tr-none shadow-blue-200' : 'bg-white text-gray-800 rounded-tl-none border-gray-100' }} p-6 rounded-[32px] max-w-[70%] shadow-lg">
                        <p class="text-sm font-bold">{{ $reply->message }}</p>
                        <span class="text-[9px] opacity-60 block mt-3 uppercase tracking-widest font-black">{{ $reply->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Input Bar -->
            <div class="p-8 bg-white border-t border-gray-50">
                <form action="{{ route('admin.support.reply', $ticket->id) }}" method="POST" class="flex items-center space-x-4">
                    @csrf
                    <input type="text" name="message" placeholder="Respond as Concierge..." required class="flex-1 bg-gray-50 border-none rounded-2xl py-4 px-6 font-bold text-sm focus:ring-2 focus:ring-[#1B85E7]">
                    <button type="submit" class="bg-gray-900 text-white px-8 py-4 rounded-2xl font-black uppercase text-xs tracking-widest active:scale-95 transition-all">Reply</button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>