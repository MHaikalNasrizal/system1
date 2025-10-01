<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Face Authentication Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Face Authentication</h1>
                <p class="text-gray-600">Secure login with facial recognition</p>
            </div>

            <!-- Login Form -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <!-- Email Input -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter your email">
                </div>

                <!-- Camera Section -->
                <div class="mb-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div id="cameraContainer" class="hidden">
                            <video id="video" class="w-full h-64 bg-black rounded-lg object-cover mb-4" autoplay muted playsinline></video>
                            <canvas id="canvas" class="hidden"></canvas>
                        </div>

                        <div id="startContainer" class="text-center py-8">
                            <svg class="mx-auto w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                </path>
                            </svg>
                            <p class="text-gray-600">Enter your email and start camera for face login</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <button id="startBtn"
                        class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        Start Camera
                    </button>

                    <button id="captureBtn"
                        class="w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 transition-colors font-medium hidden">
                        Authenticate
                    </button>

                    <a href="{{ route('login') }}"
                        class="block w-full text-center py-3 px-4 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Back to Login
                    </a>
                </div>

                <!-- Status Messages -->
                <div id="status" class="mt-4 p-3 rounded-lg hidden">
                    <p id="statusMessage" class="text-sm"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // DOM Elements
        const email = document.getElementById('email');
        const startBtn = document.getElementById('startBtn');
        const captureBtn = document.getElementById('captureBtn');
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const startContainer = document.getElementById('startContainer');
        const cameraContainer = document.getElementById('cameraContainer');
        const status = document.getElementById('status');
        const statusMessage = document.getElementById('statusMessage');

        let stream = null;

        // Start camera
        startBtn.addEventListener('click', async () => {
            if (!email.value.trim()) {
                showStatus('error', 'Please enter your email address');
                return;
            }

            try {
                showStatus('info', 'Starting camera...');

                stream = await navigator.mediaDevices.getUserMedia({
                    video: { width: 640, height: 480, facingMode: 'user' }
                });

                video.srcObject = stream;
                startContainer.classList.add('hidden');
                cameraContainer.classList.remove('hidden');
                startBtn.classList.add('hidden');
                captureBtn.classList.remove('hidden');

                showStatus('success', 'Camera ready! Position your face and click authenticate');
            } catch (error) {
                showStatus('error', 'Camera access denied or not available');
            }
        });

        // Capture and authenticate
        captureBtn.addEventListener('click', async () => {
            try {
                showStatus('info', 'Authenticating...');

                // Capture image
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0);
                const imageData = canvas.toDataURL('image/jpeg', 0.9);

                // Send for authentication
                const response = await fetch('/liveness/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        email: email.value,
                        face_image: imageData,
                        simple_mode: true
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showStatus('success', 'Authentication successful! Redirecting...');
                    setTimeout(() => {
                        window.location.href = data.redirect || '/dashboard';
                    }, 1500);
                } else {
                    showStatus('error', data.message || 'Authentication failed');
                }
            } catch (error) {
                showStatus('error', 'Network error. Please try again.');
            }
        });

        // Status display function
        function showStatus(type, message) {
            status.classList.remove('hidden', 'bg-red-50', 'bg-green-50', 'bg-blue-50', 'text-red-800', 'text-green-800', 'text-blue-800');

            if (type === 'error') {
                status.classList.add('bg-red-50', 'text-red-800');
            } else if (type === 'success') {
                status.classList.add('bg-green-50', 'text-green-800');
            } else {
                status.classList.add('bg-blue-50', 'text-blue-800');
            }

            statusMessage.textContent = message;
        }

        // Cleanup on page unload
        window.addEventListener('beforeunload', () => {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
        });
    </script>
</body>
</html>