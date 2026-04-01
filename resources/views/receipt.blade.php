<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt #{{ $order->id + 1000 }} | PickWash</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 p-6 md:p-12">
    <div class="max-w-md mx-auto bg-white rounded-[40px] shadow-2xl overflow-hidden border border-gray-100" id="receipt-area">
        <!-- Logo Header -->
        <div class="bg-[#1B85E7] p-10 text-center relative">
            <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg">
                <ion-icon name="checkmark-done" class="text-2xl text-[#1B85E7]"></ion-icon>
            </div>
            <h1 class="text-2xl font-black text-white tracking-tighter">PickWash</h1>
            <p class="text-blue-100 text-[9px] font-bold uppercase tracking-[0.3em] mt-1">Freshness Delivered</p>
        </div>

        <div class="p-10 pt-12 space-y-8">
            <!-- Order Meta -->
            <div class="text-center">
                <h2 class="text-xl font-black text-gray-900">₦{{ number_format($order->total_amount) }}</h2>
                <p class="text-[10px] font-black text-[#1B85E7] uppercase tracking-widest mt-1">{{ $order->payment_status }} • {{ $order->payment_method }}</p>
            </div>

            <div class="space-y-4 border-t border-b border-gray-50 py-8">
                <div class="flex justify-between text-xs">
                    <span class="text-gray-400 font-bold uppercase tracking-widest">Order Date</span>
                    <span class="text-gray-900 font-black">{{ $order->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-400 font-bold uppercase tracking-widest">Transaction ID</span>
                    <span class="text-gray-900 font-black">#PW-{{ $order->id + 1000 }}</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-400 font-bold uppercase tracking-widest">Abuja Shop</span>
                    <span class="text-gray-900 font-black">{{ $order->vendor->name }}</span>
                </div>
            </div>

            <!-- Items -->
            <div class="space-y-4">
                <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Laundry Breakdown</h4>
                @foreach($order->items as $item)
                <div class="flex justify-between items-center">
                    <span class="text-sm font-bold text-gray-700">{{ $item['qty'] }}x {{ $item['name'] }}</span>
                    <span class="text-sm font-black text-gray-900">₦{{ number_format($item['price'] * $item['qty']) }}</span>
                </div>
                @endforeach
                <div class="flex justify-between items-center pt-4 border-t border-gray-50">
                    <span class="text-xs font-bold text-gray-400 uppercase">Service Fee</span>
                    <span class="text-xs font-black text-gray-900">₦500.00</span>
                </div>
            </div>

            <div class="pt-8 text-center space-y-4">
                <p class="text-[9px] text-gray-400 font-medium italic">Thank you for your business. Your agbada and shirts are in professional hands.</p>
                
                <!-- Share Button (Elite Interaction) -->
                <div class="flex space-x-3 no-print">
                    <button onclick="window.print()" class="flex-1 bg-gray-50 text-gray-600 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest border border-gray-100 active:scale-95 transition-all">Print PDF</button>
                    <button onclick="shareReceipt()" class="flex-1 bg-[#1B85E7] text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all">Share Receipt</button>
                </div>
                <a href="{{ route('dashboard') }}" class="block text-[10px] font-black text-[#1B85E7] uppercase tracking-widest no-print">Return to Dashboard</a>
            </div>
        </div>
    </div>

    <script>
        function shareReceipt() {
            if (navigator.share) {
                navigator.share({
                    title: 'PickWash Receipt #{{ $order->id + 1000 }}',
                    text: 'Here is the receipt for my Abuja laundry order.',
                    url: window.location.href
                }).then(() => console.log('Shared successfully'))
                .catch((error) => console.log('Error sharing', error));
            } else {
                alert('Sharing not supported on this browser. Please copy the URL.');
            }
        }
    </script>

    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .shadow-2xl { shadow: none; }
        }
    </style>
</body>
</html>