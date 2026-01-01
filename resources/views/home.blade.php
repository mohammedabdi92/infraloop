@extends('layouts.app')

@section('title', 'Infraloop - ' . __('messages.your_partner'))

@section('content')
<!-- Hero Section with Animated Background -->
<section class="relative bg-gradient-to-br from-brand-600 via-brand-700 to-brand-900 text-white py-24 overflow-hidden">
    <!-- Animated Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.4\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <!-- Floating Elements Animation -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-72 h-72 bg-brand-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute top-40 right-10 w-72 h-72 bg-green-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-brand-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-heading font-bold mb-6 animate-fade-in-up">
                {{ __('messages.hero_title') }}
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-300 to-brand-200 animate-gradient">
                    {{ __('messages.hero_title_highlight') }}
                </span>
            </h1>
            <p class="text-xl sm:text-2xl text-brand-100 mb-8 leading-relaxed animate-fade-in-up animation-delay-200">
                {{ __('messages.hero_subtitle') }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up animation-delay-400">
                <a href="{{ route('contact') }}" class="group bg-white text-brand-700 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold text-lg transition shadow-lg hover:shadow-2xl transform hover:-translate-y-1">
                    {{ __('messages.get_started') }}
                    <span class="inline-block transition-transform group-hover:translate-x-1 ml-2">→</span>
                </a>
                <a href="{{ route('services') }}" class="group bg-brand-800 hover:bg-brand-900 text-white border-2 border-white px-8 py-4 rounded-lg font-semibold text-lg transition transform hover:-translate-y-1 hover:shadow-xl">
                    {{ __('messages.our_services') }}
                    <span class="inline-block transition-transform group-hover:translate-x-1 ml-2">→</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-white opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</section>

<!-- Stats Section - HIDDEN (uncomment when you have specific numbers) -->
<!--
<section class="py-16 bg-gradient-to-r from-gray-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="transform hover:scale-110 transition duration-300">
                <div class="text-4xl font-bold text-brand-600 mb-2" data-counter="100">0</div>
                <div class="text-gray-600">{{ __('messages.projects_completed') }}</div>
            </div>
            <div class="transform hover:scale-110 transition duration-300">
                <div class="text-4xl font-bold text-brand-600 mb-2" data-counter="50">0</div>
                <div class="text-gray-600">{{ __('messages.happy_clients') }}</div>
            </div>
            <div class="transform hover:scale-110 transition duration-300">
                <div class="text-4xl font-bold text-brand-600 mb-2" data-counter="5">0</div>
                <div class="text-gray-600">{{ __('messages.years_experience') }}</div>
            </div>
            <div class="transform hover:scale-110 transition duration-300">
                <div class="text-4xl font-bold text-brand-600 mb-2" data-counter="99">0</div>
                <div class="text-gray-600">{{ __('messages.success_rate') }}</div>
            </div>
        </div>
    </div>
</section>
-->

<!-- Services Overview with Images -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl sm:text-5xl font-heading font-bold text-gray-900 mb-4">
                {{ __('messages.what_we_offer') }}
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                {{ __('messages.what_we_offer_subtitle') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Service Card 1 -->
            <div class="group relative bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-200 animate-on-scroll overflow-hidden">
                <!-- Hover Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-br from-brand-500 to-brand-700 opacity-0 group-hover:opacity-5 transition-opacity duration-500 rounded-2xl"></div>

                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-brand-100 to-brand-200 rounded-xl flex items-center justify-center mb-6 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                        <svg class="w-8 h-8 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-gray-900 mb-4">{{ __('messages.website_development') }}</h3>
                    <p class="text-gray-600 mb-6">
                        {{ __('messages.website_development_desc') }}
                    </p>
                    <a href="{{ route('services') }}" class="inline-flex items-center text-brand-600 font-semibold group-hover:text-brand-700 transition">
                        {{ __('messages.learn_more') }}
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>

                <!-- Decorative Corner -->
                <div class="absolute top-0 right-0 w-20 h-20 bg-brand-100 rounded-bl-full opacity-50"></div>
            </div>

            <!-- Service Card 2 -->
            <div class="group relative bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-200 animate-on-scroll animation-delay-200 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-green-500 to-green-700 opacity-0 group-hover:opacity-5 transition-opacity duration-500 rounded-2xl"></div>

                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-100 to-green-200 rounded-xl flex items-center justify-center mb-6 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-gray-900 mb-4">{{ __('messages.technical_consulting') }}</h3>
                    <p class="text-gray-600 mb-6">
                        {{ __('messages.technical_consulting_desc') }}
                    </p>
                    <a href="{{ route('services') }}" class="inline-flex items-center text-green-600 font-semibold group-hover:text-green-700 transition">
                        {{ __('messages.learn_more') }}
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>

                <div class="absolute top-0 right-0 w-20 h-20 bg-green-100 rounded-bl-full opacity-50"></div>
            </div>

            <!-- Service Card 3 -->
            <div class="group relative bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-200 animate-on-scroll animation-delay-400 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-500 to-purple-700 opacity-0 group-hover:opacity-5 transition-opacity duration-500 rounded-2xl"></div>

                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-100 to-purple-200 rounded-xl flex items-center justify-center mb-6 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-gray-900 mb-4">{{ __('messages.it_support') }}</h3>
                    <p class="text-gray-600 mb-6">
                        {{ __('messages.it_support_desc') }}
                    </p>
                    <a href="{{ route('services') }}" class="inline-flex items-center text-purple-600 font-semibold group-hover:text-purple-700 transition">
                        {{ __('messages.learn_more') }}
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>

                <div class="absolute top-0 right-0 w-20 h-20 bg-purple-100 rounded-bl-full opacity-50"></div>
            </div>
        </div>

        <div class="text-center mt-12 animate-on-scroll animation-delay-600">
            <a href="{{ route('services') }}" class="inline-block bg-brand-600 hover:bg-brand-700 text-white px-8 py-4 rounded-lg font-semibold transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                {{ __('messages.view_all_services') }}
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="animate-on-scroll">
                <h2 class="text-4xl font-heading font-bold text-gray-900 mb-6">
                    {{ __('messages.why_choose_us') }}
                </h2>
                <p class="text-lg text-gray-600 mb-8">
                    {{ __('messages.why_choose_subtitle') }}
                </p>

                <div class="space-y-6">
                    <div class="flex items-start group">
                        <div class="flex-shrink-0 w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center group-hover:bg-brand-600 transition-colors duration-300">
                            <svg class="w-6 h-6 text-brand-600 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('messages.expert_team') }}</h3>
                            <p class="text-gray-600">{{ __('messages.expert_team_desc') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start group">
                        <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-600 transition-colors duration-300">
                            <svg class="w-6 h-6 text-green-600 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('messages.modern_technology') }}</h3>
                            <p class="text-gray-600">{{ __('messages.modern_technology_desc') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start group">
                        <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-600 transition-colors duration-300">
                            <svg class="w-6 h-6 text-purple-600 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('messages.support_247') }}</h3>
                            <p class="text-gray-600">{{ __('messages.support_247_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="animate-on-scroll animation-delay-200">
                <div class="bg-gradient-to-br from-brand-500 to-brand-700 rounded-2xl p-8 shadow-2xl transform hover:scale-105 transition-transform duration-500">
                    <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                        <div class="text-white">
                            <div class="text-5xl font-bold mb-2">150+</div>
                            <div class="text-brand-100 mb-6">{{ __('messages.successful_projects') }}</div>

                            <div class="h-2 bg-white/20 rounded-full overflow-hidden mb-4">
                                <div class="h-full bg-gradient-to-r from-green-400 to-brand-200 rounded-full animate-progress" style="width: 95%"></div>
                            </div>

                            <p class="text-brand-50">95% {{ __('messages.client_satisfaction') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-brand-600 via-brand-700 to-brand-900 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.4\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl mx-auto text-center animate-on-scroll">
            <h2 class="text-4xl sm:text-5xl font-heading font-bold mb-6">
                {{ __('messages.ready_to_start') }}
            </h2>
            <p class="text-xl text-brand-100 mb-8">
                {{ __('messages.ready_to_start_subtitle') }}
            </p>
            <a href="{{ route('contact') }}" class="inline-block bg-white text-brand-700 hover:bg-gray-100 px-10 py-5 rounded-lg font-semibold text-lg transition shadow-2xl hover:shadow-3xl transform hover:-translate-y-1 hover:scale-105">
                {{ __('messages.contact_today') }}
            </a>
        </div>
    </div>
</section>

<!-- Add Custom Animations -->
<style>
@keyframes blob {
    0% { transform: translate(0px, 0px) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
    100% { transform: translate(0px, 0px) scale(1); }
}

@keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes progress {
    0% { width: 0%; }
    100% { width: 95%; }
}

@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-blob {
    animation: blob 7s infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}

.animate-gradient {
    background-size: 200% 200%;
    animation: gradient 3s ease infinite;
}

.animate-fade-in-up {
    animation: fade-in-up 1s ease-out;
}

.animation-delay-200 {
    animation-delay: 0.2s;
}

.animation-delay-400 {
    animation-delay: 0.4s;
}

.animation-delay-600 {
    animation-delay: 0.6s;
}

.animate-progress {
    animation: progress 2s ease-out;
}

/* Scroll animations */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.8s ease-out;
}

.animate-on-scroll.animated {
    opacity: 1;
    transform: translateY(0);
}
</style>

@endsection
