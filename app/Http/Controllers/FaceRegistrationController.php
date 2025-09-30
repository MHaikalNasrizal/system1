<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SimpleFaceApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FaceRegistrationController extends Controller
{
    private $faceApiService;

    public function __construct(SimpleFaceApiService $faceApiService)
    {
        $this->faceApiService = $faceApiService;
    }

    /**
     * Show the face authentication form
     */
    public function showAuthenticationForm()
    {
        return view('auth.face-authentication');
    }

    /**
     * Show the advanced liveness authentication form
     */
    public function showLivenessAuthForm()
    {
        return view('auth.face-auth-liveness');
    }

    /**
     * Show the face registration form
     */
    public function showRegistrationForm()
    {
        $user = Auth::user();

        return view('auth.face-registration', [
            'user' => $user,
            'hasFaceRegistered' => !is_null($user->azure_person_id)
        ]);
    }

    /**
     * Register user's face with Azure Face API (simplified approach)
     */
    public function registerFace(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'face_image' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image file.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = Auth::user();

            // Store the uploaded image
            $image = $request->file('face_image');
            $imagePath = $image->store('face_images', 'public');
            $imageUrl = Storage::url($imagePath);
            $fullImageUrl = url($imageUrl);

            // Register face using simplified service
            $registrationResult = $this->faceApiService->registerUserFace($user, $fullImageUrl);

            if (!$registrationResult['success']) {
                Storage::disk('public')->delete($imagePath);
                return response()->json([
                    'success' => false,
                    'message' => $registrationResult['message'],
                    'liveness_score' => $registrationResult['liveness_score'] ?? null
                ], 400);
            }

            // Store face metadata in azure_person_id field (repurposed for face metadata)
            $faceMetadata = $registrationResult['face_metadata'];

            $user->update([
                'azure_person_id' => json_encode($faceMetadata),
                'face_image_path' => $imagePath,
                'face_registered_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Face registration completed successfully!',
                'data' => [
                    'liveness_score' => $faceMetadata['liveness_score'],
                    'face_attributes' => $faceMetadata['face_attributes'] ?? [],
                    'registered_at' => $user->face_registered_at->format('Y-m-d H:i:s')
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Face registration error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);

            // Clean up uploaded image on error
            if (isset($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            return response()->json([
                'success' => false,
                'message' => 'An error occurred during face registration. Please try again.'
            ], 500);
        }
    }

    /**
     * Remove user's face registration
     */
    public function removeFaceRegistration(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user->azure_person_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'No face registration found to remove.'
                ], 400);
            }

            // Delete the stored face image
            if ($user->face_image_path) {
                Storage::disk('public')->delete($user->face_image_path);
            }

            // Update user record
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
            Log::error('Face registration removal error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while removing face registration. Please try again.'
            ], 500);
        }
    }

    /**
     * Authenticate user using face recognition (simplified approach)
     */
    public function authenticateWithFace(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'face_image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image file.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Store the uploaded image temporarily
            $image = $request->file('face_image');
            $tempImagePath = $image->store('temp_face_images', 'public');
            $tempImageUrl = url(Storage::url($tempImagePath));

            // Authenticate using simplified service
            $authResult = $this->faceApiService->authenticateWithFace($tempImageUrl);

            // Clean up temp image
            Storage::disk('public')->delete($tempImagePath);

            if (!$authResult['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $authResult['message'],
                    'liveness_score' => $authResult['liveness_score'] ?? null
                ], 401);
            }

            $user = $authResult['user'];
            $confidence = $authResult['confidence'];

            return response()->json([
                'success' => true,
                'message' => 'Face authentication successful.',
                'data' => [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'confidence' => $confidence,
                    'liveness_score' => $authResult['liveness_score']
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Face authentication error: ' . $e->getMessage());

            // Clean up temp image on error
            if (isset($tempImagePath)) {
                Storage::disk('public')->delete($tempImagePath);
            }

            return response()->json([
                'success' => false,
                'message' => 'An error occurred during face authentication.'
            ], 500);
        }
    }

    /**
     * Get face registration status for the authenticated user
     */
    public function getRegistrationStatus()
    {
        $user = Auth::user();

        return response()->json([
            'success' => true,
            'data' => [
                'has_face_registered' => !is_null($user->azure_person_id),
                'registered_at' => $user->face_registered_at,
                'image_path' => $user->face_image_path ? Storage::url($user->face_image_path) : null
            ]
        ]);
    }
}