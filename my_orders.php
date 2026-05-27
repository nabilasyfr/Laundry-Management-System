<?php
// Koneksi ke database
$db_host = 'localhost';
$db_user = 'root';  // ganti dengan username database Anda
$db_pass = '';      // ganti dengan password database Anda
$db_name = 'dna_loundry';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

session_start();
// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    // Redirect ke halaman login
    header("Location: login.php?redirect=my_orders.php");
    exit;
}

$userId = $_SESSION['user_id'];
$userMessage = '';
$errorMessage = '';

// Proses penghapusan pesanan (Cancel Order)
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['id'])) {
    $orderId = $_GET['id'];
    
    // Periksa apakah pesanan milik user ini
    $check_sql = "SELECT * FROM orders WHERE order_id = ? AND user_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("si", $orderId, $userId);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        $order = $result->fetch_assoc();
        
        // Hanya pesanan dengan status 'pending' atau 'processing' yang dapat dibatalkan
        if ($order['status'] == 'pending' || $order['status'] == 'processing') {
            // Update status pesanan menjadi 'cancelled'
            $update_sql = "UPDATE orders SET status = 'pending' WHERE order_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("s", $orderId);
            
            if ($update_stmt->execute()) {
                $userMessage = "Pesanan berhasil dibatalkan.";
            } else {
                $errorMessage = "Gagal membatalkan pesanan: " . $conn->error;
            }
            $update_stmt->close();
        } else {
            $errorMessage = "Hanya pesanan dengan status 'pending' atau 'processing' yang dapat dibatalkan.";
        }
    } else {
        $errorMessage = "Pesanan tidak ditemukan atau Anda tidak memiliki akses.";
    }
    $check_stmt->close();
}

// Ambil semua pesanan milik user
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$orders = [];

while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - DNA Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1e88e5;
            --secondary-color: #e3f2fd;
            --text-dark: #333;
            --text-light: #666;
            --white: #fff;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        .navbar {
            background-color: var(--white);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 15px 0;
        }
        
        .navbar-brand {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 24px;
        }
        
        .navbar-nav .nav-link {
            color: var(--text-dark);
            font-weight: 500;
            margin: 0 10px;
        }

        .page-header {
            background-color: var(--secondary-color);
            padding: 60px 0;
            text-align: center;
        }

        .orders-section {
            padding: 80px 0;
        }
        
        .order-table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }
        
        .order-table th, .order-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .order-table th {
            background-color: #f8f9fa;
        }

        .order-actions {
            display: flex;
            gap: 10px;
        }

        .btn-cancel {
            background-color: #f44336;
            color: white;
        }

        .btn-cancel:hover {
            background-color: #d32f2f;
        }

        .btn-edit {
            background-color: #0288d1;
            color: white;
        }

        .btn-edit:hover {
            background-color: #0277bd;
        }

        .alert {
            margin-bottom: 30px;
        }

    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">DNA Laundry</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-4">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="pricing.php">Pricing</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <h1 class="page-title">My Orders</h1>
            <p class="page-subtitle">Manage your laundry orders</p>
        </div>
    </section>

    <section class="orders-section">
        <div class="container">
            <?php if (!empty($userMessage)): ?>
            <div class="alert alert-success" role="alert">
                <?php echo $userMessage; ?>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $errorMessage; ?>
            </div>
            <?php endif; ?>

            <table class="order-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Service</th>
                        <th>Weight</th>
                        <th>Pickup</th>
                        <th>Delivery</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo $order['order_id']; ?></td>
                        <td><?php echo $order['service_name']; ?></td>
                        <td><?php echo $order['weight']; ?> kg</td>
                        <td><?php echo date('d M Y', strtotime($order['pickup_date'])); ?></td>
                        <td><?php echo date('d M Y', strtotime($order['delivery_date'])); ?></td>
                        <td>Rp <?php echo number_format($order['price'], 0, ',', '.'); ?></td>
                        <td class="order-actions">
                            <!-- Edit Order Button -->
                            <a href="edit_order.php?id=<?php echo $order['order_id']; ?>" class="btn btn-edit">Edit</a>
                            
                            <!-- Cancel Order Button -->
                            <a href="my_orders.php?action=cancel&id=<?php echo $order['order_id']; ?>" class="btn btn-cancel" 
                               onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">Cancel</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if (empty($orders)): ?>
            <div class="empty-orders">
                <p>No orders found.</p>
                <a href="services.php" class="btn btn-primary">Start New Order</a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 DNA Laundry Service. All rights reserved.</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>