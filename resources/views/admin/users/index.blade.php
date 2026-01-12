<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        User Management
                    </h1>
                </div>
                <div class="text-sm text-gray-600">
                    Manage all platform users
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="px-3 py-1.5 bg-white rounded-lg border border-gray-200/50">
                    <span class="text-sm text-gray-600">
                        {{ $users->total() }} users total
                    </span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
        <!-- Search Bar -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 shadow-sm p-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search by name or email..."
                           class="pl-10 w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm sm:text-base">
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                            class="px-4 sm:px-6 py-2 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                        Search
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                       class="px-4 sm:px-6 py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
            <!-- Mobile View (Cards) -->
            <div class="sm:hidden divide-y divide-gray-200/50">
                @foreach($users as $user)
                <div class="p-4 hover:bg-gray-50/50 transition-colors duration-150">
                    <div class="space-y-3">
                        <!-- User Info -->
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center shadow-sm">
                                    <span class="text-white font-medium text-sm">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-500 truncate max-w-[200px]">{{ $user->email }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs px-2 py-1 rounded-full mb-1
                                    {{ $user->role == 'super_admin' ? 'bg-red-100 text-red-700' :
                                       ($user->role == 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </div>
                                @if($user->banned_at)
                                <span class="text-xs text-red-600 font-medium">Banned</span>
                                @else
                                <span class="text-xs text-green-600 font-medium">Active</span>
                                @endif
                            </div>
                        </div>

                        <!-- Business Info -->
                        <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                            <div>
                                <div class="text-xs text-gray-500">Business</div>
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $user->business->name ?? 'No business' }}
                                </div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Tier</div>
                                <div class="text-xs font-medium
                                    {{ $user->business && $user->business->tier == 'premium' ? 'text-purple-600' :
                                      ($user->business && $user->business->tier == 'regular' ? 'text-blue-600' : 'text-gray-600') }}">
                                    {{ $user->business->tier ?? '–' }}
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 pt-2 border-t border-gray-100">
                            <a href="{{ route('admin.users.show', $user->id) }}"
                               class="flex-1 text-center px-3 py-1.5 bg-blue-50 text-blue-600 text-sm font-medium rounded-lg hover:bg-blue-100 transition-colors">
                                View
                            </a>

                            @if($user->role !== 'super_admin')
                            <form action="{{ route('admin.users.ban', $user->id) }}" method="POST" class="flex-1">
                                @csrf @method('PUT')
                                @if($user->banned_at)
                                <button class="w-full px-3 py-1.5 bg-green-50 text-green-600 text-sm font-medium rounded-lg hover:bg-green-100 transition-colors">
                                    Unban
                                </button>
                                @else
                                <button onclick="return confirm('Ban this user?');"
                                        class="w-full px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 transition-colors">
                                    Ban
                                </button>
                                @endif
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Desktop View (Table) -->
            <div class="hidden sm:block">
                <div class="min-w-full divide-y divide-gray-200/50">
                    <!-- Table Header -->
                    <div class="px-4 sm:px-6 py-3 bg-gray-50/50">
                        <div class="grid grid-cols-12 gap-4">
                            <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                User
                            </div>
                            <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Business / Tier
                            </div>
                            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Role
                            </div>
                            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </div>
                            <div class="col-span-1 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">
                                Actions
                            </div>
                        </div>
                    </div>

                    <!-- Table Body -->
                    <div class="divide-y divide-gray-200/50">
                        @foreach($users as $user)
                        <div class="px-4 sm:px-6 py-4 hover:bg-gray-50/50 transition-colors duration-150">
                            <div class="grid grid-cols-12 gap-4 items-center">
                                <!-- User -->
                                <div class="col-span-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center shadow-sm">
                                            <span class="text-xs font-medium text-white">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Business / Tier -->
                                <div class="col-span-3">
                                    @if($user->business)
                                    <div class="text-sm text-gray-900">{{ $user->business->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->business->tier }}</div>
                                    @else
                                    <div class="text-sm text-gray-400 italic">No business</div>
                                    @endif
                                </div>

                                <!-- Role -->
                                <div class="col-span-2">
                                    <span class="text-xs px-2 py-1 rounded-full font-medium
                                        {{ $user->role == 'super_admin' ? 'bg-red-100 text-red-700' :
                                           ($user->role == 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                    </span>
                                </div>

                                <!-- Status -->
                                <div class="col-span-2">
                                    @if($user->banned_at)
                                    <span class="inline-flex items-center gap-1 text-xs font-medium text-red-600">
                                        <div class="w-1.5 h-1.5 bg-red-600 rounded-full"></div>
                                        Banned
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1 text-xs font-medium text-green-600">
                                        <div class="w-1.5 h-1.5 bg-green-600 rounded-full"></div>
                                        Active
                                    </span>
                                    @endif
                                </div>

                                <!-- Actions -->
                                <div class="col-span-1">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.show', $user->id) }}"
                                           class="p-1.5 text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        @if($user->role !== 'super_admin')
                                        <form action="{{ route('admin.users.ban', $user->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            @if($user->banned_at)
                                            <button type="submit"
                                                    class="p-1.5 text-green-600 hover:text-green-700 hover:bg-green-50 rounded-lg transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                                                </svg>
                                            </button>
                                            @else
                                            <button type="submit" onclick="return confirm('Ban this user?');"
                                                    class="p-1.5 text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                </svg>
                                            </button>
                                            @endif
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
            <div class="p-4 border-t border-gray-200/50">
                {{ $users->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
