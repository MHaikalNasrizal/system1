<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Face Detection Debug</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-center mb-8">Face Detection Debug Tool</h1>
            
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Camera Section -->
                    <div class="space-y-4">
                        <h2 class="text-xl font-semibold">Camera Capture</h2>
                        <div class="relative">
                            <video id="video" class="w-full h-64 bg-black rounded" autoplay muted playsinline></video>
                            <canvas id="canvas" class="hidden"></canvas>
                        </div>
                        <div class="flex gap-2">
                            <button id="startCamera" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                Start Camera
                            </button>
                            <button id="capturePhoto" class="flex-1 bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 disabled:opacity-50" disabled>
                                Capture Photo
                            </button>
                        </div>
                    </div>

                    <!-- Upload Section -->
                    <div class="space-y-4">
                        <h2 class="text-xl font-semibold">File Upload</h2>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                            <input type="file" id="fileInput" accept="image/*" class="hidden">
                            <div id="uploadArea" class="cursor-pointer">
                                <p class="text-gray-500">Click to upload an image</p>
                                <p class="text-sm text-gray-400">JPG, PNG up to 5MB</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preview and Results -->
                <div class="mt-8">
                    <h2 class="text-xl font-semibold mb-4">Image Preview & Analysis</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <img id="preview" class="w-full h-64 object-cover bg-gray-200 rounded" style="display: none;">
                            <div id="previewPlaceholder" class="w-full h-64 bg-gray-200 rounded flex items-center justify-center">
                                <span class="text-gray-500">No image selected</span>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-2">Detection Results:</h3>
                            <div id="results" class="bg-gray-50 p-4 rounded text-sm font-mono min-h-32 overflow-auto">
                                No analysis performed yet
                            </div>
                            <button id="analyzeImage" class="mt-4 w-full bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600 disabled:opacity-50" disabled>
                                Analyze with Azure Face API
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Debug Logs -->
                <div class="mt-8">
                    <h2 class="text-xl font-semibold mb-4">Debug Logs</h2>
                    <div id="debugLogs" class="bg-black text-green-400 p-4 rounded font-mono text-sm h-32 overflow-auto">
                        Debug logs will appear here...
                    </div>
                    <button id="clearLogs" class="mt-2 bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Clear Logs
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentImageData = null;
        let stream = null;

        // Elements
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d');
        const startCameraBtn = document.getElementById('startCamera');
        const captureBtn = document.getElementById('capturePhoto');
        const fileInput = document.getElementById('fileInput');
        const uploadArea = document.getElementById('uploadArea');
        const preview = document.getElementById('preview');
        const previewPlaceholder = document.getElementById('previewPlaceholder');
        const analyzeBtn = document.getElementById('analyzeImage');
        const results = document.getElementById('results');
        const debugLogs = document.getElementById('debugLogs');
        const clearLogsBtn = document.getElementById('clearLogs');

        // Debug logging
        function log(message, type = 'info') {
            const timestamp = new Date().toLocaleTimeString();
            const logEntry = `[${timestamp}] ${type.toUpperCase()}: ${message}\n`;
            debugLogs.textContent += logEntry;
            debugLogs.scrollTop = debugLogs.scrollHeight;
            console.log(logEntry);
        }

        // Camera functions
        startCameraBtn.addEventListener('click', async () => {
            try {
                log('Requesting camera access...');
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
                    captureBtn.disabled = false;
                    startCameraBtn.textContent = 'Camera Active';
                    startCameraBtn.disabled = true;
                };
            } catch (error) {
                log(`Camera error: ${error.message}`, 'error');
            }
        });

        captureBtn.addEventListener('click', () => {
            if (video.videoWidth === 0) {
                log('Video not ready', 'error');
                return;
            }

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0);
            
            const imageData = canvas.toDataURL('image/jpeg', 0.8);
            displayImage(imageData);
            log(`Photo captured: ${canvas.width}x${canvas.height}`);
        });

        // File upload
        uploadArea.addEventListener('click', () => fileInput.click());
        
        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                log(`File selected: ${file.name} (${(file.size/1024/1024).toFixed(2)}MB)`);
                const reader = new FileReader();
                reader.onload = (e) => {
                    displayImage(e.target.result);
                };
                reader.readAsDataURL(file);
            }
        });

        function displayImage(imageData) {
            currentImageData = imageData;
            preview.src = imageData;
            preview.style.display = 'block';
            previewPlaceholder.style.display = 'none';
            analyzeBtn.disabled = false;
            
            // Get image info
            const img = new Image();
            img.onload = () => {
                log(`Image loaded: ${img.width}x${img.height}, Size: ${(imageData.length/1024).toFixed(2)}KB`);
            };
            img.src = imageData;
        }

        // Analysis
        analyzeBtn.addEventListener('click', async () => {
            if (!currentImageData) {
                log('No image to analyze', 'error');
                return;
            }

            try {
                analyzeBtn.disabled = true;
                results.textContent = 'Analyzing...';
                log('Starting Azure Face API analysis...');

                const response = await fetch('{{ route("facial.debug.analyze") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        image_data: currentImageData
                    })
                });

                const result = await response.json();
                
                log(`API Response: ${response.status} ${response.statusText}`);
                results.textContent = JSON.stringify(result, null, 2);
                
                if (result.success) {
                    log(`Faces detected: ${result.faces ? result.faces.length : 0}`);
                } else {
                    log(`Error: ${result.message}`, 'error');
                }
            } catch (error) {
                log(`Analysis error: ${error.message}`, 'error');
                results.textContent = `Error: ${error.message}`;
            } finally {
                analyzeBtn.disabled = false;
            }
        });

        clearLogsBtn.addEventListener('click', () => {
            debugLogs.textContent = 'Debug logs cleared...\n';
        });

        // Initial log
        log('Debug tool initialized');
    </script>
</body>
</html>