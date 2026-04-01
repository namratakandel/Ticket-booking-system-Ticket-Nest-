<?php
require_once 'config.php';

if (isLoggedIn()) {
    header('Location: user-dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // --- VALIDATION LOGIC ---
    if ($password !== $confirm_password) {
        $error = 'Passwords do not match!';
    } 
    // Validate Email Format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format!';
    }
    // Validate Nepali Phone Number (Starts with 9, exactly 10 digits)
    elseif (!preg_match('/^[9][678][0-9]{8}$/', $phone)) {
        $error = 'Invalid Nepali phone number! (Must be 10 digits starting with 98, 97, or 96)';
    }
    elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long!';
    }
    else {
        // Check if email exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'Email already registered!';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, email, phone, password) VALUES ('$name', '$email', '$phone', '$hashed_password')";
            
            if (mysqli_query($conn, $sql)) {
                $success = 'Registration successful! Please login.';
            } else {
                $error = 'Registration failed!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | TicketNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --text-dark: #0f172a;
            --text-light: #64748b;
            --bg-light: #f8fafc;
            --danger: #ef4444;
            --success: #10b981;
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

        .register-container {
            background: white;
            width: 100%;
            max-width: 1000px;
            min-height: 700px;
            display: flex;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            margin: 20px;
        }

        .register-visual {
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

        .register-form-area {
            flex: 1.2;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .form-header { margin-bottom: 25px; }
        .form-header h1 { font-size: 26px; font-weight: 800; color: var(--text-dark); }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .alert-danger { background: #fef2f2; color: var(--danger); border: 1px solid #fee2e2; }
        .alert-success { background: #ecfdf5; color: var(--success); border: 1px solid #d1fae5; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group { margin-bottom: 18px; text-align: left; }
        .full-width { grid-column: span 2; }

        .form-group label { 
            display: block; 
            font-size: 11px; 
            font-weight: 800; 
            color: var(--text-dark); 
            margin-bottom: 8px; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            transition: 0.3s;
            font-size: 15px;
        }
        .form-group input:focus { border-color: var(--primary); background: #f0f7ff; }

        .btn-register {
            background: var(--primary);
            color: white;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 5px;
        }
        .btn-register:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 10px 15px rgba(37, 99, 235, 0.2); }

        .footer-links { text-align: center; margin-top: 20px; font-size: 14px; }
        .footer-links a { color: var(--primary); text-decoration: none; font-weight: 700; }
        .back-home { display: block; margin-top: 15px; color: var(--text-light) !important; font-weight: 400 !important; }

        @media (max-width: 850px) {
            .register-visual { display: none; }
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .register-container { max-width: 450px; }
        }
    </style>
</head>
<body>

    <div class="register-container">
        <div class="register-visual">
            <a href="index.php" class="visual-logo">🎫 TicketNest</a>
            <div class="visual-content">
                <h2>Join Nepal's <br>Modern Bus Portal.</h2>
                <p>Register now to secure your seats and enjoy a hassle-free travel experience.</p>
            </div>
            <div style="opacity: 0.6; font-size: 12px;">© 2026 TicketNest</div>
        </div>

        <div class="register-form-area">
            <div class="form-header">
                <h1>Create Account</h1>
                <p style="color: var(--text-light);">Secure your next journey today.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Full Name</label>
                        <input type="text" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" placeholder="John Doe" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" placeholder="john@example.com" required>
                    </div>

                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" placeholder="98XXXXXXXX" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-register">Register Account</button>
            </form>

            <div class="footer-links">
                Already have an account? <a href="login.php">Login here</a>
                <a href="index.php" class="back-home">← Back to Home</a>
            </div>
        </div>
    </div>

</body>
</html>