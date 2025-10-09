# Face Authentication System - Installation Guide

A Laravel 11 application with Azure Face API integration for secure facial recognition login and registration.

## 📋 Table of Contents

-   [System Requirements](#system-requirements)
-   [Prerequisites](#prerequisites)
-   [Installation Steps](#installation-steps)
-   [Azure Face API Setup](#azure-face-api-setup)
-   [Configuration](#configuration)
-   [Database Setup](#database-setup)
-   [Testing Installation](#testing-installation)
-   [Troubleshooting](#troubleshooting)
-   [Features](#features)

## 🖥️ System Requirements

-   **PHP**: 8.1 or higher
-   **Composer**: Latest version
-   **Node.js**: 16.x or higher
-   **NPM**: Latest version
-   **Database**: MySQL 8.0+ / PostgreSQL 13+ / SQLite 3.8+
-   **Web Server**: Apache 2.4+ / Nginx 1.18+
-   **SSL Certificate**: Required for camera access (HTTPS)

## 📦 Prerequisites

### 1. Azure Face API Account

-   Azure subscription with Face API service
-   Face API endpoint URL
-   Face API subscription key

### 2. Development Environment

-   Local server (Laragon, XAMPP, or similar)
-   Git for version control
-   Code editor (VS Code recommended)

## 🚀 Installation Steps

### Step 1: Clone the Repository

```bash
git clone https://github.com/MHaikalNasrizal/system1.git
cd system1
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Node.js Dependencies

```bash
npm install
```

### Step 4: Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 5: Configure Environment Variables

Edit the `.env` file with your settings:

```env
# Application
APP_NAME="Face Authentication System"
APP_ENV=local
APP_KEY=base64:your-generated-key
APP_DEBUG=true
APP_URL=https://your-domain.local

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=system3
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password

# Azure Face API Configuration
AZURE_FACE_API_ENDPOINT=https://your-region.api.cognitive.microsoft.com
AZURE_FACE_API_KEY=your_face_api_subscription_key
AZURE_FACE_API_REGION=your_region

# Mail Configuration (Optional)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls

# Session and Cache
SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
```

## 🔧 Azure Face API Setup

### Step 1: Create Azure Face API Resource

1. Go to [Azure Portal](https://portal.azure.com)
2. Create a new resource → AI + Machine Learning → Face
3. Configure:
    - **Subscription**: Your Azure subscription
    - **Resource Group**: Create new or use existing
    - **Region**: Choose closest region
    - **Name**: Your Face API instance name
    - **Pricing Tier**: F0 (free) or S0 (standard)

### Step 2: Get API Credentials

1. Go to your Face API resource
2. Navigate to **Keys and Endpoint**
3. Copy:
    - **Endpoint URL** (e.g., `https://your-region.api.cognitive.microsoft.com`)
    - **Key 1** or **Key 2**

### Step 3: Update Configuration

Create/update `config/azure.php`:

```php
<?php

return [
    'face_api' => [
        'endpoint' => env('AZURE_FACE_API_ENDPOINT'),
        'key' => env('AZURE_FACE_API_KEY'),
        'region' => env('AZURE_FACE_API_REGION', 'eastus'),
        'liveness' => [
            'min_score' => env('AZURE_LIVENESS_MIN_SCORE', 0.7),
            'confidence_threshold' => env('AZURE_CONFIDENCE_THRESHOLD', 0.7),
        ],
    ],
];
```

## 🗄️ Database Setup

### Step 1: Create Database

```sql
CREATE DATABASE system3 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 2: Run Migrations

```bash
php artisan migrate
```

### Step 3: Create Storage Link

```bash
php artisan storage:link
```

### Step 4: Set Directory Permissions

```bash
# Linux/Mac
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Windows (if needed)
# Ensure IIS_IUSRS has full control over storage and bootstrap/cache
```

## 🎨 Frontend Setup

### Step 1: Compile Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### Step 2: Configure Tailwind CSS

The project uses Tailwind CSS for styling. Configuration is in `tailwind.config.js`.

## 🔐 SSL Certificate Setup (Required)

Camera access requires HTTPS. For local development:

### Option 1: Laragon (Recommended)

1. Enable SSL in Laragon
2. Access via `https://system3.test`

### Option 2: Self-Signed Certificate

```bash
# Generate certificate
openssl req -x509 -newkey rsa:4096 -keyout key.pem -out cert.pem -days 365 -nodes

# Configure your web server to use HTTPS
```

### Option 3: ngrok (Quick Testing)

```bash
# Install ngrok and run
ngrok http 8000

# Use the HTTPS URL provided
```

## 🧪 Testing Installation

### Step 1: Start Development Server

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### Step 2: Test Basic Functionality

1. Visit: `https://your-domain/`
2. Check login page loads correctly
3. Test registration form

### Step 3: Test Face Authentication

1. Go to: `https://your-domain/register`
2. Click "Liveness Detection" tab
3. Register a new user with facial recognition
4. Test login via: `https://your-domain/liveness/login`

### Step 4: Verify Azure Integration

Check logs for successful API calls:

```bash
tail -f storage/logs/laravel.log
```

## 🛠️ Configuration Files

### Key Configuration Files:

-   `.env` - Environment variables
-   `config/azure.php` - Azure Face API settings
-   `config/database.php` - Database configuration
-   `routes/web.php` - Application routes
-   `app/Services/SimpleFaceApiService.php` - Face API service

### Important Directories:

-   `storage/app/public/liveness_faces/` - Stored face images
-   `storage/logs/` - Application logs
-   `public/storage/` - Public storage link

## 🚨 Troubleshooting

### Common Issues:

#### 1. Camera Not Working

-   **Issue**: Camera access denied
-   **Solution**: Ensure HTTPS is enabled
-   **Check**: Browser permissions for camera access

#### 2. Azure API Errors

-   **Issue**: API calls failing
-   **Solution**: Verify endpoint URL and API key
-   **Check**: Network connectivity to Azure

#### 3. Face Detection Issues

-   **Issue**: "No face detected"
-   **Solution**: Ensure good lighting and clear face visibility
-   **Check**: Image quality and camera resolution

#### 4. Database Connection

-   **Issue**: Database connection failed
-   **Solution**: Check database credentials in `.env`
-   **Check**: Database server is running

#### 5. Storage Permissions

-   **Issue**: File upload errors
-   **Solution**: Set proper directory permissions
-   **Check**: Storage link exists

### Debug Commands:

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Check configuration
php artisan config:show

# Test database connection
php artisan migrate:status

# View logs
tail -f storage/logs/laravel.log
```

## ✨ Features

### Authentication Methods:

-   **Traditional Login**: Email/password authentication
-   **Face Registration**: Liveness detection during registration
-   **Face Login**: Simple one-click facial recognition login

### Security Features:

-   **Liveness Detection**: Anti-spoofing measures
-   **Face Verification**: Azure Face API integration
-   **Confidence Scoring**: Adjustable confidence thresholds
-   **Session Management**: Secure user sessions

### User Interface:

-   **Responsive Design**: Mobile and desktop compatible
-   **Clean Interface**: Modern, intuitive design
-   **Real-time Feedback**: Status messages and validation

## 📞 Support

### Getting Help:

-   **Documentation**: Check this installation guide
-   **Logs**: Review `storage/logs/laravel.log`
-   **Azure Docs**: [Azure Face API Documentation](https://docs.microsoft.com/en-us/azure/cognitive-services/face/)
-   **Laravel Docs**: [Laravel Documentation](https://laravel.com/docs)

### System Information:

```bash
# Laravel version
php artisan --version

# PHP version
php --version

# Check environment
php artisan about
```

---

## 🎉 Installation Complete!

Your Face Authentication System is now ready to use!

**Default URLs:**

-   **Main Login**: `https://your-domain/login`
-   **Registration**: `https://your-domain/register`
-   **Face Login**: `https://your-domain/liveness/login`
-   **Dashboard**: `https://your-domain/dashboard`

**Next Steps:**

1. Test user registration with face detection
2. Configure mail settings for password resets
3. Set up production environment with proper SSL
4. Monitor logs for any issues

Enjoy your secure face authentication system! 🚀
