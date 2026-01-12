# 🎬 Studio Booking System

Sistema tempahan studio gambar yang lengkap dengan payment gateway Billplz dan admin panel.

## ✨ Features

### 🎨 User Features
- Browse studio dengan gambar dan maklumat lengkap
- Pilih tarikh dan masa tempahan
- Semakan availability real-time
- Payment gateway Billplz yang selamat
- Booking confirmation dengan reference ID
- Email notification

### 👨‍💼 Admin Features
- Dashboard dengan analytics dan charts
- Pengurusan tempahan (approve/reject/edit)
- Filter dan search bookings
- Studio management
- Revenue reports
- Monthly statistics

## 🛠️ Tech Stack

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** HTML, CSS, JavaScript, jQuery
- **Framework:** AdminLTE 3.2
- **Icons:** Font Awesome 6
- **Charts:** Chart.js
- **Payment:** Billplz API

## 📦 Installation

### 1. Clone/Download Project
```bash
mkdir studio-booking
cd studio-booking
```

### 2. Create Folder Structure
```
studio-booking/
├── index.php
├── payment.php
├── callback.php
├── success.php
├── database_schema_with_admin.sql
└── admin/
    ├── login.php
    ├── logout.php
    ├── dashboard.php
    ├── bookings.php
    ├── edit_booking.php
    ├── studios.php
    └── reports.php
```

### 3. Import Database
```bash
mysql -u root -p
CREATE DATABASE studio_booking;
exit;

mysql -u root -p studio_booking < database_schema_with_admin.sql
```

### 4. Configure Database
Edit database connection dalam semua PHP files:
```php
$host = 'localhost';
$dbname = 'studio_booking';
$username = 'root';
$password = '';
```

### 5. Configure Billplz
Dalam `payment.php`:
```php
$billplz_api_key = 'YOUR_API_KEY';
$billplz_collection_id = 'YOUR_COLLECTION_ID';
$billplz_is_sandbox = true; // false untuk production
```

Dalam `callback.php`:
```php
$billplz_x_signature = 'YOUR_X_SIGNATURE_KEY';
```

### 6. Set Permissions
```bash
chmod -R 755 studio-booking/
```

## 🚀 Usage

### User Access
```
http://localhost/studio-booking/index.php
```

### Admin Panel
```
http://localhost/studio-booking/admin/login.php
```

**Default Login:**
- Username: `admin`
- Password: `admin123`

⚠️ **IMPORTANT:** Tukar password untuk production!

## 📊 Database Schema

### Tables

**studios**
- Simpan maklumat studio (nama, lokasi, harga, gambar)

**bookings**
- Simpan tempahan pelanggan
- Track payment status
- Billplz integration data

**admins**
- Admin users dengan password hashing
- Role-based access (admin, super_admin)

## 🔐 Security

- ✅ Password hashing menggunakan bcrypt
- ✅ PDO prepared statements (SQL injection protection)
- ✅ XSS prevention dengan htmlspecialchars
- ✅ Session management
- ✅ Admin authentication
- ✅ Billplz signature verification

## 📝 Sample Data

System datang dengan:
- 6 sample studios
- 1 admin account (admin/admin123)
- 5 sample bookings untuk testing

## 🔧 Requirements

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache/Nginx web server
- PHP Extensions:
  - PDO
  - PDO_MySQL
  - cURL (untuk Billplz)
  - JSON
  - Session

## 📱 Responsive Design

System ini fully responsive dan berfungsi dengan baik di:
- Desktop
- Tablet
- Mobile devices

## 🎯 User Flow

1. User browse studios di landing page
2. Pilih studio dan klik "Tempah"
3. Pilih tarikh dan masa dalam modal
4. System check availability
5. Jika available, redirect ke payment page
6. User isi maklumat (nama, email, telefon)
7. Redirect ke Billplz untuk payment
8. Selepas payment, callback update status
9. User dapat confirmation page

## 👨‍💼 Admin Flow

1. Admin login ke admin panel
2. Dashboard shows statistics dan charts
3. View pending bookings
4. Approve atau reject bookings
5. Edit booking details jika perlu
6. View reports dan analytics

## 🐛 Troubleshooting

### Database Connection Error
```
Check:
- MySQL service running
- Database credentials correct
- Database exists
```

### Billplz Not Working
```
Check:
- API keys configured
- Callback URL correct
- cURL extension enabled
- Sandbox mode set correctly
```

### Admin Login Failed
```
Check:
- Admins table imported
- Password: admin123
- Clear browser cache
```

## 📞 Support

Jika ada issue:
1. Check PHP error log
2. Verify all files uploaded
3. Check database connection
4. Test dengan sample data

## 🚀 Deployment

### For Production:

1. **Update Billplz:**
```php
$billplz_is_sandbox = false;
```

2. **Change Admin Password:**
```php
// Generate new hash
echo password_hash('new_secure_password', PASSWORD_DEFAULT);
```

3. **Update Callback URL:**
```php
'callback_url' => 'https://yourdomain.com/callback.php'
```

4. **Enable SSL:**
- Install SSL certificate
- Force HTTPS

5. **Security Headers:**
```php
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");
```

6. **Backup Database:**
```bash
mysqldump -u root -p studio_booking > backup.sql
```

## 📄 License

Free to use untuk personal dan commercial projects.

## 👨‍💻 Developer

Developed dengan ❤️ menggunakan PHP dan AdminLTE

## 🎉 Credits

- AdminLTE - Admin Dashboard Template
- Font Awesome - Icons
- Chart.js - Charts
- Billplz - Payment Gateway
- Unsplash - Sample Images

---

**Ready to use! 🚀**

For any questions or issues, please check the troubleshooting guide above.