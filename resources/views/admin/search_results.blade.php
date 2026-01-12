<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Search Results
                    </h1>
                </div>
                <div class="text-sm text-gray-600">
                    Search query: "<span class="font-medium text-gray-900">{{ $query }}</span>"
                </div>
            </div>

            <div class="px-3 py-1.5 bg-white rounded-lg border border-gray-200/50">
                <span class="text-sm text-gray-600">
                    {{ $users->count() + $invoices->count() }} results found
                </span>
            </div>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
        <!-- Users Section -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-gray-200/50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">Users Found</h3>
                            <p class="text-xs sm:text-sm text-gray-500">{{ $users->count() }} matching users</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($users->isEmpty())
            <div class="p-8 text-center">
                <div class="w-12 h-12 mx-auto bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
                <h4 class="mt-4 text-sm font-medium text-gray-900">No users found</h4>
                <p class="mt-1 text-xs text-gray-500">Try a different search term</p>
            </div>
            @else
            <!-- Mobile View (Cards) -->
            <div class="sm:hidden divide-y divide-gray-200/50">
                @foreach($users as $user)
                <a href="{{ route('admin.users.show', $user->id) }}"
                   class="block p-4 hover:bg-gray-50/50 transition-colors duration-150">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center shadow-sm">
                                    <span class="text-white font-medium text-xs">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-500 truncate">{{ $user->email }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <div class="text-gray-500">Role: <span class="font-medium text-gray-700">{{ $user->role }}</span></div>
                            <div class="text-gray-400">{{ $user->created_at->format('M d, Y') }}</div>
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
                                Email
                            </div>
                            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Role
                            </div>
                            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Joined
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-200/50">
                        @foreach($users as $user)
                        <a href="{{ route('admin.users.show', $user->id) }}"
                           class="block hover:bg-gray-50/50 transition-colors duration-150">
                            <div class="px-4 sm:px-6 py-4">
                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <!-- Name -->
                                    <div class="col-span-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center shadow-sm">
                                                <span class="text-xs font-medium text-white">{{ substr($user->name, 0, 1) }}</span>
                                            </div>
                                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-span-4">
                                        <div class="text-sm text-gray-600">{{ $user->email }}</div>
                                    </div>

                                    <!-- Role -->
                                    <div class="col-span-2">
                                        <div class="text-xs px-2 py-1 rounded-full
                                            {{ $user->role == 'super_admin' ? 'bg-red-100 text-red-700' :
                                               ($user->role == 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                            {{ $user->role }}
                                        </div>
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
            @endif
        </div>

        <!-- Invoices Section -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-gray-200/50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-400 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">Invoices Found</h3>
                            <p class="text-xs sm:text-sm text-gray-500">{{ $invoices->count() }} matching invoices</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($invoices->isEmpty())
            <div class="p-8 text-center">
                <div class="w-12 h-12 mx-auto bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h4 class="mt-4 text-sm font-medium text-gray-900">No invoices found</h4>
                <p class="mt-1 text-xs text-gray-500">Try a different search term</p>
            </div>
            @else
            <!-- Mobile View (Cards) -->
            <div class="sm:hidden divide-y divide-gray-200/50">
                @foreach($invoices as $invoice)
                <a href="{{ route('invoices.show', $invoice->id) }}"
                   class="block p-4 hover:bg-gray-50/50 transition-colors duration-150">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="text-sm font-semibold text-gray-900">{{ $invoice->invoice_number }}</div>
                                <div class="text-xs text-gray-500">{{ $invoice->business->name }}</div>
                            </div>
                            <div class="text-sm font-bold text-gray-900">${{ number_format($invoice->total, 2) }}</div>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <div class="text-gray-500">
                                {{ $invoice->created_at->format('M d, Y') }}
                            </div>
                            <div class="text-gray-400">
                                {{ $invoice->customer->name ?? 'No customer' }}
                            </div>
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
                            <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Invoice #
                            </div>
                            <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Business
                            </div>
                            <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Customer
                            </div>
                            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Amount
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-200/50">
                        @foreach($invoices as $invoice)
                        <a href="{{ route('invoices.show', $invoice->id) }}"
                           class="block hover:bg-gray-50/50 transition-colors duration-150">
                            <div class="px-4 sm:px-6 py-4">
                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <!-- Invoice Number -->
                                    <div class="col-span-3">
                                        <div class="text-sm font-medium text-gray-900 font-mono">{{ $invoice->invoice_number }}</div>
                                    </div>

                                    <!-- Business -->
                                    <div class="col-span-4">
                                        <div class="text-sm text-gray-900">{{ $invoice->business->name }}</div>
                                    </div>

                                    <!-- Customer -->
                                    <div class="col-span-3">
                                        <div class="text-sm text-gray-600">{{ $invoice->customer->name ?? '–' }}</div>
                                    </div>

                                    <!-- Amount -->
                                    <div class="col-span-2">
                                        <div class="text-sm font-bold text-gray-900">${{ number_format($invoice->total, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
