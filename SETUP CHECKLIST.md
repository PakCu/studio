# ✅ Studio Booking System - Setup Checklist

## 📋 Pre-Installation

### System Requirements
- [ ] PHP 7.4+ installed
- [ ] MySQL 5.7+ installed
- [ ] Apache/Nginx web server running
- [ ] PHP Extensions enabled:
  - [ ] PDO
  - [ ] PDO_MySQL
  - [ ] cURL
  - [ ] JSON
  - [ ] Session
  - [ ] mbstring

### Development Tools
- [ ] Text editor/IDE (VS Code, Sublime, PHPStorm)
- [ ] MySQL client (phpMyAdmin, MySQL Workbench, or command line)
- [ ] Git (optional)

---

## 📂 Step 1: Folder Structure

- [ ] Create main folder: `studio-booking/`
- [ ] Create admin folder: `studio-booking/admin/`
- [ ] Create logs folder: `studio-booking/logs/` (optional)

### Folder Permissions
```bash
chmod -R 755 studio-booking/
```

---

## 📥 Step 2: Download Files

### Root Directory Files (7 files)
- [ ] `index.php` - Landing page
- [ ] `payment.php` - Payment form
- [ ] `callback.php` - Billplz callback handler
- [ ] `success.php` - Success page
- [ ] `config.php` - Configuration file (optional, recommended)
- [ ] `README.md` - Documentation
- [ ] `database_schema_with_admin.sql` - Database schema

### Admin Directory Files (7 files)
- [ ] `admin/login.php` - Admin login
- [ ] `admin/logout.php` - Logout handler
- [ ] `admin/dashboard.php` - Main dashboard
- [ ] `admin/bookings.php` - Booking management
- [ ] `admin/edit_booking.php` - Edit booking handler
- [ ] `admin/studios.php` - Studio management
- [ ] `admin/reports.php` - Reports & analytics

---

## 🗄️ Step 3: Database Setup

### Create Database
```bash
mysql -u root -p
CREATE DATABASE studio_booking;
exit;
```
- [ ] Database created

### Import Schema
```bash
mysql -u root -p studio_booking < database_schema_with_admin.sql
```
- [ ] Schema imported successfully

### Verify Tables
```sql
USE studio_booking;
SHOW TABLES;
-- Should show: admins, bookings, studios
```
- [ ] All tables exist
- [ ] Sample data loaded (6 studios)
- [ ] Admin account created

### Test Database Connection
```bash
mysql -u root -p studio_booking -e "SELECT COUNT(*) FROM studios;"
-- Should return: 6
```
- [ ] Connection works
- [ ] Data accessible

---

## ⚙️ Step 4: Configuration

### Database Configuration

Update in ALL PHP files OR use config.php:

```php
$host = 'localhost';
$dbname = 'studio_booking';
$username = 'root';  // Your MySQL username
$password = '';      // Your MySQL password
```

Files to update if NOT using config.php:
- [ ] `index.php`
- [ ] `payment.php`
- [ ] `callback.php`
- [ ] `success.php`
- [ ] `admin/login.php`
- [ ] `admin/dashboard.php`
- [ ] `admin/bookings.php`
- [ ] `admin/edit_booking.php`
- [ ] `admin/studios.php`
- [ ] `admin/reports.php`

**OR**

- [ ] Create `config.php` with database settings
- [ ] Include config.php in all files

### Billplz Configuration

#### Get Billplz Credentials
1. [ ] Sign up at https://www.billplz.com
2. [ ] Create Collection
3. [ ] Get API Secret Key
4. [ ] Get X Signature Key
5. [ ] Get Collection ID

#### Update payment.php
```php
$billplz_api_key = 'YOUR_BILLPLZ_API_KEY';
$billplz_collection_id = 'YOUR_COLLECTION_ID';
$billplz_is_sandbox = true; // Set to false for production
```
- [ ] API Key configured
- [ ] Collection ID configured
- [ ] Sandbox mode set

#### Update callback.php
```php
$billplz_x_signature = 'YOUR_X_SIGNATURE_KEY';
```
- [ ] X Signature configured

#### Set Callback URL in Billplz Dashboard
```
http://yourdomain.com/callback.php
```
- [ ] Callback URL set in Billplz

---

## 🔒 Step 5: Security

### File Permissions
```bash
chmod 644 *.php
chmod 755 admin/
chmod 644 admin/*.php
chmod 755 logs/
chmod 644 logs/*.log
```
- [ ] Permissions set correctly

### Admin Password
- [ ] Test default login (admin/admin123)
- [ ] Change admin password for production:

```php
// Generate new password hash
echo password_hash('your_new_password', PASSWORD_DEFAULT);

// Update in database
UPDATE admins SET password = 'NEW_HASH' WHERE username = 'admin';
```

### PHP Configuration (php.ini)
```ini
display_errors = Off        # For production
log_errors = On
error_log = /path/to/logs/php-error.log
session.cookie_httponly = 1
session.cookie_secure = 1   # If using HTTPS
```
- [ ] Error logging configured
- [ ] Display errors off (production)
- [ ] Session security enabled

---

## 🧪 Step 6: Testing

### Test User Flow

#### Landing Page
- [ ] Access: `http://localhost/studio-booking/index.php`
- [ ] All 6 studios displayed
- [ ] Images loading
- [ ] Design looks good

#### Booking Process
- [ ] Click "Tempah" button works
- [ ] Modal opens with date/time picker
- [ ] Select studio, date, and time
- [ ] Click "Semak Ketersediaan"
- [ ] Redirects to payment page
- [ ] Fill customer details
- [ ] Submit redirects to Billplz (if configured)

#### Payment Flow
- [ ] Payment form displays
- [ ] Customer info saves
- [ ] Billplz redirect works (if API configured)
- [ ] Callback updates booking status
- [ ] Success page displays

### Test Admin Panel

#### Login
- [ ] Access: `http://localhost/studio-booking/admin/login.php`
- [ ] Login with admin/admin123
- [ ] Redirect to dashboard

#### Dashboard
- [ ] Statistics cards display correctly
- [ ] Chart loads (revenue graph)
- [ ] Recent bookings table shows data
- [ ] All numbers correct

#### Bookings Management
- [ ] Access bookings page
- [ ] Filter by status works
- [ ] Search functionality works
- [ ] View booking details modal
- [ ] Approve booking works
- [ ] Reject booking works
- [ ] Edit booking works
- [ ] Status badges show correct colors

#### Studios Page
- [ ] All studios displayed
- [ ] Images load
- [ ] Status badges correct

#### Reports
- [ ] Studio performance table
- [ ] Monthly bookings data
- [ ] Numbers match database

#### Logout
- [ ] Logout works
- [ ] Redirect to login
- [ ] Session cleared

---

## 🚀 Step 7: Production Deployment

### Pre-Production Checklist
- [ ] Change admin password
- [ ] Set Billplz to production mode
- [ ] Update callback URL to production domain
- [ ] Disable error display
- [ ] Enable error logging
- [ ] Set proper file permissions
- [ ] Install SSL certificate
- [ ] Force HTTPS

### SSL/HTTPS Setup
- [ ] SSL certificate installed
- [ ] HTTPS enabled
- [ ] HTTP redirects to HTTPS
- [ ] Update session cookie_secure to 1

### Billplz Production
```php
$billplz_is_sandbox = false;
$callback_url = 'https://yourdomain.com/callback.php';
```
- [ ] Sandbox mode disabled
- [ ] Production API keys set
- [ ] Callback URL updated

### Database
- [ ] Production database created
- [ ] Schema imported
- [ ] Sample data removed (if needed)
- [ ] Regular backups scheduled

### Performance
- [ ] Enable PHP OPcache
- [ ] Enable MySQL query cache
- [ ] Optimize images
- [ ] Enable Gzip compression
- [ ] Set browser caching headers

---

## 📊 Step 8: Monitoring

### Logs
- [ ] PHP error log monitored
- [ ] MySQL slow query log enabled
- [ ] Web server access log checked
- [ ] Custom activity log created

### Backups
- [ ] Database backup script created
- [ ] Automated daily backups
- [ ] Backup storage secured
- [ ] Restore procedure tested

### Analytics
- [ ] Google Analytics installed (optional)
- [ ] Track booking conversions
- [ ] Monitor payment success rate

---

## 🐛 Troubleshooting Guide

### Common Issues

#### Database Connection Error
```
Problem: "Connection failed"
Check:
- [ ] MySQL is running
- [ ] Credentials are correct
- [ ] Database exists
- [ ] User has permissions
```

#### Billplz Not Working
```
Problem: Payment redirect fails
Check:
- [ ] API keys correct
- [ ] cURL enabled
- [ ] Callback URL set
- [ ] Sandbox mode matches environment
```

#### Admin Can't Login
```
Problem: "Username or password wrong"
Check:
- [ ] Admins table exists
- [ ] Password is "admin123"
- [ ] Try clearing browser cache
- [ ] Check PHP session working
```

#### Blank Page
```
Problem: White/blank page
Check:
- [ ] PHP errors in log
- [ ] File permissions
- [ ] Syntax errors
- [ ] Enable display_errors temporarily
```

#### Booking Not Saving
```
Problem: Booking doesn't save to database
Check:
- [ ] Database connection
- [ ] Table permissions
- [ ] PHP errors
- [ ] JavaScript console errors
```

---

## ✅ Final Verification

### User-Facing
- [ ] Homepage loads correctly
- [ ] All studios visible
- [ ] Booking modal works
- [ ] Date picker functional
- [ ] Time slots selectable
- [ ] Payment integration works
- [ ] Confirmation page displays

### Admin Panel
- [ ] Login works
- [ ] Dashboard statistics accurate
- [ ] Charts display correctly
- [ ] All CRUD operations work
- [ ] Filters and search functional
- [ ] Reports generate correctly

### Security
- [ ] Admin password changed
- [ ] SQL injection protected
- [ ] XSS prevented
- [ ] Sessions secure
- [ ] HTTPS enabled (production)
- [ ] Error messages don't leak info

### Performance
- [ ] Page load time < 3 seconds
- [ ] Database queries optimized
- [ ] Images optimized
- [ ] No JavaScript errors
- [ ] Mobile responsive

---

## 📞 Support Checklist

If you need help:
- [ ] Check PHP error log
- [ ] Check MySQL error log
- [ ] Verify all files uploaded
- [ ] Test database connection
- [ ] Clear browser cache
- [ ] Try different browser
- [ ] Check file permissions
- [ ] Review configuration settings

---

## 🎉 Completion

Once all items checked:
- [ ] System fully functional
- [ ] All tests passed
- [ ] Documentation read
- [ ] Backups configured
- [ ] Monitoring in place
- [ ] Ready for production! 🚀

---

**Congratulations! Your Studio Booking System is ready! 🎊**

Remember to:
- Regular database backups
- Monitor error logs
- Keep system updated
- Review security regularly