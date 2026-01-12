<?php
session_start();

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

// Fetch studios
$studios = $pdo->query("SELECT * FROM studios ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

// Handle booking check
$booking_response = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_availability'])) {
    $studio_id = $_POST['studio_id'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    
    // Check availability
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE studio_id = ? AND booking_date = ? AND booking_time = ? AND status != 'cancelled'");
    $stmt->execute([$studio_id, $booking_date, $booking_time]);
    
    if ($stmt->rowCount() > 0) {
        $booking_response = ['status' => 'unavailable', 'message' => 'Slot ini sudah ditempah!'];
    } else {
        // Get studio details
        $studio_stmt = $pdo->prepare("SELECT * FROM studios WHERE id = ?");
        $studio_stmt->execute([$studio_id]);
        $selected_studio = $studio_stmt->fetch(PDO::FETCH_ASSOC);
        
        // Create booking record
        $booking_id = 'BK' . time() . rand(1000, 9999);
        $insert_stmt = $pdo->prepare("INSERT INTO bookings (booking_id, studio_id, booking_date, booking_time, amount, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $insert_stmt->execute([$booking_id, $studio_id, $booking_date, $booking_time, $selected_studio['price']]);
        
        // Store in session for payment
        $_SESSION['booking'] = [
            'booking_id' => $booking_id,
            'studio_name' => $selected_studio['name'],
            'date' => $booking_date,
            'time' => $booking_time,
            'amount' => $selected_studio['price']
        ];
        
        $booking_response = ['status' => 'available', 'booking_id' => $booking_id];
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Studio Booking System</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">
    
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        .studio-card {
            transition: transform 0.3s ease;
            height: 100%;
        }
        .studio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .studio-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .booking-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
        }
        .booking-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .time-slot {
            cursor: pointer;
            transition: all 0.3s;
        }
        .time-slot:hover {
            background: #667eea !important;
            color: white !important;
        }
        .time-slot.selected {
            background: #667eea !important;
            color: white !important;
        }
    </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
        <div class="container">
            <a href="#" class="navbar-brand">
                <i class="fas fa-camera"></i>
                <span class="brand-text font-weight-light"><b>Studio</b>Booking</span>
            </a>
            
            <div class="collapse navbar-collapse order-3" id="navbarCollapse">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a href="#studios" class="nav-link">Studios</a>
                    </li>
                    <li class="nav-item">
                        <a href="#about" class="nav-link">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a href="#contact" class="nav-link">Hubungi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-3"><b>Tempah Studio Gambar Anda</b></h1>
            <p class="lead mb-4">Pilihan studio profesional untuk sesi fotografi yang sempurna</p>
            <a href="#studios" class="btn btn-light btn-lg">
                <i class="fas fa-search mr-2"></i>Lihat Studio
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="container">
            <div id="studios" class="mb-5">
                <h2 class="text-center mb-4">Studio Kami</h2>
                <div class="row">
                    <?php foreach ($studios as $studio): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card studio-card">
                            <img src="<?= htmlspecialchars($studio['image']) ?>" class="card-img-top studio-image" alt="<?= htmlspecialchars($studio['name']) ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($studio['name']) ?></h5>
                                <p class="card-text text-muted"><?= htmlspecialchars($studio['description']) ?></p>
                                <div class="mb-3">
                                    <i class="fas fa-map-marker-alt text-danger"></i>
                                    <small><?= htmlspecialchars($studio['location']) ?></small>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h4 class="text-success mb-0">RM <?= number_format($studio['price'], 2) ?></h4>
                                    <button class="btn btn-primary book-btn" 
                                            data-studio-id="<?= $studio['id'] ?>"
                                            data-studio-name="<?= htmlspecialchars($studio['name']) ?>"
                                            data-studio-price="<?= $studio['price'] ?>">
                                        <i class="fas fa-calendar-check mr-1"></i>Tempah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="float-right d-none d-sm-inline">
                <b>Version</b> 1.0
            </div>
            <strong>Copyright &copy; 2024 StudioBooking.</strong> All rights reserved.
        </div>
    </footer>
</div>

<!-- Booking Modal -->
<div class="booking-modal" id="bookingModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title">Tempahan Studio</h4>
                <button type="button" class="close text-white" onclick="closeModal()">
                    <span>&times;</span>
                </button>
            </div>
            <form method="POST" id="bookingForm">
                <div class="modal-body">
                    <input type="hidden" name="check_availability" value="1">
                    <input type="hidden" name="studio_id" id="modal_studio_id">
                    
                    <div class="form-group">
                        <label>Studio:</label>
                        <input type="text" class="form-control" id="modal_studio_name" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label>Tarikh:</label>
                        <input type="date" class="form-control" name="booking_date" id="booking_date" required min="<?= date('Y-m-d') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Masa:</label>
                        <div class="row" id="timeSlots">
                            <?php
                            $times = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];
                            foreach ($times as $time):
                            ?>
                            <div class="col-md-3 mb-2">
                                <div class="btn btn-outline-primary btn-block time-slot" data-time="<?= $time ?>">
                                    <?= $time ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" name="booking_time" id="booking_time" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Harga:</label>
                        <h3 class="text-success" id="modal_studio_price"></h3>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check mr-1"></i>Semak Ketersediaan & Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
// Booking modal functionality
$('.book-btn').click(function() {
    const studioId = $(this).data('studio-id');
    const studioName = $(this).data('studio-name');
    const studioPrice = $(this).data('studio-price');
    
    $('#modal_studio_id').val(studioId);
    $('#modal_studio_name').val(studioName);
    $('#modal_studio_price').text('RM ' + parseFloat(studioPrice).toFixed(2));
    
    $('#bookingModal').addClass('active');
});

function closeModal() {
    $('#bookingModal').removeClass('active');
    $('#bookingForm')[0].reset();
    $('.time-slot').removeClass('selected');
}

// Time slot selection
$('.time-slot').click(function() {
    $('.time-slot').removeClass('selected');
    $(this).addClass('selected');
    $('#booking_time').val($(this).data('time'));
});

// Handle booking response
<?php if ($booking_response): ?>
    <?php if ($booking_response['status'] === 'unavailable'): ?>
        alert('<?= $booking_response['message'] ?>');
    <?php else: ?>
        // Redirect to payment
        window.location.href = 'payment.php';
    <?php endif; ?>
<?php endif; ?>
</script>

</body>
</html>