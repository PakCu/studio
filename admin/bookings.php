<?php
// admin/bookings.php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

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

$success = '';
$error = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];
    
    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'confirmed' WHERE booking_id = ?");
        $stmt->execute([$booking_id]);
        $success = 'Tempahan telah diluluskan!';
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE booking_id = ?");
        $stmt->execute([$booking_id]);
        $success = 'Tempahan telah dibatalkan!';
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM bookings WHERE booking_id = ?");
        $stmt->execute([$booking_id]);
        $success = 'Tempahan telah dipadam!';
    }
}

// Get filter
$filter_status = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

// Build query
$query = "SELECT b.*, s.name as studio_name, s.location 
          FROM bookings b 
          JOIN studios s ON b.studio_id = s.id 
          WHERE 1=1";

$params = [];

if ($filter_status !== 'all') {
    $query .= " AND b.status = ?";
    $params[] = $filter_status;
}

if ($search) {
    $query .= " AND (b.booking_id LIKE ? OR b.customer_name LIKE ? OR b.customer_email LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$query .= " ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get counts for badges
$pending_count = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();
$confirmed_count = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'confirmed'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengurusan Tempahan - Admin Panel</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt mr-1"></i> Log Keluar
                </a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="dashboard.php" class="brand-link">
            <i class="fas fa-camera brand-image"></i>
            <span class="brand-text font-weight-light"><b>Studio</b>Booking</span>
        </a>
        
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>
                <div class="info">
                    <a href="#" class="d-block"><?= htmlspecialchars($_SESSION['admin_name']) ?></a>
                </div>
            </div>
            
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="bookings.php" class="nav-link active">
                            <i class="nav-icon fas fa-calendar-check"></i>
                            <p>Tempahan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="studios.php" class="nav-link">
                            <i class="nav-icon fas fa-building"></i>
                            <p>Studio</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="reports.php" class="nav-link">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Laporan</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0">Pengurusan Tempahan</h1>
            </div>
        </div>
        
        <div class="content">
            <div class="container-fluid">
                <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="icon fas fa-check"></i> <?= $success ?>
                </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="icon fas fa-ban"></i> <?= $error ?>
                </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Senarai Tempahan</h3>
                    </div>
                    
                    <div class="card-body">
                        <!-- Filter and Search -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="btn-group" role="group">
                                    <a href="?status=all" class="btn btn-<?= $filter_status === 'all' ? 'primary' : 'outline-primary' ?>">
                                        Semua
                                    </a>
                                    <a href="?status=pending" class="btn btn-<?= $filter_status === 'pending' ? 'warning' : 'outline-warning' ?>">
                                        Menunggu <span class="badge badge-light"><?= $pending_count ?></span>
                                    </a>
                                    <a href="?status=confirmed" class="btn btn-<?= $filter_status === 'confirmed' ? 'success' : 'outline-success' ?>">
                                        Disahkan <span class="badge badge-light"><?= $confirmed_count ?></span>
                                    </a>
                                    <a href="?status=cancelled" class="btn btn-<?= $filter_status === 'cancelled' ? 'danger' : 'outline-danger' ?>">
                                        Dibatalkan
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <form method="GET" class="input-group">
                                    <input type="hidden" name="status" value="<?= $filter_status ?>">
                                    <input type="text" name="search" class="form-control" placeholder="Cari booking ID, nama, email..." value="<?= htmlspecialchars($search) ?>">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Bookings Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Studio</th>
                                        <th>Pelanggan</th>
                                        <th>Tarikh & Masa</th>
                                        <th>Jumlah</th>
                                        <th>Status</th>
                                        <th>Bayaran</th>
                                        <th>Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($bookings) > 0): ?>
                                        <?php foreach ($bookings as $booking): ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($booking['booking_id']) ?></strong></td>
                                            <td>
                                                <?= htmlspecialchars($booking['studio_name']) ?><br>
                                                <small class="text-muted"><?= htmlspecialchars($booking['location']) ?></small>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($booking['customer_name'] ?? 'N/A') ?><br>
                                                <small class="text-muted"><?= htmlspecialchars($booking['customer_email'] ?? '') ?></small>
                                            </td>
                                            <td>
                                                <i class="far fa-calendar"></i> <?= date('d/m/Y', strtotime($booking['booking_date'])) ?><br>
                                                <i class="far fa-clock"></i> <?= date('h:i A', strtotime($booking['booking_time'])) ?>
                                            </td>
                                            <td><strong>RM <?= number_format($booking['amount'], 2) ?></strong></td>
                                            <td>
                                                <?php
                                                $status_colors = [
                                                    'pending' => 'warning',
                                                    'confirmed' => 'success',
                                                    'cancelled' => 'danger',
                                                    'completed' => 'info'
                                                ];
                                                $color = $status_colors[$booking['status']] ?? 'secondary';
                                                ?>
                                                <span class="badge badge-<?= $color ?>">
                                                    <?= ucfirst($booking['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $payment_colors = [
                                                    'pending' => 'warning',
                                                    'paid' => 'success',
                                                    'failed' => 'danger'
                                                ];
                                                $p_color = $payment_colors[$booking['payment_status']] ?? 'secondary';
                                                ?>
                                                <span class="badge badge-<?= $p_color ?>">
                                                    <?= ucfirst($booking['payment_status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#viewModal<?= $booking['id'] ?>">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                <?php if ($booking['status'] === 'pending'): ?>
                                                <form method="POST" style="display:inline;">
                                                    <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Luluskan tempahan ini?')">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" style="display:inline;">
                                                    <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">
                                                    <input type="hidden" name="action" value="reject">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Batalkan tempahan ini?')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>
                                                
                                                <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editModal<?= $booking['id'] ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        
                                        <!-- View Modal -->
                                        <div class="modal fade" id="viewModal<?= $booking['id'] ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-info">
                                                        <h4 class="modal-title">Detail Tempahan</h4>
                                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <table class="table table-borderless">
                                                            <tr>
                                                                <td><strong>Booking ID:</strong></td>
                                                                <td><?= htmlspecialchars($booking['booking_id']) ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Studio:</strong></td>
                                                                <td><?= htmlspecialchars($booking['studio_name']) ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Nama:</strong></td>
                                                                <td><?= htmlspecialchars($booking['customer_name'] ?? 'N/A') ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Email:</strong></td>
                                                                <td><?= htmlspecialchars($booking['customer_email'] ?? 'N/A') ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Telefon:</strong></td>
                                                                <td><?= htmlspecialchars($booking['customer_phone'] ?? 'N/A') ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Tarikh:</strong></td>
                                                                <td><?= date('d/m/Y', strtotime($booking['booking_date'])) ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Masa:</strong></td>
                                                                <td><?= date('h:i A', strtotime($booking['booking_time'])) ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Jumlah:</strong></td>
                                                                <td class="text-success"><strong>RM <?= number_format($booking['amount'], 2) ?></strong></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Ditempah:</strong></td>
                                                                <td><?= date('d/m/Y h:i A', strtotime($booking['created_at'])) ?></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal<?= $booking['id'] ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-warning">
                                                        <h4 class="modal-title">Edit Tempahan</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <form method="POST" action="edit_booking.php">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">
                                                            
                                                            <div class="form-group">
                                                                <label>Status</label>
                                                                <select class="form-control" name="status">
                                                                    <option value="pending" <?= $booking['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                                                    <option value="confirmed" <?= $booking['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                                                    <option value="cancelled" <?= $booking['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                                                    <option value="completed" <?= $booking['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label>Tarikh</label>
                                                                <input type="date" class="form-control" name="booking_date" value="<?= $booking['booking_date'] ?>">
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label>Masa</label>
                                                                <input type="time" class="form-control" name="booking_time" value="<?= $booking['booking_time'] ?>">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-warning">Simpan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">Tiada tempahan dijumpai</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>