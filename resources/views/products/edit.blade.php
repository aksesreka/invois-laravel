<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Edit Product
                    </h1>
                </div>
                <p class="text-sm text-gray-600">
                    Update product information
                </p>
            </div>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Back to Products</span>
            </a>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
        <div class="max-w-2xl mx-auto space-y-4 sm:space-y-6">
            <!-- Product Summary -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-lg font-semibold text-gray-900 truncate">{{ $product->name }}</h2>
                        <div class="text-sm text-gray-500">
                            ${{ number_format($product->price, 2) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4 sm:space-y-6">
                        <!-- Name Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Product Name
                            </label>
                            <input type="text"
                                   name="name"
                                   required
                                   placeholder="e.g., Premium Service, Software License"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                   value="{{ old('name', $product->name) }}">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Price
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500">$</span>
                                </div>
                                <input type="number"
                                       name="price"
                                       required
                                       step="0.01"
                                       min="0"
                                       placeholder="0.00"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                       value="{{ old('price', $product->price) }}">
                            </div>
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea name="description"
                                      rows="4"
                                      placeholder="Describe your product or service..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Additional Fields -->
                        <div class="pt-4 border-t border-gray-200/50">
                            <h3 class="text-sm font-medium text-gray-700 mb-4">Additional Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                                <!-- SKU Field -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        SKU (Stock Keeping Unit)
                                    </label>
                                    <input type="text"
                                           name="sku"
                                           placeholder="PROD-001"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                           value="{{ old('sku', $product->sku) }}">
                                </div>

                                <!-- Cost Price Field -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Cost Price
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500">$</span>
                                        </div>
                                        <input type="number"
                                               name="cost_price"
                                               step="0.01"
                                               min="0"
                                               placeholder="0.00"
                                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                               value="{{ old('cost_price', $product->cost_price) }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Tax Rate Field -->
                            <div class="mt-4 sm:mt-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tax Rate
                                </label>
                                <div class="relative">
                                    <input type="number"
                                           name="tax_rate"
                                           step="0.01"
                                           min="0"
                                           max="100"
                                           placeholder="0.00"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                           value="{{ old('tax_rate', $product->tax_rate) }}">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">%</span>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Default tax rate for this product</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="mt-6 sm:mt-8 pt-4 sm:pt-6 border-t border-gray-200/50 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                        <!-- Cancel Button -->
                        <a href="{{ route('products.index') }}"
                           class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-3 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                            Cancel
                        </a>

                        <!-- Delete Button -->
                        @if(method_exists($product, 'invoices') && $product->invoices()->count() === 0)
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    onclick="if(confirm('Are you sure you want to delete this product?')) this.form.submit();"
                                    class="w-full inline-flex justify-center items-center gap-2 px-4 py-3 border border-red-300 rounded-lg text-sm font-medium text-red-700 bg-white hover:bg-red-50 transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <span>Delete Product</span>
                            </button>
                        </form>
                        @endif

                        <!-- Update Button -->
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Update Product</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Product Usage Information -->
            @if(method_exists($product, 'invoices'))
            <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
                <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-4">Product Usage</h3>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4">
                    <div class="bg-gray-50/50 rounded-lg p-4">
                        <div class="text-xs sm:text-sm text-gray-500">Used in Invoices</div>
                        <div class="text-lg sm:text-xl font-bold text-gray-900">{{ $product->invoices()->count() }}</div>
                    </div>

                    <div class="bg-gray-50/50 rounded-lg p-4">
                        <div class="text-xs sm:text-sm text-gray-500">Total Quantity Sold</div>
                        <div class="text-lg sm:text-xl font-bold text-gray-900">
                            @php
                                $totalQuantity = 0;
                                foreach($product->invoices as $invoice) {
                                    foreach($invoice->items as $item) {
                                        if($item->product_id == $product->id) {
                                            $totalQuantity += $item->quantity;
                                        }
                                    }
                                }
                                echo $totalQuantity;
                            @endphp
                        </div>
                    </div>

                    <div class="bg-gray-50/50 rounded-lg p-4">
                        <div class="text-xs sm:text-sm text-gray-500">Total Revenue</div>
                        <div class="text-lg sm:text-xl font-bold text-gray-900">
                            @php
                                $totalRevenue = 0;
                                foreach($product->invoices as $invoice) {
                                    foreach($invoice->items as $item) {
                                        if($item->product_id == $product->id) {
                                            $totalRevenue += $item->total;
                                        }
                                    }
                                }
                                echo '$' . number_format($totalRevenue, 2);
                            @endphp
                        </div>
                    </div>
                </div>

                @if($product->invoices()->count() > 0)
                <div class="mt-6">
                    <div class="text-sm text-gray-500 mb-2">Recently Used In</div>
                    <div class="space-y-2">
                        @foreach($product->invoices()->latest()->take(3)->get() as $invoice)
                        <a href="{{ route('invoices.show', $invoice->id) }}"
                           class="flex items-center justify-between p-3 bg-gray-50/50 rounded-lg hover:bg-gray-100/50 transition-colors duration-200">
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-blue-600 truncate">{{ $invoice->invoice_number }}</div>
                                <div class="text-xs text-gray-500 truncate">
                                    {{ $invoice->customer->name }} • {{ $invoice->created_at->format('M d, Y') }}
                                </div>
                            </div>
                            <div class="text-sm font-medium text-gray-900 whitespace-nowrap ml-2">
                                ${{ number_format($invoice->items->where('product_id', $product->id)->sum('total'), 2) }}
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
