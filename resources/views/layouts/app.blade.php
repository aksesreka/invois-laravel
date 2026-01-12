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
</head>
<body class="h-screen w-screen overflow-hidden font-sans antialiased"
      style="background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%)"
      x-data="{ mobileMenuOpen: false, userMenuOpen: false }">

    <div class="h-screen w-screen flex">
        <!-- Desktop/Tablet Sidebar -->
        @if(Auth::user()->role === 'super_admin')
            @include('layouts.admin-navigation')
        @else
            @include('layouts.navigation')
        @endif

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col md:ml-72">
            <!-- Mobile Header -->
            <div class="md:hidden bg-white/80 backdrop-blur-md border-b border-gray-200/50 px-4 py-3 flex items-center justify-between">
                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = true"
                        class="p-2 rounded-lg text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Mobile Logo/Title -->
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-md">
                        <span class="text-white font-bold text-sm">IN</span>
                    </div>
                    <span class="font-bold text-gray-800 tracking-tight">{{ config('app.name', 'Invoice') }}</span>
                </div>

                <!-- Mobile User Menu -->
                <div class="relative">
                    <button @click="userMenuOpen = !userMenuOpen"
                            class="flex items-center space-x-2 p-1 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center shadow-sm">
                            <span class="text-white font-medium text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                    </button>

                    <!-- Mobile User Dropdown -->
                    <div x-show="userMenuOpen" @click.away="userMenuOpen = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-56 bg-white/95 backdrop-blur-md rounded-xl shadow-xl py-2 z-40 border border-gray-200/50">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <div class="font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                            <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50/50 transition-colors">
                            <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            {{ __('Profile') }}
                        </a>

                        @if(Auth::user()->role !== 'super_admin')
                        <a href="{{ route('business.edit') }}"
                           class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50/50 transition-colors">
                            <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ __('Business Settings') }}
                        </a>
                        @endif

                        <div class="border-t border-gray-100 my-1"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="flex items-center w-full px-4 py-2.5 text-sm text-red-600 hover:text-red-700 hover:bg-red-50/50 transition-colors">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Announcement Banner -->
            @if(isset($globalAnnouncement) && $globalAnnouncement)
                <div class="w-full">
                    <div class="px-4 sm:px-6 lg:px-8">
                        <div class="flex items-center justify-between p-3 rounded-b-lg shadow-lg
                            {{ $globalAnnouncement->type == 'danger' ? 'bg-gradient-to-r from-red-500 to-red-600' :
                            ($globalAnnouncement->type == 'warning' ? 'bg-gradient-to-r from-amber-500 to-amber-600' :
                            'bg-gradient-to-r from-blue-500 to-cyan-500') }}
                            backdrop-blur-sm bg-white/10 border border-white/20">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                                    📢
                                </div>
                                <p class="text-white font-medium">{{ $globalAnnouncement->message }}</p>
                            </div>
                            <button class="text-white/80 hover:text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            <div class="flex-1 overflow-y-auto">
                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white/60 backdrop-blur-sm border-b border-gray-200/50 py-5">
                        <div class="px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Main Content -->
                <main class="p-4 sm:p-6 lg:p-8">
                    <div class="max-w-7xl mx-auto">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div x-show="mobileMenuOpen" x-cloak
         class="md:hidden fixed inset-0 z-40 bg-black/50 backdrop-blur-sm transition-opacity duration-300"
         @click="mobileMenuOpen = false">
    </div>

    <!-- Mobile Menu Panel -->
    <div x-show="mobileMenuOpen" x-cloak
         x-transition:enter="transition ease-in-out duration-300 transform"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in-out duration-300 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         class="md:hidden fixed inset-y-0 left-0 z-50 w-80 bg-white/95 backdrop-blur-md shadow-2xl border-r border-gray-200/50">
        <div class="h-full flex flex-col">
            <!-- Mobile Menu Header -->
            <div class="p-6 border-b border-gray-200/50 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center shadow-md">
                        <span class="text-white font-bold text-sm">IN</span>
                    </div>
                    <div>
                        <div class="font-bold text-gray-900 text-lg tracking-tight">{{ config('app.name', 'Invoice') }}</div>
                        <div class="text-xs text-gray-500">Premium Billing Suite</div>
                    </div>
                </div>
                <button @click="mobileMenuOpen = false"
                        class="p-2 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Navigation Links -->
            <div class="flex-1 overflow-y-auto py-6">
                <div class="space-y-1 px-4">
                    @if(Auth::user()->role === 'super_admin')
                        <!-- Admin Mobile Links -->
                        <div class="px-3 mb-4">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Admin Panel</div>
                        </div>

                        @include('layouts.mobile-admin-menu')
                    @else
                        <!-- User Mobile Links -->
                        <div class="px-3 mb-4">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Navigation</div>
                        </div>

                        @include('layouts.mobile-user-menu')
                    @endif
                </div>
            </div>

            <!-- Mobile Footer -->
            <div class="p-6 border-t border-gray-200/50">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center shadow-sm">
                        <span class="text-white font-medium text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-gray-900">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Check if the 'limit_reached' session exists
        @if(session('limit_reached'))
            Swal.fire({
                icon: 'warning',
                title: 'Limit Reached!',
                html: `
                    You have reached the <b>{{ session('tier') }}</b> tier limit
                    of <b>{{ session('limit') }} invoices</b> this month.<br><br>
                    Please upgrade to create more.
                `,
                showCancelButton: true,
                confirmButtonText: 'Upgrade Now 🚀',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to Business Settings to Upgrade
                    window.location.href = "{{ route('business.edit') }}";
                }
            });
        @endif

        // Optional: Standard Success Toast
        @if(session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        // Optional: Standard Error Alert
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
            });
        @endif
    </script>

</body>
</html>
