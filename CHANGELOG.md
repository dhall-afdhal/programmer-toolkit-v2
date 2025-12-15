# Changelog

Semua perubahan penting pada proyek ini akan didokumentasikan di file ini.

Format berdasarkan [Keep a Changelog](https://keepachangelog.com/id/1.0.0/),
dan proyek ini mengikuti [Semantic Versioning](https://semver.org/lang/id/).

## [2.0.0] - 2024-01-15

### Added - Fitur Baru

#### Security & Encryption
- `Security::hashPassword()` - Hash password dengan bcrypt
- `Security::verifyPassword()` - Verify password hash
- `Security::encrypt()` - Encrypt data dengan AES-256-CBC
- `Security::decrypt()` - Decrypt data
- `Security::generateToken()` - Generate secure random token
- `Security::generateJWT()` - Generate JWT token
- `Security::validateJWT()` - Validate JWT token
- `Security::generateCSRFToken()` - Generate CSRF token
- `Security::validateCSRFToken()` - Validate CSRF token
- `Security::sanitizeInput()` - Sanitize input untuk mencegah XSS

#### Image Processing
- `Image::resize()` - Resize image dengan maintain aspect ratio
- `Image::compress()` - Compress image dengan quality control
- `Image::crop()` - Crop image
- `Image::watermark()` - Add watermark ke image
- `Image::convertFormat()` - Convert image format (JPEG, PNG, GIF, WebP)
- JavaScript `ImageProcessor` class dengan semua fitur image processing

#### Cache Helpers
- `Cache::set()` - Set cache dengan TTL
- `Cache::get()` - Get cache
- `Cache::delete()` - Delete cache
- `Cache::clear()` - Clear all cache
- `Cache::has()` - Check if cache exists
- JavaScript `MemoryCache`, `LocalStorageCache`, `SessionStorageCache` classes

#### API Helpers
- `APIClient` class untuk REST API
- `RateLimiter` class untuk rate limiting
- Support untuk GET, POST, PUT, PATCH, DELETE
- Automatic retry dengan exponential backoff
- Request timeout handling

#### Data Processing
- CSV processing helpers (PHP & Python)
- JSON processing helpers
- XML processing helpers

### Changed - Perubahan
- Semua fungsi dari v1.0 tetap backward compatible
- Improved documentation
- Better error handling
- Performance optimizations

### Improved - Peningkatan
- Better code organization
- More examples
- TypeScript definitions (JavaScript)
- Enhanced error messages

## [1.0.0] - 2024-01-01

### Added
- PHP Helper utilities dengan 30+ fungsi utility
- JavaScript utilities dengan 25+ fungsi utility  
- Python helpers dengan 25+ fungsi utility
- CSS utility classes untuk layout, spacing, dan styling
- Contoh penggunaan untuk semua bahasa
- Dokumentasi lengkap dalam README.md
- Quick Start Guide
- Panduan kontribusi
- GitHub Actions CI workflow
- MIT License
- .gitignore untuk berbagai environment

## [Unreleased]

### Planned
- Unit tests untuk semua fungsi
- More utility functions
- Performance benchmarks
- Browser compatibility matrix
- Docker support
- CLI tools

