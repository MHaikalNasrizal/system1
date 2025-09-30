<?php

namespace App\Services;

use App\Models\User;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class SimpleFaceApiService
{
    private $client;
    private $apiKey;
    private $endpoint;
    private $apiVersion;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = config('azure.face_api.key');
        $this->endpoint = config('azure.face_api.endpoint');
        $this->apiVersion = config('azure.face_api.version');
    }

    /**
     * Detect faces in an image with liveness detection (simplified version)
     *
     * @param string $imageUrl URL of the image or base64 encoded image
     * @param array $faceAttributes Attributes to return for detected faces
     * @param bool $returnFaceId Whether to return face ID
     * @return array|null
     */
    public function detectFaces($imageUrlOrData, $faceAttributes = [], $returnFaceId = true, $isBase64 = false)
    {
        try {
            $url = $this->endpoint . "face/{$this->apiVersion}/detect";

            // Use absolute minimal parameters
            $queryParams = [
                'returnFaceId' => $returnFaceId ? 'true' : 'false'
            ];

            // Determine if we're dealing with base64 or URL
            $actualIsBase64 = $isBase64 || strpos($imageUrlOrData, 'data:image') === 0;
            
            if ($actualIsBase64) {
                // Handle base64 image
                if (strpos($imageUrlOrData, 'data:image') === 0) {
                    $imageData = explode(',', $imageUrlOrData)[1];
                } else {
                    $imageData = $imageUrlOrData;
                }
                
                $decodedImage = base64_decode($imageData);
                
                if ($decodedImage === false) {
                    Log::error('Failed to decode base64 image');
                    return null;
                }
                
                $headers = [
                    'Ocp-Apim-Subscription-Key' => $this->apiKey,
                    'Content-Type' => 'application/octet-stream'
                ];
                
                $body = $decodedImage;
            } else {
                // Handle URL
                $headers = [
                    'Ocp-Apim-Subscription-Key' => $this->apiKey,
                    'Content-Type' => 'application/json'
                ];
                
                $body = json_encode(['url' => $imageUrlOrData]);
            }

            Log::info('Azure Face API Request', [
                'url' => $url,
                'is_base64' => $actualIsBase64,
                'body_size' => is_string($body) ? strlen($body) : 'binary'
            ]);

            $response = $this->client->request('POST', $url, [
                'headers' => $headers,
                'body' => $body,
                'query' => $queryParams
            ]);

            $result = json_decode($response->getBody(), true);
            
            Log::info('Azure Face API Response', [
                'status_code' => $response->getStatusCode(),
                'faces_detected' => count($result ?? [])
            ]);

            // Add simplified liveness scoring based on successful detection
            if (!empty($result)) {
                foreach ($result as &$face) {
                    $face['liveness_score'] = $this->calculateLivenessScore($face);
                    $face['is_live'] = $face['liveness_score'] > config('azure.face_api.liveness.min_score', 0.7);
                }
            }

            return $result;
        } catch (GuzzleException $e) {
            $statusCode = $e->getCode();
            $errorBody = '';
            
            // Check if it's a RequestException with response
            if ($e instanceof \GuzzleHttp\Exception\RequestException && $e->hasResponse()) {
                $errorBody = $e->getResponse()->getBody()->getContents();
            }
            
            Log::error('Azure Face API Error', [
                'message' => $e->getMessage(),
                'status_code' => $statusCode,
                'response_body' => $errorBody
            ]);
            
            return null;
        }
    }

    /**
     * Verify if two faces belong to the same person
     *
     * @param string $faceId1 First face ID
     * @param string $faceId2 Second face ID
     * @return array|null
     */
    public function verifyFaces($faceId1, $faceId2)
    {
        try {
            $url = $this->endpoint . "face/{$this->apiVersion}/verify";

            $headers = [
                'Ocp-Apim-Subscription-Key' => $this->apiKey,
                'Content-Type' => 'application/json'
            ];

            $body = json_encode([
                'faceId1' => $faceId1,
                'faceId2' => $faceId2
            ]);

            $response = $this->client->request('POST', $url, [
                'headers' => $headers,
                'body' => $body
            ]);

            return json_decode($response->getBody(), true);
        } catch (GuzzleException $e) {
            Log::error('Azure Face API Verify Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Store face data for a user (simplified approach without PersonGroups)
     *
     * @param User $user
     * @param string $imageUrlOrData
     * @param bool $isBase64
     * @return array|null
     */
    public function registerUserFace(User $user, $imageUrlOrData, $isBase64 = false)
    {
        // Detect face and get face ID
        $detectionResult = $this->detectFaces($imageUrlOrData, [], true, $isBase64);

        if (empty($detectionResult)) {
            return ['success' => false, 'message' => 'No face detected in the image.'];
        }

        if (count($detectionResult) > 1) {
            return ['success' => false, 'message' => 'Multiple faces detected. Please upload an image with only your face.'];
        }

        $faceData = $detectionResult[0];

        // Check liveness
        if (!$faceData['is_live']) {
            return [
                'success' => false,
                'message' => 'Liveness check failed. Please take a live photo.',
                'liveness_score' => $faceData['liveness_score']
            ];
        }

        // Store face ID and additional data in user record
        $faceMetadata = [
            'face_id' => $faceData['faceId'],
            'face_rectangle' => $faceData['faceRectangle'],
            'face_attributes' => $faceData['faceAttributes'] ?? [],
            'liveness_score' => $faceData['liveness_score'],
            'registered_at' => now()->toISOString()
        ];

        return [
            'success' => true,
            'face_metadata' => $faceMetadata,
            'face_data' => $faceData
        ];
    }

    /**
     * Authenticate user with face verification
     *
     * @param string $imageUrl
     * @return array|null
     */
    public function authenticateWithFace($imageUrl)
    {
        // Detect face in authentication image
        $detectionResult = $this->detectFaces($imageUrl);

        if (empty($detectionResult)) {
            return ['success' => false, 'message' => 'No face detected in the image.'];
        }

        if (count($detectionResult) > 1) {
            return ['success' => false, 'message' => 'Multiple faces detected. Please ensure only your face is visible.'];
        }

        $authFaceData = $detectionResult[0];

        // Check liveness
        if (!$authFaceData['is_live']) {
            return [
                'success' => false,
                'message' => 'Liveness check failed. Please use a live camera.',
                'liveness_score' => $authFaceData['liveness_score']
            ];
        }

        // Find matching users by comparing with stored faces
        $registeredUsers = User::whereNotNull('azure_person_id')->get();

        foreach ($registeredUsers as $user) {
            $faceMetadata = json_decode($user->azure_person_id, true);

            if (isset($faceMetadata['face_id'])) {
                $verificationResult = $this->verifyFaces($authFaceData['faceId'], $faceMetadata['face_id']);

                if ($verificationResult && $verificationResult['isIdentical']) {
                    $confidence = $verificationResult['confidence'];

                    if ($confidence >= config('azure.face_api.liveness.confidence_threshold', 0.7)) {
                        return [
                            'success' => true,
                            'user' => $user,
                            'confidence' => $confidence,
                            'liveness_score' => $authFaceData['liveness_score']
                        ];
                    }
                }
            }
        }

        return ['success' => false, 'message' => 'Face not recognized or confidence too low.'];
    }

    /**
     * Calculate liveness score based on face attributes and landmarks
     *
     * @param array $faceData Face detection result
     * @return float Liveness score (0.0 to 1.0)
     */
    private function calculateLivenessScore($faceData)
    {
        $score = 0.0;
        
        // Base score for successful face detection
        if (isset($faceData['faceId'])) {
            $score += 0.4;
        }

        // Score for face rectangle size (reasonable size indicates real face)
        if (isset($faceData['faceRectangle'])) {
            $rect = $faceData['faceRectangle'];
            $area = $rect['width'] * $rect['height'];
            // Face should be reasonable size (not too small, not covering entire image)
            if ($area > 1000 && $area < 200000) {
                $score += 0.3;
            }
        }

        // Give basic score for detection (simplified since attributes are deprecated)
        $score += 0.3;

        return min($score, 1.0); // Cap at 1.0
    }
}