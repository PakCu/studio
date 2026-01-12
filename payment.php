<?php
session_start();

// Check if booking exists
if (!isset($_SESSION['booking'])) {
    header('Location: index.php');
    exit;
}

$booking = $_SESSION['booking'];

// Billplz Configuration
$billplz_api_key = 'YOUR_BILLPLZ_API_KEY'; // Gantikan dengan API key anda
$billplz_collection_id = 'YOUR_COLLECTION_ID'; // Gantikan dengan Collection ID
$billplz_is_sandbox = true; // Set false untuk production

$billplz_url = $billplz_is_sandbox ? 'https://www.billplz-sandbox.com/api/v3/bills' : 'https://www.billplz.com/api/v3/bills';

// Database connection
$host = 'localhost';
$dbname = 'studio_booking';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_payment'])) {
    $customer_name = $_POST['customer_name'];
    $customer_email = $_POST['customer_email'];
    $customer_phone = $_POST['customer_phone'];
    
    // Update booking with customer details
    $update_stmt = $pdo->prepare("UPDATE bookings SET customer_name = ?, customer_email = ?, customer_phone = ? WHERE booking_id = ?");
    $update_stmt->execute([$customer_name, $customer_email, $customer_phone, $booking['booking_id']]);
    
    // Create Billplz bill
    $bill_data = [
        'collection_id' => $billplz_collection_id,
        'email' => $customer_email,
        'mobile' => $customer_phone,
        'name' => $customer_name,
        'amount' => $booking['amount'] * 100, // Convert to cents
        'callback_url' => 'http://yourdomain.com/callback.php',
        'description' => 'Tempahan ' . $booking['studio_name'] . ' - ' . $booking['date'] . ' ' . $booking['time'],
        'reference_1_label' => 'Booking ID',
        'reference_1' => $booking['booking_id']
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $billplz_url);
    curl_setopt($ch, CURLOPT_USERPWD, $billplz_api_key . ':');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($bill_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $result = json_decode($response, true);
    
    if (isset($result['url'])) {
        // Save bill ID to database
        $update_bill = $pdo->prepare("UPDATE bookings SET billplz_bill_id = ? WHERE booking_id = ?");
        $update_bill->execute([$result['id'], $booking['booking_id']]);
        
        // Redirect to Billplz payment page
        header('Location: ' . $result['url']);
        exit;
    } else {
        $error = 'Gagal mencipta bil pembayaran. Sila cuba lagi.';
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment - Studio Booking</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .payment-container {
            max-width: 800px;
            margin: 50px auto;
        }
        .booking-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
        <div class="container">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-camera"></i>
                <span class="brand-text font-weight-light"><b>Studio</b>Booking</span>
            </a>
        </div>
    </nav>

    <div class="content">
        <div class="container">
            <div class="payment-container">
                <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="icon fas fa-ban"></i> <?= $error ?>
                </div>
                <?php endif; ?>
                
                <div class="booking-summary">
                    <h3 class="mb-4"><i class="fas fa-receipt mr-2"></i>Ringkasan Tempahan</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Booking ID:</strong> <?= htmlspecialchars($booking['booking_id']) ?></p>
                            <p><strong>Studio:</strong> <?= htmlspecialchars($booking['studio_name']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Tarikh:</strong> <?= date('d/m/Y', strtotime($booking['date'])) ?></p>
                            <p><strong>Masa:</strong> <?= htmlspecialchars($booking['time']) ?></p>
                        </div>
                    </div>
                    <hr class="bg-white">
                    <h2 class="text-right mb-0">
                        <strong>Jumlah: RM <?= number_format($booking['amount'], 2) ?></strong>
                    </h2>
                </div>

                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title"><i class="fas fa-user mr-2"></i>Maklumat Pelanggan</h3>
                    </div>
                    <form method="POST">
                        <div class="card-body">
                            <input type="hidden" name="process_payment" value="1">
                            
                            <div class="form-group">
                                <label>Nama Penuh <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="customer_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="customer_email" required>
                                <small class="form-text text-muted">Resit akan dihantar ke email ini</small>
                            </div>
                            
                            <div class="form-group">
                                <label>No. Telefon <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="customer_phone" placeholder="60123456789" required>
                                <small class="form-text text-muted">Format: 60123456789 (tanpa +)</small>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="icon fas fa-info-circle"></i>
                                Anda akan diarahkan ke Billplz untuk membuat pembayaran yang selamat.
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-success float-right">
                                <i class="fas fa-credit-card mr-1"></i>Teruskan ke Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="main-footer">
        <div class="container">
            <div class="float-right d-none d-sm-inline">
                Powered by Billplz
            </div>
            <strong>Copyright &copy; 2024 StudioBooking.</strong> All rights reserved.
        </div>
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>