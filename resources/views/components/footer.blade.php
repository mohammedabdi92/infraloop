<footer class="bg-gray-900 text-white mt-auto">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Company Info -->
            <div>
                <h3 class="text-xl font-heading font-bold mb-4 bg-gradient-to-r from-brand-400 to-brand-600 bg-clip-text text-transparent">
                    Infraloop
                </h3>
                <p class="text-gray-400 text-sm mb-4">
                    {{ __('messages.company_description') }}
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-4">{{ __('messages.quick_links') }}</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-400 hover:text-brand-400 text-sm transition">{{ __('messages.home') }}</a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="text-gray-400 hover:text-brand-400 text-sm transition">{{ __('messages.about') }}</a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}" class="text-gray-400 hover:text-brand-400 text-sm transition">{{ __('messages.services') }}</a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="text-gray-400 hover:text-brand-400 text-sm transition">{{ __('messages.contact') }}</a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-4">{{ __('messages.get_in_touch_footer') }}</h4>
                <p class="text-gray-400 text-sm mb-2">
                    {{ __('messages.get_in_touch_footer_desc') }}
                </p>
                <a href="{{ route('contact') }}" class="inline-block bg-brand-600 hover:bg-brand-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition mt-2">
                    {{ __('messages.contact_today') }}
                </a>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-gray-800 mt-8 pt-8 text-center">
            <p class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} Infraloop. {{ __('messages.all_rights_reserved') }}
            </p>
        </div>
    </div>
</footer>
