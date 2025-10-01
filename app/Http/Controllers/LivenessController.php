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
            'face_images' => 'required|array|min:1|max:5',
            'face_images.*' => 'required|string', // Base64 images
            'liveness_actions' => 'array|min:1',
            'liveness_actions.*' => 'in:blink,smile,turn_left,turn_right,nod'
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

            Log::info('Liveness registration started for: ' . $request->email);

            // Test Azure Face API connectivity first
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

            // Validate each face image for liveness
            $validatedFaces = [];
            $livenessScores = [];

            foreach ($faceImages as $index => $imageData) {
                // Remove data URL prefix if present
                if (strpos($imageData, 'data:image') === 0) {
                    $imageData = substr($imageData, strpos($imageData, ',') + 1);
                }

                // Validate image quality
                $imageBytes = base64_decode($imageData);
                if ($imageBytes === false || strlen($imageBytes) < 1000) {
                    return response()->json([
                        'success' => false,
                        'message' => "Invalid image quality for frame " . ($index + 1)
                    ], 400);
                }

                // Detect faces with Azure API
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

            if ($avgLivenessScore < config('azure.face_api.liveness.min_score', 0.7)) {
                return response()->json([
                    'success' => false,
                    'message' => "Overall liveness score too low: " . number_format($avgLivenessScore, 2)
                ], 400);
            }

            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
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

            // Save face images
            $faceImagePaths = [];
            foreach ($faceImages as $index => $imageData) {
                // Handle data URL prefix
                $cleanImageData = $imageData;
                if (strpos($imageData, 'data:image') === 0) {
                    $cleanImageData = substr($imageData, strpos($imageData, ',') + 1);
                }

                $imageBytes = base64_decode($cleanImageData);
                $path = 'liveness_faces/' . $user->id . '_frame_' . ($index + 1) . '_' . time() . '.jpg';
                Storage::disk('public')->put($path, $imageBytes);
                $faceImagePaths[] = $path;
            }

            // Update user with face data
            $user->update([
                'azure_person_id' => json_encode($faceMetadata),
                'face_image_path' => $faceImagePaths[0], // Primary image
                'face_registered_at' => now()
            ]);

            Log::info('Liveness registration completed for user: ' . $user->id);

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
            Log::error('Liveness registration error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Registration failed: ' . $e->getMessage()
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
        // Check if this is simple mode (single image) or complex mode (multiple images)
        $isSimpleMode = $request->input('simple_mode', false) || $request->has('face_image');

        if ($isSimpleMode) {
            // Simple mode validation - single image
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'face_image' => 'required|string'
            ]);
        } else {
            // Complex mode validation - multiple images and actions
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'face_images' => 'required|array|min:2|max:4',
                'face_images.*' => 'required|string',
                'liveness_actions' => 'required|array|min:2',
                'liveness_actions.*' => 'required|in:blink,smile,turn_left,turn_right,nod'
            ]);
        }

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $email = $request->input('email');

            // Find user
            $user = User::where('email', $email)->first();

            if (!$user || empty($user->azure_person_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or face not registered.'
                ], 404);
            }

            if ($isSimpleMode) {
                return $this->processSimpleLogin($request, $user);
            } else {
                return $this->processComplexLogin($request, $user);
            }

        } catch (\Exception $e) {
            Log::error('Liveness login error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Login failed due to a system error.'
            ], 500);
        }
    }

    /**
     * Process simple login with single image
     */
    private function processSimpleLogin(Request $request, User $user)
    {
        $faceImage = $request->input('face_image');

        // Clean base64 data
        if (strpos($faceImage, 'data:image') === 0) {
            $faceImage = substr($faceImage, strpos($faceImage, ',') + 1);
        }

        // Validate image
        $imageBytes = base64_decode($faceImage);
        if ($imageBytes === false || strlen($imageBytes) < 1000) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image quality'
            ], 400);
        }

        // Detect faces in the image
        $result = $this->faceApiService->detectFaces($faceImage, [], true, true);

        if (!$result || count($result) === 0) {
            return response()->json([
                'success' => false,
                'message' => 'No face detected in the image'
            ], 400);
        }

        if (count($result) > 1) {
            return response()->json([
                'success' => false,
                'message' => 'Multiple faces detected. Please ensure only one face is visible'
            ], 400);
        }

        $detectedFace = $result[0];

        // Get registered face data
        $registeredFaceData = json_decode($user->azure_person_id, true);

        if (!$registeredFaceData || !isset($registeredFaceData['primary_face_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'User face registration data is invalid'
            ], 400);
        }

        // Verify the face against registered face
        $verificationResult = $this->faceApiService->verifyFaces(
            $registeredFaceData['primary_face_id'],
            $detectedFace['faceId']
        );

        if (!$verificationResult || !$verificationResult['isIdentical']) {
            return response()->json([
                'success' => false,
                'message' => 'Face verification failed. Please try again'
            ], 401);
        }

        // Check confidence level
        $confidence = $verificationResult['confidence'] ?? 0;
        if ($confidence < 0.6) {
            return response()->json([
                'success' => false,
                'message' => 'Face match confidence too low. Please try again with better lighting'
            ], 401);
        }

        // Login successful
        Auth::login($user);

        Log::info('Simple liveness login successful', [
            'user_id' => $user->id,
            'email' => $user->email,
            'confidence' => $confidence
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email
            ],
            'redirect' => '/dashboard'
        ]);
    }

    /**
     * Process complex login with multiple images and liveness actions
     */
    private function processComplexLogin(Request $request, User $user)
    {
        try {
            $faceImages = $request->input('face_images');
            $livenessActions = $request->input('liveness_actions');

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