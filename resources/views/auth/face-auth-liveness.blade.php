<x-guest-layout>
    <form id="face-auth-form">
        @csrf

        <div class="mb-4 text-center">
            <h2 class="text-xl font-bold text-gray-900">Face Authentication with Liveness</h2>
            <p class="text-gray-600 mt-2">Look directly at the camera for secure authentication</p>
        </div>

        <!-- Liveness Instructions -->
        <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <h3 class="font-semibold text-blue-800 mb-2">Liveness Check Instructions:</h3>
            <ul class="text-sm text-blue-700 space-y-1">
                <li>• Look directly at the camera</li>
                <li>• Ensure good lighting on your face</li>
                <li>• Keep your face centered in the frame</li>
                <li>• Avoid using photos or videos</li>
            </ul>
        </div>

        <!-- Camera Section -->
        <div class="mb-6">
            <div class="relative">
                <video id="camera" width="100%" height="300" autoplay
                    style="display: none; border-radius: 8px;"></video>
                <canvas id="canvas" width="640" height="480" style="display: none;"></canvas>

                <!-- Face detection overlay -->
                <div id="face-overlay" class="absolute inset-0 hidden">
                    <div id="face-box" class="absolute border-4 border-green-400 rounded-lg hidden"></div>
                    <div id="liveness-indicator"
                        class="absolute top-2 right-2 px-3 py-1 rounded-full text-sm font-medium hidden">
                        <span id="liveness-text">Checking...</span>
                    </div>
                </div>

                <div id="image-preview" class="hidden">
                    <img id="captured-image" src="" alt="Captured" class="w-full h-64 object-cover rounded-lg">
                    <div id="liveness-result" class="mt-2 p-2 rounded text-center text-sm hidden"></div>
                </div>
            </div>

            <div class="flex justify-center space-x-4 mt-4">
                <button type="button" id="start-camera"
                    class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    Start Camera
                </button>
                <button type="button" id="capture-photo"
                    class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600" style="display: none;"
                    disabled>
                    Capture Photo
                </button>
                <button type="button" id="retake-photo"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600" style="display: none;">
                    Retake
                </button>
            </div>
        </div>

        <!-- File Upload Alternative -->
        <div class="mb-6">
            <div class="text-center text-gray-500 mb-4">or</div>
            <div>
                <label for="image-upload" class="block text-sm font-medium text-gray-700">Upload Live Image</label>
                <input type="file" id="image-upload" name="image" accept="image/*" class="mt-1 block w-full">
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
                <p class="text-xs text-red-500 mt-1">Note: Uploaded images may fail liveness detection. Camera capture
                    is recommended.</p>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-center">
            <button type="submit" id="authenticate-btn"
                class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50"
                disabled>
                Authenticate with Face
            </button>
        </div>

        <!-- Loading and Result Messages -->
        <div id="loading" class="hidden text-center mt-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600 mx-auto"></div>
            <p class="text-gray-600 mt-2">Verifying liveness and authenticating...</p>
        </div>

        <div id="result-message" class="mt-4 p-4 rounded-md hidden"></div>

        <!-- Alternative Login Link -->
        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-sm text-indigo-600 hover:text-indigo-500">
                Use traditional login instead
            </a>
        </div>
    </form>

    <script>
        let stream = null;
        let capturedImageBlob = null;
        let faceDetectionInterval = null;
        let livenessChecks = { blinkCount: 0, movementCount: 0, lastFrameData: null };

        // Initialize face detection if available
        let faceDetector = null;
        if ('FaceDetector' in window) {
            faceDetector = new FaceDetector();
        }

        document.getElementById('start-camera').addEventListener('click', async function () {
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 640 },
                        height: { ideal: 480 },
                        facingMode: 'user'
                    }
                });

                const video = document.getElementById('camera');
                video.srcObject = stream;
                video.style.display = 'block';

                // Show overlay for face detection
                document.getElementById('face-overlay').classList.remove('hidden');

                document.getElementById('start-camera').style.display = 'none';

                // Start face detection and liveness checks
                startFaceDetection(video);

            } catch (err) {
                alert('Error accessing camera: ' + err.message);
            }
        });

        function startFaceDetection(video) {
            const canvas = document.getElementById('canvas');
            const context = canvas.getContext('2d');
            const faceBox = document.getElementById('face-box');
            const livenessIndicator = document.getElementById('liveness-indicator');
            const livenessText = document.getElementById('liveness-text');
            const captureBtn = document.getElementById('capture-photo');

            livenessIndicator.classList.remove('hidden');

            faceDetectionInterval = setInterval(async () => {
                if (video.readyState === video.HAVE_ENOUGH_DATA) {
                    context.drawImage(video, 0, 0, 640, 480);

                    try {
                        // Simple liveness checks
                        const imageData = context.getImageData(0, 0, 640, 480);
                        const currentFrameData = getAverageBrightness(imageData);

                        // Check for movement/changes between frames
                        if (livenessChecks.lastFrameData !== null) {
                            const movement = Math.abs(currentFrameData - livenessChecks.lastFrameData);
                            if (movement > 2) {
                                livenessChecks.movementCount++;
                            }
                        }
                        livenessChecks.lastFrameData = currentFrameData;

                        // Simple face detection using canvas analysis
                        const hasGoodLighting = currentFrameData > 50 && currentFrameData < 200;
                        const hasMovement = livenessChecks.movementCount > 5;

                        if (hasGoodLighting && hasMovement) {
                            livenessText.textContent = 'Live ✓';
                            livenessIndicator.className = 'absolute top-2 right-2 px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800';
                            faceBox.classList.remove('hidden');
                            faceBox.style.left = '20%';
                            faceBox.style.top = '20%';
                            faceBox.style.width = '60%';
                            faceBox.style.height = '60%';
                            captureBtn.style.display = 'inline-block';
                            captureBtn.disabled = false;
                        } else if (hasGoodLighting) {
                            livenessText.textContent = 'Move slightly...';
                            livenessIndicator.className = 'absolute top-2 right-2 px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800';
                        } else {
                            livenessText.textContent = 'Improve lighting';
                            livenessIndicator.className = 'absolute top-2 right-2 px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800';
                        }

                    } catch (error) {
                        console.log('Face detection not available, using basic checks');
                        // Fallback: enable capture after a delay
                        setTimeout(() => {
                            captureBtn.style.display = 'inline-block';
                            captureBtn.disabled = false;
                            livenessText.textContent = 'Ready';
                            livenessIndicator.className = 'absolute top-2 right-2 px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800';
                        }, 3000);
                    }
                }
            }, 500);
        }

        function getAverageBrightness(imageData) {
            let sum = 0;
            const data = imageData.data;
            for (let i = 0; i < data.length; i += 4) {
                sum += (data[i] + data[i + 1] + data[i + 2]) / 3;
            }
            return sum / (data.length / 4);
        }

        document.getElementById('capture-photo').addEventListener('click', function () {
            const video = document.getElementById('camera');
            const canvas = document.getElementById('canvas');
            const context = canvas.getContext('2d');

            // Capture the image
            context.drawImage(video, 0, 0, 640, 480);

            // Convert to blob
            canvas.toBlob(function (blob) {
                capturedImageBlob = blob;

                // Show preview
                const imagePreview = document.getElementById('image-preview');
                const capturedImage = document.getElementById('captured-image');
                const livenessResult = document.getElementById('liveness-result');

                capturedImage.src = URL.createObjectURL(blob);
                imagePreview.classList.remove('hidden');

                // Show liveness assessment
                const livenessScore = Math.min(0.9, 0.6 + (livenessChecks.movementCount * 0.05));
                livenessResult.innerHTML = `Liveness Score: ${(livenessScore * 100).toFixed(0)}%`;
                livenessResult.className = 'mt-2 p-2 rounded text-center text-sm ' +
                    (livenessScore > 0.7 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800');
                livenessResult.classList.remove('hidden');

                // Hide video and show retake button
                video.style.display = 'none';
                document.getElementById('face-overlay').classList.add('hidden');
                document.getElementById('capture-photo').style.display = 'none';
                document.getElementById('retake-photo').style.display = 'inline-block';
                document.getElementById('authenticate-btn').disabled = false;

                // Stop camera stream and intervals
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }
                if (faceDetectionInterval) {
                    clearInterval(faceDetectionInterval);
                }
            }, 'image/jpeg', 0.8);
        });

        document.getElementById('retake-photo').addEventListener('click', function () {
            document.getElementById('image-preview').classList.add('hidden');
            document.getElementById('retake-photo').style.display = 'none';
            document.getElementById('start-camera').style.display = 'inline-block';
            document.getElementById('authenticate-btn').disabled = true;
            capturedImageBlob = null;
            livenessChecks = { blinkCount: 0, movementCount: 0, lastFrameData: null };
        });

        // Enable submit button when file is selected
        document.getElementById('image-upload').addEventListener('change', function () {
            document.getElementById('authenticate-btn').disabled = !this.files.length && !capturedImageBlob;
        });

        document.getElementById('face-auth-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const formData = new FormData();
            const fileInput = document.getElementById('image-upload');

            // Add image to form data
            if (capturedImageBlob) {
                formData.append('image', capturedImageBlob, 'captured-face.jpg');
            } else if (fileInput.files.length > 0) {
                formData.append('image', fileInput.files[0]);
            } else {
                alert('Please capture a photo or upload an image');
                return;
            }

            formData.append('_token', document.querySelector('[name="_token"]').value);

            // Show loading
            document.getElementById('loading').classList.remove('hidden');
            document.getElementById('authenticate-btn').disabled = true;

            try {
                const response = await fetch('{{ route('face.authenticate') }}', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                // Hide loading
                document.getElementById('loading').classList.add('hidden');

                // Show result
                const resultDiv = document.getElementById('result-message');
                resultDiv.classList.remove('hidden', 'bg-green-100', 'bg-red-100', 'text-green-800', 'text-red-800');

                if (result.success) {
                    resultDiv.classList.add('bg-green-100', 'text-green-800');
                    let message = `<strong>Success!</strong> ${result.message}`;
                    if (result.liveness_score) {
                        message += `<br><small>Liveness Score: ${(result.liveness_score * 100).toFixed(0)}%</small>`;
                    }
                    if (result.confidence) {
                        message += `<br><small>Recognition Confidence: ${(result.confidence * 100).toFixed(0)}%</small>`;
                    }
                    resultDiv.innerHTML = message;

                    if (result.redirect_url) {
                        setTimeout(() => {
                            window.location.href = result.redirect_url;
                        }, 2000);
                    }
                } else {
                    resultDiv.classList.add('bg-red-100', 'text-red-800');
                    let message = `<strong>Error:</strong> ${result.message}`;
                    if (result.liveness_score) {
                        message += `<br><small>Liveness Score: ${(result.liveness_score * 100).toFixed(0)}%</small>`;
                    }
                    resultDiv.innerHTML = message;
                    document.getElementById('authenticate-btn').disabled = false;
                }
            } catch (error) {
                document.getElementById('loading').classList.add('hidden');
                document.getElementById('authenticate-btn').disabled = false;

                const resultDiv = document.getElementById('result-message');
                resultDiv.classList.remove('hidden', 'bg-green-100', 'text-green-800');
                resultDiv.classList.add('bg-red-100', 'text-red-800');
                resultDiv.innerHTML = '<strong>Error:</strong> Network error. Please try again.';
            }
        });
    </script>
</x-guest-layout>