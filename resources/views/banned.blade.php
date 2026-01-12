<x-guest-layout>
    <div class="flex flex-col items-center text-center px-4 sm:px-6 md:px-8 py-6 sm:py-8">

        <!-- Icon -->
        <div class="flex items-center justify-center w-20 h-20 sm:w-24 sm:h-24 rounded-full
                    bg-red-50 border border-red-200 mb-6">
            <span class="text-red-500 text-4xl sm:text-5xl">🚫</span>
        </div>

        <!-- Title -->
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 mb-3">
            Account Suspended
        </h1>

        <!-- Description -->
        <p class="text-sm sm:text-base text-gray-600 leading-relaxed max-w-xs sm:max-w-sm md:max-w-md mb-8">
            Your access to this platform has been restricted by the administrator.
            If you believe this action was taken in error, please contact support for clarification.
        </p>

        <!-- Divider -->
        <div class="w-full max-w-xs sm:max-w-sm md:max-w-md border-t border-gray-200 mb-6"></div>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="w-full max-w-xs sm:max-w-sm">
            @csrf
            <button
                type="submit"
                class="w-full inline-flex justify-center items-center
                       px-4 py-2.5 rounded-lg
                       text-sm sm:text-base font-semibold
                       text-red-600 border border-red-200
                       hover:bg-red-50 hover:border-red-300
                       transition-all duration-200">
                Log Out
            </button>
        </form>

    </div>
</x-guest-layout>
