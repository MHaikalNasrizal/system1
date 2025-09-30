<?php

use App\Http\Controllers\FaceRegistrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Basic Azure Face API test
Route::post('/test-face-basic', function (Request $request) {
    try {
        $imageUrl = $request->input('image_url');
        
        if (empty($imageUrl)) {
            return response()->json(['error' => 'No image URL provided'], 400);
        }
        
        $client = new \GuzzleHttp\Client(['timeout' => 30]);
        $endpoint = config('azure.face_api.endpoint');
        $apiKey = config('azure.face_api.key');
        $version = config('azure.face_api.version');
        
        $url = $endpoint . "face/{$version}/detect";
        
        \Log::info('Testing basic Face API call', [
            'url' => $url,
            'endpoint' => $endpoint,
            'version' => $version,
            'key_length' => strlen($apiKey)
        ]);
        
        $response = $client->request('POST', $url, [
            'headers' => [
                'Ocp-Apim-Subscription-Key' => $apiKey,
                'Content-Type' => 'application/json'
            ],
            'json' => [
                'url' => $imageUrl
            ],
            'query' => [
                'returnFaceId' => 'true'
            ]
        ]);
        
        $result = json_decode($response->getBody(), true);
        
        \Log::info('Basic Face API success', [
            'status_code' => $response->getStatusCode(),
            'result_count' => count($result ?? [])
        ]);
        
        return response()->json([
            'success' => true,
            'faces_detected' => count($result ?? []),
            'data' => $result
        ]);
        
    } catch (\GuzzleHttp\Exception\RequestException $e) {
        $statusCode = $e->getCode();
        $errorBody = '';
        
        if ($e->hasResponse()) {
            $errorBody = $e->getResponse()->getBody()->getContents();
        }
        
        \Log::error('Basic Face API error', [
            'status_code' => $statusCode,
            'error' => $e->getMessage(),
            'response_body' => $errorBody
        ]);
        
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'status_code' => $statusCode,
            'response_body' => $errorBody
        ], 500);
        
    } catch (\Exception $e) {
        \Log::error('Basic Face API exception', [
            'error' => $e->getMessage()
        ]);
        
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
});

// Face API endpoints
Route::prefix('face')->group(function () {
    // Public authentication endpoint
    Route::post('/authenticate', [FaceRegistrationController::class, 'authenticateWithFace'])
        ->name('api.face.authenticate');

    // Protected registration endpoints
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/register', [FaceRegistrationController::class, 'registerFace'])
            ->name('api.face.register');
        Route::delete('/register', [FaceRegistrationController::class, 'removeFaceRegistration'])
            ->name('api.face.remove');
        Route::get('/status', [FaceRegistrationController::class, 'getRegistrationStatus'])
            ->name('api.face.status');
    });
});
