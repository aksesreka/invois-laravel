<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media (max-width: 640px) {
            .mobile-pattern {
                display: none;
            }
        }
    </style>
</head>
<body class="h-screen w-screen font-sans antialiased">
    <div class="min-h-screen w-screen flex flex-col justify-center items-center px-3 sm:px-4 md:px-6 py-4 sm:py-6 relative overflow-hidden"
         style="background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%)">

        <!-- Background Pattern (Desktop only) -->
        <div class="absolute inset-0 overflow-hidden mobile-pattern">
            <div class="absolute -top-20 -left-20 w-80 h-80 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
            <div class="absolute -top-20 -right-20 w-80 h-80 bg-cyan-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
            <div class="absolute -bottom-20 left-1/4 w-80 h-80 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        </div>

        <!-- Header -->
        <div class="relative z-10 mb-4 sm:mb-6 md:mb-8 w-full max-w-lg mx-auto">
            <div class="flex flex-col items-center space-y-3 sm:space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center shadow-md">
                        <span class="text-white font-bold text-lg sm:text-xl">AI</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">{{ config('app.name', 'Invoice') }}</h1>
                </div>
                <p class="text-sm sm:text-base text-gray-600 text-center px-2 sm:px-0 max-w-xs sm:max-w-md">
                    Premium invoicing platform for startup/freelance businesses
                </p>
            </div>
        </div>

        <!-- Auth Card -->
        <div class="relative z-10 w-full max-w-xs sm:max-w-sm md:max-w-md">
            <div class="bg-white/95 backdrop-blur-sm rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl border border-gray-200/50 overflow-hidden">
                <!-- Card Header -->
                <div class="p-4 sm:p-6 border-b border-gray-200/50">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900">
                            @if(request()->routeIs('login'))
                                Welcome
                            @elseif(request()->routeIs('register'))
                                Create Account
                            @elseif(request()->routeIs('password.request'))
                                Reset Password
                            @elseif(request()->routeIs('business.create'))
                                Setup business before you start
                            @else
                                {{ config('app.name', 'Invoice') }}
                            @endif
                        </h2>
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                            <span class="text-white font-bold text-xs">IN</span>
                        </div>
                    </div>
                </div>

                <!-- Card Content -->
                <div class="p-4 sm:p-6">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="relative z-10 mt-4 sm:mt-6 md:mt-8 text-center">
            <p class="text-xs sm:text-sm text-gray-500">
                © {{ date('Y') }} {{ config('app.name', 'Invoice') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
