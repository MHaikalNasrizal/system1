<?php

return [
    'face_api' => [
        'key' => env('AZURE_FACE_API_KEY'),
        'endpoint' => env('AZURE_FACE_API_ENDPOINT'),
        'version' => env('AZURE_FACE_API_VERSION', 'v1.0'),

        // Liveness detection settings
        'liveness' => [
            'enabled' => env('AZURE_LIVENESS_ENABLED', true),
            'min_score' => env('AZURE_LIVENESS_MIN_SCORE', 0.7),
            'confidence_threshold' => env('AZURE_FACE_CONFIDENCE_THRESHOLD', 0.7),
            'use_advanced_liveness' => env('AZURE_USE_ADVANCED_LIVENESS', false), // Requires Face API v1.1+

            // Quality thresholds for liveness assessment
            'quality_thresholds' => [
                'blur_min' => 0.1,
                'blur_max' => 0.4,
                'exposure_min' => 0.3,
                'exposure_max' => 0.8,
                'noise_min' => 0.1,
                'noise_max' => 0.6,
            ],
        ],
    ],
];