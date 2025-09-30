@extends('layouts.app')

@section('title', 'Quick Facial Registration')

@section('content')
    <div class="min-h-screen bg-gray-50 py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow rounded-lg mb-6">
                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Quick Facial Registration</h1>
                            <p class="mt-1 text-sm text-gray-600">Register your face quickly using your camera or upload an
                                image</p>
                        </div>
                        <a href="{{ route('facial.register.index') }}"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Current Status -->
            @if($hasFaceRegistered)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-blue-800 font-medium">You already have a face registered. This will update your
                            existing registration.</span>
                    </div>
                </div>
            @endif

            <!-- Registration Form -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Capture Your Face</h3>
                    <p class="mt-1 text-sm text-gray-600">Choose to use your camera for live capture or upload an existing
                        image</p>
                </div>

                <div class="px-6 py-6">
                    <!-- Registration Method Tabs -->
                    <div class="mb-6">
                        <div class="sm:hidden">
                            <select id="method-select"
                                class="block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="camera">Camera Capture</option>
                                <option value="upload">Upload Image</option>
                            </select>
                        </div>
                        <div class="hidden sm:block">
                            <nav class="flex space-x-8" aria-label="Tabs">
                                <button id="camera-tab"
                                    class="tab-button border-indigo-500 text-indigo-600 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm"
                                    onclick="switchMethod('camera')">
                                    Camera Capture
                                </button>
                                <button id="upload-tab"
                                    class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm"
                                    onclick="switchMethod('upload')">
                                    Upload Image
                                </button>
                            </nav>
                        </div>
                    </div>

                    <!-- Camera Method -->
                    <div id="camera-method" class="method-content">
                        <div class="bg-gray-100 rounded-lg p-6 mb-6">
                            <!-- Camera Container -->
                            <div class="relative">
                                <video id="camera-video"
                                    class="w-full max-w-md mx-auto rounded-lg border-2 border-dashed border-gray-300 bg-gray-50"
                                    autoplay playsinline style="display: none;">
                                </video>

                                <canvas id="camera-canvas"
                                    class="w-full max-w-md mx-auto rounded-lg border-2 border-gray-300"
                                    style="display: none;">
                                </canvas>

                                <!-- Camera Preview Placeholder -->
                                <div id="camera-placeholder"
                                    class="w-full max-w-md mx-auto h-64 bg-gray-200 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center">
                                    <div class="text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 48 48">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2v-1a2 2 0 00-2-2H5a2 2 0 00-2 2v1a2 2 0 002 2zM5 18v4a2 2 0 002 2h8a2 2 0 002-2v-4M15 22v-4">
                                            </path>
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-600">Click "Start Camera" to begin</p>
                                    </div>
                                </div>

                                <!-- Captured Image Preview -->
                                <div id="captured-preview" class="hidden w-full max-w-md mx-auto">
                                    <img id="captured-image" src="" alt="Captured Face"
                                        class="w-full rounded-lg border-2 border-green-500">
                                    <div class="mt-2 text-center">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Image Captured Successfully
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Camera Controls -->
                            <div class="flex justify-center space-x-4 mt-6">
                                <button id="start-camera-btn"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 012-2v-1a2 2 0 00-2-2H5a2 2 0 00-2 2v1a2 2 0 002 2zM5 18v4a2 2 0 002 2h8a2 2 0 002-2v-4M15 22v-4">
                                        </path>
                                    </svg>
                                    Start Camera
                                </button>

                                <button id="capture-btn"
                                    class="hidden inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Capture Photo
                                </button>

                                <button id="retake-btn"
                                    class="hidden inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    Retake
                                </button>
                            </div>
                        </div>

                        <!-- Camera Guidelines -->
                        <div class="bg-blue-50 rounded-lg p-4 mb-6">
                            <h4 class="text-sm font-semibold text-blue-900 mb-2">Camera Capture Guidelines:</h4>
                            <ul class="text-sm text-blue-800 space-y-1">
                                <li>• Position your face in the center of the frame</li>
                                <li>• Ensure good lighting on your face</li>
                                <li>• Look directly at the camera</li>
                                <li>• Remove sunglasses, hats, or masks</li>
                                <li>• Keep a neutral expression</li>
                                <li>• Stay still during capture</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Upload Method -->
                    <div id="upload-method" class="method-content hidden">
                        <div class="bg-gray-100 rounded-lg p-6 mb-6">
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6">
                                <div class="text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                        viewBox="0 0 48 48">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>

                                    <div class="mt-4">
                                        <label for="file-upload" class="cursor-pointer">
                                            <span class="mt-2 block text-sm font-medium text-gray-900">Upload a face
                                                image</span>
                                            <span class="mt-1 block text-sm text-gray-600">or drag and drop</span>
                                        </label>
                                        <input id="file-upload" name="file-upload" type="file"
                                            accept="image/jpeg,image/png,image/jpg" class="sr-only">
                                    </div>

                                    <p class="mt-2 text-xs text-gray-500">PNG, JPG, JPEG up to 5MB</p>
                                </div>
                            </div>

                            <!-- Upload Preview -->
                            <div id="upload-preview" class="hidden mt-6">
                                <div class="relative">
                                    <img id="upload-image" src="" alt="Upload Preview"
                                        class="w-full max-w-md mx-auto rounded-lg border-2 border-green-500">
                                    <button type="button" onclick="clearUpload()"
                                        class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="mt-2 text-center">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Image Uploaded Successfully
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Guidelines -->
                        <div class="bg-blue-50 rounded-lg p-4 mb-6">
                            <h4 class="text-sm font-semibold text-blue-900 mb-2">Upload Guidelines:</h4>
                            <ul class="text-sm text-blue-800 space-y-1">
                                <li>• Use a recent, clear photo of your face</li>
                                <li>• Ensure your face is the main subject</li>
                                <li>• Good lighting and focus are essential</li>
                                <li>• Avoid heavily filtered or edited images</li>
                                <li>• File size should be under 5MB</li>
                                <li>• Supported formats: JPEG, PNG, JPG</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Registration Button -->
                    <div class="flex justify-center">
                        <button id="register-face-btn" disabled
                            class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg class="-ml-1 mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                            @if($hasFaceRegistered)
                                Update Face Registration
                            @else
                                Register Face
                            @endif
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Modal -->
    <div id="loading-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 mb-4">
                    <svg class="animate-spin h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-lg leading-6 font-medium text-gray-900" id="loading-title">Processing...</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500" id="loading-message">Please wait while we process your face
                        registration.</p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let cameraStream = null;
            let currentImageData = null;
            let currentMethod = 'camera';

            document.addEventListener('DOMContentLoaded', function () {
                initializeEventListeners();
            });

            function initializeEventListeners() {
                // Method switching
                document.getElementById('method-select').addEventListener('change', function (e) {
                    switchMethod(e.target.value);
                });

                // Camera controls
                document.getElementById('start-camera-btn').addEventListener('click', startCamera);
                document.getElementById('capture-btn').addEventListener('click', capturePhoto);
                document.getElementById('retake-btn').addEventListener('click', retakePhoto);

                // File upload
                const fileUpload = document.getElementById('file-upload');
                fileUpload.addEventListener('change', handleFileUpload);

                // Drag and drop
                const uploadArea = fileUpload.closest('.border-dashed');
                uploadArea.addEventListener('dragover', handleDragOver);
                uploadArea.addEventListener('drop', handleDrop);

                // Registration button
                document.getElementById('register-face-btn').addEventListener('click', registerFace);
            }

            function switchMethod(method) {
                currentMethod = method;

                // Update tabs
                document.querySelectorAll('.tab-button').forEach(tab => {
                    tab.className = tab.className.replace('border-indigo-500 text-indigo-600', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300');
                });

                document.getElementById(method + '-tab').className = document.getElementById(method + '-tab').className.replace('border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'border-indigo-500 text-indigo-600');

                // Show/hide content
                document.querySelectorAll('.method-content').forEach(content => {
                    content.classList.add('hidden');
                });
                document.getElementById(method + '-method').classList.remove('hidden');

                // Reset states
                resetCameraState();
                clearUpload();
                updateRegistrationButton();
            }

            async function startCamera() {
                try {
                    cameraStream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            width: { ideal: 640 },
                            height: { ideal: 480 },
                            facingMode: 'user'
                        }
                    });

                    const video = document.getElementById('camera-video');
                    video.srcObject = cameraStream;

                    // Show video, hide placeholder
                    document.getElementById('camera-placeholder').style.display = 'none';
                    video.style.display = 'block';

                    // Update buttons
                    document.getElementById('start-camera-btn').classList.add('hidden');
                    document.getElementById('capture-btn').classList.remove('hidden');

                } catch (error) {
                    console.error('Error accessing camera:', error);
                    showAlert('Unable to access camera. Please check permissions and try again.', 'error');
                }
            }

            function capturePhoto() {
                const video = document.getElementById('camera-video');
                const canvas = document.getElementById('camera-canvas');
                const context = canvas.getContext('2d');

                // Set canvas size to match video
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;

                // Draw video frame to canvas
                context.drawImage(video, 0, 0);

                // Get image data
                currentImageData = canvas.toDataURL('image/jpeg', 0.8);

                // Show captured image
                const capturedImg = document.getElementById('captured-image');
                capturedImg.src = currentImageData;

                // Update UI
                video.style.display = 'none';
                document.getElementById('captured-preview').classList.remove('hidden');
                document.getElementById('capture-btn').classList.add('hidden');
                document.getElementById('retake-btn').classList.remove('hidden');

                // Stop camera stream
                if (cameraStream) {
                    cameraStream.getTracks().forEach(track => track.stop());
                    cameraStream = null;
                }

                updateRegistrationButton();
            }

            function retakePhoto() {
                resetCameraState();
                startCamera();
            }

            function resetCameraState() {
                // Stop camera if running
                if (cameraStream) {
                    cameraStream.getTracks().forEach(track => track.stop());
                    cameraStream = null;
                }

                // Reset UI
                document.getElementById('camera-video').style.display = 'none';
                document.getElementById('camera-placeholder').style.display = 'flex';
                document.getElementById('captured-preview').classList.add('hidden');
                document.getElementById('start-camera-btn').classList.remove('hidden');
                document.getElementById('capture-btn').classList.add('hidden');
                document.getElementById('retake-btn').classList.add('hidden');

                currentImageData = null;
            }

            function handleFileUpload(event) {
                const file = event.target.files[0];
                if (file) {
                    processUploadedFile(file);
                }
            }

            function handleDragOver(event) {
                event.preventDefault();
                event.currentTarget.classList.add('border-indigo-300', 'bg-indigo-50');
            }

            function handleDrop(event) {
                event.preventDefault();
                event.currentTarget.classList.remove('border-indigo-300', 'bg-indigo-50');

                const files = event.dataTransfer.files;
                if (files.length > 0) {
                    processUploadedFile(files[0]);
                }
            }

            function processUploadedFile(file) {
                // Validate file type
                if (!file.type.match(/^image\/(jpeg|jpg|png)$/)) {
                    showAlert('Please upload a valid image file (JPEG, JPG, or PNG).', 'error');
                    return;
                }

                // Validate file size (5MB limit)
                if (file.size > 5 * 1024 * 1024) {
                    showAlert('File size must be under 5MB.', 'error');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    currentImageData = e.target.result;

                    // Show preview
                    document.getElementById('upload-image').src = currentImageData;
                    document.getElementById('upload-preview').classList.remove('hidden');

                    updateRegistrationButton();
                };
                reader.readAsDataURL(file);
            }

            function clearUpload() {
                document.getElementById('file-upload').value = '';
                document.getElementById('upload-preview').classList.add('hidden');
                currentImageData = null;
                updateRegistrationButton();
            }

            function updateRegistrationButton() {
                const button = document.getElementById('register-face-btn');
                button.disabled = !currentImageData;
            }

            async function registerFace() {
                if (!currentImageData) {
                    showAlert('Please capture or upload an image first.', 'error');
                    return;
                }

                showLoading('Registering Face...', 'Processing your face image and registering with Azure Face API.');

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
                            window.location.href = '{{ route("facial.register.index") }}';
                        }, 2000);
                    } else {
                        showAlert(data.message || 'Registration failed. Please try again.', 'error');
                    }

                } catch (error) {
                    hideLoading();
                    console.error('Registration error:', error);
                    showAlert('An error occurred during registration. Please try again.', 'error');
                }
            }

            function showLoading(title = 'Processing...', message = 'Please wait while we process your request.') {
                document.getElementById('loading-title').textContent = title;
                document.getElementById('loading-message').textContent = message;
                document.getElementById('loading-modal').classList.remove('hidden');
            }

            function hideLoading() {
                document.getElementById('loading-modal').classList.add('hidden');
            }

            function showAlert(message, type = 'info') {
                const alertDiv = document.createElement('div');
                const bgColor = type === 'success' ? 'bg-green-100 border-green-400 text-green-700' :
                    type === 'error' ? 'bg-red-100 border-red-400 text-red-700' :
                        'bg-blue-100 border-blue-400 text-blue-700';

                alertDiv.className = `fixed top-4 right-4 max-w-sm w-full ${bgColor} px-4 py-3 rounded border z-50`;
                alertDiv.innerHTML = `
                <div class="flex items-center">
                    <span class="flex-1">${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-xl font-bold">&times;</button>
                </div>
            `;

                document.body.appendChild(alertDiv);

                setTimeout(() => {
                    if (alertDiv.parentElement) {
                        alertDiv.remove();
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
@endsection