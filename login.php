<?php
session_start();
// Redirect to homepage if already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dna_loundry";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$errors = [];
$loginSuccess = false;

// Check if user was redirected from registration
$fromRegistration = isset($_GET['registered']) ? true : false;

// Check for remember token
if (!$loggedIn && isset($_COOKIE['remember_user']) && isset($_COOKIE['remember_token'])) {
    $userId = $_COOKIE['remember_user'];
    $token = $_COOKIE['remember_token'];
    
    // Verify token
    $sql = "SELECT u.* FROM users u 
            INNER JOIN remember_tokens rt ON u.id = rt.user_id 
            WHERE u.id = ? AND rt.token = ? AND rt.expiry > NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $userId, $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // Auto-login the user
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['logged_in'] = true;
        
        // Redirect to homepage
        header("Location: index.php");
        exit();
    } else {
        // Invalid token, remove cookies
        setcookie("remember_user", "", time() - 3600, "/");
        setcookie("remember_token", "", time() - 3600, "/");
    }
    $stmt->close();
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']) ? true : false;
    
    // Validation
    if (empty($email)) {
        $errors[] = "Email is required";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    }
    
    // If no errors, proceed with login
    if (empty($errors)) {
        // Prepare SQL statement to prevent SQL injection
        $sql = "SELECT id, fullname, email, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                $loginSuccess = true;
                
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['fullname'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['logged_in'] = true;
                
                // If remember me is checked, set cookies
                if ($remember_me) {
                    $token = bin2hex(random_bytes(32)); // Generate a secure token
                    
                    // Store token in database
                    $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));
                    $tokenSql = "INSERT INTO remember_tokens (user_id, token, expiry) VALUES (?, ?, ?)";
                    $tokenStmt = $conn->prepare($tokenSql);
                    $tokenStmt->bind_param("iss", $user['id'], $token, $expiry);
                    $tokenStmt->execute();
                    $tokenStmt->close();
                    
                    // Set cookies
                    setcookie("remember_user", $user['id'], time() + (86400 * 30), "/"); // 30 days
                    setcookie("remember_token", $token, time() + (86400 * 30), "/"); // 30 days
                }
                
                // Redirect to homepage
                header("Location: index.php");
                exit();
            } else {
                $errors[] = "Invalid email or password";
            }
        } else {
            $errors[] = "Invalid email or password";
        }
        
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DNA Laundry Service</title>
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
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .logo {
            text-align: center;
            margin: 20px 0;
        }
        
        .logo h2 {
            color: var(--primary-color);
            font-weight: 700;
        }
        
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin: 40px auto;
            max-width: 500px;
        }
        
        h1 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.2);
        }
        
        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .form-check-input {
            margin-right: 8px;
        }
        
        .btn {
            display: inline-block;
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
            text-align: center;
        }
        
        .btn:hover {
            background-color: #1976D2;
        }
        
        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background-color: #FFEBEE;
            color: var(--danger-color);
            border: 1px solid #FFCDD2;
        }
        
        .alert-success {
            background-color: #E8F5E9;
            color: var(--success-color);
            border: 1px solid #C8E6C9;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mt-3 {
            margin-top: 15px;
        }
        
        .forgot-password {
            text-align: right;
            margin-bottom: 20px;
        }
        
        .forgot-password a {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .forgot-password a:hover {
            text-decoration: underline;
        }
        
        .separator {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 30px 0;
        }
        
        .separator::before,
        .separator::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }
        
        .separator::before {
            margin-right: 10px;
        }
        
        .separator::after {
            margin-left: 10px;
        }
        
        .social-login {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        
        .social-btn {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: center;
            margin: 0 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .social-btn:hover {
            background-color: #f5f5f5;
        }
        
        .social-btn i {
            margin-right: 5px;
        }
        
        .google {
            color: #DB4437;
        }
        
        .facebook {
            color: #4267B2;
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px 0;
            color: #666;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h2>DNA Laundry</h2>
        </div>
        
        <div class="card">
            <h1>Login to Your Account</h1>
            
            <?php if ($fromRegistration): ?>
                <div class="alert alert-success">
                    Your account has been successfully registered. Please login with your credentials.
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember_me" name="remember_me">
                    <label class="form-check-label" for="remember_me">Remember me</label>
                </div>
                
                <div class="forgot-password">
                    <a href="forgot_password.php">Forgot password?</a>
                </div>
                
                <button type="submit" class="btn">Login</button>
                
                <div class="separator">OR</div>
                
                <div class="social-login">
                    <div class="social-btn google">
                        <i class="fab fa-google"></i> Google
                    </div>
                    <div class="social-btn facebook">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    Don't have an account? <a href="registration.php">Register here</a>
                </div>
                
                <div class="text-center mt-3">
                    <a href="welcome.php" class="back-link">
                        <i class="fas fa-arrow-left"></i> Back to Welcome Page
                    </a>
                </div>
            </form>
        </div>
        
        <footer>
            &copy; <?php echo date("Y"); ?> DNA Laundry Service. All rights reserved.
        </footer>
    </div>
</body>
</html>