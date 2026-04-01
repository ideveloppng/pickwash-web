<x-app-layout>
    <div class="flex flex-col h-screen bg-gray-50 pb-20">
        <!-- Header -->
        <header class="p-6 bg-white border-b border-gray-100 flex items-center justify-between sticky top-0 z-10">
            <a href="{{ route('support') }}" class="text-gray-900 text-2xl"><ion-icon name="arrow-back"></ion-icon></a>
            <div class="text-center">
                <h2 class="font-black text-gray-900 text-sm uppercase">{{ $ticket->subject }}</h2>
                <p class="text-[9px] font-bold text-blue-500 uppercase tracking-widest">{{ $ticket->status }}</p>
            </div>
            <div class="w-10"></div>
        </header>

        <!-- Messages -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6 no-scrollbar">
            <!-- Initial Message -->
            <div class="flex justify-end">
                <div class="bg-[#1B85E7] text-white p-4 rounded-3xl rounded-tr-none max-w-[80%] shadow-lg">
                    <p class="text-sm font-medium">{{ $ticket->message }}</p>
                    <span class="text-[8px] opacity-60 block mt-2">{{ $ticket->created_at->format('h:i A') }}</span>
                </div>
            </div>

            @foreach($ticket->replies as $reply)
            <div class="flex {{ $reply->user_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                <div class="{{ $reply->user_id == Auth::id() ? 'bg-[#1B85E7] text-white rounded-tr-none' : 'bg-white text-gray-800 rounded-tl-none border border-gray-100' }} p-4 rounded-3xl max-w-[80%] shadow-sm">
                    <p class="text-sm font-medium">{{ $reply->message }}</p>
                    <span class="text-[8px] opacity-60 block mt-2 text-right">{{ $reply->created_at->format('h:i A') }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Input Area -->
        @if($ticket->status !== 'resolved')
        <div class="p-6 bg-white border-t border-gray-100 fixed bottom-20 left-0 right-0">
            <form action="{{ route('support.reply', $ticket->id) }}" method="POST" class="relative">
                @csrf
                <input type="text" name="message" placeholder="Type your message..." required class="w-full bg-gray-50 border-none rounded-full py-4 pl-6 pr-14 font-medium text-sm focus:ring-2 focus:ring-[#1B85E7]">
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-[#1B85E7] text-white rounded-full flex items-center justify-center text-xl shadow-lg active:scale-90 transition-all">
                    <ion-icon name="send"></ion-icon>
                </button>
            </form>
        </div>
        @endif
    </div>
</x-app-layout>