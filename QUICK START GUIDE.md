# 🚀 Studio Booking System - Quick Start Guide

## ⚡ 5-Minute Setup

### Step 1: Download Files (2 min)
```
📁 studio-booking/
├── 📄 index.php                    ← Artifact: "Sistem Booking Studio - Landing Page"
├── 📄 payment.php                  ← Artifact: "Payment Page - Billplz Integration"
├── 📄 callback.php                 ← Artifact: "Billplz Callback Handler"
├── 📄 success.php                  ← Artifact: "Success & Failed Pages"
├── 📄 database_schema_with_admin.sql ← Artifact: "Updated Database Schema with Admin"
├── 📄 config.php                   ← Artifact: "config.php" (Optional)
│
└── 📁 admin/
    ├── 📄 login.php               ← Artifact: "admin/login.php"
    ├── 📄 logout.php              ← Artifact: "admin/logout.php"
    ├── 📄 dashboard.php           ← Artifact: "Admin Dashboard"
    ├── 📄 bookings.php            ← Artifact: "Admin Bookings Management"
    ├── 📄 edit_booking.php        ← Artifact: "admin/edit_booking.php"
    ├── 📄 studios.php             ← Artifact: "admin/studios.php"
    └── 📄 reports.php             ← Artifact: "admin/reports.php"
```

### Step 2: Setup Database (1 min)
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE studio_booking;"

# Import schema
mysql -u root -p studio_booking < database_schema_with_admin.sql
```

### Step 3: Configure (1 min)
Edit database connection in all PHP files:
```php
$host = 'localhost';
$dbname = 'studio_booking';
$username = 'root';
$password = 'your_password';
```

### Step 4: Test (1 min)
```
User:  http://localhost/studio-booking/index.php
Admin: http://localhost/studio-booking/admin/login.php
       Username: admin
       Password: admin123
```

---

## 📊 File Purposes

| File | Purpose | Key Features |
|------|---------|--------------|
| **index.php** | Landing page | Studio cards, booking modal, availability check |
| **payment.php** | Payment form | Customer info, Billplz integration |
| **callback.php** | Payment callback | Update booking status, redirect |
| **success.php** | Confirmation | Booking details, success message |
| **admin/login.php** | Admin login | Secure authentication |
| **admin/dashboard.php** | Main dashboard | Statistics, charts, recent bookings |
| **admin/bookings.php** | Manage bookings | View, approve, reject, edit |
| **admin/studios.php** | View studios | Studio list with details |
| **admin/reports.php** | Analytics | Performance reports, statistics |

---

## 🔑 Quick Reference

### Database Tables
```
studios      → Studio information
bookings     → Customer bookings
admins       → Admin users
```

### Default Login
```
Username: admin
Password: admin123
```

### Sample Data
```
✓ 6 Studios ready
✓ 1 Admin account
✓ 5 Sample bookings
```

---

## 🛠️ Essential Configuration

### Database (Required)
All PHP files need this:
```php
$host = 'localhost';
$dbname = 'studio_booking';
$username = 'root';
$password = '';
```

### Billplz (For payments)
**payment.php:**
```php
$billplz_api_key = 'YOUR_KEY';
$billplz_collection_id = 'YOUR_COLLECTION_ID';
$billplz_is_sandbox = true;
```

**callback.php:**
```php
$billplz_x_signature = 'YOUR_SIGNATURE';
```

---

## 🎯 Testing Flow

### User Booking
1. Visit `index.php`
2. Click "Tempah" on any studio
3. Select date & time
4. Fill customer details
5. Click payment (redirects to Billplz)
6. See success page

### Admin Management
1. Login at `admin/login.php`
2. View dashboard statistics
3. Go to bookings
4. Approve/reject bookings
5. Check reports

---

## ⚠️ Common Issues & Fixes

| Issue | Solution |
|-------|----------|
| Database error | Check MySQL running, verify credentials |
| Blank page | Check PHP error log, enable error display |
| Can't login | Password is `admin123`, clear browser cache |
| Billplz fails | Verify API keys, check cURL enabled |
| Missing studios | Import database schema again |

---

## 🔒 Security Checklist

- [ ] Change admin password
- [ ] Disable error display (production)
- [ ] Set file permissions (755 folders, 644 files)
- [ ] Enable HTTPS (production)
- [ ] Update Billplz to production mode

---

## 📱 Access URLs

### Development
```
User Site:    http://localhost/studio-booking/
Admin Panel:  http://localhost/studio-booking/admin/
```

### Production
```
User Site:    https://yourdomain.com/
Admin Panel:  https://yourdomain.com/admin/
```

---

## 🎨 Customization

### Change Colors
AdminLTE theme in all admin files:
```html
<!-- Change from primary to info, danger, warning, success -->
<aside class="main-sidebar sidebar-dark-primary">
```

### Add More Studios
```sql
INSERT INTO studios (name, description, location, price) 
VALUES ('Studio G', 'Description...', 'Location', 250.00);
```

### Update Pricing
```sql
UPDATE studios SET price = 180.00 WHERE name = 'Studio A';
```

---

## 📦 What's Included

✅ User booking system  
✅ Admin panel with dashboard  
✅ Billplz payment integration  
✅ Database with sample data  
✅ Responsive design  
✅ Security features  
✅ Complete documentation  

---

## 🆘 Need Help?

1. **Check error logs** - Most issues show here
2. **Verify database** - Make sure imported correctly
3. **Test connection** - Simple test query
4. **Clear cache** - Browser & session
5. **Review README** - Detailed troubleshooting

---

## 🎓 Learning Resources

### PHP
- [PHP Official Docs](https://www.php.net/docs.php)
- [PDO Tutorial](https://www.php.net/manual/en/book.pdo.php)

### Billplz
- [Billplz API Docs](https://www.billplz.com/api)
- [Integration Guide](https://www.billplz.com/enterprise/resources)

### AdminLTE
- [AdminLTE Docs](https://adminlte.io/docs)
- [Components](https://adminlte.io/themes/v3/pages/UI/general.html)

---

## 💡 Pro Tips

1. **Use config.php** - Centralize all configuration
2. **Enable logging** - Track errors and activities
3. **Backup regularly** - Daily database dumps
4. **Test payments** - Use sandbox before production
5. **Monitor logs** - Check for suspicious activity

---

## ✨ Next Steps

After setup:
1. [ ] Test all features
2. [ ] Customize design
3. [ ] Add more studios
4. [ ] Configure email notifications
5. [ ] Setup SSL certificate
6. [ ] Go live! 🚀

---

**Ready to go! Happy booking! 🎉**

For detailed setup, see: `SETUP CHECKLIST.md`  
For comprehensive guide, see: `README.md`