<?php

/**
 * System Requirements Checker for Face Authentication System
 * Run this script to verify your system meets all requirements
 */

echo "🔍 Face Authentication System - Requirements Checker\n";
echo str_repeat("=", 60) . "\n\n";

$requirements = [
    'PHP Version' => '8.1.0',
    'Extensions' => [
        'openssl',
        'pdo',
        'mbstring',
        'tokenizer',
        'xml',
        'ctype',
        'json',
        'bcmath',
        'curl',
        'fileinfo',
        'gd',
        'zip'
    ],
    'Optional Extensions' => [
        'redis',
        'imagick',
        'intl'
    ]
];

$errors = [];
$warnings = [];

// Check PHP version
echo "📋 PHP VERSION CHECK\n";
echo str_repeat("-", 30) . "\n";

$currentPhp = phpversion();
$requiredPhp = $requirements['PHP Version'];

if (version_compare($currentPhp, $requiredPhp, '>=')) {
    echo "✅ PHP Version: {$currentPhp} (Required: {$requiredPhp}+)\n";
} else {
    echo "❌ PHP Version: {$currentPhp} (Required: {$requiredPhp}+)\n";
    $errors[] = "PHP version {$requiredPhp} or higher is required";
}

echo "\n";

// Check PHP extensions
echo "🔧 REQUIRED EXTENSIONS CHECK\n";
echo str_repeat("-", 30) . "\n";

foreach ($requirements['Extensions'] as $extension) {
    if (extension_loaded($extension)) {
        echo "✅ {$extension}\n";
    } else {
        echo "❌ {$extension}\n";
        $errors[] = "PHP extension '{$extension}' is required";
    }
}

echo "\n";

// Check optional extensions
echo "⚙️  OPTIONAL EXTENSIONS CHECK\n";
echo str_repeat("-", 30) . "\n";

foreach ($requirements['Optional Extensions'] as $extension) {
    if (extension_loaded($extension)) {
        echo "✅ {$extension}\n";
    } else {
        echo "⚠️  {$extension} (recommended but not required)\n";
        $warnings[] = "PHP extension '{$extension}' is recommended for better performance";
    }
}

echo "\n";

// Check file permissions
echo "📁 DIRECTORY PERMISSIONS CHECK\n";
echo str_repeat("-", 30) . "\n";

$directories = [
    'storage/app',
    'storage/framework',
    'storage/logs',
    'bootstrap/cache'
];

foreach ($directories as $dir) {
    if (is_dir($dir)) {
        if (is_writable($dir)) {
            echo "✅ {$dir} (writable)\n";
        } else {
            echo "❌ {$dir} (not writable)\n";
            $errors[] = "Directory '{$dir}' must be writable";
        }
    } else {
        echo "⚠️  {$dir} (directory does not exist - will be created)\n";
    }
}

echo "\n";

// Check for required files
echo "📄 REQUIRED FILES CHECK\n";
echo str_repeat("-", 30) . "\n";

$files = [
    'composer.json' => 'Composer configuration',
    'package.json' => 'Node.js dependencies',
    'artisan' => 'Laravel Artisan CLI'
];

foreach ($files as $file => $description) {
    if (file_exists($file)) {
        echo "✅ {$file} ({$description})\n";
    } else {
        echo "❌ {$file} ({$description})\n";
        $errors[] = "Required file '{$file}' is missing";
    }
}

echo "\n";

// Check environment file
echo "🔧 ENVIRONMENT CONFIGURATION\n";
echo str_repeat("-", 30) . "\n";

if (file_exists('.env')) {
    echo "✅ .env file exists\n";

    // Check key environment variables
    $envVars = [
        'APP_KEY' => 'Application encryption key',
        'DB_DATABASE' => 'Database name',
        'AZURE_FACE_API_ENDPOINT' => 'Azure Face API endpoint',
        'AZURE_FACE_API_KEY' => 'Azure Face API key'
    ];

    foreach ($envVars as $var => $description) {
        $value = $_ENV[$var] ?? getenv($var);
        if (!empty($value)) {
            echo "✅ {$var} is set\n";
        } else {
            echo "⚠️  {$var} is not set ({$description})\n";
            $warnings[] = "Environment variable '{$var}' should be configured";
        }
    }
} else {
    echo "⚠️  .env file not found (copy from .env.example)\n";
    $warnings[] = ".env file not found - copy from .env.example and configure";
}

echo "\n";

// Check web server capabilities
echo "🌐 WEB SERVER CAPABILITIES\n";
echo str_repeat("-", 30) . "\n";

// Check if running via web server
if (isset($_SERVER['HTTP_HOST'])) {
    echo "✅ Running via web server\n";

    // Check HTTPS
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        echo "✅ HTTPS is enabled (required for camera access)\n";
    } else {
        echo "⚠️  HTTPS is not enabled (required for camera access)\n";
        $warnings[] = "HTTPS is required for camera functionality to work";
    }
} else {
    echo "⚠️  Running via CLI (web server check skipped)\n";
}

// Check memory limit
$memoryLimit = ini_get('memory_limit');
$memoryLimitBytes = return_bytes($memoryLimit);
$requiredMemory = 128 * 1024 * 1024; // 128MB

if ($memoryLimitBytes >= $requiredMemory || $memoryLimit === '-1') {
    echo "✅ Memory limit: {$memoryLimit}\n";
} else {
    echo "⚠️  Memory limit: {$memoryLimit} (128M+ recommended)\n";
    $warnings[] = "Memory limit should be at least 128M for optimal performance";
}

// Check max execution time
$maxExecutionTime = ini_get('max_execution_time');
if ($maxExecutionTime >= 60 || $maxExecutionTime == 0) {
    echo "✅ Max execution time: {$maxExecutionTime}s\n";
} else {
    echo "⚠️  Max execution time: {$maxExecutionTime}s (60s+ recommended)\n";
    $warnings[] = "Max execution time should be at least 60 seconds";
}

echo "\n";

// Summary
echo "📊 SUMMARY\n";
echo str_repeat("=", 30) . "\n";

if (empty($errors)) {
    echo "🎉 All required checks passed!\n";
    if (!empty($warnings)) {
        echo "⚠️  " . count($warnings) . " warnings found (see above)\n";
    }
    echo "\n✅ Your system is ready for Face Authentication System!\n";
} else {
    echo "❌ " . count($errors) . " errors found:\n";
    foreach ($errors as $error) {
        echo "   • {$error}\n";
    }

    if (!empty($warnings)) {
        echo "\n⚠️  " . count($warnings) . " warnings found:\n";
        foreach ($warnings as $warning) {
            echo "   • {$warning}\n";
        }
    }

    echo "\n🔧 Please fix the errors above before proceeding with installation.\n";
}

echo "\n";

function return_bytes($val)
{
    $val = trim($val);
    $last = strtolower($val[strlen($val) - 1]);
    $val = (int) $val;
    switch ($last) {
        case 'g':
            $val *= 1024;
        case 'm':
            $val *= 1024;
        case 'k':
            $val *= 1024;
    }
    return $val;
}