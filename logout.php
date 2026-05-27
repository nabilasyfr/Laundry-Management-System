<?php
// Start the session
session_start();

// Database connection for clearing remember tokens
$servername = "localhost";
$username = "root";  
$password = "";
$dbname = "dna_loundry";

$conn = new mysqli($servername, $username, $password, $dbname);

// Clear remember token from database if it exists
if (isset($_COOKIE['remember_token']) && isset($_SESSION['user_id'])) {
    $sql = "DELETE FROM remember_tokens WHERE user_id = ? AND token = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("is", $_SESSION['user_id'], $_COOKIE['remember_token']);
        $stmt->execute();
        $stmt->close();
    }
}

$conn->close();

// Unset all session variables
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 42000, '/');
}

// Destroy the session
session_destroy();

// Remove remember me cookies if they exist
if (isset($_COOKIE['remember_user'])) {
    setcookie('remember_user', '', time() - 3600, '/');
}

if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Redirect to welcome page
header("Location: welcome.php");
exit();
?>