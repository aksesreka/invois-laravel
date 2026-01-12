<aside class="hidden md:flex md:flex-col md:fixed md:inset-y-0 md:w-72 bg-white/90 backdrop-blur-md border-r border-gray-200/50 shadow-xl z-40">

    <!-- Sidebar Header -->
    <div class="h-20 flex items-center px-6 border-b border-gray-200/50">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-xl flex items-center justify-center shadow-md">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                </svg>
            </div>
            <div class="flex-1">
                <div class="font-bold text-gray-900 text-lg tracking-tight">Admin Panel</div>
                <div class="text-xs text-blue-600 font-medium">Super Administrator</div>
            </div>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
        <div class="px-3 mb-4">
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Management</div>
        </div>

        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.dashboard')
                    ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100 shadow-sm'
                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
            <div class="relative">
                <svg class="w-5 h-5 transition-transform duration-200 {{ request()->routeIs('admin.dashboard') ? 'text-blue-500' : 'text-gray-400 group-hover:text-blue-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                @if(request()->routeIs('admin.dashboard'))
                <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
                @endif
            </div>
            <span class="font-medium">{{ __('Dashboard') }}</span>
        </a>

        <!-- Users -->
        <a href="{{ route('admin.users.index') }}"
           class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.users.*')
                    ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100 shadow-sm'
                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
            <div class="relative">
                <svg class="w-5 h-5 transition-transform duration-200 {{ request()->routeIs('admin.users.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-blue-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                @if(request()->routeIs('admin.users.*'))
                <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
                @endif
            </div>
            <span class="font-medium">{{ __('User Management') }}</span>
        </a>

        <!-- Announcements -->
        <a href="{{ route('admin.announcements.index') }}"
           class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.announcements.*')
                    ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100 shadow-sm'
                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
            <div class="relative">
                <svg class="w-5 h-5 transition-transform duration-200 {{ request()->routeIs('admin.announcements.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-blue-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                @if(request()->routeIs('admin.announcements.*'))
                <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
                @endif
            </div>
            <span class="font-medium">{{ __('Announcements') }}</span>
        </a>
    </nav>

    <!-- User Menu -->
    <div class="p-6 border-t border-gray-200/50">
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open"
                    class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-gray-50/80 hover:shadow-sm transition-all duration-200 group">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center shadow-sm">
                    <span class="text-white font-medium text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                </div>
                <div class="flex-1 text-left overflow-hidden">
                    <div class="text-sm font-semibold truncate text-gray-900">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-blue-600 font-medium truncate">Super Admin</div>
                </div>
                <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-200 group-hover:text-gray-600"
                     :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 @click.away="open = false"
                 class="absolute bottom-full left-0 mb-2 w-full bg-white/95 backdrop-blur-md rounded-xl shadow-xl border border-gray-200/50 py-2 z-50 overflow-hidden">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center space-x-2 px-4 py-3 text-sm text-red-600 hover:bg-red-50/50 hover:text-red-700 transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>{{ __('Log Out') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
