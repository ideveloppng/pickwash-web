<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PickWash | Freshness Delivered</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F8FAFC] flex flex-col items-center justify-between min-h-screen py-16 overflow-hidden select-none">

    <div></div>

    <div class="flex flex-col items-center text-center px-6">
        <div class="relative mb-10">
            <!-- New Logo Blue Pulse -->
            <div class="absolute inset-0 w-24 h-24 bg-[#1B85E7] rounded-full animate-ping opacity-10"></div>
            
            <div class="relative w-24 h-24 bg-white rounded-full shadow-2xl shadow-blue-100 flex items-center justify-center border border-blue-50">
                <svg class="w-12 h-12 text-[#1B85E7]" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-6 18c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm0-6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7 5c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm3 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1z"/>
                </svg>
            </div>
        </div>

        <h1 class="text-[42px] font-[900] text-[#1B85E7] leading-tight tracking-tight">PickWash</h1>
        <p class="text-gray-400 text-[13px] font-bold tracking-[0.25em] uppercase mt-2">Freshness Delivered</p>
    </div>

    <div class="w-full px-12 flex flex-col items-center" 
         x-data="{ progress: 0 }" 
         x-init="setTimeout(() => { 
            let interval = setInterval(() => {
                progress += 2;
                if(progress >= 100) { 
                    clearInterval(interval);
                    setTimeout(() => { window.location.href = '/onboarding'; }, 300);
                }
            }, 40) 
         }, 800)">
        
        <div class="w-16 h-[3px] bg-gray-200 rounded-full mb-5 overflow-hidden">
            <div class="h-full bg-[#1B85E7] transition-all duration-150 ease-out" :style="`width: ${progress}%` text-align: center;"></div>
        </div>

        <p class="text-[11px] text-gray-400 font-bold tracking-[0.18em] uppercase mb-14">Premium Fabric Care</p>

        <div class="flex items-center space-x-10 opacity-20 text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path d="M12 7l-8 7h16l-8-7zM12 3a3 3 0 013 3h-2a1 1 0 10-2 0H9a3 3 0 013-3z"/></svg>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path d="M7 7l5 5 5-5M4 11l8 8 8-8"/></svg>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path d="M13 6H7a4 4 0 00-4 4v8h18v-2a4 4 0 00-4-4h-2V9a3 3 0 00-3-3z"/></svg>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path d="M12 2s-8 7.5-8 12c0 4.4 3.6 8 8 8s8-3.6 8-8c0-4.5-8-12-8-12z"/></svg>
        </div>
    </div>

</body>
</html>