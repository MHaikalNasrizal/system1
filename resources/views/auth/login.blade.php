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
            <button onclick="showLoginMethod('facial')" id="btn-facial"
                class="flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 text-gray-600 hover:text-gray-900">
                Facial Recognition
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
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                    autofocus autocomplete="username" />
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

    <!-- Facial Recognition Login -->
    <div id="facial-login" class="login-method hidden">
        <div class="text-center mb-4">
            <div class="mx-auto w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Facial Recognition Login</h3>
            <p class="text-sm text-gray-600">Enter your email and use your face to login securely</p>
        </div>

        <form id="facial-login-form">
            @csrf
            <!-- Email for Facial Login -->
            <div>
                <x-input-label for="facial_email" :value="__('Email')" />
                <x-text-input id="facial_email" class="block mt-1 w-full" type="email" name="email" required />
                <x-input-error :messages="[]" id="facial_email_error" class="mt-2" />
            </div>

            <!-- Camera Section -->
            <div class="mt-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div id="facial-camera-container" class="hidden">
                        <div class="text-center mb-4">
                            <h4 class="font-medium text-gray-900 mb-2">Position your face in the camera</h4>
                            <p class="text-sm text-gray-600">Make sure your face is clearly visible and well-lit</p>
                        </div>
                        
                        <div class="relative bg-black rounded-lg overflow-hidden" style="aspect-ratio: 4/3;">
                            <video id="facial-video" class="w-full h-full object-cover" autoplay muted></video>
                            <canvas id="facial-canvas" class="hidden"></canvas>
                            
                            <!-- Face detection overlay -->
                            <div id="facial-overlay" class="absolute inset-0 pointer-events-none">
                                <div class="absolute inset-4 border-2 border-green-400 rounded-lg opacity-75"></div>
                                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                    <div class="w-48 h-48 border-2 border-blue-400 rounded-full opacity-50"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Capture Button -->
                        <div class="mt-4 text-center">
                            <button type="button" id="facial-capture-btn" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Capture & Login
                            </button>
                        </div>
                    </div>

                    <!-- Start Camera Button -->
                    <div id="facial-start-container" class="text-center">
                        <button type="button" id="facial-start-camera" 
                            class="inline-flex items-center px-6 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            Start Camera
                        </button>
                    </div>
                </div>
            </div>

            <!-- Status Messages -->
            <div id="facial-status" class="mt-4 hidden">
                <div class="rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg id="facial-status-icon" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p id="facial-status-message" class="text-sm font-medium"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Test Connection Button -->
            <div class="mt-4 text-center">
                <button type="button" id="test-facial-connection" 
                    class="text-sm text-gray-600 hover:text-gray-900 underline focus:outline-none">
                    Test Facial Recognition Connection
                </button>
            </div>
        </form>
    </div>

    <!-- Liveness Detection Login -->
    <div id="liveness-login" class="login-method hidden">
        <div class="text-center mb-4">
            <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Liveness Detection Login</h3>
            <p class="text-sm text-gray-600">The most secure login method with anti-spoofing protection</p>
        </div>

        <form id="liveness-login-form">
            @csrf
            <!-- Email for Liveness Login -->
            <div>
                <x-input-label for="liveness_email" :value="__('Email')" />
                <x-text-input id="liveness_email" class="block mt-1 w-full" type="email" name="email" required />
                <x-input-error :messages="[]" id="liveness_email_error" class="mt-2" />
            </div>

            <!-- Liveness Instructions -->
            <div id="liveness-instructions" class="mt-6 hidden">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="font-medium text-blue-900 mb-2">Follow these steps:</h4>
                    <ol id="liveness-steps" class="text-sm text-blue-800 space-y-1">
                        <!-- Steps will be populated by JavaScript -->
                    </ol>
                </div>
            </div>

            <!-- Liveness Camera Section -->
            <div class="mt-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div id="liveness-camera-container" class="hidden">
                        <div class="text-center mb-4">
                            <h4 id="liveness-current-action" class="font-medium text-gray-900 mb-2">Get Ready</h4>
                            <p class="text-sm text-gray-600">Follow the instructions for each action</p>
                            <div class="mt-2">
                                <span class="text-xs text-gray-500">Step </span>
                                <span id="liveness-step-counter" class="text-xs font-medium text-blue-600">0/5</span>
                            </div>
                        </div>
                        
                        <div class="relative bg-black rounded-lg overflow-hidden" style="aspect-ratio: 4/3;">
                            <video id="liveness-video" class="w-full h-full object-cover" autoplay muted></video>
                            <canvas id="liveness-canvas" class="hidden"></canvas>
                            
                            <!-- Action indicator -->
                            <div class="absolute top-4 left-4 bg-black bg-opacity-75 text-white px-3 py-1 rounded-full">
                                <span id="liveness-action-text" class="text-sm font-medium">Ready</span>
                            </div>
                            
                            <!-- Progress indicator -->
                            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2">
                                <div class="flex space-x-2">
                                    <div id="progress-1" class="w-3 h-3 rounded-full bg-gray-400"></div>
                                    <div id="progress-2" class="w-3 h-3 rounded-full bg-gray-400"></div>
                                    <div id="progress-3" class="w-3 h-3 rounded-full bg-gray-400"></div>
                                    <div id="progress-4" class="w-3 h-3 rounded-full bg-gray-400"></div>
                                    <div id="progress-5" class="w-3 h-3 rounded-full bg-gray-400"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="mt-4 text-center">
                            <button type="button" id="liveness-action-btn" 
                                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Start Liveness Test
                            </button>
                        </div>
                    </div>

                    <!-- Start Liveness Button -->
                    <div id="liveness-start-container" class="text-center">
                        <button type="button" id="liveness-start-camera" 
                            class="inline-flex items-center px-6 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Start Liveness Detection
                        </button>
                    </div>
                </div>
            </div>

            <!-- Liveness Status -->
            <div id="liveness-status" class="mt-4 hidden">
                <div class="rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg id="liveness-status-icon" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p id="liveness-status-message" class="text-sm font-medium"></p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Quick Links -->
    <div class="mt-6 text-center text-sm">
        <div class="space-x-4">
            <a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-900">Don't have an account?</a>
            <a href="{{ route('liveness.register') }}" class="text-green-600 hover:text-green-700">Register with Liveness</a>
        </div>
    </div>

    <!-- JavaScript for Login Methods -->
    <script>
        // Login method switching
        function showLoginMethod(method) {
            // Hide all login methods
            document.querySelectorAll('.login-method').forEach(el => el.classList.add('hidden'));
            
            // Reset button styles
            document.querySelectorAll('[id^="btn-"]').forEach(btn => {
                btn.className = 'flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 text-gray-600 hover:text-gray-900';
            });
            
            // Show selected method
            document.getElementById(method + '-login').classList.remove('hidden');
            
            // Update active button
            const activeBtn = document.getElementById('btn-' + method);
            activeBtn.className = 'flex-1 py-2 px-4 rounded-md text-sm font-medium transition-colors duration-200 bg-white text-gray-900 shadow-sm';
        }

        // Facial Recognition Login
        document.addEventListener('DOMContentLoaded', function() {
            const facialEmail = document.getElementById('facial_email');
            const facialStartCamera = document.getElementById('facial-start-camera');
            const facialCameraContainer = document.getElementById('facial-camera-container');
            const facialStartContainer = document.getElementById('facial-start-container');
            const facialVideo = document.getElementById('facial-video');
            const facialCanvas = document.getElementById('facial-canvas');
            const facialCaptureBtn = document.getElementById('facial-capture-btn');
            const testConnectionBtn = document.getElementById('test-facial-connection');

            let facialStream = null;

            // Test connection
            testConnectionBtn.addEventListener('click', function() {
                showFacialStatus('info', 'Testing Azure Face API connection...');
                
                fetch('/test-azure-face')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showFacialStatus('success', 'Azure Face API connection successful!');
                        } else {
                            showFacialStatus('error', 'Connection failed: ' + data.message);
                        }
                    })
                    .catch(error => {
                        showFacialStatus('error', 'Connection test failed');
                    });
            });

            // Start facial camera
            facialStartCamera.addEventListener('click', function() {
                const email = facialEmail.value.trim();
                if (!email) {
                    showFacialStatus('error', 'Please enter your email first');
                    return;
                }

                // Verify email has face registration
                fetch('/facial/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ email: email })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.show_camera) {
                        startFacialCamera();
                    } else {
                        showFacialStatus('error', data.message || 'Cannot start camera');
                    }
                })
                .catch(error => {
                    showFacialStatus('error', 'Failed to verify email');
                });
            });

            function startFacialCamera() {
                navigator.mediaDevices.getUserMedia({ 
                    video: { 
                        width: { ideal: 1280 }, 
                        height: { ideal: 720 },
                        facingMode: 'user'
                    } 
                })
                .then(stream => {
                    facialStream = stream;
                    facialVideo.srcObject = stream;
                    facialStartContainer.classList.add('hidden');
                    facialCameraContainer.classList.remove('hidden');
                    showFacialStatus('info', 'Camera ready. Position your face and click capture.');
                })
                .catch(error => {
                    showFacialStatus('error', 'Camera access denied or not available');
                });
            }

            // Capture and authenticate
            facialCaptureBtn.addEventListener('click', function() {
                const email = facialEmail.value.trim();
                if (!email) {
                    showFacialStatus('error', 'Email is required');
                    return;
                }

                // Capture image
                facialCanvas.width = facialVideo.videoWidth;
                facialCanvas.height = facialVideo.videoHeight;
                const ctx = facialCanvas.getContext('2d');
                ctx.drawImage(facialVideo, 0, 0);
                
                const imageData = facialCanvas.toDataURL('image/jpeg', 0.9);
                
                showFacialStatus('info', 'Processing facial authentication...');
                
                // Send for authentication
                fetch('/facial/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ 
                        email: email,
                        face_image: imageData
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showFacialStatus('success', 'Authentication successful! Redirecting...');
                        setTimeout(() => {
                            window.location.href = '/dashboard';
                        }, 1500);
                    } else {
                        showFacialStatus('error', data.message || 'Authentication failed');
                    }
                })
                .catch(error => {
                    showFacialStatus('error', 'Authentication process failed');
                });
            });

            function showFacialStatus(type, message) {
                const statusDiv = document.getElementById('facial-status');
                const statusIcon = document.getElementById('facial-status-icon');
                const statusMessage = document.getElementById('facial-status-message');
                
                statusDiv.classList.remove('hidden');
                statusMessage.textContent = message;
                
                // Reset classes
                statusDiv.className = 'mt-4 rounded-md p-4';
                
                if (type === 'success') {
                    statusDiv.classList.add('bg-green-50', 'text-green-800');
                    statusIcon.className = 'h-5 w-5 text-green-400';
                } else if (type === 'error') {
                    statusDiv.classList.add('bg-red-50', 'text-red-800');
                    statusIcon.className = 'h-5 w-5 text-red-400';
                } else {
                    statusDiv.classList.add('bg-blue-50', 'text-blue-800');
                    statusIcon.className = 'h-5 w-5 text-blue-400';
                }
            }

            // Liveness Detection Login
            const livenessEmail = document.getElementById('liveness_email');
            const livenessStartCamera = document.getElementById('liveness-start-camera');
            const livenessCameraContainer = document.getElementById('liveness-camera-container');
            const livenessStartContainer = document.getElementById('liveness-start-container');
            const livenessVideo = document.getElementById('liveness-video');
            const livenessCanvas = document.getElementById('liveness-canvas');
            const livenessActionBtn = document.getElementById('liveness-action-btn');
            const livenessInstructions = document.getElementById('liveness-instructions');

            let livenessStream = null;
            let currentLivenessStep = 0;
            const livenessActions = ['blink', 'smile', 'turn_left', 'turn_right', 'nod'];
            const livenessFrames = [];

            // Start liveness camera
            livenessStartCamera.addEventListener('click', function() {
                const email = livenessEmail.value.trim();
                if (!email) {
                    showLivenessStatus('error', 'Please enter your email first');
                    return;
                }

                // Verify email has liveness registration
                fetch('/liveness/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ email: email })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.show_camera) {
                        setupLivenessInstructions(data.required_actions || livenessActions);
                        startLivenessCamera();
                    } else {
                        showLivenessStatus('error', data.message || 'Cannot start liveness detection');
                    }
                })
                .catch(error => {
                    showLivenessStatus('error', 'Failed to verify email');
                });
            });

            function setupLivenessInstructions(actions) {
                const stepsContainer = document.getElementById('liveness-steps');
                stepsContainer.innerHTML = '';
                
                const actionTexts = {
                    'blink': 'Blink your eyes naturally',
                    'smile': 'Smile for the camera',
                    'turn_left': 'Turn your head to the left',
                    'turn_right': 'Turn your head to the right',
                    'nod': 'Nod your head up and down'
                };

                actions.forEach((action, index) => {
                    const li = document.createElement('li');
                    li.textContent = `${index + 1}. ${actionTexts[action] || action}`;
                    stepsContainer.appendChild(li);
                });

                livenessInstructions.classList.remove('hidden');
            }

            function startLivenessCamera() {
                navigator.mediaDevices.getUserMedia({ 
                    video: { 
                        width: { ideal: 1280 }, 
                        height: { ideal: 720 },
                        facingMode: 'user'
                    } 
                })
                .then(stream => {
                    livenessStream = stream;
                    livenessVideo.srcObject = stream;
                    livenessStartContainer.classList.add('hidden');
                    livenessCameraContainer.classList.remove('hidden');
                    showLivenessStatus('info', 'Camera ready. Click start to begin liveness test.');
                })
                .catch(error => {
                    showLivenessStatus('error', 'Camera access denied or not available');
                });
            }

            // Liveness action button
            livenessActionBtn.addEventListener('click', function() {
                if (currentLivenessStep === 0) {
                    startLivenessSequence();
                } else {
                    captureLivenessFrame();
                }
            });

            function startLivenessSequence() {
                currentLivenessStep = 1;
                updateLivenessUI();
                showLivenessStatus('info', 'Follow the instructions for each step');
            }

            function captureLivenessFrame() {
                // Capture current frame
                livenessCanvas.width = livenessVideo.videoWidth;
                livenessCanvas.height = livenessVideo.videoHeight;
                const ctx = livenessCanvas.getContext('2d');
                ctx.drawImage(livenessVideo, 0, 0);
                
                const imageData = livenessCanvas.toDataURL('image/jpeg', 0.9);
                const action = livenessActions[currentLivenessStep - 1];
                
                livenessFrames.push({
                    action: action,
                    image: imageData
                });

                // Update progress
                document.getElementById(`progress-${currentLivenessStep}`).className = 'w-3 h-3 rounded-full bg-green-400';
                
                currentLivenessStep++;
                
                if (currentLivenessStep > livenessActions.length) {
                    // Complete - authenticate
                    authenticateWithLiveness();
                } else {
                    updateLivenessUI();
                }
            }

            function updateLivenessUI() {
                const action = livenessActions[currentLivenessStep - 1];
                const actionTexts = {
                    'blink': 'Blink Naturally',
                    'smile': 'Smile',
                    'turn_left': 'Turn Left',
                    'turn_right': 'Turn Right',
                    'nod': 'Nod'
                };

                document.getElementById('liveness-current-action').textContent = actionTexts[action] || action;
                document.getElementById('liveness-action-text').textContent = actionTexts[action] || action;
                document.getElementById('liveness-step-counter').textContent = `${currentLivenessStep}/5`;
                livenessActionBtn.textContent = 'Capture ' + (actionTexts[action] || action);
            }

            function authenticateWithLiveness() {
                const email = livenessEmail.value.trim();
                showLivenessStatus('info', 'Processing liveness authentication...');
                
                fetch('/liveness/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ 
                        email: email,
                        frames: livenessFrames
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showLivenessStatus('success', 'Liveness authentication successful! Redirecting...');
                        setTimeout(() => {
                            window.location.href = '/dashboard';
                        }, 1500);
                    } else {
                        showLivenessStatus('error', data.message || 'Authentication failed');
                        resetLivenessTest();
                    }
                })
                .catch(error => {
                    showLivenessStatus('error', 'Authentication process failed');
                    resetLivenessTest();
                });
            }

            function resetLivenessTest() {
                currentLivenessStep = 0;
                livenessFrames.length = 0;
                document.querySelectorAll('[id^="progress-"]').forEach(el => {
                    el.className = 'w-3 h-3 rounded-full bg-gray-400';
                });
                livenessActionBtn.textContent = 'Start Liveness Test';
                document.getElementById('liveness-current-action').textContent = 'Get Ready';
                document.getElementById('liveness-action-text').textContent = 'Ready';
                document.getElementById('liveness-step-counter').textContent = '0/5';
            }

            function showLivenessStatus(type, message) {
                const statusDiv = document.getElementById('liveness-status');
                const statusIcon = document.getElementById('liveness-status-icon');
                const statusMessage = document.getElementById('liveness-status-message');
                
                statusDiv.classList.remove('hidden');
                statusMessage.textContent = message;
                
                // Reset classes
                statusDiv.className = 'mt-4 rounded-md p-4';
                
                if (type === 'success') {
                    statusDiv.classList.add('bg-green-50', 'text-green-800');
                    statusIcon.className = 'h-5 w-5 text-green-400';
                } else if (type === 'error') {
                    statusDiv.classList.add('bg-red-50', 'text-red-800');
                    statusIcon.className = 'h-5 w-5 text-red-400';
                } else {
                    statusDiv.classList.add('bg-blue-50', 'text-blue-800');
                    statusIcon.className = 'h-5 w-5 text-blue-400';
                }
            }

            // Cleanup on page unload
            window.addEventListener('beforeunload', function() {
                if (facialStream) {
                    facialStream.getTracks().forEach(track => track.stop());
                }
                if (livenessStream) {
                    livenessStream.getTracks().forEach(track => track.stop());
                }
            });
        });
    </script>

    <style>
        .login-method {
            transition: opacity 0.3s ease-in-out;
        }
        
        video {
            transform: scaleX(-1); /* Mirror the video */
        }
        
        #facial-overlay {
            background: linear-gradient(45deg, transparent 40%, rgba(59, 130, 246, 0.1) 50%, transparent 60%);
        }
    </style>
</x-guest-layout>