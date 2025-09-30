<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liveness Detection Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .pulse-ring {
            animation: pulseRing 2s cubic-bezier(0.455, 0.03, 0.515, 0.955) infinite;
        }

        @keyframes pulseRing {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            100% {
                transform: scale(1.2);
                opacity: 0;
            }
        }

        .action-indicator {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
        }

        .camera-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 3px solid transparent;
            border-radius: 12px;
            transition: border-color 0.3s ease;
        }

        .camera-overlay.ready {
            border-color: #10b981;
        }

        .camera-overlay.capturing {
            border-color: #f59e0b;
        }

        .camera-overlay.success {
            border-color: #3b82f6;
        }

        .camera-overlay.error {
            border-color: #ef4444;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-50 to-blue-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">Liveness Detection Login</h1>
                <p class="text-gray-600">Secure login with advanced facial recognition and liveness verification</p>
            </div>

            <!-- Main Content -->
            <div class="grid lg:grid-cols-2 gap-8">
                <!-- Login Form -->
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <h2 class="text-2xl font-semibold mb-6">Login with Face Verification</h2>

                    <!-- Email Input -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" id="email" name="email" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Instructions -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <h3 class="font-semibold text-blue-800 mb-2">Login Instructions:</h3>
                        <ul class="text-blue-700 text-sm space-y-1">
                            <li>• Enter your email address above</li>
                            <li>• Position your face in the center of the camera</li>
                            <li>• Follow the on-screen prompts for liveness actions</li>
                            <li>• Stay still between actions for clear capture</li>
                        </ul>
                    </div>

                    <!-- Login Progress -->
                    <div class="mb-6">
                        <h3 class="font-semibold mb-3">Login Progress</h3>
                        <div id="loginProgress" class="space-y-3">
                            <div class="flex items-center space-x-3">
                                <div id="email-check"
                                    class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                    <span class="text-xs">1</span>
                                </div>
                                <span class="text-sm">Email verification</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div id="camera-check"
                                    class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                    <span class="text-xs">2</span>
                                </div>
                                <span class="text-sm">Camera activation</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div id="liveness-check"
                                    class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                    <span class="text-xs">3</span>
                                </div>
                                <span class="text-sm">Liveness verification</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div id="face-check"
                                    class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                    <span class="text-xs">4</span>
                                </div>
                                <span class="text-sm">Face authentication</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-3">
                        <button id="startLoginProcess"
                            class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium">
                            Start Login Process
                        </button>
                        <button id="processLogin"
                            class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-medium hidden"
                            disabled>
                            Complete Authentication
                        </button>
                    </div>

                    <!-- Login Result -->
                    <div id="loginResult" class="mt-6 hidden">
                        <!-- Will be populated with results -->
                    </div>
                </div>

                <!-- Camera and Verification -->
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <h2 class="text-2xl font-semibold mb-6">Face Verification</h2>

                    <!-- Camera Section -->
                    <div class="mb-6">
                        <div class="relative">
                            <video id="video" class="w-full h-80 bg-black rounded-lg" autoplay muted
                                playsinline></video>
                            <canvas id="canvas" class="hidden"></canvas>
                            <div id="cameraOverlay" class="camera-overlay"></div>

                            <!-- Action Indicator -->
                            <div id="actionIndicator"
                                class="action-indicator bg-white rounded-full px-4 py-2 shadow-lg hidden">
                                <span id="actionText" class="font-semibold text-gray-800"></span>
                            </div>

                            <!-- Countdown -->
                            <div id="countdown"
                                class="absolute bottom-4 right-4 bg-white rounded-full w-12 h-12 flex items-center justify-center shadow-lg hidden">
                                <span id="countdownText" class="font-bold text-lg text-blue-600"></span>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-4">
                            <button id="startCamera"
                                class="flex-1 bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 font-medium"
                                disabled>
                                Start Camera
                            </button>
                            <button id="startLivenessTest"
                                class="flex-1 bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 font-medium disabled:opacity-50"
                                disabled>
                                Start Verification
                            </button>
                        </div>
                    </div>

                    <!-- Verification Actions -->
                    <div class="mb-6">
                        <h3 class="font-semibold mb-3">Verification Actions</h3>
                        <div id="actionsProgress" class="space-y-3">
                            <!-- Will be populated dynamically -->
                        </div>
                    </div>

                    <!-- Captured Images -->
                    <div>
                        <h3 class="font-semibold mb-3">Verification Images</h3>
                        <div id="capturedImages" class="grid grid-cols-3 gap-2 min-h-16">
                            <div
                                class="h-16 bg-gray-100 rounded border-2 border-dashed border-gray-300 flex items-center justify-center">
                                <span class="text-xs text-gray-500">Image 1</span>
                            </div>
                            <div
                                class="h-16 bg-gray-100 rounded border-2 border-dashed border-gray-300 flex items-center justify-center">
                                <span class="text-xs text-gray-500">Image 2</span>
                            </div>
                            <div
                                class="h-16 bg-gray-100 rounded border-2 border-dashed border-gray-300 flex items-center justify-center">
                                <span class="text-xs text-gray-500">Image 3</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Debug Panel -->
            <div class="mt-8 bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold mb-3">Authentication Log</h3>
                <div id="debugInfo" class="bg-gray-50 p-4 rounded text-sm font-mono h-32 overflow-auto">
                    Liveness detection login system initialized...
                </div>
            </div>
        </div>
    </div>

    <script>
        let stream = null;
        let capturedImages = [];
        let livenessActions = ['blink', 'smile', 'turn_left'];
        let actionTexts = {
            'blink': 'Please blink your eyes',
            'smile': 'Please smile naturally',
            'turn_left': 'Turn your head slightly left'
        };
        let currentEmail = '';

        // Elements
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d');
        const debugInfo = document.getElementById('debugInfo');

        function log(message, type = 'info') {
            const timestamp = new Date().toLocaleTimeString();
            const logEntry = `[${timestamp}] ${type.toUpperCase()}: ${message}\n`;
            debugInfo.textContent += logEntry;
            debugInfo.scrollTop = debugInfo.scrollHeight;
            console.log(logEntry);
        }

        function updateProgressStep(stepId, status) {
            const step = document.getElementById(stepId);
            if (status === 'success') {
                step.className = 'w-6 h-6 rounded-full bg-green-500 text-white flex items-center justify-center';
                step.innerHTML = '<span class="text-xs">✓</span>';
            } else if (status === 'error') {
                step.className = 'w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center';
                step.innerHTML = '<span class="text-xs">✗</span>';
            } else if (status === 'active') {
                step.className = 'w-6 h-6 rounded-full bg-blue-500 text-white flex items-center justify-center';
            }
        }

        function initializeActionsProgress() {
            const container = document.getElementById('actionsProgress');
            container.innerHTML = '';

            livenessActions.forEach((action, index) => {
                const div = document.createElement('div');
                div.className = 'flex items-center space-x-3';
                div.innerHTML = `
                    <div id="action-${index}" class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center">
                        <span class="text-xs">${index + 1}</span>
                    </div>
                    <span class="text-sm">${actionTexts[action]}</span>
                `;
                container.appendChild(div);
            });
        }

        // Login process
        document.getElementById('startLoginProcess').addEventListener('click', async () => {
            const email = document.getElementById('email').value;

            if (!email) {
                alert('Please enter your email address');
                return;
            }

            currentEmail = email;
            log(`Starting login process for: ${email}`);

            // Update UI
            updateProgressStep('email-check', 'success');
            document.getElementById('startCamera').disabled = false;
            document.getElementById('startLoginProcess').disabled = true;

            // Initialize actions progress
            initializeActionsProgress();

            log('Email verified. Please start camera for face verification.');
        });

        // Camera functionality
        document.getElementById('startCamera').addEventListener('click', async () => {
            try {
                log('Starting camera...');
                updateProgressStep('camera-check', 'active');

                const constraints = {
                    video: {
                        width: { ideal: 1280 },
                        height: { ideal: 720 },
                        facingMode: 'user'
                    }
                };

                stream = await navigator.mediaDevices.getUserMedia(constraints);
                video.srcObject = stream;

                video.onloadedmetadata = () => {
                    log(`Camera started: ${video.videoWidth}x${video.videoHeight}`);
                    updateProgressStep('camera-check', 'success');
                    document.getElementById('startCamera').disabled = true;
                    document.getElementById('startLivenessTest').disabled = false;
                    document.getElementById('cameraOverlay').classList.add('ready');
                };
            } catch (error) {
                log(`Camera error: ${error.message}`, 'error');
                updateProgressStep('camera-check', 'error');
            }
        });

        document.getElementById('startLivenessTest').addEventListener('click', () => {
            startLivenessSequence();
        });

        async function startLivenessSequence() {
            log('Starting liveness verification sequence');
            updateProgressStep('liveness-check', 'active');

            capturedImages = [];
            document.getElementById('startLivenessTest').disabled = true;

            try {
                for (let i = 0; i < livenessActions.length; i++) {
                    await performLivenessAction(i);
                    if (i < livenessActions.length - 1) {
                        await delay(1000);
                    }
                }

                updateProgressStep('liveness-check', 'success');
                log(`Liveness sequence completed. Captured ${capturedImages.length} images`);

                document.getElementById('processLogin').classList.remove('hidden');
                document.getElementById('processLogin').disabled = false;

            } catch (error) {
                log(`Liveness sequence error: ${error.message}`, 'error');
                updateProgressStep('liveness-check', 'error');
            }
        }

        async function performLivenessAction(actionIndex) {
            return new Promise(async (resolve) => {
                const action = livenessActions[actionIndex];
                log(`Performing action: ${action}`);

                // Show action indicator
                const indicator = document.getElementById('actionIndicator');
                const actionText = document.getElementById('actionText');
                actionText.textContent = actionTexts[action];
                indicator.classList.remove('hidden');

                // Update action progress
                updateActionProgress(actionIndex, 'active');

                // Countdown
                await countdownAndCapture(3);

                // Capture image
                captureImage(action, actionIndex);

                // Update progress
                updateActionProgress(actionIndex, 'success');

                // Hide indicator
                indicator.classList.add('hidden');

                resolve();
            });
        }

        async function countdownAndCapture(seconds) {
            const countdown = document.getElementById('countdown');
            const countdownText = document.getElementById('countdownText');
            countdown.classList.remove('hidden');

            for (let i = seconds; i > 0; i--) {
                countdownText.textContent = i;
                await delay(1000);
            }

            countdown.classList.add('hidden');
        }

        function captureImage(action, actionIndex) {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0);

            const imageData = canvas.toDataURL('image/jpeg', 0.8);
            capturedImages.push(imageData);

            // Display captured image
            displayCapturedImage(imageData, actionIndex);

            log(`Image captured for action: ${action}`);
        }

        function displayCapturedImage(imageData, index) {
            const container = document.getElementById('capturedImages');
            const images = container.querySelectorAll('div');

            if (images[index]) {
                images[index].innerHTML = `<img src="${imageData}" class="w-full h-full object-cover rounded border-2 border-green-500" title="Action: ${livenessActions[index]}">`;
            }
        }

        function updateActionProgress(actionIndex, status) {
            const actionElement = document.getElementById(`action-${actionIndex}`);
            if (status === 'active') {
                actionElement.className = 'w-6 h-6 rounded-full bg-blue-500 text-white flex items-center justify-center';
                actionElement.innerHTML = '<span class="text-xs">•</span>';
            } else if (status === 'success') {
                actionElement.className = 'w-6 h-6 rounded-full bg-green-500 text-white flex items-center justify-center';
                actionElement.innerHTML = '<span class="text-xs">✓</span>';
            }
        }

        // Process login
        document.getElementById('processLogin').addEventListener('click', async () => {
            await processLogin();
        });

        async function processLogin() {
            log('Processing login authentication...');
            updateProgressStep('face-check', 'active');

            try {
                const loginData = {
                    email: currentEmail,
                    face_images: capturedImages,
                    liveness_actions: livenessActions
                };

                const response = await fetch('{{ route("liveness.login.process") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(loginData)
                });

                const result = await response.json();

                if (result.success) {
                    log('Login successful!');
                    updateProgressStep('face-check', 'success');
                    showLoginSuccess(result);
                } else {
                    log(`Login failed: ${result.message}`, 'error');
                    updateProgressStep('face-check', 'error');
                    showLoginError(result.message);
                }

            } catch (error) {
                log(`Login error: ${error.message}`, 'error');
                updateProgressStep('face-check', 'error');
                showLoginError('Authentication failed. Please try again.');
            }
        }

        function showLoginSuccess(result) {
            const loginResult = document.getElementById('loginResult');
            loginResult.className = 'mt-6 bg-green-50 border border-green-200 rounded-lg p-4';
            loginResult.innerHTML = `
                <div class="flex items-start space-x-3">
                    <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-green-800">Login Successful!</h3>
                        <p class="text-green-700 text-sm mt-1">Welcome back, ${result.data.user.name}</p>
                        <div class="mt-2 text-xs text-green-600">
                            <p>Liveness Score: ${result.data.liveness_score.toFixed(2)}</p>
                            <p>Confidence: ${result.data.confidence.toFixed(2)}</p>
                        </div>
                        <div class="mt-4">
                            <a href="${result.data.redirect_url}" class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700">
                                Go to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            `;
            loginResult.classList.remove('hidden');
        }

        function showLoginError(message) {
            const loginResult = document.getElementById('loginResult');
            loginResult.className = 'mt-6 bg-red-50 border border-red-200 rounded-lg p-4';
            loginResult.innerHTML = `
                <div class="flex items-start space-x-3">
                    <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-red-800">Authentication Failed</h3>
                        <p class="text-red-700 text-sm mt-1">${message}</p>
                        <div class="mt-4">
                            <button onclick="resetLogin()" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                                Try Again
                            </button>
                        </div>
                    </div>
                </div>
            `;
            loginResult.classList.remove('hidden');
        }

        function resetLogin() {
            location.reload();
        }

        function delay(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }

        // Initialize
        log('Liveness detection login system initialized');
    </script>
</body>

</html>