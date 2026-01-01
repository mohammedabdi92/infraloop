@extends('layouts.app')

@section('title', __('messages.get_in_touch_title') . ' - Infraloop')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-brand-700 to-brand-900 text-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl sm:text-5xl font-heading font-bold mb-4">
                {{ __('messages.get_in_touch_title') }}
            </h1>
            <p class="text-xl text-brand-100">
                {{ __('messages.get_in_touch_subtitle') }}
            </p>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <div class="prose max-w-none mb-8">
                    <h2 class="text-2xl font-heading font-bold text-gray-900 mb-4">{{ __('messages.start_project') }}</h2>
                    <p class="text-gray-700">
                        {{ __('messages.start_project_text') }}
                    </p>
                </div>

                <x-contact-form />
            </div>

            <!-- Additional Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('messages.response_time') }}</h3>
                    <p class="text-gray-600">{{ __('messages.response_time_desc') }}</p>
                </div>
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('messages.free_consultation') }}</h3>
                    <p class="text-gray-600">{{ __('messages.free_consultation_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
