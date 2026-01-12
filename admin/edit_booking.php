<?php
// admin/edit_booking.php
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    
    $stmt = $pdo->prepare("UPDATE bookings SET status = ?, booking_date = ?, booking_time = ? WHERE booking_id = ?");
    $stmt->execute([$status, $booking_date, $booking_time, $booking_id]);
    
    header('Location: bookings.php');
    exit;
}
?>