<div class="space-y-1">
    <!-- Dashboard -->
    <a href="{{ route('admin.dashboard') }}"
       class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
        <div class="relative">
            <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-blue-500' : 'text-gray-400' }}"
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
       class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
        <div class="relative">
            <svg class="w-5 h-5 {{ request()->routeIs('admin.users.*') ? 'text-blue-500' : 'text-gray-400' }}"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            @if(request()->routeIs('admin.users.*'))
            <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
            @endif
        </div>
        <span class="font-medium">{{ __('Manage Users') }}</span>
    </a>

    <!-- Announcements -->
    <a href="{{ route('admin.announcements.index') }}"
       class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.announcements.*') ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
        <div class="relative">
            <svg class="w-5 h-5 {{ request()->routeIs('admin.announcements.*') ? 'text-blue-500' : 'text-gray-400' }}"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
            </svg>
            @if(request()->routeIs('admin.announcements.*'))
            <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
            @endif
        </div>
        <span class="font-medium">{{ __('Broadcasts') }}</span>
    </a>


</div>
