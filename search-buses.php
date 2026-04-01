<?php
require_once 'config.php';

// --- AUTH GUARD ---
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$from = $_GET['from_city'] ?? '';
$to = $_GET['to_city'] ?? '';
$date = $_GET['date'] ?? '';

// Get route
$from_esc = mysqli_real_escape_string($conn, $from);
$to_esc = mysqli_real_escape_string($conn, $to);
$route_query = "SELECT * FROM routes WHERE from_city='$from_esc' AND to_city='$to_esc'";
$route_result = mysqli_query($conn, $route_query);
$route = mysqli_fetch_assoc($route_result);

if (!$route) {
    header('Location: user-dashboard.php');
    exit;
}

// Get buses for this route
$buses_query = "SELECT * FROM buses WHERE route_id=" . $route['id'];
$buses = mysqli_query($conn, $buses_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Buses | TicketNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --text-light: #64748b;
            --success: #10b981;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-light); 
            color: var(--text-dark);
        }

        .container { max-width: 1000px; margin: 0 auto; padding: 0 20px; }

        /* Header */
        header {
            background: white;
            padding: 15px 0;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        header .container { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 22px; font-weight: 800; color: var(--primary); text-decoration: none; }
        nav { display: flex; align-items: center; gap: 20px; }
        nav a { text-decoration: none; color: var(--text-dark); font-weight: 600; font-size: 14px; }
        .user-badge { background: #eff6ff; color: var(--primary); padding: 6px 15px; border-radius: 50px; font-size: 13px; font-weight: 700; }

        /* Journey Info Bar */
        .info-bar {
            background: white;
            padding: 25px 0;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }
        .route-display { display: flex; align-items: center; gap: 15px; font-size: 18px; font-weight: 700; }
        .route-date { color: var(--text-light); font-size: 14px; font-weight: 500; margin-top: 4px; }
        .arrow { color: var(--primary); }

        /* Bus Card Styling */
        .bus-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 20px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            align-items: center;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid transparent;
        }
        .bus-card:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 12px 20px -5px rgba(0,0,0,0.1);
            border-color: #dbeafe;
        }

        .bus-info h3 { font-size: 18px; font-weight: 800; color: var(--text-dark); }
        .bus-meta { font-size: 13px; color: var(--text-light); margin-top: 4px; }

        .time-info { text-align: center; }
        .time-info .time { font-size: 18px; font-weight: 800; color: var(--primary); }
        .time-info .label { font-size: 12px; color: var(--text-light); text-transform: uppercase; }

        .price-info { text-align: center; }
        .price-info .amount { font-size: 20px; font-weight: 800; color: var(--text-dark); }
        .price-info .seats { font-size: 12px; color: var(--success); font-weight: 600; }

        .action-area { text-align: right; }
        .btn-book {
            background: var(--primary);
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-book:hover { background: var(--primary-dark); box-shadow: 0 8px 15px rgba(37, 99, 235, 0.2); }

        .no-buses {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 24px;
            color: var(--text-light);
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--text-light);
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover { color: var(--primary); }

        @media (max-width: 768px) {
            .bus-card { grid-template-columns: 1fr 1fr; gap: 20px; }
            .action-area, .price-info { text-align: left; }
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
            </nav>
        </div>
    </header>

    <div class="info-bar">
        <div class="container">
            <div class="route-display">
                <span><?php echo htmlspecialchars($from); ?></span>
                <span class="arrow">→</span>
                <span><?php echo htmlspecialchars($to); ?></span>
            </div>
            <div class="route-date">
                📅 <?php echo date('l, d M Y', strtotime($date)); ?>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if (mysqli_num_rows($buses) > 0): ?>
            <?php while($bus = mysqli_fetch_assoc($buses)): ?>
                <div class="bus-card">
                    <div class="bus-info">
                        <h3><?php echo htmlspecialchars($bus['bus_name']); ?></h3>
                        <p class="bus-meta">Plate: <?php echo htmlspecialchars($bus['bus_number']); ?> • AC/Luxury</p>
                    </div>
                    
                    <div class="time-info">
                        <p class="label">Departure</p>
                        <p class="time"><?php echo date('h:i A', strtotime($bus['departure_time'])); ?></p>
                    </div>

                    <div class="price-info">
                        <p class="amount">NPR <?php echo number_format($route['price']); ?></p>
                        <p class="seats"><?php echo $bus['total_seats']; ?> Seats Available</p>
                    </div>

                    <div class="action-area">
                        <a href="book-ticket.php?bus_id=<?php echo $bus['id']; ?>&route_id=<?php echo $route['id']; ?>&date=<?php echo $date; ?>" class="btn-book">Book Seats</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-buses">
                <div style="font-size: 50px; margin-bottom: 20px;">🚌</div>
                <h2>No Buses Found</h2>
                <p>Sorry, there are no buses available for this route on the selected date.</p>
                <a href="user-dashboard.php" class="back-link">Try another date</a>
            </div>
        <?php endif; ?>

        <a href="user-dashboard.php" class="back-link">← Change Search Criteria</a>
    </div>

    <footer style="text-align: center; padding: 40px; color: var(--text-light); font-size: 14px;">
        <p>&copy; 2026 TicketNest. Happy Journey!</p>
    </footer>
</body>
</html>