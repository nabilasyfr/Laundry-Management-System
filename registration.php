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

// Check if database exists, if not create it
$sql_check_db = "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbname'";
$result_db = $conn->query($sql_check_db);
if ($result_db->num_rows == 0) {
    $sql_create_db = "CREATE DATABASE $dbname";
    if ($conn->query($sql_create_db) === FALSE) {
        die("Error creating database: " . $conn->error);
    }
    $conn->select_db($dbname);
}

// Create users table if not exists
$sql_create_table = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql_create_table) === FALSE) {
    die("Error creating table: " . $conn->error);
}

// Create user_profiles table if not exists
$sql_create_profile_table = "CREATE TABLE IF NOT EXISTS user_profiles (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql_create_profile_table) === FALSE) {
    die("Error creating profile table: " . $conn->error);
}

// Create upload directories if they don't exist
$upload_dir = "uploads";
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$profile_dir = "uploads/profiles";
if (!file_exists($profile_dir)) {
    mkdir($profile_dir, 0777, true);
}

$registrationSuccess = false;
$errors = [];

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($fullname)) {
        $errors[] = "Full name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    } else {
        // Check if email already exists
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors[] = "Email already exists. Please use a different email or login.";
        }
        $stmt->close();
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // If no errors, proceed with registration (CREATE operation)
    if (empty($errors)) {
        // Start transaction for better data integrity
        $conn->begin_transaction();
        
        try {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Prepare and bind - INSERT INTO users table
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->bind_param("sss", $fullname, $email, $hashed_password);
            
            // Execute the statement
            if (!$stmt->execute()) {
                throw new Exception("Error creating user account: " . $stmt->error);
            }
            
            // Get the new user ID
            $user_id = $stmt->insert_id;
            $stmt->close();
            
            // Create an empty profile for the user
            $stmt_profile = $conn->prepare("INSERT INTO user_profiles (user_id, created_at) VALUES (?, NOW())");
            $stmt_profile->bind_param("i", $user_id);
            if (!$stmt_profile->execute()) {
                throw new Exception("Error creating user profile: " . $stmt_profile->error);
            }
            $stmt_profile->close();
            
            // Create user folder for uploads
            $user_dir = "uploads/user_" . $user_id;
            if (!file_exists($user_dir)) {
                if (!mkdir($user_dir, 0777, true)) {
                    throw new Exception("Failed to create user directory");
                }
            }
            
            // Create user profile image folder
            $profile_img_dir = $user_dir . "/profile_images";
            if (!file_exists($profile_img_dir)) {
                if (!mkdir($profile_img_dir, 0777, true)) {
                    throw new Exception("Failed to create profile image directory");
                }
            }
            
            // Create user documents folder
            $docs_dir = $user_dir . "/documents";
            if (!file_exists($docs_dir)) {
                if (!mkdir($docs_dir, 0777, true)) {
                    throw new Exception("Failed to create documents directory");
                }
            }
            
            // If everything successful, commit the transaction
            $conn->commit();
            $registrationSuccess = true;
            
            // Log the successful registration
            $log_file = "logs/registrations.log";
            if (!file_exists("logs")) {
                mkdir("logs", 0777, true);
            }
            $log_message = date("Y-m-d H:i:s") . " - New user registered: ID=$user_id, Email=$email\n";
            file_put_contents($log_file, $log_message, FILE_APPEND);
            
            // Automatically redirect to login page after 3 seconds
            header("refresh:3;url=login.php?registered=true");
            
        } catch (Exception $e) {
            // If any error occurs, roll back the transaction
            $conn->rollback();
            $errors[] = "Registration failed: " . $e->getMessage();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - DNA Laundry Service</title>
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
        
        .logo img {
            max-width: 200px;
        }
        
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin: 20px auto;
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
        
        /* Loading indicator */
        .loading {
            display: none;
            text-align: center;
            margin-top: 15px;
        }
        
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(0,0,0,0.1);
            border-radius: 50%;
            border-top-color: var(--primary-color);
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
            vertical-align: middle;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h2>DNA Laundry</h2>
        </div>
        
        <div class="card">
            <h1>Create an Account</h1>
            
            <?php if ($registrationSuccess): ?>
                <div class="alert alert-success">
                    Registration successful! You can now <a href="login.php">login</a> to your account.
                    You will be redirected to the login page in 3 seconds...
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form id="registerForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                    <small>Must be at least 6 characters</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                </div>
                
                <button type="submit" class="btn" id="submitBtn">Register</button>
                
                <div class="loading" id="loadingIndicator">
                    <div class="spinner"></div> Creating your account...
                </div>
                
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
                    Already have an account? <a href="login.php">Login here</a>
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
    
    <script>
        // Show loading indicator when form is submitted
        document.getElementById('registerForm').addEventListener('submit', function() {
            document.getElementById('submitBtn').style.display = 'none';
            document.getElementById('loadingIndicator').style.display = 'block';
        });
    </script>
</body>
</html>