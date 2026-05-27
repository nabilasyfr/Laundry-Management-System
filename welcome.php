<?php
session_start();
// Redirect to homepage if already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to DNA Laundry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary-color: #1E88E5;
            --secondary-color: #64B5F6;
            --success-color: #4CAF50;
            --danger-color: #F44336;
            --light-color: #F5F5F5;
            --dark-color: #333;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f2f5;
            color: var(--dark-color);
            line-height: 1.6;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
            text-align: center;
        }
        
        .welcome-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 50px 30px;
            margin: 20px auto;
            max-width: 500px;
            text-align: center;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: var(--primary-color);
            font-size: 42px;
            font-weight: 700;
        }
        
        .logo p {
            color: var(--text-light);
            font-size: 18px;
            margin-top: 10px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            margin: 10px;
            text-decoration: none;
            font-weight: 500;
            width: 200px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            background-color: #1976D2;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: white;
            text-decoration: none;
        }
        
        .btn-outline {
            background-color: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }
        
        .btn-outline:hover {
            background-color: rgba(30, 136, 229, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .welcome-image {
            max-width: 250px;
            margin-bottom: 30px;
        }
        
        .button-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 30px;
        }
        
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
            color: #666;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }
        
        .divider::before {
            margin-right: 10px;
        }
        
        .divider::after {
            margin-left: 10px;
        }
        
        .feature-list {
            display: flex;
            justify-content: center;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        
        .feature-item {
            margin: 0 20px;
            text-align: center;
            color: #666;
        }
        
        .feature-item i {
            color: var(--primary-color);
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px 0;
            color: #666;
        }
        
        .bubble {
            position: absolute;
            border-radius: 50%;
            background-color: rgba(30, 136, 229, 0.1);
            z-index: -1;
        }
        
        .bubble-1 {
            width: 100px;
            height: 100px;
            top: 20%;
            right: 10%;
        }
        
        .bubble-2 {
            width: 60px;
            height: 60px;
            top: 60%;
            right: 5%;
        }
        
        .bubble-3 {
            width: 150px;
            height: 150px;
            bottom: 10%;
            left: 10%;
        }
    </style>
</head>
<body>
    <!-- Decorative bubbles -->
    <div class="bubble bubble-1"></div>
    <div class="bubble bubble-2"></div>
    <div class="bubble bubble-3"></div>
    
    <div class="container">
        <div class="welcome-card">
            <div class="logo">
                <h1>DNA Laundry</h1>
            </div>

            <div class="button-group">
                <a href="registration.php" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Register Now
                </a>
                
                <div class="divider">or</div>
                
                <a href="login.php" class="btn btn-outline">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </div>
        </div>
        
        <div class="feature-list">
            <div class="feature-item">
                <i class="fas fa-tshirt"></i>
                <p>Quality Cleaning</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-truck"></i>
                <p>Fast Delivery</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-leaf"></i>
                <p>Eco-Friendly</p>
            </div>
        </div>
        
        <footer>
            &copy; <?php echo date("Y"); ?> DNA Laundry Service. All rights reserved.
        </footer>
    </div>
</body>
</html>