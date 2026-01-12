<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Add Product
                    </h1>
                </div>
                <p class="text-sm text-gray-600">
                    Add a new product to your catalog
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

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6">
        <div class="max-w-2xl mx-auto space-y-4 sm:space-y-6">
            <!-- Main Form -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
                <div class="mb-4 sm:mb-6">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">Product Information</h2>
                    </div>
                    <p class="text-sm text-gray-500 ml-13">Fill in the product details below</p>
                </div>

                <form action="{{ route('products.store') }}" method="POST">
                    @csrf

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
                                   value="{{ old('name') }}">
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
                                       value="{{ old('price') }}">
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
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Additional Fields -->
                        <div class="pt-4 border-t border-gray-200/50">
                            <h3 class="text-sm font-medium text-gray-700 mb-4">Additional Information (Optional)</h3>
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
                                           value="{{ old('sku') }}">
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
                                               value="{{ old('cost_price') }}">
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
                                           value="{{ old('tax_rate') }}">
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
                        <a href="{{ route('products.index') }}"
                           class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-3 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                            Cancel
                        </a>
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Save Product</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Help Text -->
            <div class="bg-gradient-to-br from-blue-50 to-cyan-50/50 rounded-xl border border-blue-100/50 p-4 shadow-sm">
                <div class="flex">
                    <svg class="h-5 w-5 text-blue-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <h4 class="text-sm font-medium text-blue-900 mb-2">Tips for adding products</h4>
                        <ul class="space-y-1.5 text-sm text-blue-700">
                            <li class="flex items-start">
                                <span class="inline-block w-1.5 h-1.5 bg-blue-500 rounded-full mt-1.5 mr-2 flex-shrink-0"></span>
                                Products can be quickly added to invoices from the products list
                            </li>
                            <li class="flex items-start">
                                <span class="inline-block w-1.5 h-1.5 bg-blue-500 rounded-full mt-1.5 mr-2 flex-shrink-0"></span>
                                Adding a cost price helps track profit margins
                            </li>
                            <li class="flex items-start">
                                <span class="inline-block w-1.5 h-1.5 bg-blue-500 rounded-full mt-1.5 mr-2 flex-shrink-0"></span>
                                SKU helps with inventory management and reporting
                            </li>
                            <li class="flex items-start">
                                <span class="inline-block w-1.5 h-1.5 bg-blue-500 rounded-full mt-1.5 mr-2 flex-shrink-0"></span>
                                Set a default tax rate if most customers are charged the same tax
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
