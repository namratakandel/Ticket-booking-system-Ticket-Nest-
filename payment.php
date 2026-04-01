<?php
require_once 'config.php';

if (!isLoggedIn()) { header('Location: login.php'); exit; }

$booking_id = (int)($_GET['booking_id'] ?? 0);
$booking_query = "SELECT b.*, r.from_city, r.to_city, bus.bus_name FROM bookings b 
                  JOIN routes r ON b.route_id = r.id 
                  JOIN buses bus ON b.bus_id = bus.id 
                  WHERE b.id=$booking_id AND b.user_id=" . $_SESSION['user_id'];
$booking = mysqli_fetch_assoc(mysqli_query($conn, $booking_query));

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['payment_method'] === 'eSewa') {
    // New v2 Endpoint
    $epay_url = "https://rc-epay.esewa.com.np/api/epay/main/v2/form";
    $secret = "8gBm/:&EnhH.1/q"; // Default UAT Secret Key
    $product_code = "EPAYTEST";
    $transaction_uuid = $booking_id . "-" . time();
    $total_amount = $booking['total_amount'];
    
    $_SESSION['booking_id'] = $booking_id;
    $_SESSION['total_ammount'] = $total_amount;
    $_SESSION['transaction_uuid'] =$transaction_uuid;

    // Generate Signature for v2
    $message = "total_amount=$total_amount,transaction_uuid=$transaction_uuid,product_code=$product_code";
    $s = hash_hmac('sha256', $message, $secret, true);
    $signature = base64_encode($s);

    echo "
    <form id='esewa_form' action='$epay_url' method='POST'>
        <input type='hidden' name='amount' value='$total_amount'>
        <input type='hidden' name='tax_amount' value='0'>
        <input type='hidden' name='total_amount' value='$total_amount'>
        <input type='hidden' name='transaction_uuid' value='$transaction_uuid'>
        <input type='hidden' name='product_code' value='$product_code'>
        <input type='hidden' name='product_service_charge' value='0'>
        <input type='hidden' name='product_de        $env:PATH = [System.Environment]::GetEnvironmentVariable("Path", "Machine") + ";" + [System.Environment]::GetEnvironmentVariable("Path", "User")        $env:PATH = [System.Environment]::GetEnvironmentVariable("Path", "Machine") + ";" + [System.Environment]::GetEnvironmentVariable("Path", "User")        $env:PATH = [System.Environment]::GetEnvironmentVariable("Path", "Machine") + ";" + [System.Environment]::GetEnvironmentVariable("Path", "User")livery_charge' value='0'>
        <input type='hidden' name='success_url' value='http://localhost/ticketnest/booking-success.php'>
        <input type='hidden' name='failure_url' value='http://localhost/ticketnest/booking-fail.php'>
        <input type='hidden' name='signed_field_names' value='total_amount,transaction_uuid,product_code'>
        <input type='hidden' name='signature' value='$signature'>
    </form>
    <script>document.getElementById('esewa_form').submit();</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | TicketNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2563eb; --primary-soft: #eff6ff; --bg-body: #f1f5f9; --text-main: #1e293b; --text-muted: #64748b; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg-body); color: var(--text-main); }
        .container { max-width: 1000px; margin: 50px auto; padding: 20px; }
        .card { background: white; border-radius: 24px; padding: 30px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .btn-pay { background: var(--primary); color: white; width: 100%; padding: 15px; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; }
        .method-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0; }
        .method-card { border: 2px solid #eee; padding: 20px; border-radius: 15px; text-align: center; cursor: pointer; }
        .method-card input { display: none; }
        .method-card:has(input:checked) { border-color: var(--primary); background: var(--primary-soft); }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Payment Method</h1>
            <form method="POST">
                <div class="method-grid">
                    <label class="method-card">
                        <input type="radio" name="payment_method" value="eSewa" required>
                        <span>📱 eSewa</span>
                    </label>
                    <label class="method-card">
                        <input type="radio" name="payment_method" value="Manual">
                        <span>💳 Other</span>
                    </label>
                </div>
                <button type="submit" class="btn-pay">Pay NPR <?php echo number_format($booking['total_amount']); ?></button>
            </form>
        </div>
    </div>
</body>
</html>