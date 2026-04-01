<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Get booking ID from the session
$booking_id_raw = $_SESSION['booking_id'];

// Use the session booking ID directly
$booking_id = $_SESSION['booking_id'];

// Fetch actual booking information from the database
$query = "SELECT b.*, r.from_city, r.to_city, bus.bus_name 
          FROM bookings b 
          JOIN routes r ON b.route_id = r.id 
          JOIN buses bus ON b.bus_id = bus.id 
          WHERE b.id = $booking_id";

$result = mysqli_query($conn, $query);
$booking = mysqli_fetch_assoc($result);

$amount = $_SESSION['total_ammount'];
$ticket_no = "TN-" . strtoupper(substr(md5($booking['id']), 0, 8));

// Set dummy data if database record is not found (to prevent errors)
if (!$booking) {
    $booking = [
        'id' => $booking_id,
        'passenger_name' => 'Guest Passenger',
        'from_city' => 'Unknown',
        'to_city' => 'Unknown',
        'bus_name' => 'Express Bus',
        'journey_date' => date('Y-m-d'),
        'seat_number' => 'N/A',
        'total_amount' => $_SESSION['total_ammount']
    ];
}

// Update booking status to 'paid' and 'pending' admin approval
$update_query = "UPDATE bookings SET 
                    payment_status = 'paid', 
                    status = 'pending' 
                    WHERE id = $booking_id";
    
if (mysqli_query($conn, $update_query)) {
    // Insert into payments table for record keeping
    $transaction_id = "TN-" . strtoupper(substr(md5($booking['id']), 0, 8));
    $insert_payment = "INSERT INTO payments (booking_id, amount, payment_method, transaction_id) 
                       VALUES ($booking_id, $amount, 'eSewa', '$transaction_id')";
    mysqli_query($conn, $insert_payment);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmed | TicketNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2563eb; --success: #10b981; --bg: #f1f5f9; --text: #1e293b; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .card { background: white; border-radius: 30px; padding: 40px; text-align: center; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); max-width: 450px; width: 90%; }
        .icon { width: 70px; height: 70px; background: #ecfdf5; color: var(--success); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 35px; }
        .details { background: #f8fafc; border-radius: 15px; padding: 20px; margin: 20px 0; text-align: left; border: 1px solid #e2e8f0; }
        .row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; }
        .row b { color: var(--text); }
        .row span { color: #64748b; }
        .btn { display: block; background: var(--primary); color: white; padding: 15px; border-radius: 12px; text-decoration: none; font-weight: 700; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">✓</div>
        <h2 style="margin:0;">Booking Success!</h2>
        <p style="color: #64748b; font-size: 14px;">Your payment has been processed successfully.</p>

        <div class="details">
            <div class="row"><span>Passenger</span> <b><?php echo htmlspecialchars($booking['passenger_name']); ?></b></div>
            <div class="row"><span>Route</span> <b><?php echo $booking['from_city'] . " to " . $booking['to_city']; ?></b></div>
            <div class="row"><span>Bus</span> <b><?php echo $booking['bus_name']; ?></b></div>
            <div class="row"><span>Date</span> <b><?php echo date('d M Y', strtotime($booking['journey_date'])); ?></b></div>
            <div class="row"><span>Seat No</span> <b><?php echo $booking['seat_number']; ?></b></div>
            <div class="row"><span>Ticket No</span> <b><?php echo $ticket_no; ?></b></div>
            <hr style="border: 0; border-top: 1px dashed #cbd5e1; margin: 10px 0;">
            <div class="row"><span style="color: var(--text);">Amount Paid</span> <b style="color: var(--success);">NPR <?php echo number_format($booking['total_amount']); ?></b></div>
        </div>

        <a href="user-dashboard.php" class="btn">Return to Dashboard</a>
    </div>
</body>
</html>