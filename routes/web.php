<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FaceRegistrationController;
use App\Http\Controllers\FacialRegisterController;
use App\Http\Controllers\LivenessController;
use Illuminate\Support\Facades\Route;

// Test route for Azure Face API
Route::get('/test-azure-face', function () {
    try {
        Log::info('Testing Azure Face API connectivity');

        $service = new \App\Services\SimpleFaceApiService();

        Log::info('Azure Configuration:', [
            'endpoint' => config('azure.face_api.endpoint'),
            'version' => config('azure.face_api.version'),
            'key_configured' => !empty(config('azure.face_api.key')),
            'key_length' => strlen(config('azure.face_api.key') ?: '')
        ]);

        // Test with a simple API connectivity check
        $testImageUrl = 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/89/Portrait_Placeholder.png/274px-Portrait_Placeholder.png';

        Log::info('Testing with image URL: ' . $testImageUrl);

        $result = $service->detectFaces($testImageUrl, [], true, false);

        Log::info('Azure Face API test result:', ['result' => $result]);

        return response()->json([
            'success' => true,
            'azure_config' => [
                'endpoint' => config('azure.face_api.endpoint'),
                'version' => config('azure.face_api.version'),
                'key_configured' => !empty(config('azure.face_api.key')),
                'key_length' => strlen(config('azure.face_api.key') ?: '')
            ],
            'test_result' => $result,
            'test_image_url' => $testImageUrl
        ]);

    } catch (\Exception $e) {
        Log::error('Azure Face API test failed:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'azure_config' => [
                'endpoint' => config('azure.face_api.endpoint'),
                'version' => config('azure.face_api.version'),
                'key_configured' => !empty(config('azure.face_api.key')),
                'key_length' => strlen(config('azure.face_api.key') ?: '')
            ]
        ]);
    }
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Test route for Azure Face API
Route::get('/test-face-api', function () {
    $faceService = new \App\Services\SimpleFaceApiService();

    // Test with a public image URL
    $testImageUrl = 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/50/Vd-Orig.png/256px-Vd-Orig.png';

    try {
        $result = $faceService->detectFaces($testImageUrl, [], true, false);

        return response()->json([
            'status' => 'success',
            'message' => 'Azure Face API is working',
            'result' => $result,
            'config' => [
                'endpoint' => config('azure.face_api.endpoint'),
                'version' => config('azure.face_api.version'),
                'key_length' => strlen(config('azure.face_api.key'))
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'config' => [
                'endpoint' => config('azure.face_api.endpoint'),
                'version' => config('azure.face_api.version'),
                'key_length' => strlen(config('azure.face_api.key'))
            ]
        ]);
    }
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Face Registration View Route
Route::get('/register-face', function () {
    return view('register-face', ['user' => auth()->user()]);
})->middleware(['auth', 'verified'])->name('register-face');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Face registration routes (authenticated users only)
    Route::get('/face-register', [FaceRegistrationController::class, 'showRegistrationForm'])->name('face.register.show');
    Route::post('/face-register', [FaceRegistrationController::class, 'registerFace'])->name('face.register');
    Route::delete('/face-register', [FaceRegistrationController::class, 'removeFaceRegistration'])->name('face.remove');
    Route::get('/face-status', [FaceRegistrationController::class, 'getRegistrationStatus'])->name('face.status');

    // Enhanced Facial Registration System
    Route::prefix('facial-register')->name('facial.register.')->group(function () {
        Route::get('/', [FacialRegisterController::class, 'index'])->name('index');
        Route::get('/quick', [FacialRegisterController::class, 'quickRegister'])->name('quick');
        Route::post('/quick', [FacialRegisterController::class, 'processQuickRegister'])->name('quick.process');
        Route::delete('/remove', [FacialRegisterController::class, 'removeFacialRegistration'])->name('remove');
        Route::get('/statistics', [FacialRegisterController::class, 'getStatistics'])->name('statistics');
        Route::get('/test', [FacialRegisterController::class, 'testSystem'])->name('test');
        Route::get('/debug', [FacialRegisterController::class, 'debug'])->name('debug');
        Route::post('/debug/analyze', [FacialRegisterController::class, 'debugAnalyze'])->name('debug.analyze');

        // Admin routes
        Route::middleware('admin')->group(function () {
            Route::get('/management', [FacialRegisterController::class, 'managementDashboard'])->name('management');
            Route::get('/bulk', [FacialRegisterController::class, 'bulkRegister'])->name('bulk');
            Route::post('/bulk', [FacialRegisterController::class, 'processBulkRegister'])->name('bulk.process');
        });
    });

    // Liveness Detection Routes (Authenticated)
    Route::prefix('liveness')->name('liveness.')->group(function () {
        Route::get('/register', [LivenessController::class, 'showLivenessRegister'])->name('register');
        Route::post('/register', [LivenessController::class, 'processLivenessRegister'])->name('register.process');
        Route::get('/test', function () {
            return view('liveness.test');
        })->name('test');
    });
});

// Liveness Detection Routes (Public Access)
Route::prefix('liveness')->name('liveness.')->group(function () {
    Route::get('/login', [LivenessController::class, 'showLivenessLogin'])->name('login');
    Route::post('/login', [LivenessController::class, 'processLivenessLogin'])->name('login.process');
    Route::get('/instructions', [LivenessController::class, 'getLivenessInstructions'])->name('instructions');
});

// Facial Login Routes (Public Access)
Route::prefix('facial')->name('facial.')->group(function () {
    Route::get('/login', [FacialRegisterController::class, 'showLogin'])->name('login.show');
    Route::post('/login', [FacialRegisterController::class, 'processLogin'])->name('login.process');
});

// Face authentication routes (accessible to all)
Route::get('/face-auth', [FaceRegistrationController::class, 'showAuthenticationForm'])->name('face.auth.show');
Route::get('/face-auth-liveness', [FaceRegistrationController::class, 'showLivenessAuthForm'])->name('face.auth.liveness.show');
Route::post('/face-auth', [FaceRegistrationController::class, 'authenticateWithFace'])->name('face.authenticate');

require __DIR__ . '/auth.php';
