# Laravel Face Authentication System - Installation Progress Guide

## 📋 Quick Installation Checklist

Use this guide to track your installation progress step-by-step.

---

## Prerequisites Check

- [ ] PHP 8.1 or higher installed
- [ ] Composer installed
- [ ] Node.js & NPM installed
- [ ] MySQL 5.7+ or MariaDB installed
- [ ] Azure Cognitive Services account created

---

## Installation Steps

### Step 1: Clone & Navigate
```bash
git clone https://github.com/MHaikalNasrizal/system1.git
cd system1
```
**Status:** ⏳ Pending → ✅ Complete

---

### Step 2: Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
npm run build
```
**Status:** ⏳ Pending → ✅ Complete

**Verification:** Check that `vendor/` and `node_modules/` directories exist

---

### Step 3: Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```
**Status:** ⏳ Pending → ✅ Complete

**Verification:** Check that `.env` file exists and `APP_KEY` is set

---

### Step 4: Database Configuration
```bash
# Edit .env file with your database credentials
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```
**Status:** ⏳ Pending → ✅ Complete

**Verification:** Ensure database exists in MySQL

---

### Step 5: Run Database Migrations
```bash
php artisan migrate
```
**Status:** ⏳ Pending → ✅ Complete

**Verification:** Check that tables are created successfully

---

### Step 6: Configure Azure Face API
Add your Azure credentials to `.env`:
```env
AZURE_FACE_API_KEY=your_azure_face_api_key
AZURE_FACE_API_ENDPOINT=https://your-resource.cognitiveservices.azure.com/
AZURE_FACE_API_VERSION=v1.0

# Optional: Liveness Detection Settings
AZURE_LIVENESS_ENABLED=true
AZURE_LIVENESS_MIN_SCORE=0.7
AZURE_FACE_CONFIDENCE_THRESHOLD=0.7
```
**Status:** ⏳ Pending → ✅ Complete

**Verification:** Verify Azure API credentials are valid

---

### Step 7: Storage Setup
```bash
# Create symbolic link for public storage
php artisan storage:link

# Set proper permissions (Linux/Mac)
chmod -R 775 storage bootstrap/cache
```
**Status:** ⏳ Pending → ✅ Complete

**Verification:** Check that `public/storage` symlink exists

---

### Step 8: Start Development Server
```bash
php artisan serve
```
**Status:** ⏳ Pending → ✅ Complete

**Verification:** Access http://localhost:8000 in your browser

---

## 🎯 Post-Installation Verification

### Test Basic Functionality
- [ ] Homepage loads successfully (http://localhost:8000)
- [ ] Registration page accessible (http://localhost:8000/register)
- [ ] Login page accessible (http://localhost:8000/login)

### Test Face Recognition Features
- [ ] Facial registration accessible (http://localhost:8000/facial/register)
- [ ] Liveness registration accessible (http://localhost:8000/liveness/register)
- [ ] Facial login accessible (http://localhost:8000/facial/login/show)

### Test Camera & Permissions
- [ ] Browser allows camera access
- [ ] Camera feed displays in registration page
- [ ] Face detection works in real-time

---

## 🔧 Quick Troubleshooting

### Common Issues & Fixes

**Issue:** `composer install` fails
- **Solution:** Run `composer update` or check PHP version

**Issue:** `npm install` fails
- **Solution:** Clear npm cache with `npm cache clean --force`

**Issue:** Database connection error
- **Solution:** Verify database credentials in `.env` and ensure MySQL is running

**Issue:** Camera not working
- **Solution:** Ensure HTTPS (or use localhost) and check browser permissions

**Issue:** Azure Face API errors
- **Solution:** Verify API key and endpoint in `.env` file

---

## 📊 Installation Progress Summary

| Step | Description | Status |
|------|-------------|--------|
| 1 | Clone Repository | ⏳ |
| 2 | Install Dependencies | ⏳ |
| 3 | Environment Setup | ⏳ |
| 4 | Database Config | ⏳ |
| 5 | Run Migrations | ⏳ |
| 6 | Azure API Config | ⏳ |
| 7 | Storage Setup | ⏳ |
| 8 | Start Server | ⏳ |

**Overall Progress:** 0/8 steps completed

---

## 🚀 Next Steps After Installation

1. **Create your first user account** at http://localhost:8000/register
2. **Register your face** at http://localhost:8000/facial/register or http://localhost:8000/liveness/register
3. **Test facial login** by logging out and using http://localhost:8000/facial/login/show
4. **Review documentation** in README.md for advanced features

---

## 📖 Additional Resources

- **Full Documentation:** See [README.md](README.md)
- **Azure Face API Guide:** See [README_FACE_AUTH.md](README_FACE_AUTH.md)
- **Implementation Details:** See [IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md)

---

## ✅ Installation Complete!

Once all steps show ✅, your Laravel Face Authentication System is ready to use!

**Need Help?** Check the troubleshooting section above or refer to the detailed documentation in README.md.
