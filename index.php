<?php
// index.php - Landing page with option to login or learn more
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indian HMS - OPD Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }
        
        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-hero {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            border-radius: 8px;
            text-decoration: none;
            transition: transform 0.3s;
        }
        
        .btn-hero:hover {
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background: white;
            color: #667eea;
        }
        
        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .features-section {
            padding: 4rem 2rem;
            background: white;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .feature-card {
            padding: 2rem;
            background: #f8fafc;
            border-radius: 10px;
            text-align: center;
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .demo-credentials {
            background: #f1f5f9;
            padding: 2rem;
            text-align: center;
            margin: 2rem auto;
            border-radius: 10px;
            max-width: 500px;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>🏥 Indian HMS</h1>
            <p>Complete OPD Management System for Modern Hospitals</p>
            <div class="cta-buttons">
                <a href="login.php" class="btn-hero btn-primary">Login to System</a>
                <a href="register.php" class="btn-hero btn-secondary">Register Hospital</a>
            </div>
        </div>
    </section>

    <!-- Demo Credentials -->
    <div class="demo-credentials">
        <h3>Demo Access</h3>
        <p><strong>Email:</strong> admin@indianhms.com</p>
        <p><strong>Password:</strong> admin123</p>
        <a href="login.php" class="btn btn-primary">Try Demo</a>
    </div>

    <!-- Features Section -->
    <section class="features-section">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">👥</div>
                <h3>Patient Management</h3>
                <p>Complete patient registration, medical history, and record management</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">👨‍⚕️</div>
                <h3>Doctor Management</h3>
                <p>Manage doctor profiles, specializations, and schedules</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📅</div>
                <h3>Appointment System</h3>
                <p>Easy appointment booking with automated reminders</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Dashboard Analytics</h3>
                <p>Real-time statistics and reporting for better decisions</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Mobile Responsive</h3>
                <p>Works perfectly on desktop, tablet, and mobile devices</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Secure & Cloud-Based</h3>
                <p>Enterprise-grade security with cloud deployment</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: #1e293b; color: white; text-align: center; padding: 2rem;">
        <p>&copy; 2024 Indian HMS - OPD Management System. All rights reserved.</p>
        <p>Built with PHP, MySQL, HTML5, CSS3, JavaScript</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>