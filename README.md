# Laravel Face Authentication System

A comprehensive Laravel application featuring advanced facial recognition and liveness detection using Azure Face API. This system provides secure user registration and authentication through facial biometrics with anti-spoofing measures.

## 🚀 Features

### Core Authentication

-   **Traditional Authentication**: Email/password login with Laravel Breeze
-   **Facial Registration**: Secure face enrollment with Azure Face API integration
-   **Facial Login**: Biometric authentication using stored face templates
-   **Liveness Detection**: Advanced anti-spoofing with multi-action verification

### Security Features

-   **Multi-Frame Liveness Detection**: 5-point verification (blink, smile, turn left, turn right, nod)
-   **Face Quality Validation**: Automatic image quality and face detection checks
-   **Secure Storage**: Encrypted face metadata storage with JSON structure
-   **Real-time Processing**: Live camera feed with instant feedback

### Technical Capabilities

-   **Azure Face API Integration**: Professional-grade face detection and verification
-   **High-Resolution Capture**: Minimum 640x480 image quality for optimal detection
-   **Responsive Design**: Mobile-friendly interface with Tailwind CSS
-   **Comprehensive Logging**: Detailed error tracking and debugging capabilities

## 🛠️ Technology Stack

-   **Backend**: Laravel 11.x
-   **Frontend**: Blade Templates, Tailwind CSS, JavaScript
-   **Database**: MySQL
-   **Face Recognition**: Microsoft Azure Face API
-   **Authentication**: Laravel Breeze
-   **File Storage**: Laravel Storage (Local/Public disk)
-   **Package Management**: Composer, NPM

## 📋 Prerequisites

-   PHP 8.1 or higher
-   Composer
-   Node.js & NPM
-   MySQL 5.7+ or MariaDB
-   Azure Cognitive Services account with Face API access

## ⚡ Quick Start

### 🚀 Automated Installation

For the fastest setup, use our automated installation scripts:

**Windows:**

```batch
setup.bat
```

**Linux/Mac:**

```bash
chmod +x setup.sh
./setup.sh
```

### 📋 System Requirements Check

Before installation, verify your system meets all requirements:

```bash
php requirements-check.php
```

### 📖 Complete Installation Guide

For detailed installation instructions, see **[INSTALLATION.md](INSTALLATION.md)**

## 🔧 Quick Setup

> **📋 Quick Start:** Looking for a brief installation checklist? Check out [INSTALLATION_PROGRESS.md](INSTALLATION_PROGRESS.md) for a step-by-step progress guide.

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/laravel-face-auth.git
cd laravel-face-auth
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
npm run build
```

### 3. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Azure Face API

Add your Azure credentials to `.env`:

```env
AZURE_FACE_API_KEY=your_azure_face_api_key
AZURE_FACE_API_ENDPOINT=https://your-resource.cognitiveservices.azure.com/
AZURE_FACE_API_VERSION=v1.0
```

### 5. Database Setup

```bash
# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Run migrations
php artisan migrate
```

### 6. Storage Setup

```bash
# Create symbolic link for public storage
php artisan storage:link

# Set proper permissions (Linux/Mac)
chmod -R 775 storage bootstrap/cache
```

## 🚀 Usage

### Start the Development Server

```bash
php artisan serve
```

### Access the Application

-   **Homepage**: http://localhost:8000
-   **Registration**: http://localhost:8000/register
-   **Facial Registration**: http://localhost:8000/facial/register
-   **Liveness Registration**: http://localhost:8000/liveness/register
-   **Facial Login**: http://localhost:8000/facial/login/show

## 📱 User Flows

### Standard Registration

1. Navigate to `/register`
2. Fill out registration form
3. Complete email/password setup

### Facial Registration

1. Navigate to `/facial/register`
2. Enable camera access
3. Position face in frame
4. Capture high-quality face image
5. Complete registration with face template

### Liveness Registration (Recommended)

1. Navigate to `/liveness/register`
2. Fill out personal information
3. Enable camera access
4. Follow 5-step liveness verification:
    - Blink naturally
    - Smile
    - Turn head left
    - Turn head right
    - Nod head
5. System captures and validates each action
6. Complete secure registration

### Facial Authentication

1. Navigate to `/facial/login/show`
2. Enter registered email
3. Enable camera access
4. Position face for verification
5. System matches against stored template
6. Automatic login on successful verification

## 🔧 Configuration

### Azure Face API Settings

Configure in `config/azure.php`:

```php
'face_api' => [
    'key' => env('AZURE_FACE_API_KEY'),
    'endpoint' => env('AZURE_FACE_API_ENDPOINT'),
    'version' => env('AZURE_FACE_API_VERSION', 'v1.0'),
    'liveness' => [
        'enabled' => true,
        'min_score' => 0.7,
        'confidence_threshold' => 0.7,
    ],
],
```

### Camera Settings

Adjust in liveness registration view:

```javascript
const constraints = {
    video: {
        width: { ideal: 1280 },
        height: { ideal: 720 },
        facingMode: "user",
    },
};
```

## 📊 Database Schema

### Users Table Extensions

```sql
ALTER TABLE users ADD COLUMN azure_person_id LONGTEXT NULL;
ALTER TABLE users ADD COLUMN face_image_path VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN face_registered_at TIMESTAMP NULL;
```

### Stored Face Metadata Structure

```json
{
    "primary_face_id": "uuid-string",
    "all_faces": [
        {
            "faceId": "uuid-string",
            "faceRectangle": {
                "top": 215,
                "left": 602,
                "width": 192,
                "height": 192
            },
            "liveness_score": 1,
            "is_live": true
        }
    ],
    "liveness_score": 1.0,
    "liveness_actions": ["blink", "smile", "turn_left", "turn_right", "nod"],
    "registration_method": "liveness_detection",
    "registered_at": "2025-09-30T15:49:52.816284Z"
}
```

## 🔍 API Endpoints

### Face Authentication Routes

```php
// Facial Registration
GET  /facial/register           # Show facial registration form
POST /facial/register           # Process facial registration

// Facial Login
GET  /facial/login/show         # Show facial login interface
POST /facial/login              # Process facial authentication

// Liveness Detection
GET  /liveness/register         # Show liveness registration form
POST /liveness/register         # Process liveness registration
GET  /liveness/login            # Show liveness login form
POST /liveness/login            # Process liveness authentication
```

## 🛡️ Security Considerations

### Anti-Spoofing Measures

-   **Liveness Detection**: Multi-action verification prevents photo/video attacks
-   **Quality Validation**: Minimum image resolution and quality requirements
-   **Real-time Processing**: Live camera feed prevents pre-recorded attacks
-   **Azure Face API**: Professional-grade anti-spoofing algorithms

### Data Protection

-   **Encrypted Storage**: Face metadata stored as encrypted JSON
-   **Secure Transmission**: HTTPS required for all face data transmission
-   **Privacy Compliance**: Face images stored locally with user consent
-   **Access Control**: Authenticated access to face registration endpoints

## 📈 Performance Optimization

### Image Processing

-   **Minimum Resolution**: 640x480 pixels for optimal face detection
-   **JPEG Compression**: 90% quality for balance of size and accuracy
-   **Canvas Scaling**: Automatic scaling to meet Azure requirements
-   **Background Fill**: White background for consistent image format

### Database Optimization

-   **LONGTEXT Storage**: Efficient storage of large JSON metadata
-   **Indexed Queries**: Optimized user lookup by email and face ID
-   **Connection Pooling**: Efficient database connection management

## 🧪 Testing

### Manual Testing

```bash
# Test face API connectivity
GET /test-azure-face

# Test liveness detection flow
1. Navigate to /liveness/register
2. Complete 5-action sequence
3. Verify successful registration
4. Test login with /liveness/login
```

### Debugging

```bash
# View detailed logs
tail -f storage/logs/laravel.log

# Clear logs for fresh debugging
rm storage/logs/laravel.log
```

## 🚨 Troubleshooting

### Common Issues

**Camera Access Denied**

-   Ensure HTTPS in production
-   Check browser permissions
-   Verify getUserMedia support

**Face Detection Fails**

-   Verify Azure API credentials
-   Check image quality and lighting
-   Ensure single face in frame

**Database Errors**

-   Run `php artisan migrate`
-   Check database connection settings
-   Verify column exists: `azure_person_id LONGTEXT`

**Liveness Detection Issues**

-   Ensure proper lighting conditions
-   Follow action prompts precisely
-   Check camera resolution settings

## 📝 Development

### Adding New Features

1. **New Liveness Actions**: Extend `livenessActions` array
2. **Custom Face Attributes**: Modify Azure API detection parameters
3. **Alternative Storage**: Implement cloud storage for face images
4. **Advanced Analytics**: Add face recognition analytics and reporting

### Code Structure

```
app/
├── Http/Controllers/
│   ├── FacialRegisterController.php    # Basic facial registration
│   └── LivenessController.php          # Advanced liveness detection
├── Services/
│   └── SimpleFaceApiService.php        # Azure Face API integration
└── Models/
    └── User.php                         # Extended with face fields

resources/views/
├── facial/
│   ├── register.blade.php              # Facial registration interface
│   └── login/show.blade.php             # Facial login interface
└── liveness/
    ├── register.blade.php               # Liveness registration interface
    └── login.blade.php                  # Liveness login interface
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

-   **Microsoft Azure**: For providing robust Face API services
-   **Laravel Framework**: For the excellent PHP framework
-   **Tailwind CSS**: For the utility-first CSS framework
-   **Community Contributors**: For continuous improvements and feedback

## 📞 Support

For support and questions:

-   Create an issue on GitHub
-   Check the documentation in `README_FACE_AUTH.md`
-   Review the troubleshooting section above

---

**Note**: This system requires proper Azure Face API configuration and should be deployed with HTTPS in production environments for optimal security.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

-   [Simple, fast routing engine](https://laravel.com/docs/routing).
-   [Powerful dependency injection container](https://laravel.com/docs/container).
-   Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
-   Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
-   Database agnostic [schema migrations](https://laravel.com/docs/migrations).
-   [Robust background job processing](https://laravel.com/docs/queues).
-   [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

-   **[Vehikl](https://vehikl.com/)**
-   **[Tighten Co.](https://tighten.co)**
-   **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
-   **[64 Robots](https://64robots.com)**
-   **[Cubet Techno Labs](https://cubettech.com)**
-   **[Cyber-Duck](https://cyber-duck.co.uk)**
-   **[Many](https://www.many.co.uk)**
-   **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
-   **[DevSquad](https://devsquad.com)**
-   **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
-   **[OP.GG](https://op.gg)**
-   **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
-   **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
