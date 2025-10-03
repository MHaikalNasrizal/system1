@echo off
echo 🚀 Face Authentication System - Quick Setup
echo ==========================================

REM Check if we're in the right directory
if not exist "composer.json" (
    echo ❌ Error: Please run this script from the project root directory
    pause
    exit /b 1
)

echo 📦 Installing PHP dependencies...
composer install --no-dev --optimize-autoloader

echo 📦 Installing Node.js dependencies...
npm install

echo 🔧 Setting up environment...
if not exist ".env" (
    copy .env.example .env
    echo ✅ Created .env file
) else (
    echo ⚠️  .env file already exists
)

echo 🔑 Generating application key...
php artisan key:generate

echo 🗄️  Setting up database...
set /p migrate="Run database migrations? (y/n): "
if /i "%migrate%"=="y" (
    php artisan migrate
    echo ✅ Database migrations completed
)

echo 🔗 Creating storage link...
php artisan storage:link

echo 🎨 Building frontend assets...
npm run build

echo 🧹 Clearing caches...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo 📁 Setting up directories...
if not exist "storage\app\public\liveness_faces" mkdir storage\app\public\liveness_faces

echo.
echo 🎉 Setup completed!
echo.
echo 📋 Next steps:
echo 1. Configure your .env file with database and Azure Face API credentials
echo 2. Set up HTTPS for camera access (use Laragon SSL or similar)
echo 3. Test the application at https://your-domain
echo.
echo 📖 For detailed instructions, see INSTALLATION.md
echo.
echo 🚀 To start the development server:
echo    php artisan serve --host=0.0.0.0 --port=8000
echo.
pause