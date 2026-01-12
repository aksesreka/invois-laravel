<aside class="hidden md:flex md:flex-col md:fixed md:inset-y-0 md:w-72 bg-white/90 backdrop-blur-md border-r border-gray-200/50 shadow-xl z-40">

    <!-- Sidebar Header -->
    <div class="h-20 flex items-center px-6 border-b border-gray-200/50">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center shadow-md">
                <span class="text-white font-bold text-sm">IN</span>
            </div>
            <div class="flex-1">
                <div class="font-bold text-gray-900 text-lg tracking-tight">{{ config('app.name', 'Invoice') }}</div>
                <div class="text-xs text-gray-500">Premium Billing Suite</div>
            </div>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
        <div class="px-3 mb-4">
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Navigation</div>
        </div>

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('dashboard')
                    ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100 shadow-sm'
                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
            <div class="relative">
                <svg class="w-5 h-5 transition-transform duration-200 {{ request()->routeIs('dashboard') ? 'text-blue-500' : 'text-gray-400 group-hover:text-blue-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                @if(request()->routeIs('dashboard'))
                <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
                @endif
            </div>
            <span class="font-medium">{{ __('Dashboard') }}</span>
        </a>

        <!-- Invoices -->
        <a href="{{ route('invoices.index') }}"
           class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('invoices.*')
                    ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100 shadow-sm'
                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
            <div class="relative">
                <svg class="w-5 h-5 transition-transform duration-200 {{ request()->routeIs('invoices.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-blue-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                @if(request()->routeIs('invoices.*'))
                <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
                @endif
            </div>
            <span class="font-medium">{{ __('Invoices') }}</span>
        </a>

        <!-- Customers -->
        <a href="{{ route('customers.index') }}"
           class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('customers.*')
                    ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100 shadow-sm'
                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
            <div class="relative">
                <svg class="w-5 h-5 transition-transform duration-200 {{ request()->routeIs('customers.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-blue-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                @if(request()->routeIs('customers.*'))
                <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
                @endif
            </div>
            <span class="font-medium">{{ __('Customers') }}</span>
        </a>

        <!-- Products -->
        <a href="{{ route('products.index') }}"
           class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('products.*')
                    ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100 shadow-sm'
                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
            <div class="relative">
                <svg class="w-5 h-5 transition-transform duration-200 {{ request()->routeIs('products.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-blue-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                @if(request()->routeIs('products.*'))
                <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
                @endif
            </div>
            <span class="font-medium">{{ __('Products') }}</span>
        </a>

        <!-- Business Settings -->
        <a href="{{ route('business.edit') }}"
           class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('business.*')
                    ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100 shadow-sm'
                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' }}">
            <div class="relative">
                <svg class="w-5 h-5 transition-transform duration-200 {{ request()->routeIs('business.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-blue-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                </svg>
                @if(request()->routeIs('business.*'))
                <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
                @endif
            </div>
            <span class="font-medium">{{ __('Business Settings') }}</span>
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
                    <div class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</div>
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

                <a href="{{ route('profile.edit') }}"
                   class="flex items-center space-x-2 px-4 py-3 text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50/50 transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>{{ __('Profile') }}</span>
                </a>

                <div class="border-t border-gray-100 my-1"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex items-center space-x-2 w-full px-4 py-3 text-sm text-red-600 hover:text-red-700 hover:bg-red-50/50 transition-colors duration-200">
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
