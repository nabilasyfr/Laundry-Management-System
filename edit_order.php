<?php
session_start();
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
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil ID pesanan dari URL
$orderId = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil detail pesanan untuk pengguna yang sedang login
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
$stmt->bind_param("ii", $orderId, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    echo "Pesanan tidak ditemukan atau akses ditolak.";
    exit();
}

$message = '';
$error = '';

// Perbarui pesanan jika formulir disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Dapatkan nilai original dari database
    $originalAddress = $order['address'];
    $originalServiceName = $order['service_name'];
    $originalWeight = $order['weight'];
    
    // Dapatkan nilai baru dari form
    $newAddress = $_POST['address'];
    $newServiceName = $_POST['service_name'];
    $newWeight = $_POST['weight'];
    
    // Cek apakah ada perubahan
    $changes = array();
    $params = array();
    $types = '';
    
    if ($newAddress !== $originalAddress) {
        $changes[] = "address = ?";
        $params[] = $newAddress;
        $types .= 's';
    }
    
    if ($newServiceName !== $originalServiceName) {
        $changes[] = "service_name = ?";
        $params[] = $newServiceName;
        $types .= 's';
    }
    
    if ($newWeight != $originalWeight) {
        $changes[] = "weight = ?";
        $params[] = $newWeight;
        $types .= 'd'; // Using 'd' for double/float
    }
    
    // Hanya lakukan update jika ada perubahan
    if (!empty($changes)) {
        $changes[] = "updated_at = NOW()";
        
        $updateSql = "UPDATE orders SET " . implode(", ", $changes) . " WHERE order_id = ?";
        $stmt = $conn->prepare($updateSql);
        
        // Tambahkan order_id ke array parameter
        $params[] = $orderId;
        $types .= 'i';
        
        // Dynamic binding
        $bindParams = array($stmt, $types);
        foreach ($params as $key => $value) {
            $bindParams[] = &$params[$key];
        }
        call_user_func_array('mysqli_stmt_bind_param', $bindParams);
        
        if ($stmt->execute()) {
            $message = "Pesanan berhasil diperbarui";
            // Redirect setelah 2 detik
            header("refresh:2;url=my_orders.php");
        } else {
            $error = "Gagal memperbarui pesanan: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Tidak ada perubahan yang dilakukan";
        // Redirect setelah 2 detik
        header("refresh:2;url=my_orders.php");
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan - DNA Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
        
        .page-header {
            background-color: var(--secondary-color);
            padding: 40px 0;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 30px;
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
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
                    <li class="nav-item"><a class="nav-link" href="my_orders.php">My Orders</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Edit Pesanan</h1>
            <p class="page-subtitle">Perbarui detail pesanan Anda</p>
        </div>
    </section>

    <div class="container mb-5">
        <?php if (!empty($message)): ?>
        <div class="alert alert-success" role="alert">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <div class="form-container">
            <form method="POST">
                <div class="mb-3">
                    <label for="service_name" class="form-label">Layanan</label>
                    <input type="text" name="service_name" id="service_name" class="form-control" value="<?php echo htmlspecialchars($order['service_name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="weight" class="form-label">Berat (kg)</label>
                    <input type="number" name="weight" id="weight" class="form-control" value="<?php echo htmlspecialchars($order['weight']); ?>" step="0.01" required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Alamat Pengantaran</label>
                    <textarea name="address" id="address" class="form-control" rows="3" required><?php echo htmlspecialchars($order['address']); ?></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="my_orders.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer bg-light mt-5 py-3">
        <div class="container text-center">
            <p>&copy; 2025 DNA Laundry Service. All rights reserved.</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>