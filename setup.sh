#!/bin/bash

# Face Authentication System - Quick Setup Script
# This script automates the basic setup process

echo "🚀 Face Authentication System - Quick Setup"
echo "=========================================="

# Check if we're in the right directory
if [ ! -f "composer.json" ]; then
    echo "❌ Error: Please run this script from the project root directory"
    exit 1
fi

echo "📦 Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader

echo "📦 Installing Node.js dependencies..."
npm install

echo "🔧 Setting up environment..."
if [ ! -f ".env" ]; then
    cp .env.example .env
    echo "✅ Created .env file"
else
    echo "⚠️  .env file already exists"
fi

echo "🔑 Generating application key..."
php artisan key:generate

echo "🗄️  Setting up database..."
read -p "Run database migrations? (y/n): " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    php artisan migrate
    echo "✅ Database migrations completed"
fi

echo "🔗 Creating storage link..."
php artisan storage:link

echo "🎨 Building frontend assets..."
npm run build

echo "🧹 Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "📁 Setting up directories..."
mkdir -p storage/app/public/liveness_faces
chmod -R 775 storage bootstrap/cache 2>/dev/null || echo "⚠️  Note: Set proper permissions for storage and bootstrap/cache directories"

echo ""
echo "🎉 Setup completed!"
echo ""
echo "📋 Next steps:"
echo "1. Configure your .env file with database and Azure Face API credentials"
echo "2. Set up HTTPS for camera access"
echo "3. Test the application at https://your-domain"
echo ""
echo "📖 For detailed instructions, see INSTALLATION.md"
echo ""
echo "🚀 To start the development server:"
echo "   php artisan serve --host=0.0.0.0 --port=8000"
echo ""