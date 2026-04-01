<?php
require_once 'config.php';

if (isAdmin()) {
    header('Location: admin-dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        // Note: In production, use password_verify($password, $admin['password'])
        if ($password == $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header('Location: admin-dashboard.php');
            exit;
        } else {
            $error = 'Invalid administrative password!';
        }
    } else {
        $error = 'Admin credentials not recognized!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access | TicketNest Control</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --admin-dark: #0f172a;
            --admin-accent: #3b82f6;
            --danger: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at top left, #1e293b, #0f172a);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            overflow: hidden;
        }

        /* Decorative Background Elements */
        .bg-glow {
            position: absolute; width: 400px; height: 400px;
            background: var(--admin-accent); filter: blur(120px);
            opacity: 0.15; z-index: -1; top: -100px; right: -100px;
        }

        .login-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 50px;
            border-radius: 32px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header { text-align: center; margin-bottom: 40px; }
        .logo-icon { 
            font-size: 40px; margin-bottom: 15px; display: inline-block;
            background: rgba(59, 130, 246, 0.1);
            padding: 20px; border-radius: 20px;
        }
        .header h1 { font-size: 24px; font-weight: 800; letter-spacing: -0.5px; }
        .header p { color: #94a3b8; font-size: 14px; margin-top: 8px; }

        .form-group { margin-bottom: 25px; }
        .form-group label { 
            display: block; font-size: 12px; font-weight: 700; 
            color: #94a3b8; margin-bottom: 10px; text-transform: uppercase;
            letter-spacing: 1px;
        }
        .form-group input {
            width: 100%; padding: 16px; 
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px; color: white;
            font-size: 15px; outline: none; transition: 0.3s;
        }
        .form-group input:focus {
            border-color: var(--admin-accent);
            background: rgba(15, 23, 42, 0.9);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .btn-login {
            width: 100%; padding: 16px; background: var(--admin-accent);
            color: white; border: none; border-radius: 12px;
            font-size: 16px; font-weight: 700; cursor: pointer;
            transition: 0.3s; margin-top: 10px;
        }
        .btn-login:hover {
            background: #2563eb; transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }

        .alert {
            background: rgba(239, 68, 68, 0.1);
            border-left: 4px solid var(--danger);
            color: #fca5a5; padding: 15px;
            border-radius: 8px; font-size: 14px; margin-bottom: 25px;
            font-weight: 600;
        }

        .footer-links { text-align: center; margin-top: 30px; }
        .footer-links a { color: #64748b; text-decoration: none; font-size: 13px; transition: 0.3s; }
        .footer-links a:hover { color: white; }

        /* Security Badge */
        .security-badge {
            position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%);
            display: flex; align-items: center; gap: 8px; font-size: 11px;
            color: #475569; letter-spacing: 1px; font-weight: 700;
        }
    </style>
</head>
<body>

    <div class="bg-glow"></div>

    <div class="login-card">
        <div class="header">
            <div class="logo-icon">🛡️</div>
            <h1>Admin Control</h1>
            <p>TicketNest Terminal Access</p>
        </div>

        <?php if ($error): ?>
            <div class="alert">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Admin Username</label>
                <input type="text" name="username" placeholder="Enter username" autocomplete="off" required>
            </div>

            <div class="form-group">
                <label>Secure Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-login">Verify Credentials</button>
        </form>

        <div class="footer-links">
            <a href="index.php">← Return to Main Website</a>
        </div>
    </div>

    <div class="security-badge">
        <span>ENCRYPTED ACCESS</span> • <span>IP LOGGING ACTIVE</span>
    </div>

</body>
</html>