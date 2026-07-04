# Production Deployment Guide for Hostinger

This guide will help you deploy your website to Hostinger production environment.

## Prerequisites

- Hostinger hosting account with PHP and MySQL support
- FTP access or File Manager access
- phpMyAdmin access
- Your production database credentials (from Hostinger)

## Step 1: Upload Files to Hostinger

### Method A: Using File Manager (Recommended)
1. Log in to your Hostinger account
2. Go to **Hosting** → **Manage** → **File Manager**
3. Navigate to the `public_html` directory
4. Upload all files from your local `c:\xampp2\htdocs\Miss` folder
5. **Important:** Do NOT upload the following files/folders:
   - `.env` (contains local credentials)
   - `hadikaba_database.sql` (old schema)
   - `database_updates.sql` (old update file)
   - `test_*.php` (test files)
   - `check_*.php` (check files)

### Method B: Using FTP
1. Use FileZilla or similar FTP client
2. Connect to your Hostinger FTP account
3. Upload all files to the `public_html` directory
4. Exclude the files mentioned above

## Step 2: Create Production Database

1. Log in to Hostinger
2. Go to **Hosting** → **Manage** → **Databases**
3. Create a new MySQL database:
   - **Database name:** Choose a name (e.g., `u123456789_hadiatou_kaba`)
   - **Username:** Create a database user
   - **Password:** Generate a strong password
   - **Save** the credentials - you'll need them!

## Step 3: Import Database Schema

1. Go to **Hosting** → **Manage** → **phpMyAdmin**
2. Select your newly created database
3. Click the **Import** tab
4. Choose the `production_database.sql` file from your computer
5. Click **Go** to import

This will create all necessary tables including:
- `categories`
- `messages`
- `post_categories`
- `posts`
- `social_media`
- `users`
- `media`
- `partners`
- `carousel_images` (new)
- `hero_videos` (new)

## Step 4: Configure Production Environment

### Create Production .env File

**IMPORTANT:** This is the most critical step. The .env file contains your database credentials.

1. In Hostinger File Manager, navigate to the root of your website (public_html)
2. Create a new file named `.env` (note the dot at the beginning - it's a hidden file)
3. Add the following content with YOUR actual credentials:

```env
# Environment
APP_ENV=production
APP_DEBUG=false

# Database Configuration
# Replace these with your actual Hostinger database credentials
DB_HOST=localhost
DB_NAME=your_production_database_name
DB_USER=your_production_database_user
DB_PASS=your_production_database_password

# Base URL Configuration
# Replace with your actual domain name
BASE_URL=https://yourdomain.com
API_PATH=/api
ADMIN_PATH=/admin
UPLOADS_PATH=uploads
```

**Where to get your database credentials in Hostinger:**

1. Log in to Hostinger
2. Go to **Hosting** → **Manage** → **Databases**
3. You will see:
   - **Database Name:** Something like `u123456789_hadiatou_kaba`
   - **Database Username:** Something like `u123456789_admin`
   - **Database Host:** Usually `localhost`
   - **Password:** The password you created when setting up the database

**Copy these exact values into your .env file:**
- `DB_NAME` = Database Name from Hostinger
- `DB_USER` = Database Username from Hostinger
- `DB_PASS` = Database Password from Hostinger
- `DB_HOST` = Database Host (usually `localhost`)
- `BASE_URL` = Your actual domain (e.g., `https://hadiatoukaba.com`)

### File Permissions for .env

1. Right-click on the `.env` file in File Manager
2. Select **Permissions**
3. Set to **644** (read/write for owner, read for group/others)
4. Click **Save**

**Why 644?** This prevents other users on the server from modifying your sensitive credentials.

### Verify Configuration

1. Access `https://yourdomain.com/js/config.php` in your browser
2. You should see JavaScript output like:
```javascript
const APP_CONFIG = {
  baseUrl: 'https://yourdomain.com',
  apiPath: '/api',
  adminPath: '/admin',
  uploadsPath: 'uploads',
  env: 'production',
  debug: false
};
```

## Step 5: Set File Permissions

### Directory Permissions
Set the following directories to **755** (read/write/execute for owner, read/execute for group/others):
- `uploads/`
- `uploads/partners/`
- `uploads/carousel/`
- `uploads/hero-videos/`

### File Permissions
Set all PHP files to **644** (read/write for owner, read for group/others)

### How to Set Permissions in File Manager
1. Right-click on the folder/file
2. Select **Permissions**
3. Enter the numeric value (755 or 644)
4. Click **Save**

## Step 6: Create Admin User

Since the database is empty, you need to create an admin user:

1. Access phpMyAdmin
2. Select your database
3. Click on the `users` table
4. Click **Insert** tab
5. Add the following data:

```sql
INSERT INTO `users` (`username`, `email`, `password`, `first_name`, `last_name`, `role`) VALUES
('admin', 'admin@yourdomain.com', '$2y$10$YourHashedPasswordHere', 'Admin', 'User', 'admin');
```

**Important:** You need to generate a hashed password. Use this PHP script to generate one:

```php
<?php
$password = 'YourStrongPassword123!';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;
?>
```

Run this script locally, then use the generated hash in the SQL above.

## Step 7: Test the Website

### Test Admin Panel
1. Access `https://yourdomain.com/admin/login.php`
2. Login with the admin credentials you created
3. Verify you can access the dashboard

### Test Dynamic Features
1. **Partners:**
   - Go to Admin → Partenaires
   - Add a test partner
   - Check if it appears on the homepage

2. **Carousel:**
   - Go to Admin → Galerie Carousel
   - Add a test image
   - Check if it appears on Actualités page

3. **Hero Videos:**
   - Go to Admin → Vidéos Hero
   - Upload a test video for Accueil
   - Check if it appears on the homepage

### Check Browser Console
1. Open your website in a browser
2. Press F12 to open Developer Tools
3. Go to Console tab
4. Check for any errors related to:
   - APP_CONFIG loading
   - API calls
   - JavaScript errors

## Step 8: Configure SSL (HTTPS)

Hostinger usually provides free SSL certificates. Ensure:

1. SSL is enabled in Hostinger panel
2. Force HTTPS by adding this to `.htaccess` (create if doesn't exist):

```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

## Step 9: Final Verification Checklist

- [ ] All files uploaded to Hostinger
- [ ] Database created and schema imported
- [ ] `.env` file created with production credentials
- [ ] File permissions set correctly (755 for directories, 644 for files)
- [ ] Admin user created
- [ ] Admin panel accessible
- [ ] Partners feature working
- [ ] Carousel feature working
- [ ] Hero videos feature working
- [ ] SSL/HTTPS enabled
- [ ] Website loads without errors
- [ ] Browser console shows no errors

## Troubleshooting

### Issue: 500 Internal Server Error
- Check file permissions (should be 755 for directories, 644 for files)
- Check `.env` file exists and has correct permissions (644)
- Check PHP error logs in Hostinger panel

### Issue: Database connection error
- Verify database credentials in `.env` file
- Ensure database user has proper permissions
- Check database host (usually `localhost` on Hostinger)

### Issue: Images/Videos not uploading
- Check `uploads/` directory permissions (755)
- Check subdirectory permissions (755)
- Ensure PHP upload limits are sufficient (check Hostinger PHP settings)

### Issue: APP_CONFIG undefined in browser
- Check `js/config.php` is accessible
- Verify `.env` file is correctly formatted
- Check BASE_URL in `.env` matches your domain

### Issue: Admin panel not accessible
- Verify admin user exists in database
- Check password hash is correct
- Ensure `admin/auth.php` is loading correctly

## Security Recommendations

1. **Delete test files:** Remove any test files you created during development
2. **Strong passwords:** Use strong passwords for database and admin user
3. **Regular backups:** Set up automatic backups in Hostinger
4. **Keep updated:** Keep PHP and WordPress (if used) updated
5. **Monitor logs:** Regularly check error logs for suspicious activity

## Support

If you encounter issues:
1. Check Hostinger documentation: https://support.hostinger.com
2. Check error logs in Hostinger panel
3. Verify all steps in this checklist

## Post-Deployment Maintenance

### Regular Tasks
- Monitor website performance
- Check for broken links
- Update content regularly
- Review and moderate messages
- Update social media stats

### Backup Strategy
- Hostinger provides automatic backups
- Consider exporting database regularly via phpMyAdmin
- Keep a local copy of important files

---

**Deployment Complete!** Your website should now be live on Hostinger.
