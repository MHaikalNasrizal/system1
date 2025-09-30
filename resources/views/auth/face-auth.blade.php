<x-guest-layout>
    <form id="face-auth-form">
        @csrf

        <div class="mb-4 text-center">
            <h2 class="text-xl font-bold text-gray-900">Face Authentication</h2>
            <p class="text-gray-600 mt-2">Use your camera or upload an image to authenticate</p>
        </div>

        <!-- Camera Section -->
        <div class="mb-6">
            <div class="relative">
                <video id="camera" width="100%" height="300" autoplay
                    style="display: none; border-radius: 8px;"></video>
                <canvas id="canvas" width="640" height="480" style="display: none;"></canvas>
                <div id="image-preview" class="hidden">
                    <img id="captured-image" src="" alt="Captured" class="w-full h-64 object-cover rounded-lg">
                </div>
            </div>

            <div class="flex justify-center space-x-4 mt-4">
                <button type="button" id="start-camera"
                    class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    Start Camera
                </button>
                <button type="button" id="capture-photo"
                    class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600" style="display: none;">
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
                <label for="image-upload" class="block text-sm font-medium text-gray-700">Upload Image</label>
                <input type="file" id="image-upload" name="image" accept="image/*" class="mt-1 block w-full">
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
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
            <p class="text-gray-600 mt-2">Authenticating...</p>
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

        document.getElementById('start-camera').addEventListener('click', async function () {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: true });
                const video = document.getElementById('camera');
                video.srcObject = stream;
                video.style.display = 'block';

                document.getElementById('start-camera').style.display = 'none';
                document.getElementById('capture-photo').style.display = 'inline-block';
            } catch (err) {
                alert('Error accessing camera: ' + err.message);
            }
        });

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
                capturedImage.src = URL.createObjectURL(blob);
                imagePreview.classList.remove('hidden');

                // Hide video and show retake button
                video.style.display = 'none';
                document.getElementById('capture-photo').style.display = 'none';
                document.getElementById('retake-photo').style.display = 'inline-block';
                document.getElementById('authenticate-btn').disabled = false;

                // Stop camera stream
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }
            }, 'image/jpeg', 0.8);
        });

        document.getElementById('retake-photo').addEventListener('click', function () {
            document.getElementById('image-preview').classList.add('hidden');
            document.getElementById('retake-photo').style.display = 'none';
            document.getElementById('start-camera').style.display = 'inline-block';
            document.getElementById('authenticate-btn').disabled = true;
            capturedImageBlob = null;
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
                    resultDiv.innerHTML = `<strong>Success!</strong> ${result.message}`;

                    if (result.redirect_url) {
                        setTimeout(() => {
                            window.location.href = result.redirect_url;
                        }, 1500);
                    }
                } else {
                    resultDiv.classList.add('bg-red-100', 'text-red-800');
                    resultDiv.innerHTML = `<strong>Error:</strong> ${result.message}`;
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