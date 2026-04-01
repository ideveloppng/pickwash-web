<x-app-layout>
    <div class="p-6 space-y-10 pb-40" x-data="{ activeFaq: null, openTicket: false }">
        
        <!-- HEADER -->
        <header class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-[900] text-gray-900 tracking-tighter leading-none">Support Hub</h1>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em] mt-1">Abuja Concierge 24/7</p>
            </div>
            @if(session('success'))
                <div class="bg-green-100 text-green-600 px-4 py-2 rounded-2xl text-[10px] font-black uppercase animate-bounce">
                    {{ session('success') }}
                </div>
            @endif
        </header>

        <!-- 1. TICKET HISTORY (The Fulfillment Tracker) -->
        <div class="space-y-6">
            <h3 class="text-[10px] font-black text-[#1B85E7] uppercase tracking-[0.2em] ml-2">My Recent Inquiries</h3>
            @forelse($myTickets as $ticket)
            <div class="bg-white rounded-[32px] p-6 shadow-xl shadow-blue-100/10 border border-gray-100 transition-all hover:shadow-blue-100/30 group">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h4 class="font-black text-gray-900 text-sm group-hover:text-[#1B85E7] transition-colors">{{ $ticket->subject }}</h4>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">{{ $ticket->created_at->format('M d, h:i A') }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-xl text-[9px] font-black uppercase 
                        {{ $ticket->status == 'resolved' ? 'bg-green-100 text-green-600' : ($ticket->status == 'handled' ? 'bg-blue-100 text-blue-600' : 'bg-orange-100 text-orange-600') }}">
                        {{ $ticket->status }}
                    </span>
                </div>
                
                <p class="text-xs text-gray-500 font-medium mb-6 leading-relaxed line-clamp-2">{{ $ticket->message }}</p>
                
                <div class="flex space-x-3">
                    <!-- Link to threaded chat -->
                    <a href="{{ route('support.view', $ticket->id) }}" class="flex-1 bg-blue-50 text-[#1B85E7] py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest text-center active:scale-95 transition-all">
                        Open Conversation
                    </a>
                    
                    @if($ticket->status != 'resolved')
                    <form action="{{ route('support.resolve', $ticket->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full bg-gray-900 text-white py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest text-center active:scale-95 transition-all">
                            Mark Resolved
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <div class="py-10 text-center bg-gray-50 rounded-[32px] border-2 border-dashed border-gray-200">
                <p class="text-gray-400 font-bold uppercase text-[9px] tracking-widest">No active support tickets</p>
            </div>
            @endforelse
        </div>

        <!-- 2. WHATSAPP CHEAT CODE (Original Design) -->
        <div class="bg-gradient-to-br from-[#1B85E7] to-blue-800 p-8 rounded-[44px] shadow-2xl shadow-blue-200 text-white relative overflow-hidden group">
            <div class="relative z-10">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-md mb-4">
                    <ion-icon name="logo-whatsapp" class="text-3xl"></ion-icon>
                </div>
                <h3 class="text-2xl font-black mb-2 tracking-tight">Instant Assistance</h3>
                <p class="text-blue-100 text-xs font-medium leading-relaxed mb-8 pr-10">Skip the queue. Chat directly with an agent on WhatsApp for immediate help with your Abuja orders.</p>
                <a href="https://wa.me/2348000000000" target="_blank" class="inline-flex items-center bg-white text-[#1B85E7] px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl active:scale-95 transition-all">
                    Open WhatsApp
                </a>
            </div>
            <ion-icon name="chatbubbles" class="absolute -right-10 -bottom-10 text-[14rem] opacity-10 group-hover:rotate-12 transition-transform duration-700"></ion-icon>
        </div>

        <!-- 3. INTERACTIVE FAQs (Original Design) -->
        <div class="space-y-6">
            <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Frequent Questions</h3>
            <div class="space-y-3">
                <div class="bg-white rounded-[32px] border border-gray-50 overflow-hidden shadow-sm">
                    <button @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full p-6 flex justify-between items-center text-left">
                        <span class="font-black text-gray-800 text-sm">How long does delivery take?</span>
                        <ion-icon :name="activeFaq === 1 ? 'remove' : 'add'" class="text-[#1B85E7] text-xl"></ion-icon>
                    </button>
                    <div x-show="activeFaq === 1" x-transition class="px-6 pb-6 text-xs text-gray-500 leading-relaxed font-medium">
                        Standard turnaround in Abuja is 24-48 hours. Express items are ready in under 24 hours.
                    </div>
                </div>
                <div class="bg-white rounded-[32px] border border-gray-50 overflow-hidden shadow-sm">
                    <button @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full p-6 flex justify-between items-center text-left">
                        <span class="font-black text-gray-800 text-sm">What is 'Idan' Starch?</span>
                        <ion-icon :name="activeFaq === 2 ? 'remove' : 'add'" class="text-[#1B85E7] text-xl"></ion-icon>
                    </button>
                    <div x-show="activeFaq === 2" x-transition class="px-6 pb-6 text-xs text-gray-500 leading-relaxed font-medium">
                        'Idan' is our maximum starch level for a sharp finish on native wears.
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. CONCIERGE MESSAGE FORM (Original Design) -->
        <div class="pt-4">
            <button @click="openTicket = !openTicket" class="w-full flex items-center justify-between p-6 bg-white rounded-[32px] border border-gray-50 shadow-sm active:scale-[0.98] transition-all">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl">
                        <ion-icon name="mail"></ion-icon>
                    </div>
                    <span class="font-black text-gray-800 text-sm uppercase tracking-tight">Send Concierge Message</span>
                </div>
                <ion-icon :name="openTicket ? 'chevron-up' : 'chevron-down'" class="text-gray-300"></ion-icon>
            </button>

            <div x-show="openTicket" x-transition class="mt-4 bg-white rounded-[40px] p-8 shadow-2xl border border-blue-50">
                <form action="{{ route('support.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-2 mb-2 block">Inquiry Type</label>
                        <select name="subject" class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 font-bold text-sm text-gray-700 focus:ring-2 focus:ring-[#1B85E7]">
                            <option>Order Issue</option>
                            <option>Payment Dispute</option>
                            <option>Special Request</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest ml-2 mb-2 block">Message Detail</label>
                        <textarea name="message" rows="4" placeholder="How can we help?" class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 font-bold text-sm focus:ring-2 focus:ring-[#1B85E7]" required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-[#1B85E7] text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl active:scale-95 transition-all">
                        Submit Ticket
                    </button>
                </form>
            </div>
        </div>

        <div class="text-center pt-6">
            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-widest leading-relaxed">
                Emergency? Call Abuja Support<br>
                <a href="tel:+2348000000000" class="text-[#1B85E7] font-black text-sm">0800-PICK-WASH</a>
            </p>
        </div>
    </div>
</x-app-layout>