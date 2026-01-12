<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.users.index') }}"
                       class="p-2 rounded-lg text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center shadow-sm">
                        <span class="text-white font-medium text-sm">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                            {{ $user->name }}
                        </h1>
                        <div class="text-sm text-gray-600">{{ $user->email }}</div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @if($user->banned_at)
                <div class="px-3 py-1.5 bg-red-100 text-red-700 text-sm font-medium rounded-lg">
                    Banned
                </div>
                @else
                <div class="px-3 py-1.5 bg-green-100 text-green-700 text-sm font-medium rounded-lg">
                    Active
                </div>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-4 sm:space-y-6">
                <!-- Personal Information -->
                <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200/50">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">Personal Information</h3>
                    </div>
                    <div class="p-4 sm:p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                            <div class="space-y-2">
                                <div>
                                    <div class="text-xs text-gray-500 uppercase mb-1">Full Name</div>
                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 uppercase mb-1">Email Address</div>
                                    <div class="text-sm font-medium text-gray-900">{{ $user->email }}</div>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div>
                                    <div class="text-xs text-gray-500 uppercase mb-1">Joined Date</div>
                                    <div class="text-sm font-medium text-gray-900">{{ $user->created_at->format('F d, Y') }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 uppercase mb-1">Last Active</div>
                                    <div class="text-sm font-medium text-gray-900">{{ $user->updated_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Business Profile -->
                <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200/50">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">Business Profile</h3>
                            @if($user->business)
                            <div class="text-xs px-2 py-1 rounded-full
                                {{ $user->business->tier == 'premium' ? 'bg-purple-100 text-purple-700' :
                                  ($user->business->tier == 'regular' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                {{ $user->business->tier }}
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="p-4 sm:p-6">
                        @if($user->business)
                        <div class="flex flex-col sm:flex-row gap-4 sm:gap-6">
                            <!-- Logo -->
                            <div class="flex-shrink-0">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-50 rounded-lg border border-gray-200 flex items-center justify-center overflow-hidden">
                                    @if($user->business->logo_path)
                                    <img src="{{ asset('storage/' . $user->business->logo_path) }}"
                                         class="object-cover w-full h-full rounded-lg">
                                    @else
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center">
                                        <span class="text-white font-bold text-sm">B</span>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Business Details -->
                            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <div class="text-xs text-gray-500 uppercase mb-1">Business Name</div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $user->business->name }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 uppercase mb-1">Currency</div>
                                    <div class="text-sm font-medium text-gray-900">{{ $user->business->currency }}</div>
                                </div>
                                <div class="sm:col-span-2">
                                    <div class="text-xs text-gray-500 uppercase mb-1">Address</div>
                                    <div class="text-sm text-gray-600">{{ $user->business->address ?? 'Not provided' }}</div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="text-center py-6">
                            <div class="w-12 h-12 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div class="text-sm text-gray-900 font-medium">No business profile</div>
                            <div class="text-xs text-gray-500">This user hasn't created a business yet</div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Invoices -->
                @if($user->business && $user->business->invoices->count() > 0)
                <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200/50">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">Recent Invoices</h3>
                            <div class="text-xs text-gray-500">{{ $user->business->invoices->count() }} total</div>
                        </div>
                    </div>

                    <!-- Mobile View -->
                    <div class="sm:hidden divide-y divide-gray-200/50">
                        @foreach($user->business->invoices->take(3) as $invoice)
                        <a href="{{ route('invoices.show', $invoice->id) }}"
                           class="block p-4 hover:bg-gray-50/50 transition-colors duration-150">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <div class="text-sm font-semibold text-gray-900">{{ $invoice->invoice_number }}</div>
                                    <div class="text-sm font-bold text-gray-900">${{ number_format($invoice->total, 2) }}</div>
                                </div>
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        @php
                                            $statusColors = [
                                                'paid' => 'bg-green-100 text-green-700',
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'overdue' => 'bg-red-100 text-red-700',
                                                'draft' => 'bg-gray-100 text-gray-700',
                                            ];
                                            $color = $statusColors[$invoice->status] ?? 'bg-gray-100 text-gray-700';
                                        @endphp
                                        <span class="px-2 py-0.5 rounded-full {{ $color }}">
                                            {{ ucfirst($invoice->status) }}
                                        </span>
                                    </div>
                                    <div class="text-gray-500">{{ $invoice->created_at->format('M d') }}</div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>

                    <!-- Desktop View -->
                    <div class="hidden sm:block">
                        <div class="min-w-full divide-y divide-gray-200/50">
                            <div class="px-4 sm:px-6 py-3 bg-gray-50/50">
                                <div class="grid grid-cols-12 gap-4">
                                    <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Invoice #
                                    </div>
                                    <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Customer
                                    </div>
                                    <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Amount
                                    </div>
                                    <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </div>
                                    <div class="col-span-1 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date
                                    </div>
                                </div>
                            </div>

                            @foreach($user->business->invoices->take(5) as $invoice)
                            <a href="{{ route('invoices.show', $invoice->id) }}"
                               class="block hover:bg-gray-50/50 transition-colors duration-150">
                                <div class="px-4 sm:px-6 py-4">
                                    <div class="grid grid-cols-12 gap-4 items-center">
                                        <div class="col-span-4 text-sm font-medium text-gray-900">
                                            {{ $invoice->invoice_number }}
                                        </div>
                                        <div class="col-span-3 text-sm text-gray-600">
                                            {{ $invoice->customer->name ?? 'No customer' }}
                                        </div>
                                        <div class="col-span-2 text-sm font-bold text-gray-900">
                                            ${{ number_format($invoice->total, 2) }}
                                        </div>
                                        <div class="col-span-2">
                                            @php
                                                $statusColors = [
                                                    'paid' => 'bg-green-100 text-green-700',
                                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                                    'overdue' => 'bg-red-100 text-red-700',
                                                    'draft' => 'bg-gray-100 text-gray-700',
                                                ];
                                                $color = $statusColors[$invoice->status] ?? 'bg-gray-100 text-gray-700';
                                            @endphp
                                            <span class="text-xs px-2 py-1 rounded-full {{ $color }}">
                                                {{ ucfirst($invoice->status) }}
                                            </span>
                                        </div>
                                        <div class="col-span-1 text-xs text-gray-500">
                                            {{ $invoice->created_at->format('M d') }}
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

            <!-- Right Column -->
            <div class="space-y-4 sm:space-y-6">
                <!-- Subscription Plan -->
                <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200/50">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">Subscription</h3>
                    </div>

                    <div class="p-4 sm:p-6">
                        @if($user->business)
                        <!-- Current Plan -->
                        <div class="mb-6">
                            <div class="text-xs text-gray-500 uppercase mb-2">Current Plan</div>
                            <div class="flex items-center justify-between">
                                <div class="text-lg font-bold text-gray-900">{{ ucfirst($user->business->tier) }}</div>
                                <div class="text-xs px-3 py-1 rounded-full
                                    {{ $user->business->tier == 'premium' ? 'bg-purple-100 text-purple-700' :
                                      ($user->business->tier == 'regular' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                    {{ $user->business->tier }}
                                </div>
                            </div>
                        </div>

                        <!-- Usage -->
                        @php
                            $limit = $user->business->tier == 'free' ? 10 : ($user->business->tier == 'regular' ? 100 : 1000);
                            $percent = min(100, ($usage / $limit) * 100);
                            if($user->business->tier == 'premium') $percent = 5;
                        @endphp
                        <div class="mb-6">
                            <div class="flex justify-between text-sm mb-2">
                                <div class="text-gray-600">Monthly Usage</div>
                                <div class="font-bold text-gray-900">{{ $usage }} / {{ $user->business->tier == 'premium' ? '∞' : $limit }}</div>
                            </div>
                            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-400 rounded-full"
                                     style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        <!-- Change Plan -->
                        <form action="{{ route('admin.users.updatePlan', $user->id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="mb-4">
                                <label class="block text-xs text-gray-500 uppercase mb-2">Change Plan</label>
                                <select name="tier"
                                        class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                                    <option value="free" {{ $user->business->tier == 'free' ? 'selected' : '' }}>Free (10 invoices)</option>
                                    <option value="regular" {{ $user->business->tier == 'regular' ? 'selected' : '' }}>Regular (100 invoices)</option>
                                    <option value="premium" {{ $user->business->tier == 'premium' ? 'selected' : '' }}>Premium (Unlimited)</option>
                                </select>
                            </div>
                            <button type="submit"
                                    class="w-full px-4 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                                Update Plan
                            </button>
                        </form>
                        @else
                        <div class="text-center py-4">
                            <div class="text-sm text-gray-900 font-medium mb-2">No Business Profile</div>
                            <div class="text-xs text-gray-500">User needs to create a business first</div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Account Actions -->
                <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200/50">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">Account Actions</h3>
                    </div>

                    <div class="p-4 sm:p-6 space-y-3">
                        <!-- Ban/Unban -->
                        <form action="{{ route('admin.users.ban', $user->id) }}" method="POST">
                            @csrf @method('PUT')
                            @if($user->banned_at)
                            <button type="submit"
                                    class="w-full px-4 py-2.5 bg-green-50 text-green-700 border border-green-200 font-medium rounded-lg hover:bg-green-100 transition-colors">
                                Unban User
                            </button>
                            @else
                            <button type="submit" onclick="return confirm('Ban this user?');"
                                    class="w-full px-4 py-2.5 bg-red-50 text-red-700 border border-red-200 font-medium rounded-lg hover:bg-red-100 transition-colors">
                                Ban User
                            </button>
                            @endif
                        </form>

                        <!-- Delete -->
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('PERMANENTLY DELETE USER? This cannot be undone.');"
                                    class="w-full px-4 py-2.5 bg-gradient-to-r from-red-500 to-pink-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                                Delete User
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
