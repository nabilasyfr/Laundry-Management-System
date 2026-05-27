<?php
// Memulai session
session_start();

// Koneksi database
$host = "localhost";
$username = "root"; // Ganti dengan username database Anda
$password = ""; // Ganti dengan password database Anda
$database = "dna_loundry"; // Ganti dengan nama database Anda

$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = "";
$error_message = "";

// Ambil data user
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);

// Cek apakah query berhasil dan data ditemukan
if ($result) {
    $user = mysqli_fetch_assoc($result);
    if (!$user) {
        // Jika data user tidak ditemukan
        $error_message = "Data pengguna tidak ditemukan.";
    }
} else {
    $error_message = "Error: " . mysqli_error($conn);
}

// Mengupdate profil jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $nomor_hp = mysqli_real_escape_string($conn, $_POST['nomor_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    // Validasi input
    $valid = true;
    
    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Format email tidak valid";
        $valid = false;
    }
    
    // Validasi nomor HP (hanya angka dan tanda + di awal)
    if (!preg_match("/^\+?[0-9]+$/", $nomor_hp)) {
        $error_message = "Format nomor HP tidak valid";
        $valid = false;
    }
    
    if ($valid) {
        // Update data
        $update_query = "UPDATE users SET 
                        nama = '$nama', 
                        email = '$email', 
                        nomor_hp = '$nomor_hp', 
                        alamat = '$alamat' 
                        WHERE id = $user_id";
        
        if (mysqli_query($conn, $update_query)) {
            $success_message = "Profil berhasil diperbarui!";
            
            // Refresh data user setelah update
            $result = mysqli_query($conn, $query);
            $user = mysqli_fetch_assoc($result);
        } else {
            $error_message = "Error: " . mysqli_error($conn);
        }
    }
}

// Menghapus profil jika tombol delete ditekan
if (isset($_POST['delete'])) {
    $delete_query = "DELETE FROM users WHERE id = $user_id";
    
    if (mysqli_query($conn, $delete_query)) {
        // Jika berhasil dihapus, logout dan arahkan ke halaman login
        session_destroy();
        header("Location: login.php");
        exit();
    } else {
        $error_message = "Gagal menghapus profil: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - DNA Laundry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .profile-container {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: 20px;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-header h1 {
            color: #0d6efd;
        }
        .btn-update {
            background-color: #0d6efd;
            border: none;
        }
        .btn-update:hover {
            background-color: #0b5ed7;
        }
        .btn-delete {
            background-color: #dc3545;
            border: none;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-container">
            <div class="profile-header">
                <h1>Profil Saya</h1>
                <p class="text-muted">DNA Laundry - Pengelolaan Informasi Pribadi</p>
            </div>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                    <div class="invalid-feedback">
                        Nama tidak boleh kosong
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email / Username</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    <div class="invalid-feedback">
                        Email tidak valid
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="nomor_hp" class="form-label">Nomor HP</label>
                    <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" value="<?php echo htmlspecialchars($user['nomor_hp']); ?>" required>
                    <div class="invalid-feedback">
                        Nomor HP tidak valid
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($user['alamat']); ?></textarea>
                    <div class="invalid-feedback">
                        Alamat tidak boleh kosong
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" name="update" class="btn btn-primary btn-update">Perbarui Profil</button>
                    <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
                    <!-- Tombol untuk menghapus profil -->
                    <button type="submit" name="delete" class="btn btn-danger btn-delete">Hapus Profil</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation script
        (function() {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
