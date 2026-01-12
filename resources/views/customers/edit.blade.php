<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Edit Customer
                    </h1>
                </div>
                <p class="text-sm text-gray-600">
                    Update customer information
                </p>
            </div>

            <div class="relative group/btn">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-lg blur opacity-0 group-hover/btn:opacity-20 transition duration-300"></div>
                <a href="{{ route('customers.index') }}"
                   class="relative inline-flex items-center gap-2 px-4 py-2.5 bg-white/50 border border-gray-200/50 text-gray-700 font-medium rounded-lg hover:bg-gray-50/50 transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Customers
                </a>
            </div>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6">
        <div class="max-w-2xl mx-auto space-y-6">
            <!-- Customer Info Header -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <span class="text-white font-bold text-lg">
                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                        </span>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-lg font-semibold text-gray-900">{{ $customer->name }}</h2>
                        <div class="flex flex-wrap items-center gap-3 mt-1">
                            <div class="text-sm text-gray-500">{{ $customer->email }}</div>
                            <div class="w-1 h-1 bg-gray-300 rounded-full"></div>
                            <div class="flex items-center gap-1 text-sm text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span>{{ $customer->invoices->count() }} invoice(s)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
                <form id="update-form" action="{{ route('customers.update', $customer) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   required
                                   class="w-full px-4 py-3 bg-white/50 border border-gray-200/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors duration-200"
                                   value="{{ old('name', $customer->name) }}">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <input type="email"
                                   name="email"
                                   required
                                   class="w-full px-4 py-3 bg-white/50 border border-gray-200/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors duration-200"
                                   value="{{ old('email', $customer->email) }}">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Phone Number
                            </label>
                            <input type="text"
                                   name="phone"
                                   class="w-full px-4 py-3 bg-white/50 border border-gray-200/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors duration-200"
                                   value="{{ old('phone', $customer->phone) }}">
                            @error('phone')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Address
                            </label>
                            <textarea name="address"
                                      rows="3"
                                      class="w-full px-4 py-3 bg-white/50 border border-gray-200/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors duration-200">{{ old('address', $customer->address) }}</textarea>
                            @error('address')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </form>

                <!-- Form Actions -->
                <div class="mt-8 pt-6 border-t border-gray-200/50 flex flex-col sm:flex-row sm:justify-between gap-3">
                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="order-2 sm:order-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Warning: Deleting this customer will also delete all their invoices. This action cannot be undone. Continue?');"
                                class="px-4 py-3 bg-red-50 text-red-600 font-medium rounded-lg hover:bg-red-100 transition-colors duration-200">
                            Delete Customer
                        </button>
                    </form>

                    <div class="flex flex-col-reverse sm:flex-row gap-3 order-1 sm:order-2">
                        <a href="{{ route('customers.index') }}"
                           class="px-4 py-3 bg-white/50 border border-gray-200/50 text-gray-700 font-medium rounded-lg hover:bg-gray-50/50 transition-colors duration-200 text-center">
                            Cancel
                        </a>
                        <button type="submit"
                                form="update-form"
                                class="px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                            Update Customer
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent Invoices -->
            @if($customer->invoices->count() > 0)
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Invoices</h3>
                    <a href="{{ route('invoices.index', ['customer' => $customer->id]) }}"
                       class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                        View all
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <div class="min-w-full divide-y divide-gray-200/50">
                        <div class="hidden sm:grid grid-cols-12 gap-4 px-4 py-3 bg-gray-50/50 rounded-lg">
                            <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Invoice #
                            </div>
                            <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date
                            </div>
                            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total
                            </div>
                            <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </div>
                        </div>

                        <div class="divide-y divide-gray-200/50">
                            @foreach($customer->invoices->take(5) as $invoice)
                            <a href="{{ route('invoices.show', $invoice) }}"
                               class="block hover:bg-gray-50/50 transition-colors duration-150">
                                <!-- Mobile View -->
                                <div class="sm:hidden p-4">
                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between">
                                            <div class="font-medium text-gray-900">{{ $invoice->invoice_number }}</div>
                                            <div class="text-sm font-medium text-gray-900">${{ number_format($invoice->total, 2) }}</div>
                                        </div>
                                        <div class="flex items-center justify-between text-sm text-gray-500">
                                            <span>{{ $invoice->created_at->format('M d, Y') }}</span>
                                            @php
                                                $statusConfig = [
                                                    'paid' => ['bg' => 'bg-green-500/10', 'text' => 'text-green-700', 'dot' => 'bg-green-500'],
                                                    'pending' => ['bg' => 'bg-yellow-500/10', 'text' => 'text-yellow-700', 'dot' => 'bg-yellow-500'],
                                                    'overdue' => ['bg' => 'bg-red-500/10', 'text' => 'text-red-700', 'dot' => 'bg-red-500'],
                                                    'draft' => ['bg' => 'bg-gray-500/10', 'text' => 'text-gray-700', 'dot' => 'bg-gray-500'],
                                                ];
                                                $config = $statusConfig[$invoice->status] ?? $statusConfig['draft'];
                                            @endphp
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $config['bg'] }} {{ $config['text'] }}">
                                                <div class="w-1.5 h-1.5 {{ $config['dot'] }} rounded-full"></div>
                                                <span class="text-xs font-medium">{{ ucfirst($invoice->status) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Desktop View -->
                                <div class="hidden sm:block px-4 py-3">
                                    <div class="grid grid-cols-12 gap-4 items-center">
                                        <div class="col-span-4">
                                            <div class="font-medium text-gray-900">{{ $invoice->invoice_number }}</div>
                                        </div>
                                        <div class="col-span-3">
                                            <div class="text-sm text-gray-500">{{ $invoice->created_at->format('M d, Y') }}</div>
                                        </div>
                                        <div class="col-span-2">
                                            <div class="font-medium text-gray-900">${{ number_format($invoice->total, 2) }}</div>
                                        </div>
                                        <div class="col-span-3">
                                            @php
                                                $statusConfig = [
                                                    'paid' => ['bg' => 'bg-green-500/10', 'text' => 'text-green-700', 'dot' => 'bg-green-500'],
                                                    'pending' => ['bg' => 'bg-yellow-500/10', 'text' => 'text-yellow-700', 'dot' => 'bg-yellow-500'],
                                                    'overdue' => ['bg' => 'bg-red-500/10', 'text' => 'text-red-700', 'dot' => 'bg-red-500'],
                                                    'draft' => ['bg' => 'bg-gray-500/10', 'text' => 'text-gray-700', 'dot' => 'bg-gray-500'],
                                                ];
                                                $config = $statusConfig[$invoice->status] ?? $statusConfig['draft'];
                                            @endphp
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $config['bg'] }} {{ $config['text'] }}">
                                                <div class="w-1.5 h-1.5 {{ $config['dot'] }} rounded-full"></div>
                                                <span class="text-xs font-medium">{{ ucfirst($invoice->status) }}</span>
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
            @endif
        </div>
    </div>
</x-app-layout>
