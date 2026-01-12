<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Products
                    </h1>
                </div>
                <p class="text-sm text-gray-600">
                    Manage your product catalog
                </p>
            </div>
            <a href="{{ route('products.create') }}"
               class="group relative inline-flex items-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Add Product</span>
            </a>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
        <!-- Stats Overview -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 shadow-sm">
                <div class="flex items-center">
                    <div class="p-2 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg shadow-sm mr-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-500">Total</p>
                        <p class="text-lg sm:text-xl font-bold text-gray-900">{{ $products->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 shadow-sm">
                <div class="flex items-center">
                    <div class="p-2 bg-gradient-to-br from-green-500 to-emerald-400 rounded-lg shadow-sm mr-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-500">Avg. Price</p>
                        <p class="text-lg sm:text-xl font-bold text-gray-900">
                            ${{ number_format($products->avg('price') ?? 0, 2) }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 shadow-sm">
                <div class="flex items-center">
                    <div class="p-2 bg-gradient-to-br from-purple-500 to-pink-400 rounded-lg shadow-sm mr-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-500">Most Used</p>
                        <p class="text-lg sm:text-xl font-bold text-gray-900 truncate">
                            {{ $mostUsedProduct?->name ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 shadow-sm">
                <div class="flex items-center">
                    <div class="p-2 bg-gradient-to-br from-amber-500 to-orange-400 rounded-lg shadow-sm mr-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.933 12.8a1 1 0 000-1.6L6.6 7.2A1 1 0 005 8v8a1 1 0 001.6.8l5.333-4zM19.933 12.8a1 1 0 000-1.6l-5.333-4A1 1 0 0013 8v8a1 1 0 001.6.8l5.333-4z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-500">Recently Added</p>
                        <p class="text-lg sm:text-xl font-bold text-gray-900">
                            {{ $products->last()?->created_at->diffForHumans() ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-gray-200/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                    <div class="space-y-1">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">All Products</h3>
                        <p class="text-xs sm:text-sm text-gray-500">
                            Showing {{ $products->count() }} product{{ $products->count() !== 1 ? 's' : '' }}
                        </p>
                    </div>

                    <!-- Search -->
                    <div class="relative">
                        <div class="relative">
                            <input type="text"
                                   placeholder="Search products..."
                                   class="pl-10 pr-4 py-2.5 w-full sm:w-56 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <svg class="w-4 h-4 absolute left-3 top-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            @if($products->count() > 0)
                <!-- Mobile View (Cards) -->
                <div class="sm:hidden divide-y divide-gray-200/50">
                    @foreach($products as $product)
                        <a href="{{ route('products.edit', $product->id) }}"
                           class="block p-4 hover:bg-gray-50/50 transition-colors duration-150">
                            <div class="space-y-3">
                                <!-- Header -->
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="font-medium text-gray-900 truncate">{{ $product->name }}</div>
                                            @if($product->sku)
                                                <div class="text-xs text-gray-500 truncate">SKU: {{ $product->sku }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Description -->
                                @if($product->description)
                                <div class="text-sm text-gray-600 line-clamp-2">
                                    {{ $product->description }}
                                </div>
                                @endif

                                <!-- Footer -->
                                <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                                    <div class="font-bold text-gray-900">
                                        ${{ number_format($product->price, 2) }}
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if($product->cost_price)
                                            <div class="text-xs text-gray-500">
                                                Cost: ${{ number_format($product->cost_price, 2) }}
                                            </div>
                                        @endif
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Desktop View (Table) -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200/50">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Product
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Price
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Description
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200/50">
                            @foreach($products as $product)
                            <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                                <!-- Product Column -->
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                            @if($product->sku)
                                                <div class="text-xs text-gray-500">
                                                    SKU: {{ $product->sku }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Price Column -->
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-gray-900">${{ number_format($product->price, 2) }}</div>
                                    @if($product->cost_price)
                                        <div class="text-xs text-gray-500">
                                            Cost: ${{ number_format($product->cost_price, 2) }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Description Column -->
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="text-sm text-gray-600 max-w-xs">
                                        {{ Str::limit($product->description, 60) }}
                                    </div>
                                </td>

                                <!-- Actions Column -->
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="inline-flex items-center gap-2 px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-8 sm:py-12">
                    <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center mx-auto shadow-sm">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base sm:text-lg font-medium text-gray-900">No products yet</h3>
                    <p class="mt-1 text-xs sm:text-sm text-gray-500 max-w-md mx-auto">
                        Add products to your catalog to quickly add them to invoices.
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('products.create') }}"
                           class="inline-flex items-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Add Your First Product</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Bulk Operations -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                <div class="space-y-1">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900">Bulk Operations</h3>
                    <p class="text-xs sm:text-sm text-gray-500">
                        Import or export product data
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button"
                            onclick="alert('Import functionality would go here')"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                        </svg>
                        <span>Import CSV</span>
                    </button>
                    <button type="button"
                            onclick="alert('Export functionality would go here')"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Export CSV</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
