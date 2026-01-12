<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Admin Dashboard
                    </h1>
                </div>
                <div class="text-sm text-gray-600">
                    Super Admin Control Panel
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="px-3 py-1.5 bg-gradient-to-r from-green-500 to-emerald-400 text-white text-sm font-medium rounded-lg shadow-sm">
                    System Healthy
                </div>
            </div>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
        <!-- Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6">
            <!-- Total Users -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-5 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Total Users</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                        <p class="text-xs text-gray-500">Registered</p>
                    </div>
                    <div class="p-2.5 sm:p-3 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Active Businesses -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-5 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Businesses</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $stats['total_businesses'] }}</p>
                        <p class="text-xs text-gray-500">Active</p>
                    </div>
                    <div class="p-2.5 sm:p-3 bg-gradient-to-br from-indigo-500 to-purple-400 rounded-lg shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Premium Plan -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-5 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Premium</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $tiers['premium'] }}</p>
                        <p class="text-xs text-gray-500">Subscribed</p>
                    </div>
                    <div class="p-2.5 sm:p-3 bg-gradient-to-br from-purple-500 to-pink-400 rounded-lg shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Today's Registrations -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-5 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Today</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $stats['today_users'] }}</p>
                        <p class="text-xs text-gray-500">New Users</p>
                    </div>
                    <div class="p-2.5 sm:p-3 bg-gradient-to-br from-green-500 to-emerald-400 rounded-lg shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
            <!-- Subscription Distribution -->
            <div class="lg:col-span-2 bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-gray-200/50">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900">Subscription Distribution</h3>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">User tiers breakdown</p>
                </div>
                <div class="p-4 sm:p-6 space-y-5">
                    <!-- Free Tier -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Free Tier</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900">{{ $tiers['free'] }} users</span>
                        </div>
                        <div class="h-2.5 w-full bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gray-400 rounded-full transition-all duration-500"
                                 style="width: {{ $stats['total_businesses'] > 0 ? ($tiers['free'] / $stats['total_businesses']) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <!-- Regular Tier -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                <span class="text-sm font-medium text-blue-700">Regular Tier</span>
                            </div>
                            <span class="text-sm font-bold text-blue-900">{{ $tiers['regular'] }} users</span>
                        </div>
                        <div class="h-2.5 w-full bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-400 rounded-full transition-all duration-500"
                                 style="width: {{ $stats['total_businesses'] > 0 ? ($tiers['regular'] / $stats['total_businesses']) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <!-- Premium Tier -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-purple-600 rounded-full"></div>
                                <span class="text-sm font-medium text-purple-700">Premium Tier</span>
                            </div>
                            <span class="text-sm font-bold text-purple-900">{{ $tiers['premium'] }} users</span>
                        </div>
                        <div class="h-2.5 w-full bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-purple-500 to-pink-400 rounded-full transition-all duration-500"
                                 style="width: {{ $stats['total_businesses'] > 0 ? ($tiers['premium'] / $stats['total_businesses']) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-gray-200/50">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900">Quick Actions</h3>
                </div>
                <div class="p-4 sm:p-6 space-y-4">
                    <!-- Manage Users -->
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 p-4 rounded-lg border border-gray-200/50 hover:border-blue-200 hover:bg-blue-50/50 transition-all duration-200 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-semibold text-gray-900 group-hover:text-blue-600">Manage Users</div>
                            <div class="text-xs text-gray-500">View, edit, or ban users</div>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                    <!-- Broadcast Announcement -->
                    <a href="{{ route('admin.announcements.index') }}"
                       class="flex items-center gap-3 p-4 rounded-lg border border-gray-200/50 hover:border-purple-200 hover:bg-purple-50/50 transition-all duration-200 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-400 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-semibold text-gray-900 group-hover:text-purple-600">Broadcast</div>
                            <div class="text-xs text-gray-500">Send alerts to all users</div>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Registrations -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-gray-200/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                    <div class="space-y-1">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">Recent Registrations</h3>
                        <p class="text-xs sm:text-sm text-gray-500">Latest user signups</p>
                    </div>
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-flex items-center gap-1 text-sm font-medium text-blue-600 hover:text-blue-700">
                        View all users
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Mobile View (Cards) -->
            <div class="sm:hidden divide-y divide-gray-200/50">
                @foreach($recentUsers as $user)
                <a href="{{ route('admin.users.show', $user->id) }}"
                   class="block p-4 hover:bg-gray-50/50 transition-colors duration-150">
                    <div class="space-y-3">
                        <!-- Header -->
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center shadow-sm">
                                <span class="text-white font-medium text-sm">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                            <div class="flex-1">
                                <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                <div class="text-xs text-gray-500 truncate">{{ $user->email }}</div>
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $user->created_at->format('M d') }}
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                            @if($user->business)
                            <div class="flex items-center gap-2">
                                <div class="text-xs text-gray-500">Business:</div>
                                <div class="text-sm font-medium text-gray-900">{{ $user->business->name }}</div>
                            </div>
                            <div class="text-xs px-2 py-1 rounded-full
                                {{ $user->business->tier == 'premium' ? 'bg-purple-100 text-purple-700' :
                                  ($user->business->tier == 'regular' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                {{ $user->business->tier }}
                            </div>
                            @else
                            <div class="text-sm text-gray-400 italic">No Business</div>
                            <div class="text-xs text-gray-500">–</div>
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- Desktop View (Table) -->
            <div class="hidden sm:block">
                <div class="min-w-full divide-y divide-gray-200/50">
                    <div class="px-4 sm:px-6 py-3 bg-gray-50/50">
                        <div class="grid grid-cols-12 gap-4">
                            <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                User
                            </div>
                            <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Business
                            </div>
                            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tier
                            </div>
                            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Joined
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-200/50">
                        @foreach($recentUsers as $user)
                        <a href="{{ route('admin.users.show', $user->id) }}"
                           class="block hover:bg-gray-50/50 transition-colors duration-150">
                            <div class="px-4 sm:px-6 py-4">
                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <!-- User -->
                                    <div class="col-span-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center shadow-sm">
                                                <span class="text-xs font-medium text-white">{{ substr($user->name, 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                                <div class="text-xs text-gray-500 truncate">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Business -->
                                    <div class="col-span-4">
                                        @if($user->business)
                                        <div class="text-sm text-gray-900">{{ $user->business->name }}</div>
                                        @else
                                        <div class="text-sm text-gray-400 italic">No Business</div>
                                        @endif
                                    </div>

                                    <!-- Tier -->
                                    <div class="col-span-2">
                                        @if($user->business)
                                        <div class="text-xs px-2 py-1 rounded-full inline-flex
                                            {{ $user->business->tier == 'premium' ? 'bg-purple-100 text-purple-700' :
                                              ($user->business->tier == 'regular' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                            {{ $user->business->tier }}
                                        </div>
                                        @else
                                        <div class="text-xs text-gray-400">–</div>
                                        @endif
                                    </div>

                                    <!-- Date -->
                                    <div class="col-span-2">
                                        <div class="text-sm text-gray-500">
                                            {{ $user->created_at->format('M d, Y') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
