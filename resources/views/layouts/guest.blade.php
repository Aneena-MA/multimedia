<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Screen Management System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-white antialiased bg-[#FFFFFF]">

    <!-- Green header bar -->
    <div class="w-full bg-gradient-to-r from-green-700 to-green-600 py-4 px-6 flex justify-between items-center shadow-md">
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16m-7 6h7" />
            </svg>
          
        </h1>
        <p class="text-sm text-gray-200">Admin Panel</p>
    </div>

    <!-- Main container -->
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#FFFFFF]">
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-[#FFFFFF] shadow-lg rounded-2xl border border-white-700">
            {{ $slot }}
        </div>
    </div>

</body>
</html>
