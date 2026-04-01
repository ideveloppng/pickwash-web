<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PickWash') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F8FAFC] antialiased text-gray-900 select-none">
    <div class="min-h-screen flex flex-col items-center justify-center px-6 py-12">
        
        <!-- Header / Logo Area -->
        <div class="mb-8 flex flex-col items-center">
            {{ $header ?? '' }}
        </div>

        <!-- Auth Card -->
        <div class="w-full max-w-[400px] bg-white rounded-[40px] shadow-2xl shadow-blue-100/50 p-8 sm:p-10 relative overflow-hidden">
            {{ $slot }}
        </div>

        <!-- Footer Links -->
        <div class="mt-8 text-center">
            {{ $footer ?? '' }}
        </div>
    </div>
</body>
</html>