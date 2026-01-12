<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">Choose Your Plan</h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8" x-data="{ billing: 'monthly' }">

        <div class="flex justify-center mb-10">
            <div class="bg-gray-200 p-1 rounded-full flex relative">
                <button @click="billing = 'monthly'"
                        :class="{ 'bg-white shadow text-gray-800': billing === 'monthly', 'text-gray-500': billing !== 'monthly' }"
                        class="px-6 py-2 rounded-full text-sm font-bold transition-all duration-300 z-10">
                    Monthly
                </button>
                <button @click="billing = 'yearly'"
                        :class="{ 'bg-white shadow text-gray-800': billing === 'yearly', 'text-gray-500': billing !== 'yearly' }"
                        class="px-6 py-2 rounded-full text-sm font-bold transition-all duration-300 z-10 flex items-center">
                    Yearly <span class="ml-2 bg-green-100 text-green-600 text-xs px-2 py-0.5 rounded-full">Save ~17%</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex flex-col">
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-gray-500 uppercase tracking-wide">Free</h3>
                    <div class="mt-4 flex items-baseline">
                        <span class="text-4xl font-extrabold text-gray-900">RM 0</span>
                        <span class="ml-1 text-xl text-gray-500">/mo</span>
                    </div>
                </div>
                <ul class="space-y-4 mb-8 flex-1">
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        10 Invoices / Month
                    </li>
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simple Template
                    </li>
                </ul>
                <button disabled class="w-full bg-gray-100 text-gray-400 font-bold py-3 rounded-xl cursor-not-allowed">
                    Current Plan
                </button>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border-2 border-blue-500 p-8 flex flex-col relative transform scale-105 z-10">
                <div class="absolute top-0 right-0 bg-blue-500 text-white text-xs font-bold px-3 py-1 rounded-bl-xl">POPULAR</div>
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-blue-600 uppercase tracking-wide">Regular</h3>
                    <div class="mt-4 flex items-baseline">
                        <span class="text-4xl font-extrabold text-gray-900" x-text="billing === 'monthly' ? 'RM 10' : 'RM 100'"></span>
                        <span class="ml-1 text-xl text-gray-500" x-text="billing === 'monthly' ? '/mo' : '/yr'"></span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1" x-show="billing === 'yearly'">Billed RM 100 yearly</p>
                </div>
                <ul class="space-y-4 mb-8 flex-1">
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        100 Invoices / Month
                    </li>
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Modern Templates
                    </li>
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Email Support
                    </li>
                </ul>

                <form action="{{ route('subscription.pay') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan" value="regular">
                    <input type="hidden" name="cycle" :value="billing">

                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-500/30">
                        Upgrade to Regular
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-purple-200 p-8 flex flex-col">
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-purple-600 uppercase tracking-wide">Premium</h3>
                    <div class="mt-4 flex items-baseline">
                        <span class="text-4xl font-extrabold text-gray-900" x-text="billing === 'monthly' ? 'RM 15' : 'RM 150'"></span>
                        <span class="ml-1 text-xl text-gray-500" x-text="billing === 'monthly' ? '/mo' : '/yr'"></span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1" x-show="billing === 'yearly'">Billed RM 150 yearly</p>
                </div>
                <ul class="space-y-4 mb-8 flex-1">
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <strong>Unlimited</strong> Invoices
                    </li>
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        All Templates + Custom
                    </li>
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Priority 24/7 Support
                    </li>
                </ul>

                <form action="{{ route('subscription.pay') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan" value="premium">
                    <input type="hidden" name="cycle" :value="billing">

                    <button class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-purple-500/30">
                        Go Premium
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
