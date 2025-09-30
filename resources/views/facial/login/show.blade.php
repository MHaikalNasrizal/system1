<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Facial Login - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .camera-container {
            position: relative;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            background: #000;
            border-radius: 12px;
            overflow: hidden;
        }

        .camera-video {
            width: 100%;
            height: 300px;
            object-fit: cover;
            display: block;
        }

        .camera-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            text-align: center;
        }

        .face-guide {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 250px;
            border: 3px solid #10b981;
            border-radius: 50%;
            opacity: 0.8;
        }

        .scanning-animation {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(16, 185, 129, 0.3) 50%, transparent 100%);
            animation: scan 2s ease-in-out infinite;
        }

        @keyframes scan {
            0% {
                transform: translateY(-100%);
            }

            100% {
                transform: translateY(100%);
            }
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981, #047857);
        }

        .btn-success:hover {
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .btn-danger:hover {
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
        }

        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }

        .status-ready {
            background: #10b981;
        }

        .status-scanning {
            background: #f59e0b;
            animation: pulse 1s infinite;
        }

        .status-success {
            background: #10b981;
        }

        .status-error {
            background: #ef4444;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    Facial Recognition Login
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Enter your email and use your face to securely log in
                </p>
            </div>

            <!-- Step 1: Email Input -->
            <div id="step-email" class="space-y-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Step 1: Enter Your Email</h3>

                    <form id="email-form">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" id="email" name="email" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <button type="submit" class="w-full mt-4 btn-primary">
                            Continue to Face Scan
                        </button>
                    </form>
                </div>

                <!-- Alternative Login -->
                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-500">
                        Use traditional login instead
                    </a>
                </div>
            </div>

            <!-- Step 2: Face Scanning -->
            <div id="step-face" class="space-y-6" style="display: none;">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Step 2: Face Recognition</h3>
                        <div class="flex items-center">
                            <span class="status-indicator status-ready" id="status-indicator"></span>
                            <span class="text-sm text-gray-600" id="status-text">Ready to scan</span>
                        </div>
                    </div>

                    <!-- Camera View -->
                    <div class="camera-container">
                        <video id="camera-video" class="camera-video" autoplay muted playsinline></video>
                        <canvas id="camera-canvas" style="display: none;"></canvas>

                        <!-- Camera Overlay -->
                        <div id="camera-overlay" class="camera-overlay">
                            <div class="text-center">
                                <div class="text-4xl mb-3">📷</div>
                                <h4 class="text-lg font-semibold mb-2">Position Your Face</h4>
                                <p class="text-sm opacity-90 mb-4">
                                    Look directly at the camera<br>
                                    Keep your face centered and well-lit
                                </p>
                                <button onclick="startCamera()" class="btn-primary">
                                    Start Camera
                                </button>
                            </div>
                        </div>

                        <!-- Face Guide -->
                        <div id="face-guide" class="face-guide" style="display: none;"></div>

                        <!-- Scanning Animation -->
                        <div id="scanning-animation" class="scanning-animation" style="display: none;"></div>
                    </div>

                    <!-- Controls -->
                    <div class="mt-4 space-y-2">
                        <button onclick="captureAndAuthenticate()" id="capture-btn" class="w-full btn-success" disabled>
                            <span id="capture-text">Authenticate with Face</span>
                            <span id="capture-loading" style="display: none;">Processing...</span>
                        </button>

                        <button onclick="goBackToEmail()" class="w-full btn-danger">
                            Back to Email
                        </button>
                    </div>

                    <!-- Progress -->
                    <div class="mt-4">
                        <div class="bg-gray-200 rounded-full h-2">
                            <div id="progress-bar" class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                                style="width: 0%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 text-center" id="progress-text">Ready to authenticate</p>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-blue-900 mb-2">Authentication Tips</h4>
                    <ul class="text-xs text-blue-800 space-y-1">
                        <li>• Ensure good lighting on your face</li>
                        <li>• Look directly at the camera</li>
                        <li>• Keep your face centered in the frame</li>
                        <li>• Remove glasses if possible</li>
                    </ul>
                </div>
            </div>

            <!-- Results -->
            <div id="result-message" class="mt-4"></div>
        </div>
    </div>

    <script>
        let currentEmail = '';
        let cameraStream = null;
        let isProcessing = false;

        // Step 1: Handle email submission
        document.getElementById('email-form').addEventListener('submit', function (e) {
            e.preventDefault();

            const email = document.getElementById('email').value.trim();
            if (!email) {
                showMessage('Please enter a valid email address.', 'error');
                return;
            }

            currentEmail = email;
            showFaceStep();
        });

        function showFaceStep() {
            document.getElementById('step-email').style.display = 'none';
            document.getElementById('step-face').style.display = 'block';
            updateProgress(25, 'Email verified, ready for face scan');
        }

        function goBackToEmail() {
            stopCamera();
            document.getElementById('step-face').style.display = 'none';
            document.getElementById('step-email').style.display = 'block';
            updateProgress(0, 'Ready to authenticate');
        }

        // Camera functions
        async function startCamera() {
            try {
                updateStatus('scanning', 'Starting camera...');
                updateProgress(50, 'Initializing camera...');

                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 640 },
                        height: { ideal: 480 },
                        facingMode: 'user'
                    }
                });

                const video = document.getElementById('camera-video');
                video.srcObject = cameraStream;

                video.onloadedmetadata = () => {
                    document.getElementById('camera-overlay').style.display = 'none';
                    document.getElementById('face-guide').style.display = 'block';
                    document.getElementById('capture-btn').disabled = false;
                    updateStatus('ready', 'Camera ready - position your face');
                    updateProgress(75, 'Camera ready for authentication');
                };

            } catch (error) {
                console.error('Camera error:', error);
                updateStatus('error', 'Camera access failed');
                showMessage('Unable to access camera. Please check permissions.', 'error');
            }
        }

        function stopCamera() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }

            document.getElementById('camera-overlay').style.display = 'flex';
            document.getElementById('face-guide').style.display = 'none';
            document.getElementById('scanning-animation').style.display = 'none';
            document.getElementById('capture-btn').disabled = true;
            updateStatus('ready', 'Ready to scan');
        }

        async function captureAndAuthenticate() {
            if (isProcessing) return;

            isProcessing = true;
            updateStatus('scanning', 'Capturing image...');
            updateProgress(80, 'Capturing and analyzing face...');

            document.getElementById('capture-text').style.display = 'none';
            document.getElementById('capture-loading').style.display = 'inline';
            document.getElementById('scanning-animation').style.display = 'block';

            try {
                const video = document.getElementById('camera-video');
                const canvas = document.getElementById('camera-canvas');
                const ctx = canvas.getContext('2d');

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                ctx.drawImage(video, 0, 0);

                const imageData = canvas.toDataURL('image/jpeg', 0.8);

                updateProgress(90, 'Verifying identity...');

                // Send to server for authentication
                const response = await fetch('{{ route("facial.login.process") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        email: currentEmail,
                        face_image: imageData
                    })
                });

                const result = await response.json();

                if (result.success) {
                    updateStatus('success', 'Authentication successful!');
                    updateProgress(100, 'Login successful - redirecting...');
                    showMessage('Login successful! Redirecting to dashboard...', 'success');

                    setTimeout(() => {
                        window.location.href = result.redirect_url || '{{ route("dashboard") }}';
                    }, 2000);
                } else {
                    updateStatus('error', 'Authentication failed');
                    showMessage(result.message || 'Authentication failed. Please try again.', 'error');
                    updateProgress(75, 'Authentication failed - try again');
                }

            } catch (error) {
                console.error('Authentication error:', error);
                updateStatus('error', 'System error');
                showMessage('System error occurred. Please try again.', 'error');
                updateProgress(75, 'Error occurred - try again');
            } finally {
                isProcessing = false;
                document.getElementById('capture-text').style.display = 'inline';
                document.getElementById('capture-loading').style.display = 'none';
                document.getElementById('scanning-animation').style.display = 'none';
            }
        }

        function updateStatus(status, text) {
            const indicator = document.getElementById('status-indicator');
            const statusText = document.getElementById('status-text');

            indicator.className = `status-indicator status-${status}`;
            statusText.textContent = text;
        }

        function updateProgress(percent, text) {
            document.getElementById('progress-bar').style.width = percent + '%';
            document.getElementById('progress-text').textContent = text;
        }

        function showMessage(message, type) {
            const container = document.getElementById('result-message');
            const bgColor = type === 'success' ? 'bg-green-50 border-green-200 text-green-800' :
                type === 'error' ? 'bg-red-50 border-red-200 text-red-800' :
                    'bg-blue-50 border-blue-200 text-blue-800';

            container.innerHTML = `
                <div class="rounded-lg border p-4 ${bgColor}">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            ${type === 'success' ?
                    '<svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>' :
                    '<svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>'
                }
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium">${message}</p>
                        </div>
                    </div>
                </div>
            `;
        }

        // Cleanup on page unload
        window.addEventListener('beforeunload', function () {
            stopCamera();
        });
    </script>
</body>

</html>