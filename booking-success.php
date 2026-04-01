<?php
require_once 'config.php';

// eSewa returns parameters in the URL: oid (our PID), amt, and refId
$esewa_pid = $_GET['oid'] ?? '';
$amount = $_GET['amt'] ?? 0;
$refId = $_GET['refId'] ?? '';

if ($esewa_pid && $refId) {
    // We stored the PID as "bookingid_timestamp", so we extract the real ID
    $parts = explode('_', $esewa_pid);
    $booking_id = (int)$parts[0];

    // 1. Update the booking table
    $update_query = "UPDATE bookings SET 
                    payment_status = 'paid', 
                    status = 'pending' 
                    WHERE id = $booking_id";
    
    if (mysqli_query($conn, $update_query)) {
        // 2. Insert into your payments table for record keeping
        $transaction_id = $refId; // Use eSewa's reference ID
        $insert_payment = "INSERT INTO payments (booking_id, amount, payment_method, transaction_id) 
                           VALUES ($booking_id, $amount, 'eSewa', '$transaction_id')";
        mysqli_query($conn, $insert_payment);

        // 3. Redirect to your existing success page
        header("Location: booking-success.php?booking_id=$booking_id");
        exit;
    }
}

// If something goes wrong, send back to dashboard
header('Location: user-dashboard.php?error=payment_failed');
exit;