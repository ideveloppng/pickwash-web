<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PickWash | Welcome</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F8FAFC] antialiased select-none">

    <div x-data="{ 
            activeSlide: 1,
            slides: [
                {
                    id: 1,
                    title: 'Ready to Refresh?',
                    desc: 'Experience the luxury of professional laundry delivered straight to your doorstep. Pristine results, every single time.',
                    badge: 'Lumiere Clean Standard',
                    image: 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&q=80&w=800'
                },
                {
                    id: 2,
                    title: 'The Nepa-Pulse',
                    desc: 'Schedule pickups around your life. Whether before the morning traffic or after the day\'s hustle, we fit your timeline.',
                    badge: 'Precision Scheduling',
                    image: 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&q=80&w=800'
                },
                {
                    id: 3,
                    title: 'Elite Transparency',
                    desc: 'Track every stain and every fold with our visual receipts. Your wardrobe, handled by professionals who care.',
                    badge: 'Real-time Tracking',
                    image: 'https://images.unsplash.com/photo-1545173153-5d024eeaf3e7?auto=format&fit=crop&q=80&w=800'
                }
            ],
            next() {
                if (this.activeSlide < 3) {
                    this.activeSlide++;
                } else {
                    window.location.href = '/register';
                }
            }
        }" class="flex flex-col min-h-screen max-w-md mx-auto bg-white shadow-2xl relative overflow-hidden">

        <div class="pt-8 pb-4 text-center">
            <h1 class="text-[#1B85E7] text-2xl font-black tracking-tight">PickWash</h1>
        </div>

        <div class="flex-1 relative px-6">
            <template x-for="slide in slides" :key="slide.id">
                <div x-show="activeSlide === slide.id" 
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0 translate-x-12"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-300 absolute"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 -translate-x-12"
                     class="w-full flex flex-col items-center">
                    
                    <div class="relative w-full aspect-[4/5] rounded-[40px] overflow-hidden shadow-2xl mb-10 border border-gray-100">
                        <img :src="slide.image" class="w-full h-full object-cover" alt="Onboarding Image">
                        
                        <div class="absolute bottom-6 left-6 right-6 bg-white/90 backdrop-blur-lg rounded-3xl p-4 flex items-center space-x-4 border border-white/50 shadow-xl">
                            <div class="w-10 h-10 bg-[#1B85E7] rounded-full flex items-center justify-center text-white shadow-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-[#1B85E7] font-extrabold text-sm uppercase tracking-wide" x-text="slide.badge"></h4>
                                <p class="text-gray-500 text-[10px] font-medium">Handled with pristine care.</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center px-4">
                        <h2 class="text-3xl font-black text-gray-900 mb-4 tracking-tight" x-text="slide.title"></h2>
                        <p class="text-gray-500 text-sm leading-relaxed font-medium" x-text="slide.desc"></p>
                    </div>
                </div>
            </template>
        </div>

        <div class="px-8 pb-12 pt-4">
            <div class="flex justify-center space-x-2 mb-10">
                <template x-for="i in [1, 2, 3]">
                    <div class="h-1.5 rounded-full transition-all duration-300"
                         :class="activeSlide === i ? 'w-8 bg-[#1B85E7]' : 'w-2 bg-gray-200'"></div>
                </template>
            </div>

            <button @click="next()" 
                class="w-full bg-[#1B85E7] text-white py-5 rounded-2xl font-bold text-lg flex items-center justify-center group active:scale-95 transition-all shadow-lg shadow-blue-100">
                <span x-text="activeSlide === 3 ? 'Get Started' : 'Next Step'"></span>
                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>

            <div class="text-center mt-6">
                <p class="text-gray-500 text-sm font-medium">
                    Already have an account? 
                    <a href="/login" class="text-[#1B85E7] font-extrabold hover:underline">Log In</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>