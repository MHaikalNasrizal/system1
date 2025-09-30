<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Face Registration') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="mx-auto w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Register Your Face</h1>
                <p class="text-gray-600">Secure your account with facial recognition</p>
            </div>

            <!-- Registration Status -->
            @if(isset($user) && $user->face_registered_at)
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <p class="text-green-800 font-medium">Face Already Registered</p>
                            <p class="text-green-700 text-sm">Registered on
                                {{ $user->face_registered_at->format('M d, Y \a\t g:i A') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Registration Form -->
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
                <!-- Method Selection -->
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <div class="flex justify-center space-x-4">
                        <button id="camera-method-btn"
                            class="method-btn active flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 10l4.553-2.276A1 1 0 0021 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2v-1a2 2 0 00-2-2H5a2 2 0 00-2 2v1a2 2 0 002 2zM5 18v4a2 2 0 002 2h8a2 2 0 002-2v-4M15 22v-4">
                                </path>
                            </svg>
                            Camera
                        </button>
                        <button id="upload-method-btn"
                            class="method-btn flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                </path>
                            </svg>
                            Upload
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <!-- Camera Method -->
                    <div id="camera-method" class="method-content">
                        <div class="space-y-6">
                            <!-- Camera Container -->
                            <div class="relative">
                                <!-- Camera Preview -->
                                <div id="camera-container" class="bg-gray-100 rounded-lg overflow-hidden">
                                    <video id="camera-video" class="w-full h-80 object-cover" style="display: none;"
                                        autoplay playsinline>
                                    </video>

                                    <!-- Camera Placeholder -->
                                    <div id="camera-placeholder"
                                        class="w-full h-80 flex items-center justify-center bg-gray-200">
                                        <div class="text-center">
                                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none"
                                                stroke="currentColor" viewBox="0 0 48 48">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2v-1a2 2 0 00-2-2H5a2 2 0 00-2 2v1a2 2 0 002 2zM5 18v4a2 2 0 002 2h8a2 2 0 002-2v-4M15 22v-4">
                                                </path>
                                            </svg>
                                            <p class="text-gray-600 text-lg">Click "Start Camera" to begin</p>
                                        </div>
                                    </div>

                                    <!-- Captured Image -->
                                    <div id="captured-container" class="relative" style="display: none;">
                                        <img id="captured-image" src="" alt="Captured Face"
                                            class="w-full h-80 object-cover">
                                        <div
                                            class="absolute inset-0 bg-black bg-opacity-30 flex items-center justify-center">
                                            <div class="bg-white rounded-lg px-4 py-2">
                                                <span class="text-green-600 font-medium">✓ Image Captured</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Camera Controls -->
                                <div class="flex justify-center space-x-4 mt-6">
                                    <button id="start-camera"
                                        class="btn-primary flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.01M15 10h1.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                        Start Camera
                                    </button>

                                    <button id="capture-photo"
                                        class="btn-secondary hidden flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                            </path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Capture
                                    </button>

                                    <button id="retake-photo"
                                        class="btn-secondary hidden flex items-center px-6 py-3 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                            </path>
                                        </svg>
                                        Retake
                                    </button>
                                </div>
                            </div>

                            <!-- Camera Guidelines -->
                            <div class="bg-blue-50 rounded-lg p-4">
                                <h3 class="text-sm font-medium text-blue-900 mb-2">📸 Camera Guidelines</h3>
                                <ul class="text-sm text-blue-800 space-y-1">
                                    <li>• Look directly at the camera</li>
                                    <li>• Ensure good lighting on your face</li>
                                    <li>• Remove sunglasses and hats</li>
                                    <li>• Keep a neutral expression</li>
                                    <li>• Stay still during capture</li>
                                </ul>
                            </div>

                            <!-- Troubleshooting -->
                            <div class="bg-yellow-50 rounded-lg p-4 mt-4">
                                <h3 class="text-sm font-medium text-yellow-900 mb-2">🔧 Camera Not Working?</h3>
                                <ul class="text-sm text-yellow-800 space-y-1">
                                    <li>• Allow camera permission when prompted</li>
                                    <li>• Check if another app is using your camera</li>
                                    <li>• Try refreshing the page</li>
                                    <li>• Use Chrome, Firefox, Safari, or Edge browser</li>
                                    <li>• For best results, access from localhost or HTTPS</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Method -->
                    <div id="upload-method" class="method-content hidden">
                        <div class="space-y-6">
                            <!-- File Upload Area -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-indigo-400 transition-colors"
                                id="upload-area" ondrop="handleDrop(event)" ondragover="handleDragOver(event)"
                                ondragleave="handleDragLeave(event)">
                                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" stroke="currentColor" fill="none"
                                    viewBox="0 0 48 48">
                                    <path
                                        d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <div class="space-y-2">
                                    <p class="text-lg text-gray-600">Drop your image here, or
                                        <label for="file-input"
                                            class="text-indigo-600 hover:text-indigo-500 cursor-pointer font-medium">browse</label>
                                    </p>
                                    <p class="text-sm text-gray-500">PNG, JPG, JPEG up to 5MB</p>
                                </div>
                                <input id="file-input" type="file" class="hidden"
                                    accept="image/jpeg,image/png,image/jpg" onchange="handleFileSelect(event)">
                            </div>

                            <!-- Upload Preview -->
                            <div id="upload-preview" class="hidden">
                                <div class="relative">
                                    <img id="upload-image" src="" alt="Upload Preview"
                                        class="w-full h-80 object-cover rounded-lg">
                                    <button type="button" onclick="clearUpload()"
                                        class="absolute top-3 right-3 bg-red-500 text-white rounded-full p-2 hover:bg-red-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Upload Guidelines -->
                            <div class="bg-blue-50 rounded-lg p-4">
                                <h3 class="text-sm font-medium text-blue-900 mb-2">📁 Upload Guidelines</h3>
                                <ul class="text-sm text-blue-800 space-y-1">
                                    <li>• Use a recent, clear photo of your face</li>
                                    <li>• Ensure your face is the main subject</li>
                                    <li>• Good lighting and focus are essential</li>
                                    <li>• Avoid heavily filtered or edited images</li>
                                    <li>• Supported formats: JPEG, PNG, JPG</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8 text-center">
                        <button id="register-btn" disabled
                            class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-lg hover:from-indigo-700 hover:to-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 transform hover:scale-105">
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                Register My Face
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="text-center mt-6">
                <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">
                    ← Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Loading Modal -->
    <div id="loading-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-sm w-full mx-4">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-full mb-4">
                    <svg class="animate-spin h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Processing...</h3>
                <p class="text-gray-600">Registering your face with Azure Face API</p>
            </div>
        </div>
    </div>

    <!-- Canvas for image processing -->
    <canvas id="capture-canvas" style="display: none;"></canvas>

    <style>
        .method-btn.active {
            @apply bg-indigo-600 text-white;
        }

        .method-btn:not(.active) {
            @apply bg-white text-gray-700 hover:bg-gray-50;
        }
    </style>

    @push('scripts')
        <script>
            let cameraStream = null;
            let currentImageData = null;
            let currentMethod = 'camera';

            document.addEventListener('DOMContentLoaded', function () {
                initializeEventListeners();
                checkBrowserCompatibility();
            });

            function checkBrowserCompatibility() {
                console.log('Checking browser compatibility...');

                // Check getUserMedia support
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    const startBtn = document.getElementById('start-camera');
                    startBtn.disabled = true;
                    startBtn.innerHTML = '❌ Camera Not Supported';
                    startBtn.classList.add('opacity-50', 'cursor-not-allowed');

                    showAlert('Camera access is not supported in this browser. Please use Chrome, Firefox, Safari, or Edge.', 'error');
                    return;
                }

                // Check protocol for security
                const isSecure = location.protocol === 'https:' ||
                    location.hostname === 'localhost' ||
                    location.hostname === '127.0.0.1' ||
                    location.hostname === '::1';

                if (!isSecure) {
                    showAlert('⚠️ Camera may not work over HTTP. For best results, use HTTPS or localhost.', 'info');
                }

                console.log('Browser compatibility check passed');
            }

            function initializeEventListeners() {
                // Method switching
                document.getElementById('camera-method-btn').addEventListener('click', () => switchMethod('camera'));
                document.getElementById('upload-method-btn').addEventListener('click', () => switchMethod('upload'));

                // Camera controls
                document.getElementById('start-camera').addEventListener('click', function () {
                    console.log('Start camera button clicked');
                    startCamera();
                });
                document.getElementById('capture-photo').addEventListener('click', capturePhoto);
                document.getElementById('retake-photo').addEventListener('click', retakePhoto);

                // Registration
                document.getElementById('register-btn').addEventListener('click', registerFace);
            }

            function switchMethod(method) {
                currentMethod = method;

                // Update button states
                document.querySelectorAll('.method-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                document.getElementById(method + '-method-btn').classList.add('active');

                // Show/hide content
                document.querySelectorAll('.method-content').forEach(content => {
                    content.classList.add('hidden');
                });
                document.getElementById(method + '-method').classList.remove('hidden');

                // Reset states
                resetCameraState();
                clearUpload();
                updateRegisterButton();
            }

            async function startCamera() {
                try {
                    // Check if getUserMedia is supported
                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        throw new Error('Camera access is not supported in this browser. Please use a modern browser like Chrome, Firefox, or Safari.');
                    }

                    // Check if we're on HTTPS (required for camera access)
                    if (location.protocol !== 'https:' && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                        showAlert('Camera access requires HTTPS. Please use https:// or access from localhost.', 'error');
                        return;
                    }

                    // Show loading state
                    const startBtn = document.getElementById('start-camera');
                    const originalText = startBtn.innerHTML;
                    startBtn.innerHTML = '<svg class="animate-spin h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Starting...';
                    startBtn.disabled = true;

                    cameraStream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            width: { ideal: 640 },
                            height: { ideal: 480 },
                            facingMode: 'user'
                        },
                        audio: false
                    });

                    const video = document.getElementById('camera-video');
                    video.srcObject = cameraStream;

                    // Wait for video to load
                    video.onloadedmetadata = function () {
                        video.play();
                        document.getElementById('camera-placeholder').style.display = 'none';
                        video.style.display = 'block';
                        document.getElementById('start-camera').classList.add('hidden');
                        document.getElementById('capture-photo').classList.remove('hidden');
                        showAlert('Camera started successfully!', 'success');
                    };

                } catch (error) {
                    console.error('Camera error:', error);

                    // Reset button state
                    const startBtn = document.getElementById('start-camera');
                    startBtn.innerHTML = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.01M15 10h1.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>Start Camera';
                    startBtn.disabled = false;

                    // More specific error messages
                    let errorMessage = 'Camera access failed. ';
                    if (error.name === 'NotAllowedError') {
                        errorMessage += 'Please allow camera permission and try again.';
                    } else if (error.name === 'NotFoundError') {
                        errorMessage += 'No camera found. Please check if your camera is connected.';
                    } else if (error.name === 'NotSupportedError') {
                        errorMessage += 'Camera is not supported on this device.';
                    } else if (error.name === 'NotReadableError') {
                        errorMessage += 'Camera is already in use by another application.';
                    } else {
                        errorMessage += error.message || 'Unknown error occurred.';
                    }

                    showAlert(errorMessage, 'error');
                }
            }

            function capturePhoto() {
                const video = document.getElementById('camera-video');
                const canvas = document.getElementById('capture-canvas');
                const ctx = canvas.getContext('2d');

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                ctx.drawImage(video, 0, 0);

                currentImageData = canvas.toDataURL('image/jpeg', 0.8);

                // Show captured image
                const capturedImg = document.getElementById('captured-image');
                capturedImg.src = currentImageData;

                video.style.display = 'none';
                document.getElementById('captured-container').style.display = 'block';
                document.getElementById('capture-photo').classList.add('hidden');
                document.getElementById('retake-photo').classList.remove('hidden');

                // Stop camera
                if (cameraStream) {
                    cameraStream.getTracks().forEach(track => track.stop());
                    cameraStream = null;
                }

                updateRegisterButton();
            }

            function retakePhoto() {
                resetCameraState();
                startCamera();
            }

            function resetCameraState() {
                if (cameraStream) {
                    cameraStream.getTracks().forEach(track => track.stop());
                    cameraStream = null;
                }

                document.getElementById('camera-video').style.display = 'none';
                document.getElementById('captured-container').style.display = 'none';
                document.getElementById('camera-placeholder').style.display = 'flex';
                document.getElementById('start-camera').classList.remove('hidden');
                document.getElementById('capture-photo').classList.add('hidden');
                document.getElementById('retake-photo').classList.add('hidden');

                currentImageData = null;
            }

            function handleDragOver(event) {
                event.preventDefault();
                event.currentTarget.classList.add('border-indigo-400', 'bg-indigo-50');
            }

            function handleDragLeave(event) {
                event.currentTarget.classList.remove('border-indigo-400', 'bg-indigo-50');
            }

            function handleDrop(event) {
                event.preventDefault();
                event.currentTarget.classList.remove('border-indigo-400', 'bg-indigo-50');

                const files = event.dataTransfer.files;
                if (files.length > 0) {
                    processFile(files[0]);
                }
            }

            function handleFileSelect(event) {
                const file = event.target.files[0];
                if (file) {
                    processFile(file);
                }
            }

            function processFile(file) {
                if (!file.type.match(/^image\/(jpeg|jpg|png)$/)) {
                    showAlert('Please select a valid image file (JPEG, PNG, JPG)', 'error');
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    showAlert('File size must be under 5MB', 'error');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    currentImageData = e.target.result;
                    document.getElementById('upload-image').src = currentImageData;
                    document.getElementById('upload-preview').classList.remove('hidden');
                    updateRegisterButton();
                };
                reader.readAsDataURL(file);
            }

            function clearUpload() {
                document.getElementById('file-input').value = '';
                document.getElementById('upload-preview').classList.add('hidden');
                currentImageData = null;
                updateRegisterButton();
            }

            function updateRegisterButton() {
                const button = document.getElementById('register-btn');
                button.disabled = !currentImageData;
            }

            async function registerFace() {
                if (!currentImageData) {
                    showAlert('Please capture or upload an image first', 'error');
                    return;
                }

                // Pre-check image quality
                const qualityCheck = await checkImageQuality(currentImageData);
                if (!qualityCheck.isGood) {
                    showAlert(qualityCheck.message, 'error');
                    return;
                }

                showLoading();

                try {
                    const response = await fetch('{{ route("facial.register.quick.process") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            face_image: currentImageData,
                            image_type: currentMethod
                        })
                    });

                    const data = await response.json();
                    hideLoading();

                    if (data.success) {
                        showAlert('Face registered successfully!', 'success');
                        setTimeout(() => {
                            window.location.href = '{{ route("dashboard") }}';
                        }, 2000);
                    } else {
                        // Enhanced error messages
                        let errorMessage = data.message || 'Registration failed';
                        if (errorMessage.includes('No face detected')) {
                            errorMessage += ' Try improving lighting, removing sunglasses/hats, or getting closer to the camera.';
                        }
                        showAlert(errorMessage, 'error');
                        
                        // Log for debugging
                        console.error('Registration failed:', data);
                    }

                } catch (error) {
                    hideLoading();
                    console.error('Network error:', error);
                    showAlert('Network error. Please try again.', 'error');
                }
            }

            function showLoading() {
                document.getElementById('loading-modal').classList.remove('hidden');
            }

            function hideLoading() {
                document.getElementById('loading-modal').classList.add('hidden');
            }

            async function checkImageQuality(imageData) {
                return new Promise((resolve) => {
                    const img = new Image();
                    img.onload = function() {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');
                        canvas.width = img.width;
                        canvas.height = img.height;
                        ctx.drawImage(img, 0, 0);
                        
                        // Basic quality checks
                        const minWidth = 200;
                        const minHeight = 200;
                        const maxWidth = 4000;
                        const maxHeight = 4000;
                        
                        if (img.width < minWidth || img.height < minHeight) {
                            resolve({
                                isGood: false,
                                message: `Image too small (${img.width}x${img.height}). Minimum size is ${minWidth}x${minHeight} pixels.`
                            });
                            return;
                        }
                        
                        if (img.width > maxWidth || img.height > maxHeight) {
                            resolve({
                                isGood: false,
                                message: `Image too large (${img.width}x${img.height}). Maximum size is ${maxWidth}x${maxHeight} pixels.`
                            });
                            return;
                        }
                        
                        // Check if image is too dark or too bright
                        const imageDataArray = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
                        let totalBrightness = 0;
                        for (let i = 0; i < imageDataArray.length; i += 4) {
                            const r = imageDataArray[i];
                            const g = imageDataArray[i + 1];
                            const b = imageDataArray[i + 2];
                            totalBrightness += (r + g + b) / 3;
                        }
                        const avgBrightness = totalBrightness / (imageDataArray.length / 4);
                        
                        if (avgBrightness < 30) {
                            resolve({
                                isGood: false,
                                message: 'Image is too dark. Please improve lighting and try again.'
                            });
                            return;
                        }
                        
                        if (avgBrightness > 230) {
                            resolve({
                                isGood: false,
                                message: 'Image is too bright. Please reduce lighting or avoid direct sunlight.'
                            });
                            return;
                        }
                        
                        resolve({ isGood: true, message: 'Image quality looks good' });
                    };
                    
                    img.onerror = function() {
                        resolve({
                            isGood: false,
                            message: 'Invalid image format. Please use JPEG or PNG.'
                        });
                    };
                    
                    img.src = imageData;
                });
            }

            function showAlert(message, type = 'info') {
                const colors = {
                    success: 'bg-green-100 border-green-400 text-green-700',
                    error: 'bg-red-100 border-red-400 text-red-700',
                    info: 'bg-blue-100 border-blue-400 text-blue-700'
                };

                const alertDiv = document.createElement('div');
                alertDiv.className = `fixed top-4 right-4 max-w-sm w-full ${colors[type]} px-4 py-3 rounded border z-50 transform transition-transform duration-300 translate-x-full`;
                alertDiv.innerHTML = `
                    <div class="flex items-center justify-between">
                        <span>${message}</span>
                        <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-xl font-bold">&times;</button>
                    </div>
                `;

                document.body.appendChild(alertDiv);

                // Animate in
                setTimeout(() => {
                    alertDiv.classList.remove('translate-x-full');
                }, 100);

                // Auto remove
                setTimeout(() => {
                    if (alertDiv.parentElement) {
                        alertDiv.classList.add('translate-x-full');
                        setTimeout(() => alertDiv.remove(), 300);
                    }
                }, 5000);
            }

            // Cleanup on page unload
            window.addEventListener('beforeunload', function () {
                if (cameraStream) {
                    cameraStream.getTracks().forEach(track => track.stop());
                }
            });
        </script>
    @endpush
</x-app-layout>