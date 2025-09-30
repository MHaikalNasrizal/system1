<?php

Route::get('/test-azure-face', function () {
    try {
        $service = new \App\Services\SimpleFaceApiService();

        // Test with a simple API connectivity check
        $testImageUrl = 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/89/Portrait_Placeholder.png/274px-Portrait_Placeholder.png';

        $result = $service->detectFaces($testImageUrl, [], true, false);

        return response()->json([
            'success' => true,
            'azure_config' => [
                'endpoint' => config('azure.face_api.endpoint'),
                'version' => config('azure.face_api.version'),
                'key_configured' => !empty(config('azure.face_api.key'))
            ],
            'test_result' => $result
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'azure_config' => [
                'endpoint' => config('azure.face_api.endpoint'),
                'version' => config('azure.face_api.version'),
                'key_configured' => !empty(config('azure.face_api.key'))
            ]
        ]);
    }
});