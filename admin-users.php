<?php
require_once 'config.php';

if (!isAdmin()) {
    header('Location: admin-login.php');
    exit;
}

$users = mysqli_query($conn, "SELECT u.*, COUNT(b.id) as total_bookings 
                               FROM users u 
                               LEFT JOIN bookings b ON u.id=b.user_id 
                               GROUP BY u.id 
                               ORDER BY u.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | TicketNest Admin</title>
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

        /* UNIFIED SIDEBAR */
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

        /* TABLE CARD */
        .table-card { background: white; border-radius: 24px; overflow: hidden; border: 1px solid var(--border); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; text-align: left; padding: 20px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; border-bottom: 1px solid var(--border); }
        td { padding: 20px; font-size: 14px; border-bottom: 1px solid var(--border); }
        tr:last-child td { border: none; }

        /* USER SPECIFIC STYLES */
        .user-meta { display: flex; align-items: center; gap: 15px; }
        .avatar { 
            width: 40px; height: 40px; background: #eff6ff; color: var(--accent); 
            border-radius: 12px; display: flex; align-items: center; justify-content: center; 
            font-weight: 800; font-size: 14px; border: 1px solid #dbeafe;
        }
        .user-name { font-weight: 700; color: #0f172a; }
        .user-email { font-size: 12px; color: #64748b; }
        
        .booking-badge { 
            background: #f1f5f9; color: #475569; padding: 4px 10px; 
            border-radius: 20px; font-size: 12px; font-weight: 700; 
        }

        @media (max-width: 1100px) {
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
            <a href="admin-bookings.php" class="nav-item">📋 <span class="nav-text">Bookings</span></a>
            <a href="admin-users.php" class="nav-item active">👥 <span class="nav-text">Users</span></a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php" class="nav-item" style="color: #ef4444;">🚪 <span class="nav-text">Logout</span></a>
        </div>
    </aside>

    <main class="content">
        <header class="top-bar">
            <div class="welcome-text">
                <h1>User Management</h1>
                <p>View and manage all registered customers</p>
            </div>
            <div style="font-weight: 600; color: #64748b;">
                👥 Active Users: <?php echo mysqli_num_rows($users); ?>
            </div>
        </header>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>User Profile</th>
                        <th>Contact Info</th>
                        <th>Activity</th>
                        <th>Joined Date</th>
                        <th>Account ID</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($users) > 0): ?>
                        <?php while($user = mysqli_fetch_assoc($users)): 
                            // Get initials for avatar
                            $words = explode(" ", $user['name']);
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ""));
                        ?>
                        <tr>
                            <td>
                                <div class="user-meta">
                                    <div class="avatar"><?php echo $initials; ?></div>
                                    <div>
                                        <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                                        <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; font-size: 13px;">📞 <?php echo $user['phone']; ?></div>
                            </td>
                            <td>
                                <span class="booking-badge">
                                    🎫 <?php echo $user['total_bookings']; ?> Bookings
                                </span>
                            </td>
                            <td>
                                <div style="font-size: 13px; font-weight: 500;">
                                    <?php echo date('d M Y', strtotime($user['created_at'])); ?>
                                </div>
                            </td>
                            <td>
                                <code style="background: #f8fafc; padding: 4px 8px; border-radius: 6px; font-size: 12px; color: #64748b;">
                                    UID-<?php echo sprintf("%04d", $user['id']); ?>
                                </code>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 50px; color: #94a3b8;">
                                No users found in the database.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>