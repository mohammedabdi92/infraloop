<div class="bg-white rounded-lg shadow-lg p-8">
    <h3 class="text-2xl font-heading font-bold text-gray-900 mb-6">{{ __('messages.send_us_message') }}</h3>

    @if(session('success'))
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded">
        <p class="text-green-700">{{ session('success') }}</p>
    </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                {{ __('messages.name') }} <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-transparent transition @error('name') border-red-500 @enderror"
                placeholder="John Doe"
                required
            >
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                {{ __('messages.email') }} <span class="text-red-500">*</span>
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                placeholder="john@example.com"
                required
            >
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Phone -->
        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                {{ __('messages.phone') }} <span class="text-red-500">*</span>
            </label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-transparent transition @error('phone') border-red-500 @enderror"
                placeholder="+1 (555) 123-4567"
                required
            >
            @error('phone')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Service Interest (Optional) -->
        <div>
            <label for="service_interest" class="block text-sm font-medium text-gray-700 mb-2">
                {{ __('messages.service_interest') }}
            </label>
            <select
                id="service_interest"
                name="service_interest"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-transparent transition"
            >
                <option value="">{{ __('messages.select_service') }}</option>
                <option value="website" {{ old('service_interest') == 'website' ? 'selected' : '' }}>{{ __('messages.website_development') }}</option>
                <option value="consulting" {{ old('service_interest') == 'consulting' ? 'selected' : '' }}>{{ __('messages.technical_consulting') }}</option>
                <option value="support" {{ old('service_interest') == 'support' ? 'selected' : '' }}>{{ __('messages.it_support') }}</option>
                <option value="other" {{ old('service_interest') == 'other' ? 'selected' : '' }}>{{ __('messages.other') }}</option>
            </select>
        </div>

        <!-- Message (Optional) -->
        <div>
            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                {{ __('messages.message') }}
            </label>
            <textarea
                id="message"
                name="message"
                rows="4"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-transparent transition @error('message') border-red-500 @enderror"
                placeholder="{{ __('messages.message') }}..."
            >{{ old('message') }}</textarea>
            @error('message')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-sm text-gray-500">{{ __('messages.optional') }} - {{ __('messages.max_characters') }}</p>
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            class="w-full bg-brand-600 hover:bg-brand-700 text-white font-medium py-3 px-6 rounded-lg transition shadow-md hover:shadow-lg"
        >
            {{ __('messages.send_message') }}
        </button>
    </form>
</div>
