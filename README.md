# 🛠️ Programmer Toolkit v2.0

**Versi Terbaru dengan Fitur Advanced!** 🚀

Koleksi lengkap utility functions, code snippets, dan helper tools untuk mempercepat pengembangan aplikasi. Versi 2.0 ini dilengkapi dengan fitur-fitur advanced seperti encryption, image processing, API helpers, dan banyak lagi!

## 🆕 What's New in v2.0

### ✨ Fitur Baru
- 🔐 **Encryption & Security** - Hash, encrypt, decrypt functions
- 🖼️ **Image Processing** - Resize, compress, format conversion
- 📊 **Data Processing** - CSV, JSON, XML helpers
- 🌐 **API Helpers** - REST API client, rate limiting
- 📧 **Email Utilities** - Email validation, formatting
- 🔄 **Cache Helpers** - Simple caching mechanisms
- 📱 **Mobile Helpers** - Device detection, responsive utilities
- 🎨 **Color Utilities** - Color manipulation, gradients
- 📈 **Math Utilities** - Statistics, calculations
- 🗄️ **Database Helpers** - Query builders, connection helpers

### 🎯 Perbaikan
- ⚡ Performance improvements
- 🐛 Bug fixes
- 📚 Better documentation
- 🧪 More examples
- ✅ TypeScript support (JavaScript)

## 📋 Daftar Isi

- [Fitur](#-fitur)
- [Instalasi](#-instalasi)
- [Penggunaan](#-penggunaan)
- [Fitur Baru v2.0](#-fitur-baru-v20)
- [Migration Guide](#-migration-guide)
- [Kontribusi](#-kontribusi)
- [Developer](#-developer)
- [Lisensi & Hak Cipta](#-lisensi--hak-cipta)

## ✨ Fitur Lengkap

### 🔧 PHP Utilities
- String manipulation helpers
- Array utilities
- Date & Time helpers
- Validation functions
- File handling utilities
- **🆕 Encryption & Security**
- **🆕 Image Processing**
- **🆕 Database Helpers**
- **🆕 Cache Helpers**
- **🆕 Email Utilities**

### 🟨 JavaScript/TypeScript Utilities
- DOM manipulation helpers
- Async/await utilities
- Form validation
- LocalStorage helpers
- API request helpers
- Date formatting
- **🆕 TypeScript Definitions**
- **🆕 Image Processing**
- **🆕 Data Visualization Helpers**
- **🆕 WebSocket Helpers**

### 🐍 Python Utilities
- Data processing helpers
- File operations
- String utilities
- List/dict helpers
- Date utilities
- **🆕 Data Science Helpers**
- **🆕 Image Processing (PIL)**
- **🆕 API Clients**
- **🆕 Machine Learning Helpers**

### 📱 CSS Utilities
- Responsive helpers
- Animation utilities
- Layout helpers
- Color utilities
- **🆕 Dark Mode Support**
- **🆕 Grid System**
- **🆕 Component Library**

## 🚀 Instalasi

### PHP
```bash
# Via Composer
composer require programmer-toolkit/v2

# Atau copy file langsung
cp -r php-utils-v2/ /path/to/your/project/
```

### JavaScript/TypeScript
```bash
# Via npm
npm install programmer-toolkit-v2

# Atau copy file langsung
cp -r js-utils-v2/ /path/to/your/project/
```

### Python
```bash
# Via pip (coming soon)
pip install programmer-toolkit-v2

# Atau copy file langsung
cp -r python-utils-v2/ /path/to/your/project/
```

## 📖 Penggunaan

### PHP - Encryption Example
```php
<?php
require_once 'php-utils-v2/Security.php';
use Toolkit\Security;

// Hash password
$hash = Security::hashPassword('mypassword');

// Encrypt data
$encrypted = Security::encrypt('sensitive data', 'secret-key');
$decrypted = Security::decrypt($encrypted, 'secret-key');
```

### PHP - Image Processing Example
```php
<?php
require_once 'php-utils-v2/Image.php';
use Toolkit\Image;

// Resize image
Image::resize('photo.jpg', 'photo_thumb.jpg', 200, 200);

// Compress image
Image::compress('large.jpg', 'compressed.jpg', 80);
```

### JavaScript - API Client Example
```javascript
import { APIClient } from './js-utils-v2/api-client.js';

const api = new APIClient('https://api.example.com', {
  headers: { 'Authorization': 'Bearer token' }
});

// GET request
const data = await api.get('/users');

// POST request
const result = await api.post('/users', { name: 'John' });
```

### JavaScript - Image Processing Example
```javascript
import { ImageProcessor } from './js-utils-v2/image-processor.js';

const processor = new ImageProcessor();
await processor.resize('photo.jpg', 200, 200);
await processor.compress('photo.jpg', 0.8);
```

### Python - Data Processing Example
```python
from python_utils_v2.data_processor import CSVProcessor, JSONProcessor

# CSV Processing
csv = CSVProcessor('data.csv')
data = csv.read()
csv.write('output.csv', data)

# JSON Processing
json_processor = JSONProcessor()
data = json_processor.load('data.json')
json_processor.save('output.json', data)
```

## 🆕 Fitur Baru v2.0

### 🔐 Security & Encryption

#### PHP
- `Security::hashPassword()` - Hash password dengan bcrypt
- `Security::verifyPassword()` - Verify password hash
- `Security::encrypt()` - Encrypt data dengan AES-256
- `Security::decrypt()` - Decrypt data
- `Security::generateToken()` - Generate secure token
- `Security::validateToken()` - Validate token

#### JavaScript
- `hashPassword()` - Hash password
- `encrypt()` - Encrypt data
- `decrypt()` - Decrypt data
- `generateToken()` - Generate JWT token
- `validateToken()` - Validate JWT token

### 🖼️ Image Processing

#### PHP
- `Image::resize()` - Resize image
- `Image::compress()` - Compress image
- `Image::crop()` - Crop image
- `Image::watermark()` - Add watermark
- `Image::convertFormat()` - Convert image format

#### JavaScript
- `ImageProcessor.resize()` - Resize image
- `ImageProcessor.compress()` - Compress image
- `ImageProcessor.crop()` - Crop image
- `ImageProcessor.filter()` - Apply filters

### 📊 Data Processing

#### PHP
- `CSVProcessor::read()` - Read CSV file
- `CSVProcessor::write()` - Write CSV file
- `JSONProcessor::parse()` - Parse JSON
- `XMLProcessor::parse()` - Parse XML

#### Python
- `CSVProcessor` - CSV operations
- `JSONProcessor` - JSON operations
- `XMLProcessor` - XML operations
- `DataFrameHelper` - Pandas helpers

### 🌐 API Helpers

#### JavaScript
- `APIClient` - REST API client
- `RateLimiter` - Rate limiting
- `RequestQueue` - Request queue management
- `WebSocketClient` - WebSocket client

### 📧 Email Utilities

#### PHP
- `Email::validate()` - Validate email
- `Email::format()` - Format email
- `Email::send()` - Send email (SMTP)

#### JavaScript
- `EmailValidator` - Advanced email validation
- `EmailFormatter` - Email formatting

### 🔄 Cache Helpers

#### PHP
- `Cache::set()` - Set cache
- `Cache::get()` - Get cache
- `Cache::delete()` - Delete cache
- `Cache::clear()` - Clear all cache

#### JavaScript
- `MemoryCache` - In-memory cache
- `LocalStorageCache` - LocalStorage cache
- `SessionStorageCache` - SessionStorage cache

## 🔄 Migration Guide

### Dari v1.0 ke v2.0

#### PHP
```php
// v1.0
use Toolkit\Helper;
$slug = Helper::slugify("Hello World");

// v2.0 - Backward compatible
use Toolkit\Helper;
$slug = Helper::slugify("Hello World"); // Masih bekerja!

// v2.0 - New features
use Toolkit\Security;
$hash = Security::hashPassword('password');
```

#### JavaScript
```javascript
// v1.0
import { formatDate } from './js-utils/utils.js';

// v2.0 - Backward compatible
import { formatDate } from './js-utils-v2/utils.js'; // Masih bekerja!

// v2.0 - New features
import { APIClient } from './js-utils-v2/api-client.js';
```

## 📊 Perbandingan Versi

| Fitur | v1.0 | v2.0 |
|-------|------|------|
| Basic Utilities | ✅ | ✅ |
| String/Array Helpers | ✅ | ✅ |
| Date Utilities | ✅ | ✅ |
| Validation | ✅ | ✅ |
| Encryption | ❌ | ✅ |
| Image Processing | ❌ | ✅ |
| API Helpers | ❌ | ✅ |
| Cache Helpers | ❌ | ✅ |
| TypeScript Support | ❌ | ✅ |
| Data Processing | ❌ | ✅ |

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan:

1. Fork repository ini
2. Buat branch untuk fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan Anda (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buka Pull Request

Lihat [CONTRIBUTING.md](CONTRIBUTING.md) untuk detail lebih lanjut.

---

## 👨‍💻 Developer

**👨‍💻 Developer:** Afdhal

**🏢 Organization:** DHA Production

---

### 💬 Follow & Support

<a href="https://github.com/dhall-afdhal">
  <img src="https://img.shields.io/github/followers/dhall-afdhal?label=Follow&style=social" alt="Follow on GitHub">
</a>

<br><br>

<blockquote>

✨ Jika kamu menyukai proyek ini, jangan lupa untuk memberi ⭐ <b>Star</b> dan <b>Follow</b> <a href="https://github.com/dhall-afdhal">@dhall-afdhal</a> agar tidak ketinggalan update terbaru!

</blockquote>

---

## 🪪 Lisensi & Hak Cipta

<div align="center">

<h2>🪪 Lisensi & Hak Cipta</h2>

<p>

© <b>2020 - 2025</b> <a href="https://github.com/dhall-afdhal"><b>𝘈𝘧𝘥𝘩𝘢𝘭 & 𝘋𝘏𝘈 𝘗𝘳𝘰𝘥𝘶𝘤𝘵𝘪𝘰𝘯</b></a> — All rights reserved.

</p>

<blockquote>

🧠 <i>Diciptakan dengan semangat belajar, keamanan, dan inovasi oleh Afdhal.</i><br>

💻 <i>Powered by <b>Modern Web Technologies</b> — JavaScript ES6+, TypeScript, PHP 8+, Python 3.9+</i>

</blockquote>

</div>

---

<div align="center">

**⭐ Jika proyek ini membantu Anda, jangan lupa berikan Star! ⭐**  

Made with ❤️ by <a href="https://github.com/dhall-afdhal">Afdhal</a> | DHA Production

</div>

---

**Happy Coding! 🚀**

