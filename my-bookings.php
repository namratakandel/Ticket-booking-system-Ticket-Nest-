<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$bookings_query = "SELECT b.*, r.from_city, r.to_city, bus.bus_name, bus.bus_number 
                   FROM bookings b 
                   JOIN routes r ON b.route_id = r.id 
                   JOIN buses bus ON b.bus_id = bus.id 
                   WHERE b.user_id=$user_id 
                   ORDER BY b.booking_date DESC";
$bookings = mysqli_query($conn, $bookings_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | TicketNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --text-light: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-light); 
            color: var(--text-dark);
            line-height: 1.6;
        }

        .container { max-width: 1000px; margin: 0 auto; padding: 0 20px; }

        /* Header */
        header {
            background: white;
            padding: 15px 0;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }
        header .container { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 22px; font-weight: 800; color: var(--primary); text-decoration: none; }
        nav { display: flex; align-items: center; gap: 20px; }
        nav a { text-decoration: none; color: var(--text-dark); font-weight: 600; font-size: 14px; }
        .user-badge { background: #eff6ff; color: var(--primary); padding: 6px 15px; border-radius: 50px; font-size: 13px; font-weight: 700; }

        h1 { font-size: 28px; font-weight: 800; margin-bottom: 30px; }

        /* Booking Card */
        .booking-card {
            background: white;
            border-radius: 20px;
            padding: 0;
            margin-bottom: 25px;
            display: flex;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        /* Left side accent */
        .status-accent {
            width: 8px;
        }
        .status-approved { background: var(--success); }
        .status-pending { background: var(--warning); }
        .status-rejected { background: var(--danger); }

        .card-content {
            flex: 1;
            padding: 25px;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            align-items: center;
            gap: 20px;
        }

        .route-info h3 { font-size: 17px; font-weight: 800; margin-bottom: 5px; }
        .booking-id { font-size: 12px; color: var(--text-light); text-transform: uppercase; letter-spacing: 1px; }

        .trip-details p { font-size: 14px; font-weight: 600; color: var(--text-dark); }
        .trip-details span { font-size: 12px; color: var(--text-light); display: block; }

        .payment-info { text-align: center; }
        .amount { font-weight: 800; font-size: 16px; display: block; }
        .pay-status { font-size: 11px; font-weight: 700; text-transform: uppercase; }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
        }
        .badge-approved { background: #ecfdf5; color: var(--success); }
        .badge-pending { background: #fffbeb; color: var(--warning); }
        .badge-rejected { background: #fef2f2; color: var(--danger); }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 30px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
        }
        .btn-first {
            display: inline-block;
            margin-top: 20px;
            background: var(--primary);
            color: white;
            padding: 14px 30px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
        }

        @media (max-width: 850px) {
            .card-content { grid-template-columns: 1fr 1fr; }
            .booking-card { flex-direction: column; }
            .status-accent { width: 100%; height: 6px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <a href="user-dashboard.php" class="logo">🎫 TicketNest</a>
            <nav>
                <a href="user-dashboard.php">Dashboard</a>
                <a href="my-bookings.php">My Bookings</a>
                <span class="user-badge">👤 <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php" style="color: var(--danger); margin-left:10px;">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <h1>My Bookings</h1>

        <?php if (mysqli_num_rows($bookings) > 0): ?>
            <?php while($booking = mysqli_fetch_assoc($bookings)): 
                $status_class = strtolower($booking['status']);
                $pay_color = $booking['payment_status'] == 'paid' ? 'var(--success)' : 'var(--warning)';
            ?>
                <div class="booking-card">
                    <div class="status-accent status-<?php echo $status_class; ?>"></div>
                    <div class="card-content">
                        
                        <div class="route-info">
                            <p class="booking-id">ID: #<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></p>
                            <h3><?php echo htmlspecialchars($booking['from_city']); ?> → <?php echo htmlspecialchars($booking['to_city']); ?></h3>
                            <p style="font-size:13px; color:var(--text-light)"><?php echo htmlspecialchars($booking['bus_name']); ?></p>
                        </div>

                        <div class="trip-details">
                            <span>Journey Date</span>
                            <p>📅 <?php echo date('d M Y', strtotime($booking['journey_date'])); ?></p>
                            <span>Seat: <?php echo htmlspecialchars($booking['seat_number']); ?></span>
                        </div>

                        <div class="payment-info">
                            <span class="amount">NPR <?php echo number_format($booking['total_amount']); ?></span>
                            <span class="pay-status" style="color: <?php echo $pay_color; ?>">
                                ● <?php echo htmlspecialchars($booking['payment_status']); ?>
                            </span>
                        </div>

                        <div style="text-align: right;">
                            <span class="status-badge badge-<?php echo $status_class; ?>">
                                <?php echo strtoupper($booking['status']); ?>
                            </span>
                        </div>

                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <div style="font-size: 60px;">🎒</div>
                <h2>No bookings found</h2>
                <p>You haven't planned any trips yet. Start your journey today!</p>
                <a href="user-dashboard.php" class="btn-first">Book Your First Ticket</a>
            </div>
        <?php endif; ?>
    </div>

    <footer style="text-align: center; padding: 50px 0; color: var(--text-light); font-size: 14px;">
        <p>&copy; 2026 TicketNest. Travel safe with us.</p>
    </footer>
</body>
</html>