<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SimpleFaceApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FacialRegisterController extends Controller
{
    protected $faceApiService;

    public function __construct(SimpleFaceApiService $faceApiService)
    {
        $this->faceApiService = $faceApiService;
    }

    /**
     * Show the facial register dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $hasFaceRegistered = !empty($user->azure_person_id);

        // Get registration statistics
        $totalRegistrations = User::whereNotNull('azure_person_id')->count();
        $recentRegistrations = User::whereNotNull('face_registered_at')
            ->where('face_registered_at', '>=', now()->subDays(7))
            ->count();

        return view('facial.register.index', compact(
            'user',
            'hasFaceRegistered',
            'totalRegistrations',
            'recentRegistrations'
        ));
    }

    /**
     * Show the quick facial registration form
     */
    public function quickRegister()
    {
        $user = Auth::user();
        $hasFaceRegistered = !empty($user->azure_person_id);

        return view('facial.register.quick', compact('user', 'hasFaceRegistered'));
    }

    /**
     * Process quick facial registration
     */
    public function processQuickRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'face_image' => 'required|string', // Base64 image data
            'image_type' => 'required|in:camera,upload'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image data provided.',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $user = Auth::user();
            $imageData = $request->input('face_image');

            // Remove data URL prefix if present
            if (strpos($imageData, 'data:image') === 0) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
            }

            // Decode base64 image to validate format
            $imageBytes = base64_decode($imageData);

            if ($imageBytes === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid image format.'
                ], 400);
            }

            // Use base64 data directly with Azure API (no temp files needed)
            $result = $this->faceApiService->registerUserFace($user, $imageData, true); // true for base64

            if ($result['success']) {
                // Save to permanent storage  
                $imageBytes = base64_decode($imageData);
                $permanentPath = 'face_images/' . $user->id . '_' . time() . '.jpg';
                Storage::disk('public')->put($permanentPath, $imageBytes);

                // Update user record
                $user->update([
                    'azure_person_id' => json_encode($result['face_metadata']),
                    'face_image_path' => $permanentPath,
                    'face_registered_at' => now()
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Face registered successfully!',
                    'data' => [
                        'liveness_score' => $result['face_metadata']['liveness_score'],
                        'registered_at' => $user->face_registered_at->format('M d, Y \a\t g:i A')
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Quick face registration error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred during registration. Please try again.'
            ], 500);
        }
    }

    /**
     * Show facial recognition management dashboard
     */
    public function managementDashboard()
    {
        $registeredUsers = User::whereNotNull('azure_person_id')
            ->orderBy('face_registered_at', 'desc')
            ->paginate(20);

        $stats = [
            'total_users' => User::count(),
            'registered_faces' => User::whereNotNull('azure_person_id')->count(),
            'today_registrations' => User::whereDate('face_registered_at', today())->count(),
            'this_week_registrations' => User::where('face_registered_at', '>=', now()->subDays(7))->count()
        ];

        return view('facial.register.management', compact('registeredUsers', 'stats'));
    }

    /**
     * Bulk facial registration upload
     */
    public function bulkRegister()
    {
        return view('facial.register.bulk');
    }

    /**
     * Process bulk facial registration
     */
    public function processBulkRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'users' => 'required|array|min:1',
            'users.*.user_id' => 'required|exists:users,id',
            'users.*.face_image' => 'required|image|mimes:jpeg,png,jpg|max:5120'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 400);
        }

        $results = [];
        $successCount = 0;
        $failCount = 0;

        foreach ($request->input('users') as $index => $userData) {
            try {
                $user = User::find($userData['user_id']);
                $image = $request->file("users.{$index}.face_image");

                // Save image temporarily
                $tempPath = $image->store('temp', 'local');
                $fullTempPath = storage_path('app/' . $tempPath);

                // Convert to URL for Azure API
                $imageUrl = $this->createImageUrl($fullTempPath);

                // Register face
                $result = $this->faceApiService->registerUserFace($user, $imageUrl);

                if ($result['success']) {
                    // Save to permanent storage
                    $permanentPath = $image->store('face_images', 'public');

                    // Update user record
                    $user->update([
                        'azure_person_id' => json_encode($result['face_metadata']),
                        'face_image_path' => $permanentPath,
                        'face_registered_at' => now()
                    ]);

                    $results[] = [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'success' => true,
                        'message' => 'Face registered successfully'
                    ];
                    $successCount++;
                } else {
                    $results[] = [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'success' => false,
                        'message' => $result['message']
                    ];
                    $failCount++;
                }

                // Clean up temp file
                Storage::disk('local')->delete($tempPath);

            } catch (\Exception $e) {
                $results[] = [
                    'user_id' => $userData['user_id'],
                    'user_name' => User::find($userData['user_id'])->name ?? 'Unknown',
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ];
                $failCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Bulk registration completed. {$successCount} successful, {$failCount} failed.",
            'summary' => [
                'total' => count($results),
                'successful' => $successCount,
                'failed' => $failCount
            ],
            'results' => $results
        ]);
    }

    /**
     * Remove facial registration
     */
    public function removeFacialRegistration(Request $request)
    {
        $userId = $request->input('user_id') ?: Auth::id();
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.'
            ], 404);
        }

        // Check permissions
        if ($userId !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to remove this registration.'
            ], 403);
        }

        try {
            // Remove face image from storage
            if ($user->face_image_path) {
                Storage::disk('public')->delete($user->face_image_path);
            }

            // Clear face data from user record
            $user->update([
                'azure_person_id' => null,
                'face_image_path' => null,
                'face_registered_at' => null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Face registration removed successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error removing face registration: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while removing the registration.'
            ], 500);
        }
    }

    /**
     * Get facial registration statistics
     */
    public function getStatistics()
    {
        $stats = [
            'total_users' => User::count(),
            'registered_faces' => User::whereNotNull('azure_person_id')->count(),
            'today_registrations' => User::whereDate('face_registered_at', today())->count(),
            'this_week_registrations' => User::where('face_registered_at', '>=', now()->subDays(7))->count(),
            'this_month_registrations' => User::where('face_registered_at', '>=', now()->subMonth())->count(),
            'registration_percentage' => User::count() > 0 ?
                round((User::whereNotNull('azure_person_id')->count() / User::count()) * 100, 2) : 0
        ];

        // Daily registrations for the last 7 days
        $dailyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dailyStats[] = [
                'date' => $date->format('M d'),
                'count' => User::whereDate('face_registered_at', $date)->count()
            ];
        }

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'daily_registrations' => $dailyStats
        ]);
    }

    /**
     * Create image URL from file path
     */
    private function createImageUrl($filePath)
    {
        // For local development, you might need to create a temporary URL
        // This is a simplified approach - in production, use proper image hosting
        return 'data:image/jpeg;base64,' . base64_encode(file_get_contents($filePath));
    }

    /**
     * Test facial recognition system
     */
    public function testSystem()
    {
        try {
            // Test with a simple detection
            $testImageUrl = 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/50/Vd-Orig.png/256px-Vd-Orig.png';
            $result = $this->faceApiService->detectFaces($testImageUrl);

            return response()->json([
                'success' => true,
                'message' => 'Facial recognition system is working properly.',
                'test_result' => $result,
                'system_info' => [
                    'api_endpoint' => config('azure.face_api.endpoint'),
                    'api_version' => config('azure.face_api.version'),
                    'key_configured' => !empty(config('azure.face_api.key'))
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'System test failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show debug tool for face detection testing
     */
    public function debug()
    {
        return view('facial.debug');
    }

    /**
     * Analyze image with Azure Face API for debugging
     */
    public function debugAnalyze(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image_data' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image data',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $imageData = $request->input('image_data');

            // Remove data URL prefix if present
            if (strpos($imageData, 'data:image') === 0) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
            }

            // Validate base64
            $imageBytes = base64_decode($imageData);
            if ($imageBytes === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid base64 image data'
                ], 400);
            }

            Log::info('Debug analyze - Image size: ' . strlen($imageBytes) . ' bytes');

            // Analyze with Azure Face API
            $result = $this->faceApiService->detectFaces($imageData, [], true, true);

            return response()->json([
                'success' => true,
                'faces' => $result,
                'debug_info' => [
                    'image_size_bytes' => strlen($imageBytes),
                    'base64_size' => strlen($imageData),
                    'api_endpoint' => config('azure.face_api.endpoint'),
                    'timestamp' => now()->toISOString()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Debug analyze error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Analysis failed: ' . $e->getMessage(),
                'debug_info' => [
                    'error_type' => get_class($e),
                    'timestamp' => now()->toISOString()
                ]
            ], 500);
        }
    }

    /**
     * Show the facial login form
     */
    public function showLogin()
    {
        return view('facial.login.show');
    }

    /**
     * Process facial login authentication
     */
    public function processLogin(Request $request)
    {
        try {
            // Validate the request
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'face_image' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $email = $request->input('email');
            $faceImageData = $request->input('face_image');

            // Find user by email
            $user = User::where('email', $email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'No account found with this email address'
                ], 404);
            }

            if (!$user->azure_person_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Face authentication is not enabled for this account. Please register your face first.'
                ], 400);
            }

            // Detect faces in the provided image
            $detectionResult = $this->faceApiService->detectFaces($faceImageData, [], true, true);

            if (empty($detectionResult)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No face detected in the image. Please ensure your face is clearly visible.'
                ], 400);
            }

            if (count($detectionResult) > 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Multiple faces detected. Please ensure only your face is visible.'
                ], 400);
            }

            $detectedFace = $detectionResult[0];
            $faceId = $detectedFace['faceId'];

            // Get the stored face data for verification
            $storedFaceData = json_decode($user->azure_person_id, true);

            if (!isset($storedFaceData['face_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid face registration data. Please re-register your face.'
                ], 400);
            }

            // Verify the face against the user's registered face
            $verificationResult = $this->faceApiService->verifyFaces($faceId, $storedFaceData['face_id']);

            if (!$verificationResult || !$verificationResult['isIdentical']) {
                Log::warning('Face verification failed for user: ' . $user->email);

                return response()->json([
                    'success' => false,
                    'message' => 'Face verification failed. Please try again.'
                ], 401);
            }

            $confidence = $verificationResult['confidence'];

            if ($confidence < 0.7) {
                return response()->json([
                    'success' => false,
                    'message' => 'Face verification confidence too low. Please try again with better lighting.',
                    'confidence' => $confidence
                ], 401);
            }

            // Log the user in
            Auth::login($user, true);

            // Log successful login
            Log::info('Successful facial login for user: ' . $user->email . ' with confidence: ' . $confidence);

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'confidence' => $confidence,
                'redirect_url' => route('dashboard')
            ]);

        } catch (\Exception $e) {
            Log::error('Facial login error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Authentication failed due to a system error. Please try again.'
            ], 500);
        }
    }
}