@extends('layouts.app')

@section('title', __('messages.our_services_title') . ' - Infraloop')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-brand-700 to-brand-900 text-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl sm:text-5xl font-heading font-bold mb-4">
                {{ __('messages.our_services_title') }}
            </h1>
            <p class="text-xl text-brand-100">
                {{ __('messages.our_services_subtitle') }}
            </p>
        </div>
    </div>
</section>

<!-- Services -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto space-y-12">
            <!-- Service 1 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                <div class="md:flex">
                    <div class="md:w-1/3 bg-gradient-to-br from-brand-500 to-brand-700 p-8 flex items-center justify-center">
                        <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="md:w-2/3 p-8">
                        <h2 class="text-2xl font-heading font-bold text-gray-900 mb-4">{{ __('messages.website_development') }}</h2>
                        <p class="text-gray-700 mb-4">
                            {{ __('messages.website_development_desc') }}
                        </p>
                        <ul class="space-y-2 text-gray-700">
                            @foreach(__('messages.website_dev_features') as $feature)
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-brand-600 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $feature }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                <div class="md:flex">
                    <div class="md:w-1/3 bg-gradient-to-br from-brand-500 to-brand-700 p-8 flex items-center justify-center">
                        <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="md:w-2/3 p-8">
                        <h2 class="text-2xl font-heading font-bold text-gray-900 mb-4">{{ __('messages.technical_consulting') }}</h2>
                        <p class="text-gray-700 mb-4">
                            {{ __('messages.technical_consulting_desc') }}
                        </p>
                        <ul class="space-y-2 text-gray-700">
                            @foreach(__('messages.consulting_features') as $feature)
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-brand-600 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $feature }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                <div class="md:flex">
                    <div class="md:w-1/3 bg-gradient-to-br from-brand-500 to-brand-700 p-8 flex items-center justify-center">
                        <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div class="md:w-2/3 p-8">
                        <h2 class="text-2xl font-heading font-bold text-gray-900 mb-4">{{ __('messages.it_support') }}</h2>
                        <p class="text-gray-700 mb-4">
                            {{ __('messages.it_support_desc') }}
                        </p>
                        <ul class="space-y-2 text-gray-700">
                            @foreach(__('messages.support_features') as $feature)
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-brand-600 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $feature }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-brand-600 to-brand-800 text-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl font-heading font-bold mb-4">
                {{ __('messages.interested_in_services') }}
            </h2>
            <p class="text-xl text-brand-100 mb-8">
                {{ __('messages.interested_subtitle') }}
            </p>
            <a href="{{ route('contact') }}" class="inline-block bg-white text-brand-700 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold text-lg transition shadow-lg hover:shadow-xl">
                {{ __('messages.request_quote') }}
            </a>
        </div>
    </div>
</section>
@endsection
