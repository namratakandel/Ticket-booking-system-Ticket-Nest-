<?php
require_once 'config.php';

if (!isAdmin()) {
    header('Location: admin-login.php');
    exit;
}

$success = '';

// Handle approve
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    mysqli_query($conn, "UPDATE bookings SET status='approved' WHERE id=$id");
    $success = 'Booking approved successfully!';
}

// Handle reject
if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    mysqli_query($conn, "UPDATE bookings SET status='rejected' WHERE id=$id");
    $success = 'Booking rejected!';
}

// Get all bookings
$filter = isset($_GET['status']) ? $_GET['status'] : '';
$where = $filter ? "WHERE b.status='$filter'" : '';

$bookings = mysqli_query($conn, "SELECT b.*, u.name as user_name, u.email, u.phone, 
                                  r.from_city, r.to_city, bus.bus_name, bus.bus_number 
                                  FROM bookings b 
                                  JOIN users u ON b.user_id=u.id 
                                  JOIN routes r ON b.route_id=r.id 
                                  JOIN buses bus ON b.bus_id=bus.id 
                                  $where
                                  ORDER BY b.booking_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings | TicketNest Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --main-bg: #f8fafc;
            --accent: #3b82f6;
            --border: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--main-bg); display: flex; min-height: 100vh; color: #1e293b; }

        /* UNIFIED DASHBOARD SIDEBAR */
        .sidebar { width: 280px; background: var(--sidebar-bg); color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 100; }
        .sidebar-header { padding: 30px; font-size: 22px; font-weight: 800; color: var(--accent); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar-nav { padding: 20px; flex: 1; }
        .nav-item { 
            display: flex; align-items: center; gap: 12px; padding: 14px 18px; 
            color: #94a3b8; text-decoration: none; border-radius: 12px; 
            margin-bottom: 8px; transition: 0.3s; font-weight: 600; font-size: 15px;
        }
        .nav-item:hover { background: rgba(59, 130, 246, 0.1); color: white; }
        .nav-item.active { background: var(--accent); color: white; }
        .sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.05); }

        /* CONTENT AREA */
        .content { margin-left: 280px; flex: 1; padding: 40px; width: calc(100% - 280px); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .welcome-text h1 { font-size: 28px; font-weight: 800; letter-spacing: -1px; }

        /* FILTER BUTTONS */
        .filter-group { display: flex; gap: 10px; margin-bottom: 30px; }
        .filter-btn { 
            padding: 10px 20px; border-radius: 10px; text-decoration: none; 
            font-size: 14px; font-weight: 700; background: white; 
            color: #64748b; border: 1px solid var(--border); transition: 0.3s;
        }
        .filter-btn:hover, .filter-btn.active { background: var(--accent); color: white; border-color: var(--accent); }

        /* TABLE STYLING */
        .table-card { background: white; border-radius: 24px; overflow: hidden; border: 1px solid var(--border); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; text-align: left; padding: 18px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; border-bottom: 1px solid var(--border); }
        td { padding: 18px; font-size: 13px; border-bottom: 1px solid var(--border); }
        tr:last-child td { border: none; }

        /* STATUS PILLS */
        .badge { padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
        .bg-pending { background: #fffbeb; color: #b45309; }
        .bg-approved { background: #ecfdf5; color: #065f46; }
        .bg-rejected { background: #fef2f2; color: #991b1b; }

        .btn-action { padding: 8px 14px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 700; display: inline-block; margin-right: 5px; }
        .btn-success { background: #10b981; color: white; }
        .btn-danger { background: #ef4444; color: white; }
        
        .alert { padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; font-size: 14px; font-weight: 600; background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }

        @media (max-width: 1200px) {
            .sidebar { width: 80px; }
            .sidebar-header, .nav-text, .sidebar-footer span { display: none; }
            .content { margin-left: 80px; width: calc(100% - 80px); }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">🎫 NestAdmin</div>
        <nav class="sidebar-nav">
            <a href="admin-dashboard.php" class="nav-item">📊 <span class="nav-text">Dashboard</span></a>
            <a href="admin-buses.php" class="nav-item">🚌 <span class="nav-text">Buses</span></a>
            <a href="admin-bookings.php" class="nav-item active">📋 <span class="nav-text">Bookings</span></a>
            <a href="admin-users.php" class="nav-item">👥 <span class="nav-text">Users</span></a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php" class="nav-item" style="color: #ef4444;">🚪 <span class="nav-text">Logout</span></a>
        </div>
    </aside>

    <main class="content">
        <header class="top-bar">
            <div class="welcome-text">
                <h1>Manage Bookings</h1>
                <p>Review passenger requests and payment status</p>
            </div>
            <div style="font-weight: 600; color: #64748b;">
                📋 Total Records: <?php echo mysqli_num_rows($bookings); ?>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="alert">✅ <?php echo $success; ?></div>
        <?php endif; ?>

        <div class="filter-group">
            <a href="admin-bookings.php" class="filter-btn <?php echo !$filter ? 'active' : ''; ?>">All Bookings</a>
            <a href="admin-bookings.php?status=pending" class="filter-btn <?php echo $filter == 'pending' ? 'active' : ''; ?>">Pending</a>
            <a href="admin-bookings.php?status=approved" class="filter-btn <?php echo $filter == 'approved' ? 'active' : ''; ?>">Approved</a>
            <a href="admin-bookings.php?status=rejected" class="filter-btn <?php echo $filter == 'rejected' ? 'active' : ''; ?>">Rejected</a>
        </div>

        <div class="table-card" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>User & Contact</th>
                        <th>Bus & Route</th>
                        <th>Passenger Info</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($bookings) > 0): ?>
                        <?php while($booking = mysqli_fetch_assoc($bookings)): ?>
                        <tr>
                            <td style="font-weight: 800; color: var(--accent);">
                                #<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?>
                            </td>
                            <td>
                                <div style="font-weight: 700;"><?php echo $booking['user_name']; ?></div>
                                <div style="font-size: 11px; color: #64748b;"><?php echo $booking['phone']; ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 600;"><?php echo $booking['bus_name']; ?></div>
                                <div style="font-size: 11px; color: #64748b;"><?php echo $booking['from_city']; ?> ➔ <?php echo $booking['to_city']; ?></div>
                                <div style="font-size: 11px; color: var(--accent); font-weight: 700;"><?php echo date('d M Y', strtotime($booking['journey_date'])); ?></div>
                            </td>
                            <td>
                                <div>Seat: <strong><?php echo $booking['seat_number']; ?></strong></div>
                                <div style="font-size: 11px; color: #64748b;"><?php echo $booking['passenger_name']; ?> (Age: <?php echo $booking['passenger_age']; ?>)</div>
                            </td>
                            <td>
                                <div style="font-weight: 800;">NPR <?php echo number_format($booking['total_amount']); ?></div>
                                <div style="font-size: 10px; font-weight: 800; color: <?php echo $booking['payment_status']=='paid' ? '#10b981' : '#f59e0b'; ?>;">
                                    <?php echo strtoupper($booking['payment_status']); ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $booking['status']; ?>">
                                    <?php echo $booking['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($booking['status'] == 'pending'): ?>
                                    <a href="?approve=<?php echo $booking['id']; ?>" class="btn-action btn-success">Approve</a>
                                    <a href="?reject=<?php echo $booking['id']; ?>" class="btn-action btn-danger" onclick="return confirm('Reject this booking?')">Reject</a>
                                <?php else: ?>
                                    <span style="color: #cbd5e1; font-size: 12px; font-weight: 700;">PROCESSED</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">No bookings found for this filter.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>