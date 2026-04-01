<?php
require_once 'config.php';

// Redirect to dashboard if already logged in
if (isLoggedIn()) {
    header('Location: user-dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TicketNest - Bus Booking System</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        /* Modern Reset & variables */
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --accent: #38bdf8;
            --text-dark: #0f172a;
            --text-light: #64748b;
            --bg-light: #f8fafc;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-light); 
            color: var(--text-dark);
            line-height: 1.6;
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* Navigation */
        header {
            background: white;
            padding: 20px 0;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        header .container { display: flex; justify-content: space-between; align-items: center; }
        
        .logo { font-size: 24px; font-weight: 800; color: var(--primary); text-decoration: none; }
        
        nav a { 
            text-decoration: none; 
            color: var(--text-dark); 
            margin-left: 25px; 
            font-weight: 600; 
            transition: 0.3s;
        }
        nav a:hover { color: var(--primary); }
        nav .btn-reg { 
            background: var(--primary); 
            color: white; 
            padding: 10px 24px; 
            border-radius: 50px; 
        }
        nav .btn-reg:hover { background: var(--primary-dark); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), 
                        url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&q=80&w=1400');
            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 0 20px;
        }
        .hero h1 { font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 800; margin-bottom: 20px; line-height: 1.1; }
        .hero p { font-size: 1.2rem; margin-bottom: 30px; opacity: 0.9; }

        .btn-main {
            background: var(--primary);
            color: white;
            padding: 16px 40px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-main:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }

        /* Features Section */
        .section-padding { padding: 100px 0; }
        .section-title { text-align: center; margin-bottom: 60px; }
        .section-title h2 { font-size: 32px; font-weight: 800; margin-bottom: 10px; }
        .section-title p { color: var(--text-light); }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        .feature-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            border: 1px solid #f1f5f9;
            transition: 0.3s;
            text-align: center;
        }
        .feature-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        .feature-icon { font-size: 3rem; margin-bottom: 20px; display: block; }
        .feature-card h3 { margin-bottom: 15px; font-weight: 700; }
        .feature-card p { color: var(--text-light); font-size: 15px; }

        /* About Us Section */
        .about-section { background: white; border-radius: 30px; padding: 80px 40px; }
        .about-flex { display: flex; align-items: center; gap: 60px; flex-wrap: wrap; }
        .about-text { flex: 1; min-width: 300px; }
        .about-image { flex: 1; min-width: 300px; border-radius: 20px; overflow: hidden; }
        .about-image img { width: 100%; display: block; }

        /* Call to Action */
        .cta-box {
            background: var(--text-dark);
            color: white;
            padding: 60px;
            border-radius: 30px;
            text-align: center;
            margin-bottom: -50px;
            position: relative;
            z-index: 10;
        }

        /* Footer */
        footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 100px 0 40px;
            text-align: center;
        }
        footer a { color: #f1f5f9; text-decoration: none; }
        footer .admin-link { margin-top: 30px; display: block; font-size: 13px; opacity: 0.5; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <a href="index.php" class="logo">🎫 TicketNest</a>
            <nav>
                <a href="index.php">Home</a>
                <a href="#about">About Us</a>
                <a href="login.php">Login</a>
                <a href="register.php" class="btn-reg">Register</a>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1>Travel Nepal with <br>Ease & Comfort</h1>
            <p>The smartest way to book your bus tickets online. Reliable, Fast, and Secure.</p>
            <a href="register.php" class="btn-main">Create Free Account</a>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose TicketNest?</h2>
                <p>We provide the best travel experience across the country.</p>
            </div>
            <div class="feature-grid">
                <div class="feature-card">
                    <span class="feature-icon">🚌</span>
                    <h3>Wide Network</h3>
                    <p>Connecting major cities like Kathmandu, Pokhara, Butwal and beyond.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">🛡️</span>
                    <h3>Safe Travel</h3>
                    <p>Admin verified buses and professional drivers for your peace of mind.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">💳</span>
                    <h3>Quick Payments</h3>
                    <p>Secure digital payment integration for instant ticket confirmation.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">📱</span>
                    <h3>Easy Booking</h3>
                    <p>Our user-friendly interface lets you book a seat in under 60 seconds.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding" id="about" style="background: #f1f5f9;">
        <div class="container">
            <div class="about-section">
                <div class="about-flex">
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1570125909232-eb263c188f7e?auto=format&fit=crop&q=80&w=800" alt="About Bus">
                    </div>
                    <div class="about-text">
                        <span style="color:var(--primary); font-weight:800; text-transform:uppercase; font-size:14px;">Our Mission</span>
                        <h2 style="font-size:36px; margin: 15px 0;">Redefining Bus Travel in Nepal</h2>
                        <p style="margin-bottom:20px; color:var(--text-light);">TicketNest was founded with a single goal: to eliminate the hassle of physical ticket counters. We bridge the gap between travelers and bus operators by providing a transparent, real-time booking platform.</p>
                        <p style="color:var(--text-light);">Whether you are traveling for business or a trek in the Himalayas, we ensure your journey starts with a perfect seat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="cta-box">
                <h2 style="font-size:32px; margin-bottom:15px;">Ready to Explore?</h2>
                <p style="opacity:0.8; margin-bottom:30px;">Please login or register to search available routes and book your seats.</p>
                <div style="display:flex; justify-content:center; gap:20px;">
                    <a href="login.php" class="btn-main" style="background: white; color: var(--text-dark);">Login Now</a>
                    <a href="register.php" class="btn-main">Register Now</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p style="font-size:18px; font-weight:700; color:white; margin-bottom:10px;">TicketNest</p>
            <p>&copy; 2026 TicketNest. All rights reserved. Made for Nepal.</p>
            <a href="admin-login.php" class="admin-link">Administrator Portal</a>
        </div>
    </footer>
</body>
</html>