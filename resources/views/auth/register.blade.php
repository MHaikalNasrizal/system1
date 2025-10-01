<x-guest-layout>
    <!-- Registration Method Selector -->
    <div class="mb-6">
        <div class="flex space-x-1 bg-gray-100 p-1 rounded-lg">
            <button onclick="showRegisterMethod('traditional')" id="btn-traditional"
                class="flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 bg-white text-gray-900 shadow-sm">
                Traditional Registration
            </button>
            <button onclick="showRegisterMethod('liveness')" id="btn-liveness"
                class="flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 text-gray-600 hover:text-gray-900">
                Liveness Registration
            </button>
        </div>
    </div>

    <!-- Traditional Registration Form -->
    <div id="traditional-register" class="register-method">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                    autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div class="mt-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                    required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                    autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                    name="password_confirmation" required autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-primary-button class="ml-4">
                    {{ __('Register') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    <!-- Liveness Detection Registration -->
    <div id="liveness-register" class="register-method hidden">
        <div class="text-center mb-6">
            <div class="mx-auto w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Liveness Registration</h3>
            <p class="text-sm text-gray-600 mb-6">Register with advanced facial verification</p>

            <a href="{{ route('liveness.register') }}"
                class="inline-flex items-center justify-center w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-green-600 text-gray-900 font-medium rounded-lg hover:from-blue-700 hover:to-green-700 transition-all duration-200 transform hover:scale-105 shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Launch Liveness Registration
            </a>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="mt-6 text-center text-sm">
        <div class="space-x-4">
            <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 underline">Already have an
                account?</a>
        </div>

        <!-- JavaScript for Registration Methods -->
        <script>
            // Registration method switching
            function showRegisterMethod(method) {
                console.log('showRegisterMethod called with:', method);

                // Hide all registration methods
                document.querySelectorAll('.register-method').forEach(el => el.classList.add('hidden'));

                // Reset button styles
                document.querySelectorAll('[id^="btn-"]').forEach(btn => {
                    btn.className = 'flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 text-gray-600 hover:text-gray-900';
                });

                // Show selected method
                const targetElement = document.getElementById(method + '-register');
                if (targetElement) {
                    targetElement.classList.remove('hidden');
                    console.log('Showing element:', method + '-register');
                } else {
                    console.error('Element not found:', method + '-register');
                }

                // Update active button
                const activeBtn = document.getElementById('btn-' + method);
                if (activeBtn) {
                    activeBtn.className = 'flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 bg-white text-gray-900 shadow-sm';
                    console.log('Updated button:', 'btn-' + method);
                } else {
                    console.error('Button not found:', 'btn-' + method);
                }
            }            // Initialize on load
            document.addEventListener('DOMContentLoaded', function () {
                showRegisterMethod('traditional');
            });
        </script>

        <style>
            .register-method {
                transition: opacity 0.3s ease-in-out;
            }

            /* Ensure buttons are visible */
            button[id^="btn-"] {
                display: flex !important;
                align-items: center;
                justify-content: center;
                min-height: 40px;
                border: 1px solid #e5e7eb;
            }

            .register-method.hidden {
                display: none;
            }
        </style>
</x-guest-layout>