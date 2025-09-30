@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">Face Registration</h1>

                @if($hasFaceRegistered)
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <strong>Face registration completed!</strong>
                        </div>
                        <p class="mt-2">Your face has been registered on
                            {{ $user->face_registered_at->format('M d, Y \a\t g:i A') }}.</p>
                    </div>
                @else
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-6">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <strong>Register your face for enhanced security</strong>
                        </div>
                        <p class="mt-2">Register your face to enable secure face authentication for your account.</p>
                    </div>
                @endif

                <!-- Registration Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Current Status -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Registration Status</h3>
                        <div id="status-display">
                            @if($hasFaceRegistered)
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    Registered
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    Not Registered
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- User Info -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">User Information</h3>
                        <p class="text-gray-600"><strong>Name:</strong> {{ $user->name }}</p>
                        <p class="text-gray-600"><strong>Email:</strong> {{ $user->email }}</p>
                    </div>
                </div>

                <!-- Face Registration Form -->
                <div class="bg-white border-2 border-dashed border-gray-300 rounded-lg p-8">
                    <form id="face-registration-form" enctype="multipart/form-data">
                        @csrf
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" stroke="currentColor" fill="none"
                                viewBox="0 0 48 48">
                                <path
                                    d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            <h3 class="text-lg font-medium text-gray-900 mb-2">
                                @if($hasFaceRegistered)
                                    Update Face Registration
                                @else
                                    Register Your Face
                                @endif
                            </h3>

                            <p class="text-gray-600 mb-6">
                                Upload a clear photo of your face. Make sure you're looking directly at the camera and your
                                face is well-lit.
                            </p>

                            <!-- File Input -->
                            <div class="mb-6">
                                <label for="face_image" class="block text-sm font-medium text-gray-700 mb-2">
                                    Select Face Image
                                </label>
                                <input type="file" id="face_image" name="face_image" accept="image/jpeg,image/png,image/jpg"
                                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                    required>
                            </div>

                            <!-- Image Preview -->
                            <div id="image-preview" class="hidden mb-6">
                                <img id="preview-img" src="" alt="Preview"
                                    class="mx-auto max-w-xs max-h-64 rounded-lg shadow-md">
                            </div>

                            <!-- Guidelines -->
                            <div class="bg-blue-50 rounded-lg p-4 mb-6">
                                <h4 class="text-sm font-semibold text-blue-900 mb-2">Photo Guidelines:</h4>
                                <ul class="text-sm text-blue-800 text-left space-y-1">
                                    <li>• Look directly at the camera</li>
                                    <li>• Ensure good lighting on your face</li>
                                    <li>• Remove sunglasses and hats</li>
                                    <li>• Only your face should be visible in the image</li>
                                    <li>• Use a live camera photo (not a static image)</li>
                                    <li>• Image size should be under 5MB</li>
                                </ul>
                            </div>

                            <!-- Buttons -->
                            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                <button type="submit" id="register-btn"
                                    class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    @if($hasFaceRegistered)
                                        Update Registration
                                    @else
                                        Register Face
                                    @endif
                                </button>

                                @if($hasFaceRegistered)
                                    <button type="button" id="remove-btn"
                                        class="inline-flex items-center px-6 py-3 border border-red-300 text-base font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                        Remove Registration
                                    </button>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Results Display -->
                <div id="result-message" class="hidden mt-6"></div>

                <!-- Loading Overlay -->
                <div id="loading-overlay"
                    class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                        <div class="mt-3 text-center">
                            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                                <svg class="animate-spin h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-3">Processing...</h3>
                            <div class="mt-2 px-7 py-3">
                                <p class="text-sm text-gray-500">
                                    Please wait while we process your face registration.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('face-registration-form');
            const fileInput = document.getElementById('face_image');
            const imagePreview = document.getElementById('image-preview');
            const previewImg = document.getElementById('preview-img');
            const registerBtn = document.getElementById('register-btn');
            const removeBtn = document.getElementById('remove-btn');
            const resultMessage = document.getElementById('result-message');
            const loadingOverlay = document.getElementById('loading-overlay');

            // File input change handler
            fileInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        imagePreview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    imagePreview.classList.add('hidden');
                }
            });

            // Form submission handler
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const formData = new FormData(form);

                showLoading();
                clearMessage();

                fetch('{{ route("face.register") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        hideLoading();

                        if (data.success) {
                            showMessage('success', data.message, data.data);
                            updateRegistrationStatus(true);
                            form.reset();
                            imagePreview.classList.add('hidden');
                        } else {
                            showMessage('error', data.message, data.errors);
                        }
                    })
                    .catch(error => {
                        hideLoading();
                        showMessage('error', 'An error occurred. Please try again.');
                        console.error('Error:', error);
                    });
            });

            // Remove registration handler
            if (removeBtn) {
                removeBtn.addEventListener('click', function () {
                    if (confirm('Are you sure you want to remove your face registration? This action cannot be undone.')) {
                        showLoading();
                        clearMessage();

                        fetch('{{ route("face.remove") }}', {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                            .then(response => response.json())
                            .then(data => {
                                hideLoading();

                                if (data.success) {
                                    showMessage('success', data.message);
                                    updateRegistrationStatus(false);
                                    // Reload page to update UI
                                    setTimeout(() => {
                                        window.location.reload();
                                    }, 2000);
                                } else {
                                    showMessage('error', data.message);
                                }
                            })
                            .catch(error => {
                                hideLoading();
                                showMessage('error', 'An error occurred. Please try again.');
                                console.error('Error:', error);
                            });
                    }
                });
            }

            function showLoading() {
                loadingOverlay.classList.remove('hidden');
                registerBtn.disabled = true;
                if (removeBtn) removeBtn.disabled = true;
            }

            function hideLoading() {
                loadingOverlay.classList.add('hidden');
                registerBtn.disabled = false;
                if (removeBtn) removeBtn.disabled = false;
            }

            function showMessage(type, message, data = null) {
                const alertClass = type === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
                const iconPath = type === 'success'
                    ? 'M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z'
                    : 'M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z';

                let additionalInfo = '';
                if (data && type === 'success') {
                    additionalInfo = `
                    <div class="mt-3 text-sm">
                        <p><strong>Liveness Score:</strong> ${(data.liveness_score * 100).toFixed(1)}%</p>
                        <p><strong>Registered At:</strong> ${data.registered_at}</p>
                    </div>
                `;
                }

                resultMessage.innerHTML = `
                <div class="border px-4 py-3 rounded ${alertClass}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="${iconPath}" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">${message}</span>
                    </div>
                    ${additionalInfo}
                </div>
            `;
                resultMessage.classList.remove('hidden');
            }

            function clearMessage() {
                resultMessage.classList.add('hidden');
                resultMessage.innerHTML = '';
            }

            function updateRegistrationStatus(isRegistered) {
                const statusDisplay = document.getElementById('status-display');
                const statusClass = isRegistered ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                const statusText = isRegistered ? 'Registered' : 'Not Registered';
                const iconPath = isRegistered
                    ? 'M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z'
                    : 'M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z';

                statusDisplay.innerHTML = `
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${statusClass}">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="${iconPath}" clip-rule="evenodd"></path>
                    </svg>
                    ${statusText}
                </span>
            `;
            }
        });
    </script>
@endsection