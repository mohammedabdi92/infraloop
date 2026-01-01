@extends('layouts.app')

@section('title', __('messages.about_title') . ' - ' . __('messages.our_story') . ' & ' . __('messages.our_mission'))

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-brand-700 to-brand-900 text-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl sm:text-5xl font-heading font-bold mb-4">
                {{ __('messages.about_title') }}
            </h1>
            <p class="text-xl text-brand-100">
                {{ __('messages.about_subtitle') }}
            </p>
        </div>
    </div>
</section>

<!-- Company Story -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="prose prose-lg max-w-none">
                <h2 class="text-3xl font-heading font-bold text-gray-900 mb-6">{{ __('messages.our_story') }}</h2>
                <p class="text-gray-700 text-lg mb-6">
                    {{ __('messages.our_story_text1') }}
                </p>
                <p class="text-gray-700 text-lg mb-6">
                    {{ __('messages.our_story_text2') }}
                </p>

                <h2 class="text-3xl font-heading font-bold text-gray-900 mb-6 mt-12">{{ __('messages.our_mission') }}</h2>
                <p class="text-gray-700 text-lg mb-6">
                    {{ __('messages.our_mission_text') }}
                </p>
                <ul class="list-disc list-inside text-gray-700 text-lg space-y-2 mb-6">
                    <li>{{ __('messages.mission_point1') }}</li>
                    <li>{{ __('messages.mission_point2') }}</li>
                    <li>{{ __('messages.mission_point3') }}</li>
                    <li>{{ __('messages.mission_point4') }}</li>
                </ul>

                <h2 class="text-3xl font-heading font-bold text-gray-900 mb-6 mt-12">{{ __('messages.why_choose_infraloop') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <div class="bg-brand-50 rounded-lg p-6 border border-brand-200">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('messages.expert_team_title') }}</h3>
                        <p class="text-gray-700">{{ __('messages.expert_team_about') }}</p>
                    </div>
                    <div class="bg-brand-50 rounded-lg p-6 border border-brand-200">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('messages.modern_tech_title') }}</h3>
                        <p class="text-gray-700">{{ __('messages.modern_tech_about') }}</p>
                    </div>
                    <div class="bg-brand-50 rounded-lg p-6 border border-brand-200">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('messages.client_focused') }}</h3>
                        <p class="text-gray-700">{{ __('messages.client_focused_desc') }}</p>
                    </div>
                    <div class="bg-brand-50 rounded-lg p-6 border border-brand-200">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('messages.reliable_support') }}</h3>
                        <p class="text-gray-700">{{ __('messages.reliable_support_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl font-heading font-bold text-gray-900 mb-4">
                {{ __('messages.lets_work_together') }}
            </h2>
            <p class="text-xl text-gray-600 mb-8">
                {{ __('messages.lets_work_subtitle') }}
            </p>
            <a href="{{ route('contact') }}" class="inline-block bg-brand-600 hover:bg-brand-700 text-white px-8 py-4 rounded-lg font-semibold text-lg transition">
                {{ __('messages.get_in_touch') }}
            </a>
        </div>
    </div>
</section>
@endsection
