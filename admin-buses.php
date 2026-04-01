<?php
require_once 'config.php';

if (!isAdmin()) {
    header('Location: admin-login.php');
    exit;
}

$success = '';
$error = '';

// Handle add bus
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_bus'])) {
    $bus_number = mysqli_real_escape_string($conn, $_POST['bus_number']);
    $bus_name = mysqli_real_escape_string($conn, $_POST['bus_name']);
    $total_seats = (int)$_POST['total_seats'];
    $route_id = (int)$_POST['route_id'];
    $departure_time = $_POST['departure_time'];
    
    $sql = "INSERT INTO buses (bus_number, bus_name, total_seats, route_id, departure_time) 
            VALUES ('$bus_number', '$bus_name', $total_seats, $route_id, '$departure_time')";
    
    if (mysqli_query($conn, $sql)) {
        $success = 'Bus registered successfully!';
    } else {
        $error = 'Database error: Could not add bus.';
    }
}

// Handle delete bus
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM buses WHERE id=$id");
    $success = 'Bus removed from fleet.';
}

$buses = mysqli_query($conn, "SELECT b.*, r.from_city, r.to_city, r.price FROM buses b JOIN routes r ON b.route_id=r.id ORDER BY b.id DESC");
$routes = mysqli_query($conn, "SELECT * FROM routes");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fleet Management | TicketNest Admin</title>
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

        /* EXACT DASHBOARD SIDEBAR STYLE */
        .sidebar { width: 280px; background: var(--sidebar-bg); color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; }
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

        /* MAIN CONTENT LAYOUT */
        .content { margin-left: 280px; flex: 1; padding: 40px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .welcome-text h1 { font-size: 28px; font-weight: 800; letter-spacing: -1px; }
        
        .grid-layout { display: grid; grid-template-columns: 350px 1fr; gap: 30px; align-items: start; }

        /* FORM & TABLE CARDS */
        .card { background: white; padding: 30px; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid var(--border); }
        .card h3 { font-size: 18px; margin-bottom: 20px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #64748b; margin-bottom: 8px; text-transform: uppercase; }
        .form-group input, .form-group select { 
            width: 100%; padding: 14px; border: 1px solid var(--border); border-radius: 12px; 
            font-family: inherit; font-size: 14px; outline: none; transition: 0.3s; background: #fcfdfe;
        }
        .form-group input:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }

        .btn-add { 
            width: 100%; background: var(--accent); color: white; border: none; padding: 16px; 
            border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-add:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 10px 15px rgba(59, 130, 246, 0.2); }

        .table-container { background: white; border-radius: 24px; overflow: hidden; border: 1px solid var(--border); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; text-align: left; padding: 20px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; border-bottom: 1px solid var(--border); }
        td { padding: 20px; font-size: 14px; border-bottom: 1px solid var(--border); }
        
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; background: #eff6ff; color: var(--accent); }
        .btn-delete { color: #ef4444; text-decoration: none; font-weight: 700; font-size: 13px; padding: 8px 12px; border-radius: 8px; }
        .btn-delete:hover { background: #fef2f2; }

        .alert { padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }

        @media (max-width: 1100px) {
            .grid-layout { grid-template-columns: 1fr; }
            .sidebar { width: 80px; }
            .sidebar-header, .nav-text, .sidebar-footer span { display: none; }
            .content { margin-left: 80px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">🎫 NestAdmin</div>
        <nav class="sidebar-nav">
            <a href="admin-dashboard.php" class="nav-item">📊 <span class="nav-text">Dashboard</span></a>
            <a href="admin-buses.php" class="nav-item active">🚌 <span class="nav-text">Buses</span></a>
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
                <h1>Fleet Management</h1>
                <p>Add, edit, or remove buses from the active system</p>
            </div>
            <div style="font-weight: 600; color: #64748b;">
                🚌 Total Fleet: <?php echo mysqli_num_rows($buses); ?>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?php echo $success; ?></div>
        <?php endif; ?>

        <div class="grid-layout">
            <div class="card">
                <h3><span>➕</span> Register New Bus</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Bus Number</label>
                        <input type="text" name="bus_number" placeholder="BA-1-KA-1234" required>
                    </div>
                    <div class="form-group">
                        <label>Service Name</label>
                        <input type="text" name="bus_name" placeholder="Night Rider Deluxe" required>
                    </div>
                    <div class="form-group">
                        <label>Total Seats</label>
                        <input type="number" name="total_seats" min="20" max="60" value="40" required>
                    </div>
                    <div class="form-group">
                        <label>Assign Route</label>
                        <select name="route_id" required>
                            <option value="">Select Route</option>
                            <?php mysqli_data_seek($routes, 0); while($r = mysqli_fetch_assoc($routes)): ?>
                                <option value="<?= $r['id'] ?>"><?= $r['from_city'] ?> to <?= $r['to_city'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Departure Time</label>
                        <input type="time" name="departure_time" required>
                    </div>
                    <button type="submit" name="add_bus" class="btn-add">Add to Fleet</button>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Bus Info</th>
                            <th>Route</th>
                            <th>Schedule</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php mysqli_data_seek($buses, 0); while($bus = mysqli_fetch_assoc($buses)): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 700;"><?= htmlspecialchars($bus['bus_name']) ?></div>
                                <div style="font-size: 11px; color: #64748b; font-weight: 800;"><?= $bus['bus_number'] ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 600;"><?= $bus['from_city'] ?> → <?= $bus['to_city'] ?></div>
                                <div style="color: #10b981; font-size: 12px; font-weight: 700;">NPR <?= number_format($bus['price']) ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--accent);">🕒 <?= date('h:i A', strtotime($bus['departure_time'])) ?></div>
                                <span class="badge"><?= $bus['total_seats'] ?> Seats</span>
                            </td>
                            <td>
                                <a href="?delete=<?= $bus['id'] ?>" class="btn-delete" onclick="return confirm('Archive this vehicle?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>