<?php
require_once 'config.php';

if (!isAdmin()) {
    header('Location: admin-login.php');
    exit;
}

// Get statistics
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$total_buses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM buses"))['count'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings"))['count'];
$pending_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE status='pending'"))['count'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM bookings WHERE payment_status='paid'"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | TicketNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --main-bg: #f8fafc;
            --accent: #3b82f6;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--main-bg); color: #1e293b; display: flex; min-height: 100vh; }

        /* Sidebar Navigation */
        .sidebar { width: 280px; background: var(--sidebar-bg); color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; }
        .sidebar-header { padding: 30px; font-size: 22px; font-weight: 800; color: var(--accent); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar-nav { padding: 20px; flex: 1; }
        .nav-item { 
            display: flex; align-items: center; gap: 12px; padding: 14px 18px; 
            color: #94a3b8; text-decoration: none; border-radius: 12px; 
            margin-bottom: 8px; transition: 0.3s; font-weight: 600; font-size: 15px;
        }
        .nav-item:hover, .nav-item.active { background: rgba(59, 130, 246, 0.1); color: white; }
        .nav-item.active { background: var(--accent); color: white; }
        .sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.05); }

        /* Main Content */
        .content { margin-left: 280px; flex: 1; padding: 40px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .welcome-text h1 { font-size: 28px; font-weight: 800; letter-spacing: -1px; }
        .welcome-text p { color: #64748b; margin-top: 5px; }

        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .stat-card { 
            background: white; padding: 30px; border-radius: 24px; 
            box-shadow: var(--card-shadow); border: 1px solid #f1f5f9; 
            position: relative; overflow: hidden;
        }
        .stat-card h3 { font-size: 13px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .stat-card .value { font-size: 32px; font-weight: 800; color: #0f172a; }
        .stat-card .icon-box { 
            position: absolute; right: -10px; bottom: -10px; 
            font-size: 60px; opacity: 0.05; transform: rotate(-15deg); 
        }

        /* Revenue Card Special Styling */
        .revenue-card { background: var(--accent); color: white; }
        .revenue-card h3, .revenue-card .value { color: white; }

        /* Action Section */
        .action-section { 
            display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; 
        }
        .action-card { background: white; padding: 30px; border-radius: 24px; box-shadow: var(--card-shadow); }
        .action-card h2 { font-size: 18px; margin-bottom: 20px; font-weight: 700; }

        .btn { 
            display: inline-flex; align-items: center; gap: 8px; padding: 14px 24px; 
            border-radius: 12px; font-weight: 700; text-decoration: none; font-size: 14px; 
            transition: 0.3s; 
        }
        .btn-blue { background: #eff6ff; color: var(--accent); }
        .btn-blue:hover { background: var(--accent); color: white; }
        .btn-gold { background: #fffbeb; color: #b45309; }
        .btn-gold:hover { background: #fbbf24; color: white; }

        /* Activity List */
        .activity-item { 
            display: flex; justify-content: space-between; padding: 15px 0; 
            border-bottom: 1px solid #f1f5f9; font-size: 14px; 
        }
        .activity-item:last-child { border: none; }
        .status-pill { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; }
        .pill-pending { background: #fef3c7; color: #92400e; }

        @media (max-width: 1024px) {
            .sidebar { width: 80px; }
            .sidebar-header, .nav-text, .sidebar-footer span { display: none; }
            .content { margin-left: 80px; }
            .action-section { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">🎫 NestAdmin</div>
        <nav class="sidebar-nav">
            <a href="admin-dashboard.php" class="nav-item active">📊 <span class="nav-text">Dashboard</span></a>
            <a href="admin-buses.php" class="nav-item">🚌 <span class="nav-text">Buses</span></a>
            <a href="admin-bookings.php" class="nav-item">📋 <span class="nav-text">Bookings</span></a>
            <a href="admin-users.php" class="nav-item">👥 <span class="nav-text">Users</span></a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php" class="nav-item" style="color: #ef4444;">🚪 <span class="nav-text">Logout</span></a>
        </div>
    </aside>

    <main class="content">
        <header class="top-bar">
            <div class="welcome-text">
                <h1>Executive Overview</h1>
                <p>Monitoring TicketNest system as <strong><?php echo $_SESSION['admin_name']; ?></strong></p>
            </div>
            <div class="date-display" style="font-weight: 600; color: #64748b;">
                📅 <?php echo date('M d, Y'); ?>
            </div>
        </header>

        <section class="stats-grid">
            <div class="stat-card">
                <h3>Total Passengers</h3>
                <div class="value"><?php echo number_format($total_users); ?></div>
                <div class="icon-box">👥</div>
            </div>
            <div class="stat-card">
                <h3>Active Fleet</h3>
                <div class="value"><?php echo $total_buses; ?></div>
                <div class="icon-box">🚌</div>
            </div>
            <div class="stat-card">
                <h3>Total Sales</h3>
                <div class="value"><?php echo $total_bookings; ?></div>
                <div class="icon-box">📋</div>
            </div>
            <div class="stat-card">
                <h3>Pending Actions</h3>
                <div class="value" style="color: #f59e0b;"><?php echo $pending_bookings; ?></div>
                <div class="icon-box">⏳</div>
            </div>
            <div class="stat-card revenue-card">
                <h3>Total Revenue</h3>
                <div class="value">NPR <?php echo number_format($total_revenue); ?></div>
                <div class="icon-box">💰</div>
            </div>
        </section>

        <section class="action-section">
            <div class="action-card">
                <h2>Quick Management</h2>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="admin-buses.php?action=add" class="btn btn-blue">
                        <span>➕</span> Add New Bus
                    </a>
                    <a href="admin-bookings.php?status=pending" class="btn btn-gold">
                        <span>⏳</span> Handle Pending Approvals
                    </a>
                    <a href="admin-users.php" class="btn btn-blue" style="background: #f1f5f9; color: #475569;">
                        <span>👥</span> Manage Database
                    </a>
                </div>

                <div style="margin-top: 40px;">
                    <h2>System Status</h2>
                    <div style="background: #f8fafc; padding: 20px; border-radius: 16px; border: 1px solid #e2e8f0;">
                        <div style="display:flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="font-size: 14px; font-weight: 600;">Server Load</span>
                            <span style="font-size: 14px; color: #10b981;">Optimal</span>
                        </div>
                        <div style="width: 100%; height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden;">
                            <div style="width: 24%; height: 100%; background: #10b981;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-card">
                <h2>Pending Overview</h2>
                <?php if($pending_bookings > 0): ?>
                    <div class="activity-item">
                        <span>Awaiting Confirmation</span>
                        <span class="status-pill pill-pending"><?php echo $pending_bookings; ?> Bookings</span>
                    </div>
                    <p style="font-size: 12px; color: #64748b; margin-top: 15px; line-height: 1.6;">
                        There are currently customers waiting for seat confirmation. Please review them in the bookings tab.
                    </p>
                    <a href="admin-bookings.php" style="display: block; margin-top: 20px; color: var(--accent); font-weight: 700; font-size: 13px; text-decoration: none;">Go to Bookings →</a>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px 0;">
                        <span style="font-size: 40px;">✅</span>
                        <p style="color: #64748b; margin-top: 10px;">All caught up!</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

</body>
</html>