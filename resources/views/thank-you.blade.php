@extends('layouts.app')

@section('title', __('messages.thank_you') . ' - Infraloop')

@section('content')
<!-- Thank You Section -->
<section class="py-20 bg-gradient-to-br from-brand-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto text-center">
            <!-- Success Icon -->
            <div class="mb-8">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>

            <h1 class="text-4xl sm:text-5xl font-heading font-bold text-gray-900 mb-4">
                {{ __('messages.thank_you') }}
            </h1>
            <p class="text-xl text-gray-600 mb-8">
                {{ __('messages.message_received') }}
            </p>

            <!-- What's Next Box -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8 text-left">
                <h2 class="text-2xl font-heading font-bold text-gray-900 mb-4 text-center">{{ __('messages.what_happens_next') }}</h2>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center">
                                <span class="text-brand-700 font-bold">1</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ __('messages.step1_title') }}</h3>
                            <p class="text-gray-600">{{ __('messages.step1_desc') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center">
                                <span class="text-brand-700 font-bold">2</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ __('messages.step2_title') }}</h3>
                            <p class="text-gray-600">{{ __('messages.step2_desc') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center">
                                <span class="text-brand-700 font-bold">3</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ __('messages.step3_title') }}</h3>
                            <p class="text-gray-600">{{ __('messages.step3_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Check Email Notice -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded mb-8">
                <p class="text-blue-700">
                    <strong>{{ __('messages.check_email') }}</strong> {{ __('messages.check_email_desc') }}
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="inline-block bg-brand-600 hover:bg-brand-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                    {{ __('messages.back_to_home') }}
                </a>
                <a href="{{ route('services') }}" class="inline-block bg-white hover:bg-gray-50 text-brand-700 border-2 border-brand-600 px-8 py-3 rounded-lg font-semibold transition">
                    {{ __('messages.explore_services') }}
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
