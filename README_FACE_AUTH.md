# Laravel Azure Face API Integration

This Laravel application includes a comprehensive face registration and authentication system using Microsoft Azure Face API with advanced liveness detection.

## Features

### Face Registration System

-   **Secure Face Registration**: Users can register their faces with Azure Face API
-   **Liveness Detection**: Advanced anti-spoofing technology to prevent fake image attacks
-   **Image Quality Validation**: Automated checks for blur, exposure, and noise levels
-   **Multi-format Support**: Accepts JPEG, PNG, and JPG images up to 5MB
-   **Real-time Camera Capture**: Browser-based camera integration for live photo capture
-   **Face Validation**: Ensures only one face per image and validates face quality

### Face Authentication

-   **Secure Authentication**: Login using registered face with confidence scoring
-   **Real-time Recognition**: Fast face identification against registered users
-   **Confidence Thresholds**: Configurable minimum confidence levels for authentication
-   **Live Camera Support**: Direct camera capture for authentication
-   **Fallback Options**: File upload alternative when camera is unavailable

### Security Features

-   **Anti-spoofing Protection**: Multiple layers of liveness detection
-   **Quality Assessment**: Image quality scoring for blur, exposure, and noise
-   **Confidence Scoring**: Authentication confidence levels with configurable thresholds
-   **Face Landmarks**: 3D facial structure analysis for enhanced security
-   **Azure Integration**: Enterprise-grade Microsoft Azure Face API backend

## Setup Instructions

### 1. Azure Face API Setup

1. Go to [Azure Portal](https://portal.azure.com/)
2. Create a new "Cognitive Services" resource or "Face" resource
3. Copy the API Key and Endpoint from the resource
4. Update your `.env` file with the Azure credentials (see .env.face-api.example)

### 2. Environment Configuration

Copy the face API configuration from `.env.face-api.example` to your `.env` file:

```env
# Azure Face API Configuration
AZURE_FACE_API_KEY=your_face_api_key_here
AZURE_FACE_API_ENDPOINT=https://your-resource-name.cognitiveservices.azure.com/
AZURE_FACE_API_VERSION=v1.0

# Face Authentication Settings
AZURE_LIVENESS_ENABLED=true
AZURE_LIVENESS_MIN_SCORE=0.7
AZURE_FACE_CONFIDENCE_THRESHOLD=0.7
AZURE_USE_ADVANCED_LIVENESS=false
```

### 3. Database Setup

1. Create a database named `system3` in MySQL
2. Update database credentials in `.env` if needed
3. Run migrations:

```bash
php artisan migrate
```

### 3. Storage Setup

-   The storage link has already been created for image uploads

## Features

### Authentication Options

1. **Traditional Login**: Email and password
2. **Face Authentication**: Camera capture or image upload (basic)
3. **Secure Face Authentication with Liveness**: Advanced anti-spoofing protection

### Liveness Detection

The system includes comprehensive liveness detection to prevent spoofing attacks:

#### Server-side Liveness Checks:

-   **Image Quality Analysis**: Blur, exposure, and noise level assessment
-   **Face Landmarks**: 3D structure verification
-   **Azure Advanced Liveness**: Optional integration with Azure's built-in liveness API
-   **Configurable Thresholds**: Customizable confidence and quality thresholds

#### Client-side Liveness Features:

-   **Real-time Face Detection**: Live face tracking with overlay
-   **Movement Detection**: Requires natural head movement
-   **Lighting Assessment**: Ensures adequate illumination
-   **Camera Requirement**: Strongly encourages live camera over file upload
-   **Visual Feedback**: Real-time liveness status indicators

#### Security Measures:

-   Minimum liveness score threshold (70% default)
-   Face recognition confidence threshold (70% default)
-   Movement and lighting validation
-   Temporal analysis across frames
-   Anti-photo/video protections

### Face Registration

-   Users can register their face after logging in
-   Access via Dashboard → "Register Face for Authentication"
-   Supports camera capture or file upload
-   Liveness verification during registration

### Face Authentication

-   Available from login page with two options:
    1. Basic face authentication
    2. **Secure liveness-enabled authentication** (recommended)
-   Real-time camera capture with liveness feedback
-   Automatic user identification and login
-   Comprehensive anti-spoofing protection

## Routes

-   `/face-auth` - Basic face authentication page (guest only)
-   `/face-auth-liveness` - Secure face authentication with liveness detection (guest only)
-   `/face-register` - Face registration page (authenticated users)

## Security Features

-   **Advanced Liveness Detection**: Multiple layers of anti-spoofing protection
-   Face recognition confidence threshold (70% minimum, configurable)
-   Secure image storage with automatic cleanup
-   Azure Person Groups for user organization
-   Temporal analysis and movement detection
-   Real-time quality assessment
-   Configurable security thresholds

## Configuration

### Liveness Detection Settings (`.env`):

```env
AZURE_LIVENESS_ENABLED=true
AZURE_LIVENESS_MIN_SCORE=0.7
AZURE_FACE_CONFIDENCE_THRESHOLD=0.7
AZURE_USE_ADVANCED_LIVENESS=false
```

### Quality Thresholds:

The system evaluates image quality for liveness:

-   **Blur**: 0.1-0.4 (optimal range)
-   **Exposure**: 0.3-0.8 (good lighting)
-   **Noise**: 0.1-0.6 (natural camera noise)
-   **Landmarks**: 20+ facial landmarks detected

## API Configuration

The Azure Face API service supports:

-   Face Detection
-   Face Verification
-   Person Group Management
-   Face Identification
-   Training Models

## Usage

1. Register a new user account
2. Login and register your face
3. Logout and try logging in with face recognition
4. The system will automatically identify and authenticate you

## Important Notes

-   Ensure your Azure Face API key has sufficient quota
-   Images are processed securely and temporary files are cleaned up
-   Face data is stored in Azure, not locally
-   Confidence threshold can be adjusted in the controller
