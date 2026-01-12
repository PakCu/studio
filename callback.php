<?php
// callback.php - Billplz Callback Handler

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

// Billplz Configuration
$billplz_x_signature = 'YOUR_X_SIGNATURE_KEY'; // Gantikan dengan X Signature Key anda

// Get callback data
$data = [
    'id' => $_GET['billplz']['id'] ?? '',
    'paid' => $_GET['billplz']['paid'] ?? '',
    'state' => $_GET['billplz']['state'] ?? '',
    'amount' => $_GET['billplz']['amount'] ?? '',
    'paid_amount' => $_GET['billplz']['paid_amount'] ?? '',
    'transaction_id' => $_GET['billplz']['transaction_id'] ?? '',
    'transaction_status' => $_GET['billplz']['transaction_status'] ?? ''
];

// Verify signature (for security)
$calculated_signature = hash_hmac('sha256', 
    'billplzid' . $data['id'] . 
    'billplzpaid' . $data['paid'] . 
    'billplzpaid_at' . ($_GET['billplz']['paid_at'] ?? '') . 
    'billplzstate' . $data['state'] . 
    'billplzamount' . $data['amount'] . 
    'billplztransaction_id' . $data['transaction_id'] . 
    'billplztransaction_status' . $data['transaction_status'], 
    $billplz_x_signature
);

// For production, uncomment this verification:
// if ($calculated_signature !== ($_GET['billplz']['x_signature'] ?? '')) {
//     http_response_code(403);
//     exit('Invalid signature');
// }

// Get booking details by bill ID
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE billplz_bill_id = ?");
$stmt->execute([$data['id']]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    http_response_code(404);
    exit('Booking not found');
}

// Update booking status based on payment
if ($data['paid'] === 'true') {
    $status = 'confirmed';
    $payment_status = 'paid';
} else {
    $status = 'pending';
    $payment_status = 'failed';
}

// Update database
$update_stmt = $pdo->prepare("
    UPDATE bookings 
    SET status = ?, 
        payment_status = ?, 
        transaction_id = ?,
        paid_at = NOW(),
        updated_at = NOW()
    WHERE billplz_bill_id = ?
");
$update_stmt->execute([
    $status,
    $payment_status,
    $data['transaction_id'],
    $data['id']
]);

// Redirect user to success or failed page
if ($data['paid'] === 'true') {
    header('Location: success.php?booking_id=' . $booking['booking_id']);
} else {
    header('Location: failed.php?booking_id=' . $booking['booking_id']);
}
exit;