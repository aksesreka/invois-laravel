<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Invoices
                    </h1>
                </div>
                <p class="text-sm text-gray-600">
                    Manage and track all your invoices
                </p>
            </div>
            <a href="{{ route('invoices.create') }}"
               class="group relative inline-flex items-center gap-2 px-4 sm:px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Create Invoice</span>
            </a>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
        <!-- Filter Section -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
            <form method="GET" action="{{ route('invoices.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3 sm:gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            Search Invoice
                        </label>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Invoice # or Customer"
                               class="block w-full px-3 sm:px-4 py-2.5 border border-gray-300/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200 bg-white/50">
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            Status
                        </label>
                        <select name="status"
                                class="block w-full px-3 sm:px-4 py-2.5 border border-gray-300/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200 bg-white/50">
                            <option value="">All Status</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                        </select>
                    </div>

                    <!-- Customer Filter -->
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            Customer
                        </label>
                        <select name="customer_id"
                                class="block w-full px-3 sm:px-4 py-2.5 border border-gray-300/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all duration-200 bg-white/50">
                            <option value="">All Customers</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-end gap-2">
                        <button type="submit"
                                class="flex-1 inline-flex justify-center items-center gap-2 px-3 sm:px-4 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-md transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            <span class="hidden xs:inline">Filter</span>
                        </button>
                        <a href="{{ route('invoices.index') }}"
                           class="inline-flex justify-center items-center px-3 sm:px-4 py-2.5 border border-gray-300/50 text-gray-700 font-medium rounded-lg hover:bg-gray-50/50 transition-all duration-200">
                            <span class="hidden xs:inline">Reset</span>
                            <svg class="w-4 h-4 xs:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Stats Summary -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            @php
                $statusStats = [
                    'total' => ['label' => 'Total', 'value' => $invoices->total(), 'color' => 'from-blue-500 to-cyan-400'],
                    'draft' => ['label' => 'Draft', 'value' => $invoices->where('status', 'draft')->count(), 'color' => 'from-gray-400 to-gray-500'],
                    'sent' => ['label' => 'Sent', 'value' => $invoices->where('status', 'sent')->count(), 'color' => 'from-indigo-500 to-purple-400'],
                    'paid' => ['label' => 'Paid', 'value' => $invoices->where('status', 'paid')->count(), 'color' => 'from-green-500 to-emerald-400'],
                    'overdue' => ['label' => 'Overdue', 'value' => $invoices->where('status', 'overdue')->count(), 'color' => 'from-red-500 to-pink-400'],
                ];
            @endphp

            @foreach($statusStats as $key => $stat)
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-3 sm:p-4 shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <p class="text-xs sm:text-sm font-medium text-gray-500">{{ $stat['label'] }}</p>
                        <p class="text-xl sm:text-2xl font-bold text-gray-900">{{ $stat['value'] }}</p>
                    </div>
                    <div class="p-2 bg-gradient-to-br {{ $stat['color'] }} rounded-lg shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($key == 'total')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            @elseif($key == 'draft')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            @elseif($key == 'sent')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            @elseif($key == 'paid')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            @endif
                        </svg>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Invoices Table/Cards -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 shadow-sm overflow-hidden">
            <!-- Header -->
            <div class="p-4 sm:p-6 border-b border-gray-200/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                    <div class="space-y-1">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">All Invoices</h3>
                        <p class="text-xs sm:text-sm text-gray-500">
                            Showing {{ $invoices->firstItem() ?? 0 }}-{{ $invoices->lastItem() ?? 0 }} of {{ $invoices->total() }} invoices
                        </p>
                    </div>

                    <!-- Export Button -->
                    <button class="inline-flex items-center gap-2 px-3 sm:px-4 py-2 border border-gray-300/50 text-gray-700 font-medium rounded-lg hover:bg-gray-50/50 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="hidden sm:inline">Export</span>
                    </button>
                </div>
            </div>

            @if($invoices->count() > 0)
                <!-- Mobile Cards View -->
                <div class="sm:hidden divide-y divide-gray-200/50">
                    @foreach($invoices as $invoice)
                    <div class="p-4 hover:bg-gray-50/50 transition-colors duration-150">
                        <div class="space-y-3">
                            <!-- Header -->
                            <div class="flex items-start justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $invoice->invoice_number }}</div>
                                        <div class="text-xs text-gray-500">{{ $invoice->customer->name }}</div>
                                    </div>
                                </div>
                                @php
                                    $statusConfig = [
                                        'paid' => ['bg' => 'bg-green-500/10', 'text' => 'text-green-700', 'dot' => 'bg-green-500'],
                                        'sent' => ['bg' => 'bg-blue-500/10', 'text' => 'text-blue-700', 'dot' => 'bg-blue-500'],
                                        'draft' => ['bg' => 'bg-gray-500/10', 'text' => 'text-gray-700', 'dot' => 'bg-gray-500'],
                                        'overdue' => ['bg' => 'bg-red-500/10', 'text' => 'text-red-700', 'dot' => 'bg-red-500'],
                                    ];
                                    $config = $statusConfig[$invoice->status] ?? $statusConfig['draft'];
                                @endphp
                                <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $config['bg'] }} {{ $config['text'] }}">
                                    <div class="w-1.5 h-1.5 {{ $config['dot'] }} rounded-full"></div>
                                    <span class="text-xs font-medium">{{ ucfirst($invoice->status) }}</span>
                                </div>
                            </div>

                            <!-- Details -->
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <p class="text-xs text-gray-500">Amount</p>
                                    <p class="text-sm font-bold text-gray-900">${{ number_format($invoice->total, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Due Date</p>
                                    <p class="text-sm text-gray-900">{{ $invoice->due_date }}</p>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
                                <a href="{{ route('invoices.show', $invoice->id) }}"
                                   class="flex-1 inline-flex justify-center items-center gap-1 px-3 py-1.5 border border-gray-300/50 text-xs font-medium rounded-lg text-gray-700 hover:bg-gray-50/50 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    View
                                </a>
                                <a href="{{ route('invoices.preview', $invoice->id) }}" target="_blank"
                                   class="flex-1 inline-flex justify-center items-center gap-1 px-3 py-1.5 border border-gray-300/50 text-xs font-medium rounded-lg text-gray-700 hover:bg-gray-50/50 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z"/>
                                    </svg>
                                    PDF
                                </a>
                                @if($invoice->status == 'draft')
                                <a href="{{ route('invoices.edit', $invoice->id) }}"
                                   class="flex-1 inline-flex justify-center items-center gap-1 px-3 py-1.5 border border-yellow-300/50 text-xs font-medium rounded-lg text-yellow-700 hover:bg-yellow-50/50 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </a>
                                @endif
                                <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" class="flex-1">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            onclick="if(confirm('Are you sure you want to delete this invoice?')) this.form.submit();"
                                            class="w-full inline-flex justify-center items-center gap-1 px-3 py-1.5 border border-red-300/50 text-xs font-medium rounded-lg text-red-700 hover:bg-red-50/50 transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Desktop Table View -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200/50">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Invoice #
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Customer
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Due Date
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200/50">
                            @foreach($invoices as $invoice)
                            <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                                <!-- Invoice Number -->
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm mr-3">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                        <div class="text-sm font-semibold text-gray-900">
                                            {{ $invoice->invoice_number }}
                                        </div>
                                    </div>
                                </td>

                                <!-- Customer -->
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $invoice->customer->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $invoice->customer->email }}</div>
                                </td>

                                <!-- Total -->
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">${{ number_format($invoice->total, 2) }}</div>
                                </td>

                                <!-- Status -->
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusConfig = [
                                            'paid' => ['bg' => 'bg-green-500/10', 'text' => 'text-green-700', 'dot' => 'bg-green-500'],
                                            'sent' => ['bg' => 'bg-blue-500/10', 'text' => 'text-blue-700', 'dot' => 'bg-blue-500'],
                                            'draft' => ['bg' => 'bg-gray-500/10', 'text' => 'text-gray-700', 'dot' => 'bg-gray-500'],
                                            'overdue' => ['bg' => 'bg-red-500/10', 'text' => 'text-red-700', 'dot' => 'bg-red-500'],
                                        ];
                                        $config = $statusConfig[$invoice->status] ?? $statusConfig['draft'];
                                    @endphp
                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $config['bg'] }} {{ $config['text'] }}">
                                        <div class="w-1.5 h-1.5 {{ $config['dot'] }} rounded-full"></div>
                                        <span class="text-xs font-medium">{{ ucfirst($invoice->status) }}</span>
                                    </div>
                                </td>

                                <!-- Due Date -->
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $invoice->due_date }}</div>
                                </td>

                                <!-- Actions -->
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-1">
                                        <a href="{{ route('invoices.show', $invoice->id) }}"
                                           class="inline-flex items-center px-2.5 py-1.5 border border-gray-300/50 text-xs font-medium rounded-lg text-gray-700 hover:bg-gray-50/50 transition-colors">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('invoices.preview', $invoice->id) }}" target="_blank"
                                           class="inline-flex items-center px-2.5 py-1.5 border border-gray-300/50 text-xs font-medium rounded-lg text-gray-700 hover:bg-gray-50/50 transition-colors">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z"/>
                                            </svg>
                                        </a>
                                        @if($invoice->status == 'draft')
                                        <a href="{{ route('invoices.edit', $invoice->id) }}"
                                           class="inline-flex items-center px-2.5 py-1.5 border border-yellow-300/50 text-xs font-medium rounded-lg text-yellow-700 hover:bg-yellow-50/50 transition-colors">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        @endif
                                        <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="button"
                                                    onclick="if(confirm('Are you sure you want to delete this invoice?')) this.form.submit();"
                                                    class="inline-flex items-center px-2.5 py-1.5 border border-red-300/50 text-xs font-medium rounded-lg text-red-700 hover:bg-red-50/50 transition-colors">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($invoices->hasPages())
                <div class="p-4 sm:p-6 border-t border-gray-200/50">
                    {{ $invoices->links() }}
                </div>
                @endif

            @else
                <!-- Empty State -->
                <div class="text-center py-8 sm:py-12">
                    <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center mx-auto shadow-sm">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base sm:text-lg font-medium text-gray-900">No invoices found</h3>
                    <p class="mt-1 text-xs sm:text-sm text-gray-500 max-w-md mx-auto">
                        Try adjusting your filters or create your first invoice
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('invoices.create') }}"
                           class="inline-flex items-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Create Invoice</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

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
    </style>
</x-app-layout>
