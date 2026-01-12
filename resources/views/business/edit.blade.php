<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Business Settings
                    </h1>
                </div>
                <div class="text-sm text-gray-600">
                    Manage your business profile and preferences
                </div>
            </div>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Plan Card -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 sm:gap-6">
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            @php
                                $planColors = [
                                    'premium' => ['bg' => 'bg-gradient-to-r from-purple-500 to-pink-500', 'text' => 'text-purple-800', 'bg-light' => 'bg-purple-100'],
                                    'regular' => ['bg' => 'bg-gradient-to-r from-blue-500 to-cyan-400', 'text' => 'text-blue-800', 'bg-light' => 'bg-blue-100'],
                                    'free' => ['bg' => 'bg-gradient-to-r from-gray-400 to-gray-300', 'text' => 'text-gray-800', 'bg-light' => 'bg-gray-100'],
                                ];
                                $plan = $planColors[$business->tier] ?? $planColors['free'];
                            @endphp
                            <div class="{{ $plan['bg'] }} w-12 h-12 rounded-xl flex items-center justify-center shadow-sm">
                                @if($business->tier == 'premium')
                                    <span class="text-white font-bold text-sm">★</span>
                                @elseif($business->tier == 'regular')
                                    <span class="text-white font-bold text-sm">✓</span>
                                @else
                                    <span class="text-white font-bold text-sm">●</span>
                                @endif
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ ucfirst($business->tier) }} Plan</h3>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-sm font-medium {{ $plan['text'] }} px-2.5 py-0.5 {{ $plan['bg-light'] }} rounded-full">
                                        {{ strtoupper($business->tier) }}
                                    </span>
                                    <span class="text-sm text-gray-500">
                                        @php
                                            $limit = $business->tier == 'free' ? 10 : ($business->tier == 'regular' ? 100 : 'Unlimited');
                                        @endphp
                                        {{ $usage }} / {{ $limit }} invoices
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Monthly usage</span>
                                <span class="font-medium text-gray-900">{{ $usage }} / {{ $limit }}</span>
                            </div>
                            @php
                                $percent = $business->tier == 'premium' ? 0 : min(100, ($usage / $limit) * 100);
                                $barColor = $percent >= 90 ? 'bg-gradient-to-r from-red-500 to-red-600' :
                                           ($percent >= 70 ? 'bg-gradient-to-r from-amber-500 to-yellow-500' :
                                           'bg-gradient-to-r from-blue-500 to-cyan-400');
                            @endphp
                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                <div class="{{ $barColor }} h-2.5 rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Upgrade Buttons -->
                    @if($business->tier != 'premium')
                        <div class="flex flex-col sm:flex-row lg:flex-col gap-3">
                            @if($business->tier == 'free')
                                <button class="px-4 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-md transition-all duration-200">
                                    Upgrade to Regular
                                </button>
                            @endif
                            <button class="px-4 py-2.5 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium rounded-lg hover:shadow-md transition-all duration-200">
                                Upgrade to Premium
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Business Information Form -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 shadow-sm overflow-hidden">
            <!-- Form Header -->
            <div class="p-4 sm:p-6 border-b border-gray-200/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="space-y-1">
                        <h3 class="text-lg font-semibold text-gray-900">Business Information</h3>
                        <p class="text-sm text-gray-600">Update your business details and branding</p>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <form action="{{ route('business.update') }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-6">
                @csrf
                @method('PUT')

                <!-- Basic Details -->
                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        <!-- Business Name -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                Business Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $business->name) }}" required
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                   placeholder="Enter business name">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                Phone Number
                            </label>
                            <input type="text" name="phone" value="{{ old('phone', $business->phone) }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                   placeholder="+1 (555) 123-4567">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                Business Address
                            </label>
                            <textarea name="address" rows="3"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                      placeholder="123 Business St, City, State ZIP">{{ old('address', $business->address) }}</textarea>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Currency -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                Currency <span class="text-red-500">*</span>
                            </label>
                            <select name="currency" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                                <option value="USD" {{ $business->currency == 'USD' ? 'selected' : '' }}>USD - US Dollar ($)</option>
                                <option value="EUR" {{ $business->currency == 'EUR' ? 'selected' : '' }}>EUR - Euro (€)</option>
                                <option value="GBP" {{ $business->currency == 'GBP' ? 'selected' : '' }}>GBP - British Pound (£)</option>
                                <option value="RM" {{ $business->currency == 'RM' ? 'selected' : '' }}>MYR - Malaysian Ringgit (RM)</option>
                                <option value="CAD" {{ $business->currency == 'CAD' ? 'selected' : '' }}>CAD - Canadian Dollar ($)</option>
                                <option value="AUD" {{ $business->currency == 'AUD' ? 'selected' : '' }}>AUD - Australian Dollar ($)</option>
                                <option value="INR" {{ $business->currency == 'INR' ? 'selected' : '' }}>INR - Indian Rupee (₹)</option>
                            </select>
                            @error('currency')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Logo -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                Business Logo
                            </label>
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                @if($business->logo_path)
                                    <div class="relative group">
                                        <img src="{{ asset('storage/' . $business->logo_path) }}"
                                             alt="Current Logo"
                                             class="w-16 h-16 object-contain border border-gray-300 rounded-lg p-1">
                                        <div class="absolute inset-0 bg-black/50 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center">
                                            <span class="text-white text-xs font-medium">Current</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-lg flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <input type="file" name="logo" accept="image/*"
                                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
                                    <p class="mt-1 text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                    @error('logo')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Invoice Design Section -->
                <div class="pt-6 mt-6 border-t border-gray-200/50">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                        <div class="space-y-1">
                            <h4 class="text-md font-medium text-gray-900">Invoice Design</h4>
                            <p class="text-sm text-gray-600">Choose your invoice template style</p>
                        </div>
                        @if($business->tier === 'free')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                </svg>
                                Upgrade to Unlock
                            </span>
                        @endif
                    </div>

                    @if($business->tier === 'free')
                        <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-lg p-4 mb-4">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-5 h-5 text-amber-500 mt-0.5">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-amber-800">Customization Locked</h3>
                                    <p class="mt-1 text-sm text-amber-700">Upgrade to Regular or Premium plan to unlock additional invoice designs.</p>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="template_style" value="simple">
                    @endif

                    <!-- Template Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                        <!-- Simple Template -->
                        <label class="relative group">
                            <input type="radio" name="template_style" value="simple"
                                   {{ $business->tier === 'free' ? 'checked disabled' : ($business->template_style == 'simple' ? 'checked' : '') }}
                                   class="sr-only peer">
                            <div class="border-2 rounded-xl p-4 cursor-pointer transition-all duration-200
                                       peer-checked:border-blue-500 peer-checked:bg-blue-50/50
                                       {{ $business->tier === 'free' ? 'border-gray-200 bg-gray-50' : 'border-gray-200 hover:border-gray-300 hover:shadow-sm' }}">
                                <div class="flex items-center justify-between mb-3">
                                    <h5 class="font-medium text-gray-900">Simple</h5>
                                    @if($business->template_style == 'simple')
                                        <div class="w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center">
                                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 12 12">
                                                <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="bg-white border border-gray-200 rounded-lg p-3 mb-3 h-24 flex items-center justify-center">
                                    <div class="space-y-2">
                                        <div class="h-1.5 bg-gray-300 rounded w-16"></div>
                                        <div class="h-1 bg-gray-200 rounded w-12"></div>
                                        <div class="h-1 bg-gray-200 rounded w-10"></div>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-600">Clean minimalist design</p>
                                <div class="mt-2">
                                    <span class="inline-flex items-center text-xs font-medium text-green-600">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                        Available
                                    </span>
                                </div>
                            </div>
                        </label>

                        <!-- Modern Template -->
                        <label class="relative group">
                            <input type="radio" name="template_style" value="modern"
                                   {{ $business->tier === 'free' ? 'disabled' : ($business->template_style == 'modern' ? 'checked' : '') }}
                                   class="sr-only peer">
                            <div class="border-2 rounded-xl p-4 transition-all duration-200
                                       {{ $business->tier === 'free' ? 'border-gray-200 bg-gray-50 opacity-50 cursor-not-allowed' : 'border-gray-200 hover:border-gray-300 hover:shadow-sm cursor-pointer' }}
                                       peer-checked:border-blue-500 peer-checked:bg-blue-50/50">
                                <div class="flex items-center justify-between mb-3">
                                    <h5 class="font-medium text-gray-900">Modern</h5>
                                    @if($business->tier !== 'free' && $business->template_style == 'modern')
                                        <div class="w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center">
                                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 12 12">
                                                <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-3 h-24">
                                    <div class="bg-gradient-to-r from-blue-500 to-cyan-400 h-8"></div>
                                    <div class="p-3">
                                        <div class="h-1 bg-gray-200 rounded w-14 mb-1.5"></div>
                                        <div class="h-1 bg-gray-200 rounded w-12"></div>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-600">Modern with gradient header</p>
                                <div class="mt-2">
                                    @if($business->tier === 'free')
                                        <span class="inline-flex items-center text-xs font-medium text-red-600">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                            </svg>
                                            Upgrade Required
                                        </span>
                                    @else
                                        <span class="inline-flex items-center text-xs font-medium text-green-600">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                            Available
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </label>

                        <!-- Classic Template -->
                        <label class="relative group">
                            <input type="radio" name="template_style" value="classic"
                                   {{ $business->tier === 'free' ? 'disabled' : ($business->template_style == 'classic' ? 'checked' : '') }}
                                   class="sr-only peer">
                            <div class="border-2 rounded-xl p-4 transition-all duration-200
                                       {{ $business->tier === 'free' ? 'border-gray-200 bg-gray-50 opacity-50 cursor-not-allowed' : 'border-gray-200 hover:border-gray-300 hover:shadow-sm cursor-pointer' }}
                                       peer-checked:border-blue-500 peer-checked:bg-blue-50/50">
                                <div class="flex items-center justify-between mb-3">
                                    <h5 class="font-medium text-gray-900">Classic</h5>
                                    @if($business->tier !== 'free' && $business->template_style == 'classic')
                                        <div class="w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center">
                                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 12 12">
                                                <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-3 h-24">
                                    <div class="bg-gradient-to-r from-gray-900 to-gray-800 h-8"></div>
                                    <div class="p-3">
                                        <div class="h-1 bg-gray-200 rounded w-14 mb-1.5"></div>
                                        <div class="h-1 bg-gray-200 rounded w-12"></div>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-600">Classic Template</p>
                                <div class="mt-2">
                                    @if($business->tier === 'free')
                                        <span class="inline-flex items-center text-xs font-medium text-red-600">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                            </svg>
                                            Upgrade Required
                                        </span>
                                    @else
                                        <span class="inline-flex items-center text-xs font-medium text-green-600">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                            Available
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </label>

                        <!-- Premium Template -->
                        <label class="relative group">
                            <input type="radio" name="template_style" value="premium"
                                   {{ $business->tier === 'free' ? 'disabled' : ($business->template_style == 'premium' ? 'checked' : '') }}
                                   class="sr-only peer">
                            <div class="border-2 rounded-xl p-4 transition-all duration-200
                                       {{ $business->tier === 'free' ? 'border-gray-200 bg-gray-50 opacity-50 cursor-not-allowed' : 'border-gray-200 hover:border-gray-300 hover:shadow-sm cursor-pointer' }}
                                       peer-checked:border-blue-500 peer-checked:bg-blue-50/50">
                                <div class="flex items-center justify-between mb-3">
                                    <h5 class="font-medium text-gray-900">Premium</h5>
                                    @if($business->tier !== 'free' && $business->template_style == 'premium')
                                        <div class="w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center">
                                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 12 12">
                                                <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-3 h-24">
                                    <div class="bg-gradient-to-r from-gray-500 to-gray-200 h-8"></div>
                                    <div class="p-3">
                                        <div class="h-1 bg-gray-200 rounded w-14 mb-1.5"></div>
                                        <div class="h-1 bg-gray-200 rounded w-12"></div>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-600">Exclusive Premium Template</p>
                                <div class="mt-2">
                                    @if($business->tier === 'free')
                                        <span class="inline-flex items-center text-xs font-medium text-red-600">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                            </svg>
                                            Upgrade Required
                                        </span>
                                    @else
                                        <span class="inline-flex items-center text-xs font-medium text-green-600">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                            Available
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </label>

                        <!-- Coming Soon Template -->
                        <div class="border-2 border-gray-200 rounded-xl p-4 opacity-50">
                            <div class="flex items-center justify-between mb-3">
                                <h5 class="font-medium text-gray-900">Coming Soon</h5>
                            </div>
                            <div class="bg-white border border-gray-200 rounded-lg p-3 mb-3 h-24 flex items-center justify-center">
                                <span class="text-gray-400 text-xs">Coming Soon</span>
                            </div>
                            <div class="mt-2">
                                <span class="inline-flex items-center text-xs font-medium text-gray-500">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    Coming Soon
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 mt-6 border-t border-gray-200/50">
                    <a href="{{ route('dashboard') }}"
                       class="w-full sm:w-auto px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-colors duration-200 text-center">
                        Cancel
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-md transition-all duration-200">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Plan Comparison -->
        @if($business->tier != 'premium')
            <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 shadow-sm overflow-hidden">
                <div class="p-4 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Compare Plans</h3>
                    <div class="overflow-x-auto -mx-4 sm:-mx-6 px-4 sm:px-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-50/50">
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Feature</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Free</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Regular</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Premium</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">Monthly Invoices</td>
                                    <td class="px-4 py-3 text-sm text-center text-gray-600">10</td>
                                    <td class="px-4 py-3 text-sm text-center text-gray-600">100</td>
                                    <td class="px-4 py-3 text-sm text-center text-gray-600">Unlimited</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">Custom Templates</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-red-100 text-red-600 text-xs">✗</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-100 text-green-600 text-xs">✓</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-100 text-green-600 text-xs">✓</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">Priority Support</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-red-100 text-red-600 text-xs">✗</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-red-100 text-red-600 text-xs">✗</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-100 text-green-600 text-xs">✓</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
