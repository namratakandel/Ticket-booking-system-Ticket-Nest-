<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Sanitize inputs
$bus_id = (int)($_GET['bus_id'] ?? 0);
$route_id = (int)($_GET['route_id'] ?? 0);
$date = mysqli_real_escape_string($conn, $_GET['date'] ?? '');

// Get details
$bus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buses WHERE id=$bus_id"));
$route = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM routes WHERE id=$route_id"));

if (!$bus || !$route) {
    die("Invalid Bus or Route selection.");
}

// Get booked seats
$booked_query = "SELECT seat_number FROM bookings WHERE bus_id=$bus_id AND journey_date='$date' AND status!='rejected'";
$booked_result = mysqli_query($conn, $booked_query);
$booked_seats = [];
while($row = mysqli_fetch_assoc($booked_result)) {
    $booked_seats[] = $row['seat_number'];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $seat = mysqli_real_escape_string($conn, $_POST['seat']);
    $passenger_name = mysqli_real_escape_string($conn, $_POST['passenger_name']);
    $passenger_age = (int)$_POST['passenger_age'];
    
    if (empty($seat)) {
        $error = 'Please select a seat first!';
    } elseif (in_array($seat, $booked_seats)) {
        $error = 'This seat is already booked!';
    } else {
        $user_id = $_SESSION['user_id'];
        $total_amount = $route['price'];
        
        $sql = "INSERT INTO bookings (user_id, bus_id, route_id, journey_date, seat_number, passenger_name, passenger_age, total_amount, status, payment_status) 
                VALUES ($user_id, $bus_id, $route_id, '$date', '$seat', '$passenger_name', $passenger_age, $total_amount, 'pending', 'pending')";
        
        if (mysqli_query($conn, $sql)) {
            $booking_id = mysqli_insert_id($conn);
            header("Location: payment.php?booking_id=$booking_id");
            exit;
        } else {
            $error = 'Booking failed! Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Seat | TicketNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2563eb; --primary-dark: #1d4ed8; --bg-light: #f8fafc; --text-dark: #0f172a; --text-light: #64748b; --booked: #e2e8f0; --selected: #2563eb; --available: #ffffff; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-light); color: var(--text-dark); }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        header { background: white; padding: 15px 0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 30px; }
        header .container { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 22px; font-weight: 800; color: var(--primary); text-decoration: none; }
        .user-badge { background: #eff6ff; color: var(--primary); padding: 6px 15px; border-radius: 50px; font-size: 13px; font-weight: 700; }
        .booking-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 40px; margin-top: 20px; }
        .bus-container { background: white; padding: 40px; border-radius: 30px; border: 2px solid #e2e8f0; position: relative; }
        .steering { width: 40px; height: 40px; border: 4px solid #cbd5e1; border-radius: 50%; margin-bottom: 30px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .seat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; max-width: 300px; margin: 0 auto; }
        .seat-grid div:nth-child(4n-2) { margin-right: 40px; }
        .seat { aspect-ratio: 1; border: 2px solid #e2e8f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; cursor: pointer; transition: 0.2s; user-select: none; }
        .seat.available:hover { border-color: var(--primary); color: var(--primary); transform: scale(1.05); }
        .seat.booked { background: var(--booked); color: #94a3b8; cursor: not-allowed; border: none; }
        .seat.selected { background: var(--selected); color: white; border-color: var(--selected); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4); }
        .legend { display: flex; justify-content: center; gap: 20px; margin-top: 30px; font-size: 13px; font-weight: 600; }
        .legend-item { display: flex; align-items: center; gap: 8px; }
        .dot { width: 12px; height: 12px; border-radius: 3px; }
        .form-card { background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); }
        .trip-summary { background: #f1f5f9; padding: 20px; border-radius: 20px; margin-bottom: 25px; }
        .trip-summary h3 { font-size: 18px; margin-bottom: 10px; }
        .trip-summary p { font-size: 14px; color: var(--text-light); margin-bottom: 5px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: var(--text-light); margin-bottom: 8px; text-transform: uppercase; }
        .form-group input { width: 100%; padding: 14px; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 15px; outline: none; transition: 0.3s; }
        .form-group input:focus { border-color: var(--primary); }
        .price-row { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-top: 1px dashed #cbd5e1; margin-top: 20px; }
        .price-row span { font-size: 14px; color: var(--text-light); }
        .price-row strong { font-size: 22px; color: var(--text-dark); }
        .btn-confirm { background: var(--primary); color: white; width: 100%; padding: 18px; border: none; border-radius: 12px; font-weight: 700; font-size: 16px; cursor: pointer; transition: 0.3s; }
        .btn-confirm:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 10px 15px rgba(37, 99, 235, 0.2); }
        .alert { padding: 15px; border-radius: 12px; background: #fef2f2; color: #ef4444; font-weight: 600; font-size: 14px; margin-bottom: 20px; }
        @media (max-width: 850px) { .booking-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <a href="user-dashboard.php" class="logo">🎫 TicketNest</a>
            <nav><span class="user-badge">👤 <?php echo htmlspecialchars($_SESSION['user_name']); ?></span></nav>
        </div>
    </header>

    <div class="container">
        <div class="booking-grid">
            <div class="bus-layout">
                <h2 style="margin-bottom: 20px;">Select Seat</h2>
                <div class="bus-container">
                    <div class="steering">⚙️</div>
                    <div class="seat-grid">
                        <?php for($i = 1; $i <= $bus['total_seats']; $i++): 
                            $seat_num = "S" . str_pad($i, 2, "0", STR_PAD_LEFT);
                            $is_booked = in_array($seat_num, $booked_seats);
                        ?>
                            <div class="seat <?php echo $is_booked ? 'booked' : 'available'; ?>" 
                                 onclick="selectSeat(this, '<?php echo $seat_num; ?>', <?php echo $is_booked ? 'true' : 'false'; ?>)">
                                <?php echo $i; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <div class="legend">
                        <div class="legend-item"><div class="dot" style="background: white; border: 1px solid #e2e8f0;"></div> Available</div>
                        <div class="legend-item"><div class="dot" style="background: #e2e8f0;"></div> Booked</div>
                        <div class="legend-item"><div class="dot" style="background: var(--primary);"></div> Selected</div>
                    </div>
                </div>
            </div>

            <div class="booking-form">
                <div class="form-card">
                    <div class="trip-summary">
                        <h3><?php echo htmlspecialchars($bus['bus_name']); ?></h3>
                        <p>📍 <?php echo htmlspecialchars($route['from_city']); ?> to <?php echo htmlspecialchars($route['to_city']); ?></p>
                        <p>📅 <?php echo date('d M Y', strtotime($date)); ?> • <?php echo date('h:i A', strtotime($bus['departure_time'])); ?></p>
                    </div>
                    <?php if ($error): ?><div class="alert"><?php echo $error; ?></div><?php endif; ?>
                    <form method="POST" id="bookingForm">
                        <input type="hidden" name="seat" id="input_seat" required>
                        <div class="form-group"><label>Selected Seat</label>
                        <input type="text" id="display_seat" placeholder="Click a seat on the left" readonly style="background: #f8fafc; font-weight: 800; color: var(--primary);"></div>
                        <div class="form-group"><label>Passenger Full Name</label>
                        <input type="text" name="passenger_name" placeholder="Enter traveler name" required></div>
                        <div class="form-group"><label>Age</label>
                        <input type="number" name="passenger_age" min="5" max="100" placeholder="Traveler age" required></div>
                        <div class="price-row"><span>Total Fare</span><strong>NPR <?php echo number_format($route['price']); ?></strong></div>
                        <button type="submit" class="btn-confirm">Confirm & Proceed to Pay</button>
                    </form>
                    <a href="user-dashboard.php" style="display:block; text-align:center; margin-top:20px; color:var(--text-light); text-decoration:none; font-size:14px;">Cancel Booking</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectSeat(element, seatNum, isBooked) {
            if (isBooked) return;
            document.querySelectorAll('.seat').forEach(s => s.classList.remove('selected'));
            element.classList.add('selected');
            document.getElementById('input_seat').value = seatNum;
            document.getElementById('display_seat').value = "Seat " + seatNum;
        }
        document.getElementById('bookingForm').onsubmit = function() {
            if(!document.getElementById('input_seat').value) {
                alert('Please pick a seat first!');
                return false;
            }
        };
    </script>
</body>
</html>