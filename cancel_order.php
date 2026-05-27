<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dna_loundry";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ambil ID pesanan dari parameter URL
$orderId = $_GET['id'];

// Hapus pesanan dari database
$deleteSql = "DELETE FROM orders WHERE order_id = ? AND user_id = ?";
$stmt = $conn->prepare($deleteSql);
$stmt->bind_param("ii", $orderId, $_SESSION['user_id']);
$stmt->execute();
$stmt->close();

// Redirect ke halaman riwayat pesanan setelah penghapusan
header("Location: my_orders.php");
exit();

$conn->close();
?>
