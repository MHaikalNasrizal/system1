<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Login Method Selector -->
    <div class="mb-6">
        <div class="flex space-x-1 bg-gray-100 p-1 rounded-lg">
            <button onclick="showLoginMethod('traditional')" id="btn-traditional"
                class="flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 bg-white text-gray-900 shadow-sm">
                Traditional Login
            </button>
            <button onclick="showLoginMethod('liveness')" id="btn-liveness"
                class="flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 text-gray-600 hover:text-gray-900">
                Liveness Detection
            </button>
        </div>
    </div>

    <!-- Traditional Login Form -->
    <div id="traditional-login" class="login-method">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                    required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                    autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox"
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="ml-3">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    <!-- Liveness Detection Login -->
    <div id="liveness-login" class="login-method hidden">
        <div class="text-center mb-6">
            <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Liveness Detection Login</h3>
            <p class="text-sm text-gray-600 mb-6">Secure login with advanced facial verification</p>

            <a href="{{ route('liveness.login') }}"
                class="inline-flex items-center justify-center w-full px-6 py-3 bg-gradient-to-r from-green-600 to-blue-600 text-gray-900 font-medium rounded-lg hover:from-green-700 hover:to-blue-700 transition-all duration-200 transform hover:scale-105 shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Launch Liveness Login
            </a>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="mt-6 text-center text-sm">
        <div class="space-x-4">
            <a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-900 underline">Don't have an
                account?</a>
        </div>
    </div>

    <!-- JavaScript for Login Methods -->
    <script>
        // Login method switching
        function showLoginMethod(method) {
            console.log('showLoginMethod called with:', method);

            // Hide all login methods
            document.querySelectorAll('.login-method').forEach(el => el.classList.add('hidden'));

            // Reset button styles
            document.querySelectorAll('[id^="btn-"]').forEach(btn => {
                btn.className = 'flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 text-gray-600 hover:text-gray-900';
            });

            // Show selected method
            const targetElement = document.getElementById(method + '-login');
            if (targetElement) {
                targetElement.classList.remove('hidden');
                console.log('Showing element:', method + '-login');
            } else {
                console.error('Element not found:', method + '-login');
            }

            // Update active button
            const activeBtn = document.getElementById('btn-' + method);
            if (activeBtn) {
                activeBtn.className = 'flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 bg-white text-gray-900 shadow-sm';
                console.log('Updated button:', 'btn-' + method);
            } else {
                console.error('Button not found:', 'btn-' + method);
            }
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function () {
            showLoginMethod('traditional');
        });
    </script>

    <style>
        .login-method {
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

        .login-method.hidden {
            display: none;
        }
    </style>
</x-guest-layout>