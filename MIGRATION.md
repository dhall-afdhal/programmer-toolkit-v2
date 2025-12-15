# 🔄 Migration Guide - v1.0 ke v2.0

Panduan lengkap untuk migrasi dari Programmer Toolkit v1.0 ke v2.0.

## 📋 Overview

v2.0 adalah **100% backward compatible** dengan v1.0. Semua fungsi dari v1.0 tetap bekerja tanpa perubahan kode.

## ✅ Tidak Perlu Migrasi

Jika Anda hanya menggunakan fungsi-fungsi dasar dari v1.0, **tidak perlu melakukan migrasi apapun**. Kode Anda akan tetap bekerja.

```php
// v1.0 - Masih bekerja di v2.0!
use Toolkit\Helper;
$slug = Helper::slugify("Hello World");
```

```javascript
// v1.0 - Masih bekerja di v2.0!
import { formatDate } from './js-utils/utils.js';
const date = formatDate(new Date());
```

## 🆕 Menggunakan Fitur Baru v2.0

### PHP - Security & Encryption

```php
// v2.0 - Fitur baru
require_once 'php-utils-v2/Security.php';
use Toolkit\Security;

// Hash password
$hash = Security::hashPassword('mypassword');

// Encrypt data
$encrypted = Security::encrypt('sensitive data', 'secret-key');
$decrypted = Security::decrypt($encrypted, 'secret-key');
```

### PHP - Image Processing

```php
// v2.0 - Fitur baru
require_once 'php-utils-v2/Image.php';
use Toolkit\Image;

// Resize image
Image::resize('photo.jpg', 'photo_thumb.jpg', 200, 200);

// Compress image
Image::compress('large.jpg', 'compressed.jpg', 80);
```

### PHP - Cache

```php
// v2.0 - Fitur baru
require_once 'php-utils-v2/Cache.php';
use Toolkit\Cache;

// Set cache
Cache::set('key', $data, 3600); // TTL 1 jam

// Get cache
$data = Cache::get('key');
```

### JavaScript - API Client

```javascript
// v2.0 - Fitur baru
import { APIClient } from './js-utils-v2/api-client.js';

const api = new APIClient('https://api.example.com');
const data = await api.get('/users');
```

### JavaScript - Image Processing

```javascript
// v2.0 - Fitur baru
import { ImageProcessor } from './js-utils-v2/image-processor.js';

const processor = new ImageProcessor();
const resized = await processor.resize('photo.jpg', 200, 200);
```

### JavaScript - Cache

```javascript
// v2.0 - Fitur baru
import { MemoryCache, LocalStorageCache } from './js-utils-v2/cache.js';

const cache = new MemoryCache();
cache.set('key', { data: 'value' }, 3600000); // TTL 1 jam
const data = cache.get('key');
```

## 🔧 Perubahan Path File

### PHP
```php
// v1.0
require_once 'php-utils/Helper.php';

// v2.0 (backward compatible)
require_once 'php-utils-v2/Helper.php'; // Semua fungsi v1.0 masih ada

// v2.0 (fitur baru)
require_once 'php-utils-v2/Security.php';
require_once 'php-utils-v2/Image.php';
require_once 'php-utils-v2/Cache.php';
```

### JavaScript
```javascript
// v1.0
import { formatDate } from './js-utils/utils.js';

// v2.0 (backward compatible)
import { formatDate } from './js-utils-v2/utils.js'; // Semua fungsi v1.0 masih ada

// v2.0 (fitur baru)
import { APIClient } from './js-utils-v2/api-client.js';
import { ImageProcessor } from './js-utils-v2/image-processor.js';
```

## 📦 Instalasi v2.0

### Via Composer (PHP)
```bash
composer require programmer-toolkit/v2
```

### Via NPM (JavaScript)
```bash
npm install programmer-toolkit-v2
```

### Manual Copy
```bash
# Copy folder v2
cp -r programmer-toolkit-v2/ /path/to/your/project/
```

## 🎯 Checklist Migrasi

- [ ] Backup kode Anda
- [ ] Install v2.0
- [ ] Test semua fungsi yang digunakan
- [ ] Update path file jika perlu
- [ ] Coba fitur-fitur baru
- [ ] Update dokumentasi internal

## ⚠️ Breaking Changes

**Tidak ada breaking changes!** v2.0 100% backward compatible dengan v1.0.

## 💡 Tips

1. **Mulai dengan fitur baru secara bertahap** - Tidak perlu migrasi semua sekaligus
2. **Gunakan fitur baru untuk proyek baru** - Untuk proyek baru, langsung gunakan v2.0
3. **Kombinasikan v1.0 dan v2.0** - Anda bisa menggunakan keduanya bersamaan

## 🆘 Butuh Bantuan?

Jika mengalami masalah saat migrasi:
1. Cek [README.md](README.md) untuk dokumentasi lengkap
2. Lihat [examples/](examples/) untuk contoh penggunaan
3. Buka issue di GitHub

---

**Happy Migrating! 🚀**

