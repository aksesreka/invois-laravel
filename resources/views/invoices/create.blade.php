<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        {{ isset($invoice) ? 'Edit Invoice' : 'Create New Invoice' }}
                    </h1>
                </div>
                <p class="text-sm text-gray-600">
                    {{ isset($invoice) ? 'Update invoice details and items' : 'Create a new invoice for your customer' }}
                </p>
            </div>
            <a href="{{ route('invoices.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-300/50 text-gray-700 font-medium rounded-lg hover:bg-gray-50/50 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Back to Invoices</span>
            </a>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6">
        <form action="{{ isset($invoice) ? route('invoices.update', $invoice->id) : route('invoices.store') }}"
            method="POST"
            novalidate
            onsubmit="return handleViewMode()">
            @csrf
            @if(isset($invoice)) @method('PUT') @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
                <!-- Left Column - Customer & Details -->
                <div class="lg:col-span-2 space-y-4 sm:space-y-6">
                    <!-- Customer & Due Date Card -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-4">Invoice Details</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                            <!-- Bill To -->
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        Bill To
                                    </div>
                                </label>
                                <select name="customer_id" required
                                        class="mt-1 block w-full px-3 sm:px-4 py-2.5 text-sm border border-gray-300/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200 bg-white/50">
                                    <option value="">Select a customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}"
                                                {{ (isset($invoice) && $invoice->customer_id == $customer->id) ? 'selected' : '' }}>
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Due Date -->
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        Due Date
                                    </div>
                                </label>
                                <input type="date" name="due_date"
                                       class="mt-1 block w-full px-3 sm:px-4 py-2.5 text-sm border border-gray-300/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200 bg-white/50"
                                       value="{{ isset($invoice) ? $invoice->due_date : date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Quick Add Products -->
                    @if($products->count() > 0)
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Quick Add Products
                        </h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($products as $product)
                                <button type="button"
                                        onclick="addItem('{{ addslashes($product->name) }}', 1, {{ $product->price }})"
                                        class="group relative px-3 py-2 bg-white border border-gray-300/50 rounded-lg text-xs sm:text-sm text-gray-700 hover:bg-blue-50/50 hover:text-blue-700 hover:border-blue-300 transition-all duration-200 flex items-center gap-2">
                                    <span class="font-bold text-green-600">+</span>
                                    {{ $product->name }}
                                    <span class="text-gray-400">(${{ number_format($product->price, 2) }})</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Invoice Items Card -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-6 border-b border-gray-200/50 flex items-center justify-between">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">Invoice Items</h3>
                            <button type="button" onclick="addItem()"
                                    class="inline-flex items-center gap-2 px-3 sm:px-4 py-2 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-md transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span class="hidden sm:inline">Add Item</span>
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <!-- Mobile View (Cards) -->
                            <div class="sm:hidden p-4 space-y-3">
                                <div class="grid grid-cols-12 gap-2 px-3 text-xs font-medium text-gray-500">
                                    <div class="col-span-6">Description</div>
                                    <div class="col-span-2 text-center">Qty</div>
                                    <div class="col-span-3 text-right">Total</div>
                                    <div class="col-span-1"></div>
                                </div>
                                <div id="items-wrapper-mobile" class="space-y-3">
                                    <!-- Items will be added here dynamically -->
                                </div>
                            </div>

                            <!-- Desktop View (Table) -->
                            <div class="hidden sm:block">
                                <table class="min-w-full divide-y divide-gray-200/50">
                                    <thead class="bg-gray-50/50">
                                        <tr>
                                            <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Description
                                            </th>
                                            <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">
                                                Qty
                                            </th>
                                            <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                                                Price
                                            </th>
                                            <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                                                Total
                                            </th>
                                            <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-10">
                                                &nbsp;
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="items-wrapper" class="divide-y divide-gray-200/50">
                                        <!-- Items will be added here dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Extra Charges Card -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-6 border-b border-gray-200/50 flex items-center justify-between">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">Additional Charges</h3>
                            <button type="button" onclick="addExtra()"
                                    class="inline-flex items-center gap-2 px-3 sm:px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-400 text-white font-medium rounded-lg hover:shadow-md transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span class="hidden sm:inline">Add Charge</span>
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <!-- Mobile View (Cards) -->
                            <div class="sm:hidden p-4 space-y-3">
                                <div class="grid grid-cols-12 gap-2 px-3 text-xs font-medium text-gray-500">
                                    <div class="col-span-4">Name</div>
                                    <div class="col-span-3 text-center">Type</div>
                                    <div class="col-span-4 text-right">Amount</div>
                                    <div class="col-span-1"></div>
                                </div>
                                <div id="extras-wrapper-mobile" class="space-y-3">
                                    <!-- Extras will be added here dynamically -->
                                </div>
                            </div>

                            <!-- Desktop View (Table) -->
                            <div class="hidden sm:block">
                                <table class="min-w-full divide-y divide-gray-200/50">
                                    <thead class="bg-gray-50/50">
                                        <tr>
                                            <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Charge Name
                                            </th>
                                            <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                                                Type
                                            </th>
                                            <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                                                Value
                                            </th>
                                            <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                                                Amount
                                            </th>
                                            <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-10">
                                                &nbsp;
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="extras-wrapper" class="divide-y divide-gray-200/50">
                                        <!-- Extras will be added here dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Summary & Actions -->
                <div class="lg:col-span-1 space-y-4 sm:space-y-6">
                    <!-- Notes Section -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
                        <h4 class="text-sm font-medium text-gray-900 mb-3">Notes</h4>
                        <textarea name="notes" rows="4"
                                class="block w-full px-3 py-2.5 text-sm border border-gray-300/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200 bg-white/50"
                                placeholder="e.g. Please pay within 14 days. Thank you for your business!">{{ isset($invoice) ? $invoice->notes : '' }}</textarea>
                    </div>

                    <!-- Invoice Summary -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-6 shadow-sm sticky top-6">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-4">Invoice Summary</h3>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Subtotal</span>
                                <span class="text-sm font-medium text-gray-900" id="display-subtotal">$0.00</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Additional Charges</span>
                                <span class="text-sm font-medium text-gray-900" id="display-extras">$0.00</span>
                            </div>

                            <div class="border-t border-gray-200/50 pt-3 mt-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-base font-semibold text-gray-900">Grand Total</span>
                                    <span class="text-xl font-bold text-blue-600" id="display-total">$0.00</span>
                                </div>
                            </div>
                        </div>

                        <!-- Status (for edit mode) -->
                        @if(isset($invoice))
                        <div class="mt-6 pt-6 border-t border-gray-200/50">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status"
                                    class="block w-full px-3 py-2.5 text-sm border border-gray-300/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200 bg-white/50">
                                <option value="draft" {{ $invoice->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="sent" {{ $invoice->status == 'sent' ? 'selected' : '' }}>Sent</option>
                                <option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="overdue" {{ $invoice->status == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>
                        </div>
                        @endif

                        <!-- Actions -->
                        <div class="mt-6 pt-6 border-t border-gray-200/50 space-y-3">
                            <button type="submit"
                                    class="w-full inline-flex justify-center items-center gap-2 px-4 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                {{ isset($invoice) ? 'Update Invoice' : 'Save Invoice' }}
                            </button>

                            <a href="{{ route('invoices.index') }}"
                               class="w-full inline-flex justify-center items-center gap-2 px-4 py-3 border border-gray-300/50 text-gray-700 font-medium rounded-lg hover:bg-gray-50/50 transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

<script>
    // --- DATA INITIALIZATION ---
    const existingItems = @json(isset($invoice) ? $invoice->items : []);
    const existingExtras = @json(isset($invoice) ? $invoice->extras : []);

    document.addEventListener('DOMContentLoaded', () => {
        if(existingItems.length > 0) {
            existingItems.forEach(item => addItem(item.name, item.quantity, item.price));
        } else {
            addItem(); // Add 1 blank row
        }

        if(existingExtras.length > 0) {
            existingExtras.forEach(extra => addExtra(extra.name, extra.type, extra.value));
        }

        calculate();
        handleViewMode(); // Check screen size immediately
    });

    // Update inputs when screen resizes
    window.addEventListener('resize', handleViewMode);

    // --- VIEW MODE HANDLER (THE FIX) ---
    function handleViewMode() {
        const isDesktop = window.innerWidth >= 640; // Tailwind 'sm' breakpoint

        // Helper to toggle inputs
        const setDisabled = (selector, disabled) => {
            const container = document.querySelector(selector);
            if (container) {
                const inputs = container.querySelectorAll('input, select, textarea');
                inputs.forEach(el => el.disabled = disabled);
            }
        };

        if (isDesktop) {
            // Desktop: Enable Table, Disable Mobile Cards
            setDisabled('#items-wrapper', false);
            setDisabled('#items-wrapper-mobile', true);
            setDisabled('#extras-wrapper', false);
            setDisabled('#extras-wrapper-mobile', true);
        } else {
            // Mobile: Disable Table, Enable Mobile Cards
            setDisabled('#items-wrapper', true);
            setDisabled('#items-wrapper-mobile', false);
            setDisabled('#extras-wrapper', true);
            setDisabled('#extras-wrapper-mobile', false);
        }

        return true; // Allow submit
    }

    // --- ITEM FUNCTIONS ---
    function addItem(name = '', qty = 1, price = 0) {
        const index = Math.max(
            document.querySelectorAll('#items-wrapper tr').length,
            document.querySelectorAll('#items-wrapper-mobile .item-card').length
        );

        // Desktop HTML
        const desktopHtml = `
            <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                    <input type="text" name="items[${index}][name]" value="${name}"
                           class="w-full px-3 py-1.5 text-sm border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
                           placeholder="Item description" oninput="calculate()">
                </td>
                <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                    <input type="number" name="items[${index}][quantity]" value="${qty}" min="0" step="1"
                           class="w-full px-3 py-1.5 text-sm border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
                           oninput="calculate()">
                </td>
                <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                    <div class="flex items-center">
                        <span class="text-gray-500 mr-1">$</span>
                        <input type="number" name="items[${index}][price]" value="${price}" min="0" step="0.01"
                               class="w-full px-2 py-1.5 text-sm border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
                               oninput="calculate()">
                    </div>
                </td>
                <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                    <div class="text-right font-medium text-gray-900 item-total-desktop">$0.00</div>
                </td>
                <td class="px-4 sm:px-6 py-3 whitespace-nowrap text-right">
                    <button type="button" onclick="removeRow(this, 'desktop')" class="inline-flex items-center p-1 text-gray-400 hover:text-red-500 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
            </tr>`;

        // Mobile HTML
        const mobileHtml = `
            <div class="item-card bg-gray-50/50 rounded-lg p-3 space-y-2">
                <div class="grid grid-cols-12 gap-2 items-center">
                    <div class="col-span-6">
                        <input type="text" name="items[${index}][name]" value="${name}"
                               class="w-full px-3 py-1.5 text-xs border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
                               placeholder="Description" oninput="calculate()">
                    </div>
                    <div class="col-span-2">
                        <input type="number" name="items[${index}][quantity]" value="${qty}" min="0" step="1"
                               class="w-full px-2 py-1.5 text-xs text-center border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
                               oninput="calculate()">
                    </div>
                    <div class="col-span-3 text-right">
                        <div class="text-xs font-medium text-gray-900 item-total-mobile">$0.00</div>
                    </div>
                    <div class="col-span-1">
                        <button type="button" onclick="removeRow(this, 'mobile')" class="inline-flex items-center p-1 text-gray-400 hover:text-red-500 transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">Price:</span>
                    <div class="flex items-center flex-1">
                        <span class="text-gray-500 mr-1">$</span>
                        <input type="number" name="items[${index}][price]" value="${price}" min="0" step="0.01"
                               class="w-full px-2 py-1 text-xs border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
                               oninput="calculate()">
                    </div>
                </div>
            </div>`;

        if (document.getElementById('items-wrapper')) {
            document.getElementById('items-wrapper').insertAdjacentHTML('beforeend', desktopHtml);
        }
        if (document.getElementById('items-wrapper-mobile')) {
            document.getElementById('items-wrapper-mobile').insertAdjacentHTML('beforeend', mobileHtml);
        }

        calculate();
        handleViewMode(); // Ensure new inputs are disabled if hidden
    }

    // --- EXTRA FUNCTIONS ---
    function addExtra(name = '', type = 'percent', value = 0) {
        const index = Math.max(
            document.querySelectorAll('#extras-wrapper tr').length,
            document.querySelectorAll('#extras-wrapper-mobile .extra-card').length
        );

        const desktopHtml = `
            <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                    <input type="text" name="extras[${index}][name]" value="${name}"
                           class="w-full px-3 py-1.5 text-sm border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
                           placeholder="e.g. VAT" oninput="calculate()">
                </td>
                <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                    <select name="extras[${index}][type]" onchange="calculate()"
                            class="w-full px-3 py-1.5 text-sm border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200">
                        <option value="percent" ${type === 'percent' ? 'selected' : ''}>Percentage</option>
                        <option value="fixed" ${type === 'fixed' ? 'selected' : ''}>Fixed Amount</option>
                    </select>
                </td>
                <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                    <input type="number" name="extras[${index}][value]" value="${value}" step="0.01"
                           class="w-full px-3 py-1.5 text-sm border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
                           oninput="calculate()">
                </td>
                <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                    <div class="text-right font-medium text-gray-900 extra-total-desktop">$0.00</div>
                </td>
                <td class="px-4 sm:px-6 py-3 whitespace-nowrap text-right">
                    <button type="button" onclick="removeRow(this, 'desktop')" class="inline-flex items-center p-1 text-gray-400 hover:text-red-500 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
            </tr>`;

        const mobileHtml = `
            <div class="extra-card bg-gray-50/50 rounded-lg p-3 space-y-2">
                <div class="grid grid-cols-12 gap-2 items-center">
                    <div class="col-span-4">
                        <input type="text" name="extras[${index}][name]" value="${name}"
                               class="w-full px-2 py-1.5 text-xs border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
                               placeholder="Name" oninput="calculate()">
                    </div>
                    <div class="col-span-3">
                        <select name="extras[${index}][type]" onchange="calculate()"
                                class="w-full px-2 py-1.5 text-xs border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200">
                            <option value="percent" ${type === 'percent' ? 'selected' : ''}>%</option>
                            <option value="fixed" ${type === 'fixed' ? 'selected' : ''}>$</option>
                        </select>
                    </div>
                    <div class="col-span-4 text-right">
                        <div class="text-xs font-medium text-gray-900 extra-total-mobile">$0.00</div>
                    </div>
                    <div class="col-span-1">
                        <button type="button" onclick="removeRow(this, 'mobile')" class="inline-flex items-center p-1 text-gray-400 hover:text-red-500 transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">Value:</span>
                    <input type="number" name="extras[${index}][value]" value="${value}" step="0.01"
                           class="flex-1 px-2 py-1 text-xs border border-gray-300/50 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200"
                           oninput="calculate()">
                </div>
            </div>`;

        if (document.getElementById('extras-wrapper')) {
            document.getElementById('extras-wrapper').insertAdjacentHTML('beforeend', desktopHtml);
        }
        if (document.getElementById('extras-wrapper-mobile')) {
            document.getElementById('extras-wrapper-mobile').insertAdjacentHTML('beforeend', mobileHtml);
        }

        calculate();
        handleViewMode(); // Ensure new inputs are disabled if hidden
    }

    function removeRow(btn, type) {
        if (type === 'desktop') {
            btn.closest('tr').remove();
        } else {
            btn.closest('.item-card, .extra-card').remove();
        }
        calculate();
    }

    // --- CALCULATION FUNCTIONS ---
    function calculate() {
        let subtotal = 0;

        // 1. Calculate Items
        document.querySelectorAll('#items-wrapper tr').forEach((row, index) => {
            const qty = parseFloat(row.querySelector('input[name*="[quantity]"]').value) || 0;
            const price = parseFloat(row.querySelector('input[name*="[price]"]').value) || 0;
            const total = qty * price;
            subtotal += total;
            row.querySelector('.item-total-desktop').textContent = `$${total.toFixed(2)}`;

            const mobileCard = document.querySelectorAll('#items-wrapper-mobile .item-card')[index];
            if (mobileCard) {
                mobileCard.querySelector('.item-total-mobile').textContent = `$${total.toFixed(2)}`;
            }
        });

        // 2. Calculate Extras
        let totalExtras = 0;
        document.querySelectorAll('#extras-wrapper tr').forEach((row, index) => {
            const type = row.querySelector('select').value;
            const value = parseFloat(row.querySelector('input[name*="[value]"]').value) || 0;
            let extraAmount = 0;

            if(type === 'fixed') {
                extraAmount = value;
            } else {
                extraAmount = subtotal * (value / 100);
            }

            totalExtras += extraAmount;
            row.querySelector('.extra-total-desktop').textContent = `$${extraAmount.toFixed(2)}`;

            const mobileCard = document.querySelectorAll('#extras-wrapper-mobile .extra-card')[index];
            if (mobileCard) {
                mobileCard.querySelector('.extra-total-mobile').textContent = `$${extraAmount.toFixed(2)}`;
            }
        });

        // 3. Update Display
        document.getElementById('display-subtotal').textContent = `$${subtotal.toFixed(2)}`;
        document.getElementById('display-extras').textContent = `$${totalExtras.toFixed(2)}`;
        document.getElementById('display-total').textContent = `$${(subtotal + totalExtras).toFixed(2)}`;
    }

    // Real-time calculation on input
    document.addEventListener('input', function(e) {
        if (e.target.matches('input[name*="[quantity]"], input[name*="[price]"], input[name*="[value]"]') ||
            e.target.matches('select[name*="[type]"]')) {
            calculate();
        }
    });
</script>

    <style>
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
        }

        .overflow-x-auto::-webkit-scrollbar {
            height: 3px;
        }

        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 2px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #c5c5c5;
            border-radius: 2px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>
</x-app-layout>
