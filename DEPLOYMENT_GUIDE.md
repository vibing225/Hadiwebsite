# Deployment Guide - Environment-Aware Configuration

This project has been refactored to work seamlessly in both local (XAMPP) and production (Hostinger) environments without manual code editing.

## Overview

The project now uses a centralized configuration system with automatic environment detection. All environment-specific settings (database credentials, URLs, paths) are managed through configuration files rather than being hardcoded in the code.

## Files Created

### 1. `config/config.php` (NEW)
**Purpose:** Centralized configuration system with automatic environment detection.

**Features:**
- Automatically detects if running locally (localhost) or on production server
- Loads environment variables from `.env` file
- Provides configuration constants for database, URLs, and paths
- Auto-detects BASE_URL from current request

**Key Constants:**
- `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` - Database credentials
- `BASE_URL` - Auto-detected base URL of the application
- `ADMIN_PATH` - Path to admin panel (/Miss/admin locally, /admin on production)
- `API_PATH` - Path to API folder (/Miss/api locally, /api on production)
- `UPLOADS_PATH` - Path to uploads folder
- `APP_ENV` - Current environment ('local' or 'production')
- `APP_DEBUG` - Debug mode (true locally, false on production)

### 2. `.env.example` (NEW)
**Purpose:** Template for environment variables.

**Usage:** Copy this file to `.env` and fill in your actual values. Never commit `.env` to version control.

### 3. `.env` (NEW)
**Purpose:** Contains actual environment-specific settings.

**Current Configuration (Local):**
```
DB_HOST=localhost
DB_NAME=hadiatou_kaba
DB_USER=root
DB_PASS=
BASE_URL=http://localhost/Miss
ADMIN_PATH=/Miss/admin
API_PATH=/Miss/api
UPLOADS_PATH=uploads/
APP_ENV=local
```

### 4. `js/config.php` (NEW)
**Purpose:** Dynamic JavaScript configuration generator.

**Features:**
- Generates JavaScript configuration from PHP config
- Provides `APP_CONFIG` object to JavaScript code
- Auto-detects environment and sets appropriate paths

**Usage:** Include in HTML before other JavaScript files:
```html
<script src="js/config.php"></script>
```

## Files Modified

### 1. `config/database.php`
**Changes:**
- Removed hardcoded database credentials
- Now loads configuration from `config/config.php`
- Uses `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` constants

**Before:**
```php
private $host = 'localhost';
private $db_name = 'u592920412_qwertyuiop';
private $username = 'u592920412_zxcvbnm';
private $password = 'c0Iz=&Z4';
```

**After:**
```php
require_once __DIR__ . '/config.php';
private $host = DB_HOST;
private $db_name = DB_NAME;
private $username = DB_USER;
private $password = DB_PASS;
```

### 2. `admin/auth.php`
**Changes:**
- Added configuration loading at the top
- Updated `admin_base_path()` to use `ADMIN_PATH` constant

**Before:**
```php
function admin_base_path() {
    return '/admin';
}
```

**After:**
```php
require_once __DIR__ . '/../config/config.php';
function admin_base_path() {
    return ADMIN_PATH;
}
```

### 3. `api/partners.php`
**Changes:**
- Added configuration loading
- Updated logo URL construction to use `BASE_URL` constant

**Before:**
```php
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$partner['logo_url'] = $scheme . '://' . $_SERVER['HTTP_HOST'] . '/' . $partner['logo'];
```

**After:**
```php
require_once '../config/config.php';
$partner['logo_url'] = BASE_URL . '/' . $partner['logo'];
```

### 4. `api/posts.php`
**Changes:**
- Added configuration loading
- Updated featured image URL to use `BASE_URL` constant

**Before:**
```php
'featured_image' => $post['featured_image'] ? '/' . $post['featured_image'] : null,
```

**After:**
```php
require_once '../config/config.php';
'featured_image' => $post['featured_image'] ? BASE_URL . '/' . $post['featured_image'] : null,
```

### 5. `js/dynamic-partners.js`
**Changes:**
- Updated to use `APP_CONFIG.apiPath` for API endpoint

**Before:**
```javascript
const apiUrl = '/Miss/api/partners.php';
```

**After:**
```javascript
const apiUrl = typeof APP_CONFIG !== 'undefined' 
    ? APP_CONFIG.apiPath + '/partners.php' 
    : '/api/partners.php';
```

### 6. `js/dynamic-posts.js`
**Changes:**
- Updated to use `APP_CONFIG.apiPath` for API endpoint

**Before:**
```javascript
fetch('api/posts.php')
```

**After:**
```javascript
const apiUrl = typeof APP_CONFIG !== 'undefined' 
    ? APP_CONFIG.apiPath + '/posts.php' 
    : '/api/posts.php';
fetch(apiUrl)
```

### 7. `index.html`
**Changes:**
- Added `js/config.php` script inclusion
- Updated inline JavaScript to use `APP_CONFIG.apiPath`

**Before:**
```html
<script src="js/main.js"></script>
<script src="js/latest-post-home.js"></script>
<!-- Partners Loading -->
<script>
  const apiUrl = '/Miss/api/partners.php';
```

**After:**
```html
<script src="js/config.php"></script>
<script src="js/main.js"></script>
<script src="js/latest-post-home.js"></script>
<!-- Partners Loading -->
<script>
  const apiUrl = typeof APP_CONFIG !== 'undefined' 
      ? APP_CONFIG.apiPath + '/partners.php' 
      : '/api/partners.php';
```

### 8. `actualites.html`
**Changes:**
- Added `js/config.php` script inclusion
- Updated inline JavaScript to use `APP_CONFIG.apiPath`

**Before:**
```html
<script src="js/dynamic-posts.js"></script>
<!-- Partners Loading -->
<script>
  const apiUrl = '/Miss/api/partners.php';
```

**After:**
```html
<script src="js/config.php"></script>
<script src="js/dynamic-posts.js"></script>
<!-- Partners Loading -->
<script>
  const apiUrl = typeof APP_CONFIG !== 'undefined' 
      ? APP_CONFIG.apiPath + '/partners.php' 
      : '/api/partners.php';
```

## How Environment Detection Works

The system automatically detects the environment using the following logic in `config/config.php`:

```php
function detectEnvironment() {
    $hostname = gethostname();
    $serverName = $_SERVER['SERVER_NAME'] ?? '';
    
    // Check if running locally
    if ($hostname === 'localhost' || 
        strpos($serverName, 'localhost') !== false ||
        strpos($serverName, '127.0.0.1') !== false ||
        $_SERVER['HTTP_HOST'] === 'localhost') {
        return 'local';
    }
    
    return 'production';
}
```

**Local Detection Criteria:**
- Hostname is 'localhost'
- Server name contains 'localhost'
- Server name contains '127.0.0.1'
- HTTP_HOST is 'localhost'

**Production Detection:**
- Any hostname that doesn't match local criteria

## How to Change Database Credentials

### Local Development (XAMPP)

1. Open the `.env` file in the project root
2. Update the database credentials:
   ```
   DB_HOST=localhost
   DB_NAME=your_local_database_name
   DB_USER=root
   DB_PASS=
   ```
3. Save the file
4. The changes take effect immediately

### Production (Hostinger)

1. Create a `.env` file on your hosting server (in the project root)
2. Add your production database credentials:
   ```
   DB_HOST=your_hostinger_mysql_host
   DB_NAME=your_hostinger_database_name
   DB_USER=your_hostinger_database_username
   DB_PASS=your_hostinger_database_password
   BASE_URL=https://yourdomain.com
   ADMIN_PATH=/admin
   API_PATH=/api
   UPLOADS_PATH=uploads/
   APP_ENV=production
   ```
3. Upload the `.env` file to your hosting server
4. **Important:** Never commit the production `.env` file to version control

## Deployment Process

### Step 1: Local Testing

1. Ensure your local `.env` file has correct local database credentials
2. Test all functionality locally
3. Verify database connections, API endpoints, and file uploads work correctly

### Step 2: Prepare for Production

1. **DO NOT** upload your local `.env` file to production
2. Create a new `.env` file with production credentials
3. Update the production `.env` with:
   - Production database credentials (from Hostinger control panel)
   - Production domain URL
   - Set `APP_ENV=production`

### Step 3: Upload to Hostinger

1. Upload all files EXCEPT the local `.env` file
2. Upload the production `.env` file separately
3. Ensure the `.env` file is in the project root directory
4. Set file permissions:
   - `.env` file should be readable by PHP (644 or similar)
   - Ensure `.env` is not publicly accessible via web server

### Step 4: Verify Production

1. Access your admin panel at `https://yourdomain.com/admin`
2. Test database connectivity
3. Test file uploads
4. Test API endpoints
5. Verify frontend functionality

## Security Considerations

### .env File Security

- **Never commit `.env` to version control** - it contains sensitive credentials
- Add `.env` to your `.gitignore` file
- On production, ensure the `.env` file is not accessible via web browser
- Set appropriate file permissions (644)

### Database Credentials

- Production credentials are now isolated in the `.env` file
- No credentials are hardcoded in PHP files
- Credentials are loaded at runtime from environment variables

### Debug Mode

- Debug mode is automatically disabled on production (`APP_DEBUG = false`)
- Error messages are less verbose on production for security
- Enable debug mode only in local development

## Troubleshooting

### Database Connection Error

**Problem:** "Database connection error: Access denied for user..."

**Solution:**
1. Check `.env` file exists in project root
2. Verify database credentials in `.env` are correct
3. Ensure database user has proper permissions
4. Check if database exists on the server

### API Endpoints Not Working

**Problem:** JavaScript can't reach API endpoints

**Solution:**
1. Ensure `js/config.php` is included in HTML before other scripts
2. Check browser console for JavaScript errors
3. Verify `APP_CONFIG` object is defined (check in browser console)
4. Check `API_PATH` in `.env` is correct for your environment

### Images Not Loading

**Problem:** Uploaded images don't display on frontend

**Solution:**
1. Check `UPLOADS_PATH` in `.env` is correct
2. Verify upload directories exist and have proper permissions
3. Check `BASE_URL` in `.env` matches your domain
4. Ensure images were uploaded to correct directory

### Admin Redirects Not Working

**Problem:** Admin panel redirects to wrong URL

**Solution:**
1. Check `ADMIN_PATH` in `.env` is correct
2. Verify environment detection is working (check `APP_ENV`)
3. Ensure `config/config.php` is being loaded in `admin/auth.php`

## File Structure Reference

```
Miss/
├── .env                    # Environment-specific settings (DO NOT COMMIT)
├── .env.example           # Template for .env file (SAFE TO COMMIT)
├── config/
│   ├── config.php         # Centralized configuration system (NEW)
│   └── database.php       # Database connection (MODIFIED)
├── admin/
│   ├── auth.php           # Authentication (MODIFIED)
│   └── ...
├── api/
│   ├── partners.php       # Partners API (MODIFIED)
│   ├── posts.php          # Posts API (MODIFIED)
│   └── ...
├── js/
│   ├── config.php         # JavaScript config generator (NEW)
│   ├── dynamic-partners.js # Partners slider (MODIFIED)
│   ├── dynamic-posts.js    # Posts loader (MODIFIED)
│   └── ...
├── index.html             # Homepage (MODIFIED)
├── actualites.html        # News page (MODIFIED)
└── ...
```

## Maintenance

### Adding New Configuration Values

1. Add the value to `.env.example` as a template
2. Add the value to your local `.env` file
3. Add the value to production `.env` file
4. Update `config/config.php` to load and define the constant
5. Use the constant in your code

### Changing Environment Detection Logic

If you need to modify environment detection, edit the `detectEnvironment()` function in `config/config.php`.

### Updating Database Schema

Database schema changes should be applied to both local and production databases separately. The configuration system doesn't handle database migrations.

## Summary

This refactoring provides:
- ✅ Single codebase for local and production
- ✅ Automatic environment detection
- ✅ Centralized configuration management
- ✅ Secure credential handling via .env files
- ✅ No manual code editing required for deployment
- ✅ Easy maintenance and updates

The system now works seamlessly in both environments without requiring any code changes between local development and production deployment.
