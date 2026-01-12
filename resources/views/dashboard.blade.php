<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Dashboard
                    </h1>
                </div>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                    <div class="text-sm text-gray-600">
                        Welcome back, <span class="font-semibold text-gray-900">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="hidden sm:block text-sm text-gray-400">•</div>
                    <div class="text-sm text-gray-600 truncate max-w-[200px] sm:max-w-none">
                        {{ auth()->user()->business->name }}
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between sm:justify-normal gap-3 mt-2 sm:mt-0">
                <div class="flex items-center gap-2 text-sm text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    
                    <span id="current-time" class="xs:hidden"></span>
                    <span class="hidden xs:inline">{{ now()->format('M j, Y') }}</span>
                    <span class="xs:hidden">{{ now()->format('d/m/Y') }}</span>

                </div>
            </div>
        </div>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
        <!-- Quick Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6">
            <!-- Today's Invoices -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-5 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Today</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $counts['daily'] }}</p>
                        <p class="text-xs text-gray-500">Invoices</p>
                    </div>
                    <div class="p-2.5 sm:p-3 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 sm:mt-6">
                    <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-400 rounded-full transition-all duration-500"
                             style="width: {{ min($counts['daily'] * 10, 100) }}%"></div>
                    </div>
                </div>
            </div>

            <!-- This Month -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-5 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Month</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $counts['monthly'] }}</p>
                        <p class="text-xs text-gray-500">Invoices</p>
                    </div>
                    <div class="p-2.5 sm:p-3 bg-gradient-to-br from-indigo-500 to-purple-400 rounded-lg shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 sm:mt-6">
                    <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-400 rounded-full transition-all duration-500"
                             style="width: {{ min($counts['monthly'] * 5, 100) }}%"></div>
                    </div>
                </div>
            </div>

            <!-- This Year -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-5 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Year</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $counts['annually'] }}</p>
                        <p class="text-xs text-gray-500">Invoices</p>
                    </div>
                    <div class="p-2.5 sm:p-3 bg-gradient-to-br from-purple-500 to-pink-400 rounded-lg shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 sm:mt-6">
                    <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-purple-500 to-pink-400 rounded-full transition-all duration-500"
                             style="width: {{ min($counts['annually'], 100) }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 p-4 sm:p-5 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Revenue</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900">${{ number_format($revenue, 2) }}</p>
                        <p class="text-xs text-gray-500">Total</p>
                    </div>
                    <div class="p-2.5 sm:p-3 bg-gradient-to-br from-green-500 to-emerald-400 rounded-lg shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 sm:mt-6">
                    <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-green-500 to-emerald-400 rounded-full transition-all duration-500"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
            <!-- Chart -->
            <div class="lg:col-span-2 bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-gray-200/50">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                        <div class="space-y-1">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">Revenue Analytics</h3>
                            <p class="text-xs sm:text-sm text-gray-500">Last 7 days performance</p>
                        </div>
                        <div class="flex items-center justify-between sm:justify-normal gap-3">
                            <div class="flex items-center gap-2 text-sm">
                                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                <span class="text-gray-600">Revenue</span>
                            </div>
                            <div class="px-2.5 py-1 bg-white rounded-lg border border-gray-200/50">
                                @php
                                    // Fixed growth calculation
                                    $lastValue = $data[array_key_last($data)] ?? 0;
                                    $firstValue = $data[0] ?? 0;
                                    $growth = 0;
                                    if ($firstValue > 0) {
                                        $growth = (($lastValue - $firstValue) / $firstValue) * 100;
                                    } elseif ($lastValue > 0) {
                                        $growth = 100; // Infinite growth from 0
                                    }
                                @endphp
                                <span class="text-xs sm:text-sm font-medium {{ $growth >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $growth >= 0 ? '↗ ' : '↘ ' }}{{ number_format(abs($growth), 1) }}%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-3 sm:p-6">
                    <div class="h-48 sm:h-64">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Summary -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-gray-200/50">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900">Performance</h3>
                </div>
                <div class="p-4 sm:p-6 space-y-4 sm:space-y-5">
                    <!-- Daily Average -->
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <p class="text-xs sm:text-sm font-medium text-gray-500">Daily Average</p>
                            <p class="text-lg sm:text-xl font-bold text-gray-900">
                                ${{ number_format(array_sum($data) / max(count($data), 1), 2) }}
                            </p>
                        </div>
                        <div class="p-2 bg-blue-50 rounded-lg">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Best Day -->
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <p class="text-xs sm:text-sm font-medium text-gray-500">Peak Day</p>
                            <p class="text-lg sm:text-xl font-bold text-gray-900">
                                ${{ number_format(max($data), 2) }}
                            </p>
                        </div>
                        <div class="p-2 bg-green-50 rounded-lg">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Growth Rate -->
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <p class="text-xs sm:text-sm font-medium text-gray-500">Weekly Growth</p>
                            <p class="text-lg sm:text-xl font-bold {{ $growth >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($growth, 1) }}%
                            </p>
                        </div>
                        <div class="p-2 bg-purple-50 rounded-lg">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Quick Action -->
                    <div class="pt-3 sm:pt-4 border-t border-gray-200/50">
                        <a href="{{ route('invoices.create') }}"
                           class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Create Invoice</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Invoices -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-gray-200/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                    <div class="space-y-1">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">Recent Invoices</h3>
                        <p class="text-xs sm:text-sm text-gray-500">Latest invoice activities</p>
                    </div>
                    <a href="{{ route('invoices.index') }}"
                       class="inline-flex items-center gap-1 text-sm font-medium text-blue-600 hover:text-blue-700">
                        View all
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            @if($invoices->isEmpty())
            <div class="text-center py-8 sm:py-12">
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center mx-auto shadow-sm">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="mt-4 text-base sm:text-lg font-medium text-gray-900">No invoices yet</h3>
                <p class="mt-1 text-xs sm:text-sm text-gray-500">Get started by creating your first invoice</p>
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
            @else
            <div class="overflow-x-auto">
                <!-- Mobile View (Cards) -->
                <div class="sm:hidden divide-y divide-gray-200/50">
                    @foreach($invoices as $invoice)
                    <a href="{{ route('invoices.show', $invoice) }}"
                       class="block p-4 hover:bg-gray-50/50 transition-colors duration-150">
                        <div class="space-y-3">
                            <!-- Header -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                                        <span class="text-xs font-medium text-white">
                                            {{ strtoupper(substr($invoice->customer->name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $invoice->customer->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $invoice->invoice_number }}</div>
                                    </div>
                                </div>
                                @php
                                    $statusConfig = [
                                        'paid' => ['bg' => 'bg-green-500/10', 'text' => 'text-green-700', 'dot' => 'bg-green-500'],
                                        'pending' => ['bg' => 'bg-yellow-500/10', 'text' => 'text-yellow-700', 'dot' => 'bg-yellow-500'],
                                        'overdue' => ['bg' => 'bg-red-500/10', 'text' => 'text-red-700', 'dot' => 'bg-red-500'],
                                        'draft' => ['bg' => 'bg-gray-500/10', 'text' => 'text-gray-700', 'dot' => 'bg-gray-500'],
                                    ];
                                    $config = $statusConfig[$invoice->status] ?? $statusConfig['draft'];
                                @endphp
                                <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $config['bg'] }} {{ $config['text'] }}">
                                    <div class="w-1.5 h-1.5 {{ $config['dot'] }} rounded-full"></div>
                                    <span class="text-xs font-medium">{{ ucfirst($invoice->status) }}</span>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                                <div class="text-sm">
                                    <span class="text-gray-500">Amount:</span>
                                    <span class="ml-2 font-bold text-gray-900">${{ number_format($invoice->total, 2) }}</span>
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $invoice->created_at->format('M d') }}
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
                                <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Invoice #
                                </div>
                                <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Customer
                                </div>
                                <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Amount
                                </div>
                                <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </div>
                                <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date
                                </div>
                            </div>
                        </div>

                        <div class="divide-y divide-gray-200/50">
                            @foreach($invoices as $invoice)
                            <a href="{{ route('invoices.show', $invoice) }}"
                               class="block hover:bg-gray-50/50 transition-colors duration-150">
                                <div class="px-4 sm:px-6 py-4">
                                    <div class="grid grid-cols-12 gap-4 items-center">
                                        <!-- Invoice Number -->
                                        <div class="col-span-2">
                                            <div class="text-sm font-medium text-gray-900 font-mono">
                                                {{ $invoice->invoice_number }}
                                            </div>
                                        </div>

                                        <!-- Customer -->
                                        <div class="col-span-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                                                    <span class="text-xs font-medium text-white">
                                                        {{ strtoupper(substr($invoice->customer->name, 0, 1)) }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $invoice->customer->name }}</div>
                                                    <div class="text-xs text-gray-500 truncate">{{ $invoice->customer->email }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Amount -->
                                        <div class="col-span-2">
                                            <div class="text-sm font-bold text-gray-900">${{ number_format($invoice->total, 2) }}</div>
                                        </div>

                                        <!-- Status -->
                                        <div class="col-span-2">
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

                                        <!-- Date -->
                                        <div class="col-span-2">
                                            <div class="text-sm text-gray-500">
                                                {{ $invoice->created_at->format('M d, Y') }}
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

    <script>
        const ctx = document.getElementById('revenueChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        label: 'Revenue ($)',
                        data: @json($data),
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.05)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: 'white',
                        pointBorderColor: 'rgb(59, 130, 246)',
                        pointBorderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.9)',
                            titleColor: '#9CA3AF',
                            bodyColor: '#ffffff',
                            borderColor: 'rgba(59, 130, 246, 0.3)',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 6,
                            callbacks: {
                                label: function(context) {
                                    return `$${context.parsed.y.toFixed(2)}`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.03)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return '$' + value;
                                },
                                color: '#6B7280',
                                font: {
                                    size: 11
                                }
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.03)'
                            },
                            ticks: {
                                color: '#6B7280',
                                font: {
                                    size: 11
                                }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    animation: {
                        duration: 1000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        }

        function updateTime() {
            const now = new Date();
            const time = now.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            document.getElementById('current-time').textContent = time;
        }

        updateTime(); // initial
        setInterval(updateTime, 1000);
        </script>

        <style>
            /* Custom scrollbar for mobile */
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
