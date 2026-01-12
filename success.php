<?php
// success.php - Payment Success Page
session_start();

$booking_id = $_GET['booking_id'] ?? '';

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

// Get booking details
$stmt = $pdo->prepare("SELECT b.*, s.name as studio_name, s.location FROM bookings b JOIN studios s ON b.studio_id = s.id WHERE b.booking_id = ?");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header('Location: index.php');
    exit;
}

// Clear session
unset($_SESSION['booking']);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran Berjaya - Studio Booking</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .success-container {
            max-width: 700px;
            margin: 50px auto;
        }
        .success-icon {
            font-size: 80px;
            color: #28a745;
        }
        @keyframes checkmark {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-check {
            animation: checkmark 0.6s ease-in-out;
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
            <div class="success-container">
                <div class="card">
                    <div class="card-body text-center p-5">
                        <div class="success-icon animate-check mb-4">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h2 class="text-success mb-3">Pembayaran Berjaya!</h2>
                        <p class="lead mb-4">Terima kasih! Tempahan anda telah disahkan.</p>
                        
                        <div class="alert alert-success">
                            <i class="icon fas fa-envelope"></i>
                            Resit dan butiran tempahan telah dihantar ke email anda.
                        </div>
                        
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="mb-3">Butiran Tempahan</h5>
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <td class="text-left"><strong>Booking ID:</strong></td>
                                        <td class="text-right"><?= htmlspecialchars($booking['booking_id']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-left"><strong>Studio:</strong></td>
                                        <td class="text-right"><?= htmlspecialchars($booking['studio_name']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-left"><strong>Lokasi:</strong></td>
                                        <td class="text-right"><?= htmlspecialchars($booking['location']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-left"><strong>Tarikh:</strong></td>
                                        <td class="text-right"><?= date('d/m/Y', strtotime($booking['booking_date'])) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-left"><strong>Masa:</strong></td>
                                        <td class="text-right"><?= date('h:i A', strtotime($booking['booking_time'])) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-left"><strong>Jumlah Dibayar:</strong></td>
                                        <td class="text-right"><span class="text-success font-weight-bold">RM <?= number_format($booking['amount'], 2) ?></span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <a href="index.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-home mr-2"></i>Kembali ke Halaman Utama
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// failed.php - Payment Failed Page
// You can create a similar file for failed payments
/*
session_start();
$booking_id = $_GET['booking_id'] ?? '';
// Similar structure but with error message and retry option
*/
?>