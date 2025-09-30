<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liveness Detection Registration</title>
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

<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">Liveness Detection Registration</h1>
                <p class="text-gray-600">Secure registration with advanced facial recognition and liveness verification
                </p>
            </div>

            <!-- Progress Indicator -->
            <div class="mb-8">
                <div class="flex items-center justify-center space-x-4">
                    <div id="step1" class="flex items-center">
                        <div
                            class="w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-semibold">
                            1</div>
                        <span class="ml-2 text-sm font-medium text-gray-700">Personal Info</span>
                    </div>
                    <div class="w-16 h-0.5 bg-gray-300"></div>
                    <div id="step2" class="flex items-center">
                        <div
                            class="w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-sm font-semibold">
                            2</div>
                        <span class="ml-2 text-sm font-medium text-gray-500">Face Registration</span>
                    </div>
                    <div class="w-16 h-0.5 bg-gray-300"></div>
                    <div id="step3" class="flex items-center">
                        <div
                            class="w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-sm font-semibold">
                            3</div>
                        <span class="ml-2 text-sm font-medium text-gray-500">Verification</span>
                    </div>
                </div>
            </div>

            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Step 1: Personal Information -->
                <div id="personalInfoStep" class="p-8">
                    <h2 class="text-2xl font-semibold mb-6">Personal Information</h2>
                    <form id="personalInfoForm" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" id="name" name="name" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email
                                    Address</label>
                                <input type="email" id="email" name="email" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="password"
                                    class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                <input type="password" id="password" name="password" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="button" onclick="nextStep()"
                                class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                                Continue to Face Registration
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Step 2: Face Registration -->
                <div id="faceRegistrationStep" class="p-8 hidden">
                    <h2 class="text-2xl font-semibold mb-6">Face Registration with Liveness Detection</h2>

                    <!-- Instructions -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <h3 class="font-semibold text-blue-800 mb-2">Instructions:</h3>
                        <ul class="text-blue-700 text-sm space-y-1">
                            <li>• Position your face in the center of the camera</li>
                            <li>• Follow the on-screen prompts for each action</li>
                            <li>• Perform actions naturally and clearly</li>
                            <li>• Ensure good lighting and avoid shadows</li>
                        </ul>
                    </div>

                    <div class="grid lg:grid-cols-2 gap-8">
                        <!-- Camera Section -->
                        <div class="space-y-4">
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

                            <div class="flex gap-3">
                                <button id="startCamera"
                                    class="flex-1 bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 font-medium">
                                    Start Camera
                                </button>
                                <button id="startLivenessTest"
                                    class="flex-1 bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 font-medium disabled:opacity-50"
                                    disabled>
                                    Start Liveness Test
                                </button>
                            </div>
                        </div>

                        <!-- Progress and Results -->
                        <div class="space-y-6">
                            <!-- Liveness Actions Progress -->
                            <div>
                                <h3 class="font-semibold mb-3">Liveness Actions Progress</h3>
                                <div id="actionsProgress" class="space-y-3">
                                    <!-- Will be populated dynamically -->
                                </div>
                            </div>

                            <!-- Captured Images -->
                            <div>
                                <h3 class="font-semibold mb-3">Captured Images</h3>
                                <div id="capturedImages" class="grid grid-cols-3 gap-2">
                                    <!-- Will be populated dynamically -->
                                </div>
                            </div>

                            <!-- Continue Button -->
                            <button id="continueToVerification" onclick="nextStep()"
                                class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium disabled:opacity-50 hidden"
                                disabled>
                                Continue to Verification
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Verification -->
                <div id="verificationStep" class="p-8 hidden">
                    <h2 class="text-2xl font-semibold mb-6">Registration Verification</h2>

                    <div id="verificationContent" class="text-center">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
                        <p class="text-gray-600">Processing your registration...</p>
                    </div>
                </div>
            </div>

            <!-- Debug Panel -->
            <div class="mt-8 bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold mb-3">Debug Information</h3>
                <div id="debugInfo" class="bg-gray-50 p-4 rounded text-sm font-mono h-32 overflow-auto">
                    Registration system initialized...
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let stream = null;
        let capturedImages = [];
        let livenessActions = ['blink', 'smile', 'turn_left', 'turn_right', 'nod'];
        let currentActionIndex = 0;
        let actionTexts = {
            'blink': 'Please blink your eyes',
            'smile': 'Please smile',
            'turn_left': 'Turn your head slightly left',
            'turn_right': 'Turn your head slightly right',
            'nod': 'Nod your head up and down'
        };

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

        function nextStep() {
            if (currentStep === 1) {
                // Validate personal info
                const form = document.getElementById('personalInfoForm');
                const formData = new FormData(form);

                if (!formData.get('name') || !formData.get('email') || !formData.get('password') || !formData.get('password_confirmation')) {
                    alert('Please fill in all fields');
                    return;
                }

                if (formData.get('password') !== formData.get('password_confirmation')) {
                    alert('Passwords do not match');
                    return;
                }

                currentStep = 2;
                updateStepUI();
                log('Moved to face registration step');
            } else if (currentStep === 2) {
                if (capturedImages.length < 3) {
                    alert('Please complete the liveness test first');
                    return;
                }

                currentStep = 3;
                updateStepUI();
                processRegistration();
            }
        }

        function updateStepUI() {
            // Hide all steps
            document.getElementById('personalInfoStep').classList.add('hidden');
            document.getElementById('faceRegistrationStep').classList.add('hidden');
            document.getElementById('verificationStep').classList.add('hidden');

            // Update progress indicators
            for (let i = 1; i <= 3; i++) {
                const step = document.getElementById(`step${i}`);
                const circle = step.querySelector('div');
                const text = step.querySelector('span');

                if (i <= currentStep) {
                    circle.className = 'w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-semibold';
                    text.className = 'ml-2 text-sm font-medium text-gray-700';
                } else {
                    circle.className = 'w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-sm font-semibold';
                    text.className = 'ml-2 text-sm font-medium text-gray-500';
                }
            }

            // Show current step
            if (currentStep === 1) {
                document.getElementById('personalInfoStep').classList.remove('hidden');
            } else if (currentStep === 2) {
                document.getElementById('faceRegistrationStep').classList.remove('hidden');
                initializeActionsProgress();
            } else if (currentStep === 3) {
                document.getElementById('verificationStep').classList.remove('hidden');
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
                        <span class="text-xs">✓</span>
                    </div>
                    <span class="text-sm">${actionTexts[action]}</span>
                `;
                container.appendChild(div);
            });
        }

        // Camera functionality
        document.getElementById('startCamera').addEventListener('click', async () => {
            try {
                log('Starting camera...');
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
                    document.getElementById('startCamera').disabled = true;
                    document.getElementById('startLivenessTest').disabled = false;
                    document.getElementById('cameraOverlay').classList.add('ready');
                };
            } catch (error) {
                log(`Camera error: ${error.message}`, 'error');
            }
        });

        document.getElementById('startLivenessTest').addEventListener('click', () => {
            startLivenessSequence();
        });

        async function startLivenessSequence() {
            log('Starting liveness detection sequence');
            currentActionIndex = 0;
            capturedImages = [];

            document.getElementById('startLivenessTest').disabled = true;

            for (let i = 0; i < livenessActions.length; i++) {
                await performLivenessAction(i);
                if (i < livenessActions.length - 1) {
                    await delay(1000); // Pause between actions
                }
            }

            log(`Liveness sequence completed. Captured ${capturedImages.length} images`);
            document.getElementById('continueToVerification').disabled = false;
            document.getElementById('continueToVerification').classList.remove('hidden');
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

                // Countdown
                await countdownAndCapture(3);

                // Capture image
                captureImage(action, actionIndex);

                // Update progress
                updateActionProgress(actionIndex);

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
            // Ensure minimum dimensions for Azure Face API (minimum 36x36 pixels)
            const minWidth = Math.max(video.videoWidth, 640);
            const minHeight = Math.max(video.videoHeight, 480);

            canvas.width = minWidth;
            canvas.height = minHeight;

            // Scale and center the video in the canvas
            const scaleX = minWidth / video.videoWidth;
            const scaleY = minHeight / video.videoHeight;
            const scale = Math.min(scaleX, scaleY);

            const scaledWidth = video.videoWidth * scale;
            const scaledHeight = video.videoHeight * scale;
            const offsetX = (minWidth - scaledWidth) / 2;
            const offsetY = (minHeight - scaledHeight) / 2;

            // Clear canvas with white background
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, minWidth, minHeight);

            // Draw scaled video
            ctx.drawImage(video, offsetX, offsetY, scaledWidth, scaledHeight);

            const imageData = canvas.toDataURL('image/jpeg', 0.9);
            capturedImages.push(imageData);

            // Display captured image
            displayCapturedImage(imageData, actionIndex);

            log(`Image captured for action: ${action} (${minWidth}x${minHeight})`);
        }

        function displayCapturedImage(imageData, index) {
            const container = document.getElementById('capturedImages');
            const img = document.createElement('img');
            img.src = imageData;
            img.className = 'w-full h-20 object-cover rounded border-2 border-green-500';
            img.title = `Action: ${livenessActions[index]}`;
            container.appendChild(img);
        }

        function updateActionProgress(actionIndex) {
            const actionElement = document.getElementById(`action-${actionIndex}`);
            actionElement.className = 'w-6 h-6 rounded-full bg-green-500 text-white flex items-center justify-center';
        }

        async function processRegistration() {
            log('Processing registration...');

            try {
                const formData = new FormData(document.getElementById('personalInfoForm'));

                const registrationData = {
                    name: formData.get('name'),
                    email: formData.get('email'),
                    password: formData.get('password'),
                    password_confirmation: formData.get('password_confirmation'),
                    face_images: capturedImages,
                    liveness_actions: livenessActions
                };

                const response = await fetch('{{ route("liveness.register.process") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(registrationData)
                });

                const result = await response.json();

                if (result.success) {
                    log('Registration successful!');
                    showSuccessMessage(result);
                } else {
                    log(`Registration failed: ${result.message}`, 'error');
                    showErrorMessage(result.message);
                }

            } catch (error) {
                log(`Registration error: ${error.message}`, 'error');
                showErrorMessage('Registration failed. Please try again.');
            }
        }

        function showSuccessMessage(result) {
            const content = document.getElementById('verificationContent');
            content.innerHTML = `
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-green-800 mb-2">Registration Successful!</h3>
                    <p class="text-gray-600 mb-4">Your account has been created with liveness verification.</p>
                    <div class="bg-green-50 p-4 rounded-lg mb-6">
                        <p class="text-sm text-green-700">Liveness Score: ${result.data.liveness_score.toFixed(2)}</p>
                        <p class="text-sm text-green-700">Frames Processed: ${result.data.frames_processed}</p>
                    </div>
                    <a href="{{ route('liveness.login') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
                        Go to Login
                    </a>
                </div>
            `;
        }

        function showErrorMessage(message) {
            const content = document.getElementById('verificationContent');
            content.innerHTML = `
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-red-800 mb-2">Registration Failed</h3>
                    <p class="text-gray-600 mb-6">${message}</p>
                    <button onclick="location.reload()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                        Try Again
                    </button>
                </div>
            `;
        }

        function delay(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }

        // Initialize
        log('Liveness detection registration system initialized');
    </script>
</body>

</html>