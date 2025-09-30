<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SimpleFaceApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

class LivenessController extends Controller
{
    protected $faceApiService;

    public function __construct(SimpleFaceApiService $faceApiService)
    {
        $this->faceApiService = $faceApiService;
    }

    /**
     * Show liveness registration form
     */
    public function showLivenessRegister()
    {
        return view('liveness.register');
    }

    /**
     * Process liveness registration
     */
    public function processLivenessRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'face_images' => 'required|array|min:3|max:5',
            'face_images.*' => 'required|string', // Base64 images
            'liveness_actions' => 'required|array|min:3',
            'liveness_actions.*' => 'required|in:blink,smile,turn_left,turn_right,nod'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $faceImages = $request->input('face_images');
            $livenessActions = $request->input('liveness_actions');

            Log::info('Liveness registration started', [
                'user_data' => [
                    'name' => $request->name,
                    'email' => $request->email
                ],
                'face_images_count' => count($faceImages),
                'liveness_actions' => $livenessActions
            ]);

            // Test Azure Face API connectivity first
            Log::info('Testing Azure Face API connectivity...');

            // Try a simple detection on the first image to verify API is working
            $testImage = $faceImages[0];
            if (strpos($testImage, 'data:image') === 0) {
                $testImage = substr($testImage, strpos($testImage, ',') + 1);
            }

            $testResult = $this->faceApiService->detectFaces($testImage, [], true, true);
            if ($testResult === null) {
                Log::error('Azure Face API connectivity test failed');
                return response()->json([
                    'success' => false,
                    'message' => 'Azure Face API service is currently unavailable. Please try again later.'
                ], 503);
            }

            Log::info('Azure Face API connectivity test passed', [
                'test_faces_detected' => count($testResult)
            ]);

            // Validate each face image for liveness
            $validatedFaces = [];
            $livenessScores = [];

            Log::info('Starting face validation', [
                'image_count' => count($faceImages),
                'actions' => $livenessActions
            ]);

            foreach ($faceImages as $index => $imageData) {
                Log::info("Processing face image {$index}", [
                    'action' => $livenessActions[$index] ?? 'unknown',
                    'image_size_before' => strlen($imageData)
                ]);

                // Remove data URL prefix if present
                if (strpos($imageData, 'data:image') === 0) {
                    $imageData = substr($imageData, strpos($imageData, ',') + 1);
                }

                // Validate image quality
                $imageBytes = base64_decode($imageData);
                if ($imageBytes === false || strlen($imageBytes) < 1000) {
                    Log::error("Image quality validation failed for frame {$index}", [
                        'decode_success' => $imageBytes !== false,
                        'image_size' => $imageBytes ? strlen($imageBytes) : 0
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => "Invalid image quality for frame " . ($index + 1)
                    ], 400);
                }

                Log::info("Image quality validated for frame {$index}", [
                    'decoded_size' => strlen($imageBytes)
                ]);

                // Detect faces with Azure API
                $result = $this->faceApiService->detectFaces($imageData, [], true, true);

                Log::info("Face detection result for image {$index}", [
                    'faces_detected' => $result ? count($result) : 0,
                    'result_type' => gettype($result),
                    'is_null' => $result === null
                ]);

                if (empty($result)) {
                    return response()->json([
                        'success' => false,
                        'message' => "No face detected in frame " . ($index + 1)
                    ], 400);
                }

                if (count($result) > 1) {
                    return response()->json([
                        'success' => false,
                        'message' => "Multiple faces detected in frame " . ($index + 1) . ". Please ensure only your face is visible."
                    ], 400);
                }

                $faceData = $result[0];

                // Check liveness score
                if (!$faceData['is_live']) {
                    return response()->json([
                        'success' => false,
                        'message' => "Liveness check failed for frame " . ($index + 1) . ". Score: " . $faceData['liveness_score']
                    ], 400);
                }

                $validatedFaces[] = $faceData;
                $livenessScores[] = $faceData['liveness_score'];
            }

            // Calculate average liveness score
            $avgLivenessScore = array_sum($livenessScores) / count($livenessScores);

            Log::info('Liveness validation completed', [
                'avg_liveness_score' => $avgLivenessScore,
                'min_required_score' => config('azure.face_api.liveness.min_score', 0.7),
                'validated_faces_count' => count($validatedFaces)
            ]);

            if ($avgLivenessScore < config('azure.face_api.liveness.min_score', 0.7)) {
                return response()->json([
                    'success' => false,
                    'message' => "Overall liveness score too low: " . number_format($avgLivenessScore, 2)
                ], 400);
            }

            Log::info('Creating new user', [
                'name' => $request->name,
                'email' => $request->email
            ]);

            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            Log::info('User created successfully', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            // Store face data
            $faceMetadata = [
                'primary_face_id' => $validatedFaces[0]['faceId'],
                'all_faces' => $validatedFaces,
                'liveness_score' => $avgLivenessScore,
                'liveness_actions' => $livenessActions,
                'registration_method' => 'liveness_detection',
                'registered_at' => now()->toISOString()
            ];

            Log::info('Prepared face metadata', [
                'primary_face_id' => $validatedFaces[0]['faceId'] ?? 'missing',
                'faces_count' => count($validatedFaces),
                'metadata_size' => strlen(json_encode($faceMetadata))
            ]);

            // Save face images
            $faceImagePaths = [];
            Log::info('Starting to save face images', [
                'user_id' => $user->id,
                'images_to_save' => count($faceImages)
            ]);

            foreach ($faceImages as $index => $imageData) {
                // Handle data URL prefix
                $cleanImageData = $imageData;
                if (strpos($imageData, 'data:image') === 0) {
                    $cleanImageData = substr($imageData, strpos($imageData, ',') + 1);
                }

                $imageBytes = base64_decode($cleanImageData);
                $path = 'liveness_faces/' . $user->id . '_frame_' . ($index + 1) . '_' . time() . '.jpg';

                Log::info("Saving image {$index}", [
                    'path' => $path,
                    'size' => strlen($imageBytes)
                ]);

                Storage::disk('public')->put($path, $imageBytes);
                $faceImagePaths[] = $path;
            }

            Log::info('Face images saved successfully', [
                'paths_count' => count($faceImagePaths),
                'paths' => $faceImagePaths
            ]);

            // Update user with face data
            Log::info('Updating user with face data', [
                'user_id' => $user->id,
                'primary_image_path' => $faceImagePaths[0] ?? 'none',
                'metadata_keys' => array_keys($faceMetadata)
            ]);

            $user->update([
                'azure_person_id' => json_encode($faceMetadata),
                'face_image_path' => $faceImagePaths[0], // Primary image
                'face_registered_at' => now()
            ]);

            Log::info('User updated successfully with face data', [
                'user_id' => $user->id,
                'azure_person_id_length' => strlen($user->azure_person_id),
                'face_registered_at' => $user->face_registered_at
            ]);

            Log::info('Liveness registration completed', [
                'user_id' => $user->id,
                'liveness_score' => $avgLivenessScore,
                'actions' => $livenessActions
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Registration completed successfully with liveness verification!',
                'data' => [
                    'user_id' => $user->id,
                    'liveness_score' => $avgLivenessScore,
                    'frames_processed' => count($faceImages)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Liveness registration error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request_data' => [
                    'name' => $request->input('name'),
                    'email' => $request->input('email'),
                    'face_images_count' => count($request->input('face_images', [])),
                    'liveness_actions' => $request->input('liveness_actions', [])
                ]
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Registration failed: ' . $e->getMessage(),
                'debug_info' => [
                    'error_type' => get_class($e),
                    'error_code' => $e->getCode(),
                    'timestamp' => now()->toISOString()
                ]
            ], 500);
        }
    }

    /**
     * Show liveness login form
     */
    public function showLivenessLogin()
    {
        return view('liveness.login');
    }

    /**
     * Process liveness login
     */
    public function processLivenessLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'face_images' => 'required|array|min:2|max:4',
            'face_images.*' => 'required|string',
            'liveness_actions' => 'required|array|min:2',
            'liveness_actions.*' => 'required|in:blink,smile,turn_left,turn_right,nod'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $email = $request->input('email');
            $faceImages = $request->input('face_images');
            $livenessActions = $request->input('liveness_actions');

            // Find user
            $user = User::where('email', $email)->first();

            if (!$user || empty($user->azure_person_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or face not registered.'
                ], 404);
            }

            $registeredFaceData = json_decode($user->azure_person_id, true);

            // Validate current face images for liveness
            $currentFaces = [];
            $livenessScores = [];

            foreach ($faceImages as $index => $imageData) {
                if (strpos($imageData, 'data:image') === 0) {
                    $imageData = substr($imageData, strpos($imageData, ',') + 1);
                }

                $imageBytes = base64_decode($imageData);
                if ($imageBytes === false || strlen($imageBytes) < 1000) {
                    return response()->json([
                        'success' => false,
                        'message' => "Invalid image quality for frame " . ($index + 1)
                    ], 400);
                }

                $result = $this->faceApiService->detectFaces($imageData, [], true, true);

                if (empty($result)) {
                    return response()->json([
                        'success' => false,
                        'message' => "No face detected in frame " . ($index + 1)
                    ], 400);
                }

                if (count($result) > 1) {
                    return response()->json([
                        'success' => false,
                        'message' => "Multiple faces detected in frame " . ($index + 1)
                    ], 400);
                }

                $faceData = $result[0];

                if (!$faceData['is_live']) {
                    return response()->json([
                        'success' => false,
                        'message' => "Liveness check failed for frame " . ($index + 1)
                    ], 400);
                }

                $currentFaces[] = $faceData;
                $livenessScores[] = $faceData['liveness_score'];
            }

            $avgLivenessScore = array_sum($livenessScores) / count($livenessScores);

            if ($avgLivenessScore < config('azure.face_api.liveness.min_score', 0.7)) {
                return response()->json([
                    'success' => false,
                    'message' => "Liveness verification failed. Score: " . number_format($avgLivenessScore, 2)
                ], 400);
            }

            // Verify face against registered face(s)
            $verificationResults = [];
            $registeredFaceId = $registeredFaceData['primary_face_id'];

            foreach ($currentFaces as $currentFace) {
                $verifyResult = $this->faceApiService->verifyFaces($registeredFaceId, $currentFace['faceId']);

                if ($verifyResult && isset($verifyResult['isIdentical'])) {
                    $verificationResults[] = [
                        'is_identical' => $verifyResult['isIdentical'],
                        'confidence' => $verifyResult['confidence'] ?? 0
                    ];
                }
            }

            if (empty($verificationResults)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Face verification failed - unable to compare faces.'
                ], 400);
            }

            // Check if any verification passed
            $bestMatch = collect($verificationResults)->sortByDesc('confidence')->first();
            $minConfidence = config('azure.face_api.liveness.confidence_threshold', 0.7);

            if (!$bestMatch['is_identical'] || $bestMatch['confidence'] < $minConfidence) {
                return response()->json([
                    'success' => false,
                    'message' => 'Face verification failed. Confidence: ' . number_format($bestMatch['confidence'], 2)
                ], 401);
            }

            // Login successful
            Auth::login($user);

            Log::info('Liveness login successful', [
                'user_id' => $user->id,
                'liveness_score' => $avgLivenessScore,
                'confidence' => $bestMatch['confidence'],
                'actions' => $livenessActions
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Login successful with liveness verification!',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email
                    ],
                    'liveness_score' => $avgLivenessScore,
                    'confidence' => $bestMatch['confidence'],
                    'redirect_url' => route('dashboard')
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Liveness login error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Login failed. Please try again.'
            ], 500);
        }
    }

    /**
     * Get liveness instructions for user
     */
    public function getLivenessInstructions()
    {
        return response()->json([
            'success' => true,
            'instructions' => [
                'registration' => [
                    'steps' => [
                        'Position your face in the center of the camera',
                        'Follow the on-screen prompts for each action',
                        'Perform each action naturally and clearly',
                        'Ensure good lighting and avoid shadows',
                        'Keep your face fully visible throughout'
                    ],
                    'actions' => [
                        'blink' => 'Blink your eyes naturally',
                        'smile' => 'Smile genuinely',
                        'turn_left' => 'Turn your head slightly to the left',
                        'turn_right' => 'Turn your head slightly to the right',
                        'nod' => 'Nod your head up and down'
                    ]
                ],
                'login' => [
                    'steps' => [
                        'Enter your email address',
                        'Position your face in the camera view',
                        'Follow the prompted liveness actions',
                        'Stay still between actions for clear capture'
                    ]
                ]
            ]
        ]);
    }
}