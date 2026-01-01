<header class="bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 py-2">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/logo-small.png') }}" alt="Infraloop Solutions" class="h-14 w-auto">
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex md:items-center md:space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-brand-600 px-3 py-2 text-sm font-medium transition {{ request()->routeIs('home') ? 'text-brand-600' : '' }}">
                    {{ __('messages.home') }}
                </a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-brand-600 px-3 py-2 text-sm font-medium transition {{ request()->routeIs('about') ? 'text-brand-600' : '' }}">
                    {{ __('messages.about') }}
                </a>
                <a href="{{ route('services') }}" class="text-gray-700 hover:text-brand-600 px-3 py-2 text-sm font-medium transition {{ request()->routeIs('services') ? 'text-brand-600' : '' }}">
                    {{ __('messages.services') }}
                </a>
                <x-language-switcher />
                <a href="{{ route('contact') }}" class="bg-brand-600 text-white hover:bg-brand-700 px-6 py-2 rounded-lg text-sm font-medium transition shadow-sm hover:shadow-md">
                    {{ __('messages.contact') }}
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="text-gray-700 hover:text-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500 rounded-lg p-2">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95"
             class="md:hidden pb-4">
            <div class="space-y-1">
                <a href="{{ route('home') }}" class="block text-gray-700 hover:text-brand-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('home') ? 'text-brand-600 bg-brand-50' : '' }}">
                    {{ __('messages.home') }}
                </a>
                <a href="{{ route('about') }}" class="block text-gray-700 hover:text-brand-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('about') ? 'text-brand-600 bg-brand-50' : '' }}">
                    {{ __('messages.about') }}
                </a>
                <a href="{{ route('services') }}" class="block text-gray-700 hover:text-brand-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('services') ? 'text-brand-600 bg-brand-50' : '' }}">
                    {{ __('messages.services') }}
                </a>
                <a href="{{ route('contact') }}" class="block bg-brand-600 text-white hover:bg-brand-700 px-3 py-2 rounded-lg text-base font-medium text-center">
                    {{ __('messages.contact') }}
                </a>
                <div class="px-3 py-2">
                    <x-language-switcher />
                </div>
            </div>
        </div>
    </nav>
</header>
