<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'InvoiceNova') }} - Modern Invoicing Platform</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            @keyframes float {
                0%, 100% { transform: translateY(0) rotate(0deg); }
                50% { transform: translateY(-20px) rotate(180deg); }
            }
            @keyframes pulse-glow {
                0%, 100% { opacity: 0.3; }
                50% { opacity: 0.6; }
            }
            @keyframes gradient-shift {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }
        </style>
    </head>
    <body class="h-screen w-screen overflow-hidden font-sans antialiased">
        <!-- Background Elements -->
        <div class="fixed inset-0 overflow-hidden">
            <!-- Main Gradient Background -->
            <div class="absolute inset-0" style="background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 50%, #f0f9ff 100%); background-size: 400% 400%; animation: gradient-shift 15s ease infinite;"></div>

            <!-- Floating Shapes -->
            <div class="absolute top-1/4 left-10 w-64 h-64 bg-gradient-to-br from-blue-400/10 to-cyan-300/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-1/4 right-10 w-80 h-80 bg-gradient-to-tr from-blue-500/5 to-cyan-400/5 rounded-full blur-3xl animate-pulse delay-1000"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gradient-to-r from-blue-300/3 to-cyan-200/3 rounded-full blur-3xl animate-pulse delay-500"></div>

            <!-- Grid Pattern -->
            <div class="absolute inset-0 opacity-5" style="background-image: linear-gradient(to right, #3b82f6 1px, transparent 1px), linear-gradient(to bottom, #3b82f6 1px, transparent 1px); background-size: 40px 40px;"></div>
        </div>

        <div class="relative h-screen w-screen overflow-y-auto">
            <!-- Navigation -->
            <nav class="relative z-50 px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
                <div class="max-w-7xl mx-auto">
                    <div class="flex items-center justify-between">
                        <!-- Logo -->
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center shadow-lg">
                                <span class="text-white font-bold text-lg">IN</span>
                            </div>
                            <span class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">{{ config('app.name', 'InvoiceNova') }}</span>
                        </div>

                        <!-- Auth Links -->
                        <div class="flex items-center space-x-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">
                                    Dashboard
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-red-600 transition-colors">
                                        Log Out
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">
                                    Sign In
                                </a>
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                                    Get Started
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Hero Section -->
            <section class="relative px-4 sm:px-6 lg:px-8 py-12 sm:py-20 lg:py-32">
                <div class="max-w-7xl mx-auto">
                    <div class="text-center">
                        <!-- Badge -->
                        <div class="inline-flex items-center px-4 py-2 rounded-full bg-gradient-to-r from-blue-500/10 to-cyan-400/10 border border-blue-200/50 backdrop-blur-sm mb-8">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mr-2 animate-pulse"></div>
                            <span class="text-sm font-medium text-blue-600">Modern Invoicing Platform</span>
                        </div>

                        <!-- Main Headline -->
                        <h1 class="text-4xl sm:text-5xl lg:text-7xl font-bold text-gray-900 mb-6 tracking-tight">
                            Streamline Your
                            <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-500 to-cyan-400">
                                Billing Process
                            </span>
                        </h1>

                        <!-- Subheadline -->
                        <p class="text-lg sm:text-xl lg:text-2xl text-gray-600 max-w-3xl mx-auto mb-10">
                            Create, manage, and track invoices with our futuristic platform.
                            Built for modern businesses looking to automate their billing workflow.
                        </p>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16">
                            <a href="{{ route('register') }}"
                               class="group relative w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-semibold rounded-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                                <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                                <div class="relative flex items-center justify-center gap-2">
                                    <span>Start Free Trial</span>
                                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </div>
                            </a>

                            <a href="#features"
                               class="group w-full sm:w-auto px-8 py-4 bg-white/80 backdrop-blur-sm border border-gray-200/50 text-gray-700 font-semibold rounded-xl hover:border-blue-200 hover:shadow-lg transition-all duration-300">
                                <div class="relative flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Watch Demo</span>
                                </div>
                            </a>
                        </div>


                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" class="relative px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-32">
                <div class="max-w-7xl mx-auto">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                            Features Designed for
                            <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-500 to-cyan-400">
                                Efficiency
                            </span>
                        </h2>
                        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                            Everything you need to manage your invoices in one beautiful platform
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                        <!-- Feature 1 -->
                        <div class="group relative">
                            <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-2xl blur opacity-0 group-hover:opacity-20 transition duration-300"></div>
                            <div class="relative bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 p-6 sm:p-8 hover:shadow-xl transition-all duration-300">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center mb-6">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Smart Invoices</h3>
                                <p class="text-gray-600">
                                    Create professional invoices with customizable templates and automatic numbering.
                                </p>
                            </div>
                        </div>

                        <!-- Feature 2 -->
                        <div class="group relative">
                            <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-2xl blur opacity-0 group-hover:opacity-20 transition duration-300"></div>
                            <div class="relative bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 p-6 sm:p-8 hover:shadow-xl transition-all duration-300">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center mb-6">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Secure Payments</h3>
                                <p class="text-gray-600">
                                    Multiple payment gateway integration with end-to-end encryption for transactions.
                                </p>
                            </div>
                        </div>

                        <!-- Feature 3 -->
                        <div class="group relative">
                            <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-2xl blur opacity-0 group-hover:opacity-20 transition duration-300"></div>
                            <div class="relative bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 p-6 sm:p-8 hover:shadow-xl transition-all duration-300">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center mb-6">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Analytics Dashboard</h3>
                                <p class="text-gray-600">
                                    Real-time insights with interactive charts and revenue tracking.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Stats Section -->
            <section class="relative px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
                <div class="max-w-7xl mx-auto">
                    <div class="bg-gradient-to-r from-blue-500/10 via-cyan-400/10 to-blue-500/10 backdrop-blur-sm rounded-3xl border border-blue-200/30 p-8 sm:p-12">
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                            <div class="text-center">
                                <div class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">10K+</div>
                                <div class="text-sm text-gray-600">Active Users</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">$50M+</div>
                                <div class="text-sm text-gray-600">Processed</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">99.9%</div>
                                <div class="text-sm text-gray-600">Uptime</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">4.9/5</div>
                                <div class="text-sm text-gray-600">User Rating</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="relative px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
                <div class="max-w-4xl mx-auto text-center">
                    <div class="relative">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-3xl blur opacity-20"></div>
                        <div class="relative bg-white/80 backdrop-blur-sm rounded-3xl border border-gray-200/50 p-8 sm:p-12">
                            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                                Ready to Transform Your
                                <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-500 to-cyan-400">
                                    Billing?
                                </span>
                            </h2>
                            <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                                Join thousands of businesses that trust InvoiceNova for their invoicing needs.
                            </p>
                            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                                <a href="{{ route('register') }}"
                                   class="group w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-semibold rounded-xl hover:shadow-2xl transition-all duration-300">
                                    <div class="flex items-center justify-center gap-2">
                                        <span>Start Free Trial</span>
                                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </div>
                                </a>
                                <a href="{{ route('login') }}"
                                   class="group w-full sm:w-auto px-8 py-4 bg-white/80 backdrop-blur-sm border border-gray-200/50 text-gray-700 font-semibold rounded-xl hover:border-blue-200 hover:shadow-lg transition-all duration-300">
                                    <div class="flex items-center justify-center gap-2">
                                        Sign In to Account
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="relative px-4 sm:px-6 lg:px-8 py-8 border-t border-gray-200/50">
                <div class="max-w-7xl mx-auto">
                    <div class="flex flex-col md:flex-row items-center justify-between">
                        <div class="flex items-center space-x-3 mb-4 md:mb-0">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-sm">IN</span>
                            </div>
                            <span class="text-lg font-bold text-gray-900">{{ config('app.name', 'InvoiceNova') }}</span>
                        </div>
                        <div class="text-sm text-gray-600">
                            © {{ date('Y') }} {{ config('app.name', 'InvoiceNova') }}. All rights reserved.
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Smooth scroll for anchor links -->
        <script>
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if(targetId === '#') return;
                    const targetElement = document.querySelector(targetId);
                    if(targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        </script>
    </body>
</html>
