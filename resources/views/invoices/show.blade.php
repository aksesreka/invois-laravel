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
                        Invoice Details
                    </h1>
                </div>
                <p class="text-sm text-gray-600">
                    View and manage invoice #{{ $invoice->invoice_number }}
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

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
        <!-- Status & Actions -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <!-- Status -->
                <div>
                    @php
                        $statusConfig = [
                            'draft' => [
                                'bg' => 'bg-gray-500/10',
                                'text' => 'text-gray-700',
                                'icon' => '✏️',
                                'gradient' => 'from-gray-400 to-gray-500'
                            ],
                            'sent' => [
                                'bg' => 'bg-blue-500/10',
                                'text' => 'text-blue-700',
                                'icon' => '📤',
                                'gradient' => 'from-blue-500 to-cyan-400'
                            ],
                            'paid' => [
                                'bg' => 'bg-green-500/10',
                                'text' => 'text-green-700',
                                'icon' => '✅',
                                'gradient' => 'from-green-500 to-emerald-400'
                            ],
                            'overdue' => [
                                'bg' => 'bg-red-500/10',
                                'text' => 'text-red-700',
                                'icon' => '⚠️',
                                'gradient' => 'from-red-500 to-pink-400'
                            ],
                        ];
                        $config = $statusConfig[$invoice->status] ?? $statusConfig['draft'];
                    @endphp
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br {{ $config['gradient'] }} rounded-xl flex items-center justify-center shadow-sm">
                            <span class="text-lg">{{ $config['icon'] }}</span>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500">Status</div>
                            <div class="text-xl font-bold text-gray-900">{{ ucfirst($invoice->status) }}</div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-wrap gap-2">
                    @if($invoice->status == 'draft')
                        <form action="{{ route('invoices.update', $invoice->id) }}" method="POST" class="inline">
                            @csrf @method('PUT')
                            <input type="hidden" name="status_update" value="1">
                            <input type="hidden" name="status" value="sent">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-md transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span>Mark as Sent</span>
                            </button>
                        </form>
                    @endif

                    @if($invoice->status == 'sent' || $invoice->status == 'overdue')
                        <form action="{{ route('invoices.update', $invoice->id) }}" method="POST" class="inline">
                            @csrf @method('PUT')
                            <input type="hidden" name="status_update" value="1">
                            <input type="hidden" name="status" value="paid">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-green-500 to-emerald-400 text-white font-medium rounded-lg hover:shadow-md transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Mark as Paid</span>
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('invoices.preview', $invoice->id) }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-300/50 text-gray-700 font-medium rounded-lg hover:bg-gray-50/50 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.5 3.75H6A2.25 2.25 0 0 0 3.75 6v1.5M16.5 3.75H18A2.25 2.25 0 0 1 20.25 6v1.5m0 9V18A2.25 2.25 0 0 1 18 20.25h-1.5m-9 0H6A2.25 2.25 0 0 1 3.75 18v-1.5M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                        <span class="hidden sm:inline">Preview</span>
                    </a>
                    <a href="{{ route('invoices.pdf', $invoice->id) }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-300/50 text-gray-700 font-medium rounded-lg hover:bg-gray-50/50 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="hidden sm:inline">Download PDF</span>
                    </a>

                    @if($invoice->status == 'draft')
                        <a href="{{ route('invoices.edit', $invoice->id) }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-300/50 text-gray-700 font-medium rounded-lg hover:bg-gray-50/50 transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span class="hidden sm:inline">Edit</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Invoice Document -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="p-6 sm:p-8 lg:p-10 border-b border-gray-200/50">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6 lg:gap-8">
                    <!-- Business Info -->
                    <div class="lg:max-w-md">
                        <div class="flex items-center gap-4 mb-6">
                            @if($invoice->business->logo_path)
                                <div class="w-16 h-16 bg-white rounded-xl border border-gray-200/50 p-2 shadow-sm">
                                    <img src="{{ asset('storage/' . $invoice->business->logo_path) }}"
                                         alt="{{ $invoice->business->name }}"
                                         class="w-full h-full object-contain">
                                </div>
                            @endif
                            <div>
                                <div class="text-2xl font-bold text-gray-900">{{ $invoice->business->name }}</div>
                                @if($invoice->business->email)
                                    <div class="text-sm text-gray-500">{{ $invoice->business->email }}</div>
                                @endif
                            </div>
                        </div>

                        @if($invoice->business->address || $invoice->business->phone)
                        <div class="space-y-2">
                            @if($invoice->business->address)
                                <div class="flex items-start text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="whitespace-pre-line">{{ $invoice->business->address }}</span>
                                </div>
                            @endif
                            @if($invoice->business->phone)
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    {{ $invoice->business->phone }}
                                </div>
                            @endif
                        </div>
                        @endif
                    </div>

                    <!-- Invoice Info -->
                    <div class="lg:text-right">
                        <div class="mb-6">
                            <div class="text-2xl sm:text-3xl font-light text-blue-600 mb-2">INVOICE</div>
                            <div class="text-lg sm:text-xl font-semibold text-gray-900">#{{ $invoice->invoice_number }}</div>
                        </div>

                        <div class="inline-flex flex-col sm:flex-row lg:flex-col gap-3 sm:gap-6 lg:gap-3">
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Issued: {{ $invoice->created_at->format('M j, Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Due: {{ \Carbon\Carbon::parse($invoice->due_date)->format('M j, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer & Business Info -->
            <div class="p-6 sm:p-8 lg:p-10 border-b border-gray-200/50 bg-gray-50/50">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                    <!-- Bill To -->
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Bill To</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="text-lg font-semibold text-gray-900">{{ $invoice->customer->name }}</div>
                            <div class="space-y-2">
                                @if($invoice->customer->email)
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $invoice->customer->email }}
                                    </div>
                                @endif
                                @if($invoice->customer->phone)
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        {{ $invoice->customer->phone }}
                                    </div>
                                @endif
                                @if($invoice->customer->address)
                                    <div class="flex items-start text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="whitespace-pre-line">{{ $invoice->customer->address }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- From -->
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">From</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="text-lg font-semibold text-gray-900">{{ $invoice->business->name }}</div>
                            <div class="space-y-2">
                                @if($invoice->business->email)
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $invoice->business->email }}
                                    </div>
                                @endif
                                @if($invoice->business->website)
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                        </svg>
                                        {{ $invoice->business->website }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invoice Items -->
            <div class="p-4 sm:p-6 lg:p-8">
                <div class="mb-6">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Invoice Items</h4>
                </div>

                <!-- Mobile View (Cards) -->
                <div class="sm:hidden space-y-4">
                    @foreach($invoice->items as $item)
                    <div class="bg-gray-50/50 rounded-xl p-4 border border-gray-200/50">
                        <div class="space-y-3">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="font-medium text-gray-900">{{ $item->name }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold text-gray-900">{{ $invoice->business->currency }} {{ number_format($item->total, 2) }}</div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 pt-3 border-t border-gray-200">
                                <div>
                                    <div class="text-xs text-gray-500">Quantity</div>
                                    <div class="text-sm font-medium text-gray-900">{{ $item->quantity }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500">Unit Price</div>
                                    <div class="text-sm font-medium text-gray-900">{{ $invoice->business->currency }} {{ number_format($item->price, 2) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Desktop View (Table) -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200/50">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Description
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-24">
                                    Qty
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-32">
                                    Unit Price
                                </th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-32">
                                    Total
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200/50">
                            @foreach($invoice->items as $item)
                            <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->name }}</div>
                                </td>
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="text-sm text-gray-500 text-center">{{ $item->quantity }}</div>
                                </td>
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="text-sm text-gray-500">{{ $invoice->business->currency }} {{ number_format($item->price, 2) }}</div>
                                </td>
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-900">{{ $invoice->business->currency }} {{ number_format($item->total, 2) }}</div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Extra Charges -->
                @if($invoice->extras->count() > 0)
                <div class="mt-8 pt-8 border-t border-gray-200/50">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Additional Charges</h4>

                    <!-- Mobile View (Cards) -->
                    <div class="sm:hidden space-y-4">
                        @foreach($invoice->extras as $extra)
                        <div class="bg-gray-50/50 rounded-xl p-4 border border-gray-200/50">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $extra->name }}</div>
                                    <div class="text-sm text-gray-500 mt-1">
                                        {{ $extra->type == 'percent' ? $extra->value . '%' : 'Fixed amount' }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold text-gray-900">{{ $invoice->business->currency }} {{ number_format($extra->amount, 2) }}</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Desktop View (Table) -->
                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200/50">
                            <tbody class="divide-y divide-gray-200/50">
                                @foreach($invoice->extras as $extra)
                                <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                                    <td class="px-4 sm:px-6 py-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $extra->name }}</div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3">
                                        <div class="text-sm text-gray-500">{{ $extra->type == 'percent' ? $extra->value . '%' : 'Fixed' }}</div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3 text-right">
                                        <div class="text-sm font-semibold text-gray-900">{{ $invoice->business->currency }} {{ number_format($extra->amount, 2) }}</div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>

            <!-- Invoice Total -->
            <div class="p-6 sm:p-8 lg:p-10 bg-gray-50/50 border-t border-gray-200/50">
                <div class="flex justify-end">
                    <div class="w-full md:w-1/2 lg:w-1/3">
                        <div class="space-y-4">
                            <!-- Subtotal -->
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Subtotal</span>
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $invoice->business->currency }} {{ number_format($invoice->subtotal, 2) }}
                                </span>
                            </div>

                            <!-- Extra Charges Total -->
                            @if($invoice->extras_total > 0)
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Additional Charges</span>
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $invoice->business->currency }} {{ number_format($invoice->extras_total, 2) }}
                                </span>
                            </div>
                            @endif

                            <!-- Grand Total -->
                            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                <span class="text-lg font-bold text-gray-900">Total Due</span>
                                <div class="text-right">
                                    <div class="text-2xl sm:text-3xl font-bold text-blue-600">
                                        {{ $invoice->business->currency }} {{ number_format($invoice->total, 2) }}
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        Due {{ \Carbon\Carbon::parse($invoice->due_date)->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($invoice->notes)
            <div class="p-6 sm:p-8 lg:p-10 border-t border-gray-200/50 bg-blue-50/30">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                    </div>
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Notes</h4>
                </div>
                <div class="text-gray-700 whitespace-pre-line bg-white/50 rounded-lg p-4 border border-blue-100">{{ $invoice->notes }}</div>
            </div>
            @endif

            <!-- Footer -->
            <div class="p-6 sm:p-8 lg:p-10 border-t border-gray-200/50 bg-gray-50/30">
                <div class="text-center text-sm text-gray-500">
                    <p>Thank you for your business!</p>
                    <p class="mt-1">Please make payment by the due date.</p>
                </div>
            </div>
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
