<x-guest-layout>
    <div class="min-h-screen w-screen flex flex-col justify-center items-center px-3 sm:px-4 md:px-6 py-4 sm:py-6 relative overflow-hidden"
         style="background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%)">

        <!-- Background Pattern (Desktop only) -->
        <div class="absolute inset-0 overflow-hidden mobile-pattern">
            <div class="absolute -top-20 -left-20 w-80 h-80 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
            <div class="absolute -top-20 -right-20 w-80 h-80 bg-cyan-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
            <div class="absolute -bottom-20 left-1/4 w-80 h-80 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        </div>

        <!-- Setup Card -->
        <div class="relative z-10 w-full max-w-xs sm:max-w-sm md:max-w-md">
            <div class="bg-white/95 backdrop-blur-sm rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl border border-gray-200/50 overflow-hidden">
                <!-- Card Header -->
                <div class="p-4 sm:p-6 border-b border-gray-200/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg sm:text-xl font-bold text-gray-900">Setup Your Business</h2>
                            <p class="mt-1 text-xs sm:text-sm text-gray-600">Let's get started with a few details</p>
                        </div>
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Card Content -->
                <div class="p-4 sm:p-6">
                    <form action="{{ route('business.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <!-- Business Name -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Business Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" required autofocus
                                   class="w-full px-3 sm:px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm sm:text-base"
                                   placeholder="e.g. Acme Corp">
                            @error('name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Currency -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Currency <span class="text-red-500">*</span>
                            </label>
                            <select name="currency" required
                                    class="w-full px-3 sm:px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm sm:text-base">
                                <option value="RM">MYR - Malaysian Ringgit (RM)</option>
                                <option value="$">USD - US Dollar ($)</option>
                                <option value="€">EUR - Euro (€)</option>
                                <option value="£">GBP - British Pound (£)</option>
                                <option value="Rp">IDR - Indonesian Rupiah (Rp)</option>
                            </select>
                            @error('currency')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Phone Number
                            </label>
                            <input type="text" name="phone"
                                   class="w-full px-3 sm:px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm sm:text-base"
                                   placeholder="+60 12 345 6789">
                            @error('phone')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Business Address -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Business Address
                            </label>
                            <textarea name="address" rows="2"
                                      class="w-full px-3 sm:px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm sm:text-base resize-none"
                                      placeholder="123 Main Street, City, State ZIP"></textarea>
                            @error('address')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Logo Upload -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Business Logo (Optional)
                            </label>
                            <div class="relative">
                                <input type="file" id="logo-upload" name="logo" accept="image/*" class="hidden">
                                <label for="logo-upload"
                                       class="flex flex-col items-center justify-center w-full h-28 sm:h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors duration-200">
                                    <div class="flex flex-col items-center justify-center pt-4 pb-5 sm:pt-5 sm:pb-6">
                                        <svg class="w-6 h-6 sm:w-8 sm:h-8 mb-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="mb-1 text-xs sm:text-sm text-gray-500">Click to upload</p>
                                        <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
                                    </div>
                                </label>
                                <div id="logo-preview" class="hidden absolute inset-0 bg-white/95 flex items-center justify-center rounded-xl border border-gray-300">
                                    <div class="relative">
                                        <img id="preview-image" class="max-h-20 sm:max-h-24 max-w-full object-contain" alt="Preview">
                                        <button type="button" onclick="clearLogo()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">
                                            ×
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @error('logo')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button type="submit"
                                    class="w-full py-3 px-4 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200 flex items-center justify-center text-sm sm:text-base">
                                <span>Complete Setup & Start Invoicing</span>
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Additional Info -->
                        <div class="text-center pt-2">
                            <p class="text-xs text-gray-500">
                                You can update these settings later from your dashboard.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Back Link -->
            <div class="mt-4 text-center">
                <a href="{{ route('login') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to login
                </a>
            </div>
        </div>
    </div>

    <script>
        // Logo preview functionality
        const logoInput = document.getElementById('logo-upload');
        const previewContainer = document.getElementById('logo-preview');
        const previewImage = document.getElementById('preview-image');

        if (logoInput) {
            logoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file size (2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('File size must be less than 2MB');
                        this.value = '';
                        return;
                    }

                    // Validate file type
                    const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                    if (!validTypes.includes(file.type)) {
                        alert('Only JPG and PNG files are allowed');
                        this.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(event) {
                        previewImage.src = event.target.result;
                        previewContainer.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        function clearLogo() {
            logoInput.value = '';
            previewContainer.classList.add('hidden');
            previewImage.src = '';
        }
    </script>
</x-guest-layout>
