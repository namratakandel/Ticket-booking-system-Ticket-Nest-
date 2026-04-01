
<?php
require_once 'config.php';

// --- UPDATED AUTH GUARD ---
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get routes
$routes = mysqli_query($conn, "SELECT * FROM routes");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TicketNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --text-light: #64748b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-light); 
            color: var(--text-dark);
            line-height: 1.6;
        }

        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }

        /* Modern Header */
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
        nav a { 
            text-decoration: none; 
            color: var(--text-dark); 
            font-weight: 600; 
            font-size: 14px;
            transition: 0.3s;
        }
        nav a:hover { color: var(--primary); }
        
        .user-badge {
            background: #eff6ff;
            color: var(--primary);
            padding: 6px 15px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid #dbeafe;
        }

        .logout-btn {
            color: #ef4444 !important;
            border: 1px solid #fee2e2;
            padding: 6px 15px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .logout-btn:hover { background: #fef2f2; border-color: #fecaca; }

        /* Dashboard Hero Section */
        .welcome-section {
            padding: 50px 0;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            border-radius: 0 0 40px 40px;
            margin-bottom: -60px;
        }
        .welcome-section h1 { font-size: 28px; font-weight: 800; margin-bottom: 10px; }
        .welcome-section p { opacity: 0.8; font-size: 15px; }

        /* Search Card */
        .search-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            max-width: 700px;
            margin: 0 auto 50px auto;
            position: relative;
        }
        .search-card h2 { 
            font-size: 20px; 
            font-weight: 800; 
            margin-bottom: 25px; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .full-width { grid-column: span 2; }

        .form-group { margin-bottom: 15px; }
        .form-group label { 
            display: block; 
            font-size: 11px; 
            font-weight: 800; 
            color: var(--text-light); 
            margin-bottom: 8px; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        select, input[type="date"] {
            width: 100%;
            padding: 14px;
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            outline: none;
            font-family: inherit;
            font-size: 15px;
            background: #f8fafc;
            transition: 0.3s;
        }
        select:focus, input:focus { border-color: var(--primary); background: white; }

        .btn-search {
            background: var(--primary);
            color: white;
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        .btn-search:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 10px 15px rgba(37, 99, 235, 0.2); }

        /* Footer */
        footer {
            text-align: center;
            padding: 40px 0;
            color: var(--text-light);
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .welcome-section h1 { font-size: 22px; }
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
                <a href="logout.php" class="logout-btn">Logout</a>
            </nav>
        </div>
    </header>

    <div class="welcome-section">
        <div class="container">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p>Ready for your next trip in Nepal?</p>
        </div>
    </div>

    <div class="container">
        <div class="search-card">
            <h2>🔍 Find a Bus</h2>
            <form method="GET" action="search-buses.php">
                <div class="form-grid">
                    <div class="form-group">
                        <label>From</label>
                        <select name="from_city" required>
                            <option value="">Select Origin</option>
                            <?php 
                            $cities_from = mysqli_query($conn, "SELECT DISTINCT from_city FROM routes");
                            while($city = mysqli_fetch_assoc($cities_from)): 
                            ?>
                                <option value="<?php echo htmlspecialchars($city['from_city']); ?>"><?php echo htmlspecialchars($city['from_city']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>To</label>
                        <select name="to_city" required>
                            <option value="">Select Destination</option>
                            <?php 
                            $cities_to = mysqli_query($conn, "SELECT DISTINCT to_city FROM routes");
                            while($city = mysqli_fetch_assoc($cities_to)): 
                            ?>
                                <option value="<?php echo htmlspecialchars($city['to_city']); ?>"><?php echo htmlspecialchars($city['to_city']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Journey Date</label>
                        <input type="date" name="date" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-search">
                    Search Buses
                </button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2026 TicketNest. Safe & Reliable Bus Bookings.</p>
        </div>
    </footer>
</body>
</html>