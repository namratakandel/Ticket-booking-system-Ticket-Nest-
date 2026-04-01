<?php
require_once 'config.php';

// Redirect to dashboard if already logged in
if (isLoggedIn()) {
    header('Location: user-dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    
    if ($row = mysqli_fetch_assoc($result)) {
     if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            
            // --- ADD THESE TWO LINES ---
            session_write_close(); // Saves session data immediately
            header('Location: user-dashboard.php');
            exit;
            // ---------------------------
        } else {
            $error = 'Invalid password!';
        }
    } else {
        $error = 'Email not found!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TicketNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --text-dark: #0f172a;
            --text-light: #64748b;
            --bg-light: #f8fafc;
            --danger: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-light);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            width: 100%;
            max-width: 900px;
            min-height: 550px;
            display: flex;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            margin: 20px;
        }

        /* Left Sidebar Visual */
        .login-visual {
            flex: 1;
            background: linear-gradient(rgba(37, 99, 235, 0.8), rgba(29, 78, 216, 0.9)), 
                        url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&q=80&w=800');
            background-size: cover;
            background-position: center;
            padding: 50px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .visual-logo { font-size: 24px; font-weight: 800; color: white; text-decoration: none; }
        .visual-content h2 { font-size: 30px; font-weight: 800; line-height: 1.2; margin-bottom: 15px; }

        /* Right Form Area */
        .login-form-area {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header { margin-bottom: 30px; }
        .form-header h1 { font-size: 28px; font-weight: 800; color: var(--text-dark); }
        .form-header p { color: var(--text-light); margin-top: 5px; }

        /* Error Alert Styling */
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            background: #fef2f2; 
            color: var(--danger); 
            border: 1px solid #fee2e2;
        }

        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { 
            display: block; 
            font-size: 12px; 
            font-weight: 700; 
            color: var(--text-dark); 
            margin-bottom: 8px; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            outline: none;
            transition: 0.3s;
            font-size: 15px;
        }
        .form-group input:focus { border-color: var(--primary); background: #f0f7ff; }

        .btn-login {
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
        }
        .btn-login:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 10px 15px rgba(37, 99, 235, 0.2); }

        .footer-links { text-align: center; margin-top: 30px; font-size: 14px; }
        .footer-links a { color: var(--primary); text-decoration: none; font-weight: 700; }
        .back-home { display: block; margin-top: 15px; color: var(--text-light) !important; font-weight: 400 !important; }

        @media (max-width: 800px) {
            .login-visual { display: none; }
            .login-container { max-width: 450px; }
            .login-form-area { padding: 40px; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-visual">
            <a href="index.php" class="visual-logo">🎫 TicketNest</a>
            <div class="visual-content">
                <h2>Welcome Back!</h2>
                <p>Log in to access your booked tickets and plan your next journey across Nepal.</p>
            </div>
            <div style="opacity: 0.6; font-size: 12px;">© 2026 TicketNest</div>
        </div>

        <div class="login-form-area">
            <div class="form-header">
                <h1>Login</h1>
                <p>Access your travel dashboard.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" placeholder="name@example.com" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">Login to Account</button>
            </form>

            <div class="footer-links">
                New to TicketNest? <a href="register.php">Create Account</a>
                <a href="index.php" class="back-home">← Back to Home</a>
            </div>
        </div>
    </div>

</body>
</html>