<!-- Dashboard -->
<a href="{{ route('dashboard') }}"
   class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
    <div class="relative">
        <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-blue-500' : 'text-gray-400' }}"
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
   class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('invoices.*') ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
    <div class="relative">
        <svg class="w-5 h-5 {{ request()->routeIs('invoices.*') ? 'text-blue-500' : 'text-gray-400' }}"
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
   class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('customers.*') ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
    <div class="relative">
        <svg class="w-5 h-5 {{ request()->routeIs('customers.*') ? 'text-blue-500' : 'text-gray-400' }}"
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
   class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('products.*') ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
    <div class="relative">
        <svg class="w-5 h-5 {{ request()->routeIs('products.*') ? 'text-blue-500' : 'text-gray-400' }}"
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

<!-- Business Setting -->
<a href="{{ route('business.edit') }}"
   class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('business.*') ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
    <div class="relative">
        <svg class="w-5 h-5 {{ request()->routeIs('business.*') ? 'text-blue-500' : 'text-gray-400' }}"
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

<!-- Account Setting -->
<a href="{{ route('profile.edit') }}"
   class="flex items-center space-x-3 px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('business.*') ? 'bg-gradient-to-r from-blue-50 to-cyan-50 text-blue-600 border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
    <div class="relative">
        <svg class="w-5 h-5 {{ request()->routeIs('profile.*') ? 'text-blue-500' : 'text-gray-400' }}"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        @if(request()->routeIs('profile.*'))
        <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full"></div>
        @endif
    </div>
    <span class="font-medium">{{ __('Profile Settings') }}</span>
</a>


