<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Customers
                    </h1>
                </div>
                <p class="text-sm text-gray-600">
                    Manage your customer relationships
                </p>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative group/btn">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-lg blur opacity-0 group-hover/btn:opacity-20 transition duration-300"></div>
                    <a href="{{ route('customers.create') }}"
                       class="relative inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Customer
                    </a>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
        <!-- Search & Filter -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
            <form method="GET" action="{{ route('customers.index') }}" class="space-y-4">
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Search customers by name, email, or phone..."
                                   class="pl-10 w-full px-4 py-2.5 bg-white/50 border border-gray-200/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors duration-200">
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="px-4 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                            Search
                        </button>
                        <a href="{{ route('customers.index') }}"
                           class="px-4 py-2.5 bg-white/50 border border-gray-200/50 text-gray-700 font-medium rounded-lg hover:bg-gray-50/50 transition-colors duration-200">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Customers Table -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 shadow-sm overflow-hidden">
            <!-- Header -->
            <div class="p-4 sm:p-6 border-b border-gray-200/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                    <div class="space-y-1">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">All Customers</h3>
                        <p class="text-xs sm:text-sm text-gray-500">
                            {{ $customers->total() }} customer(s) found
                        </p>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span>Export</span>
                    </div>
                </div>
            </div>

            <!-- Mobile View (Cards) -->
            <div class="sm:hidden divide-y divide-gray-200/50">
                @forelse($customers as $customer)
                <div class="p-4 hover:bg-gray-50/50 transition-colors duration-150">
                    <div class="space-y-3">
                        <!-- Header -->
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                                    <span class="text-white font-medium text-sm">
                                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">{{ $customer->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $customer->email }}</div>
                                </div>
                            </div>
                            <div class="relative">
                                <button class="p-1 hover:bg-gray-100 rounded-lg transition-colors">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Details -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <div class="text-xs text-gray-500">Phone</div>
                                <div class="text-sm font-medium text-gray-900">{{ $customer->phone ?? 'N/A' }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Invoices</div>
                                <div class="text-sm font-medium text-gray-900">{{ $customer->invoices_count ?? 0 }}</div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2 pt-2 border-t border-gray-100">
                            <a href="{{ route('customers.edit', $customer) }}"
                               class="flex-1 text-center px-3 py-1.5 bg-blue-50 text-blue-600 text-sm font-medium rounded-lg hover:bg-blue-100 transition-colors">
                                Edit
                            </a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this customer?')"
                                        class="w-full px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">No customers found</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by adding your first customer</p>
                    <div class="mt-6">
                        <a href="{{ route('customers.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Customer
                        </a>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Desktop View (Table) -->
            <div class="hidden sm:block overflow-x-auto">
                <div class="min-w-full divide-y divide-gray-200/50">
                    <div class="px-4 sm:px-6 py-3 bg-gray-50/50">
                        <div class="grid grid-cols-12 gap-4">
                            <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Customer
                            </div>
                            <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Contact
                            </div>
                            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Invoices
                            </div>
                            <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">
                                Actions
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-200/50">
                        @forelse($customers as $customer)
                        <div class="px-4 sm:px-6 py-4 hover:bg-gray-50/50 transition-colors duration-150">
                            <div class="grid grid-cols-12 gap-4 items-center">
                                <!-- Customer Info -->
                                <div class="col-span-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                                            <span class="text-white font-medium text-sm">
                                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $customer->name }}</div>
                                            <div class="text-sm text-gray-500 truncate max-w-[200px]">{{ $customer->email }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact -->
                                <div class="col-span-3">
                                    <div class="text-sm text-gray-900">{{ $customer->phone ?? 'N/A' }}</div>
                                </div>

                                <!-- Invoices -->
                                <div class="col-span-2">
                                    <div class="flex items-center gap-2">
                                        <div class="px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-full">
                                            {{ $customer->invoices_count ?? 0 }} invoices
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="col-span-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('customers.edit', $customer) }}"
                                           class="px-3 py-1.5 bg-blue-50 text-blue-600 text-sm font-medium rounded-lg hover:bg-blue-100 transition-colors">
                                            Edit
                                        </a>
                                        <form action="{{ route('customers.destroy', $customer) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Are you sure you want to delete this customer?')"
                                                    class="px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="px-4 sm:px-6 py-12 text-center">
                            <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-medium text-gray-900">No customers found</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by adding your first customer</p>
                            <div class="mt-6">
                                <a href="{{ route('customers.create') }}"
                                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Add Customer
                                </a>
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            @if($customers->hasPages())
            <div class="p-4 sm:p-6 border-t border-gray-200/50">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-500">
                        Showing {{ $customers->firstItem() }} to {{ $customers->lastItem() }} of {{ $customers->total() }} results
                    </div>
                    <div class="flex items-center gap-2">
                        {{ $customers->links('vendor.pagination.tailwind') }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
