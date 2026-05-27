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
    // Redirect ke halaman login dengan parameter redirect
    header("Location: login.php?redirect=order.php" . (isset($_GET['service']) ? "?service=" . $_GET['service'] : ""));
    exit;
}

// Define service prices
$services = [
    'dry-cleaning' => [
        'name' => 'Dry Cleaning',
        'price' => 30000,
        'unit' => 'kg'
    ],
    'wash-fold' => [
        'name' => 'Wash & Fold',
        'price' => 15000,
        'unit' => 'kg'
    ],
    'ironing' => [
        'name' => 'Ironing',
        'price' => 8000,
        'unit' => 'kg'
    ],
    'stain-removal' => [
        'name' => 'Stain Removal',
        'price' => 20000,
        'unit' => 'kg'
    ]
];

// Get selected service from URL parameter
$selectedService = isset($_GET['service']) && array_key_exists($_GET['service'], $services) ? $_GET['service'] : '';
$selectedServiceData = $selectedService ? $services[$selectedService] : null;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and process the order
    $service = $_POST['service'];
    $weight = floatval($_POST['weight']);
    $pickupDate = $_POST['pickup_date'];
    $pickupTime = $_POST['pickup_time'];
    $deliveryDate = $_POST['delivery_date'];
    $deliveryTime = $_POST['delivery_time'];
    $address = $_POST['address'];
    $notes = $_POST['notes'];
    $userId = $_SESSION['user_id']; // ID user yang sedang login
    
    // Calculate total price
    $price = $services[$service]['price'] * $weight;
    
    // Generate order ID
    $orderId = 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8));
    
    // Menyimpan data ke database
    $sql = "INSERT INTO orders (order_id, user_id, service, service_name, weight, price, pickup_date, pickup_time, 
            delivery_date, delivery_time, address, notes, order_date, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'complate')";
            
    $stmt = $conn->prepare($sql);
    $serviceName = $services[$service]['name'];
    
    if ($stmt) {
        $stmt->bind_param("sissdsssssss", 
            $orderId, 
            $userId, 
            $service, 
            $serviceName, 
            $weight, 
            $price, 
            $pickupDate, 
            $pickupTime, 
            $deliveryDate, 
            $deliveryTime, 
            $address, 
            $notes
        );
        
        if ($stmt->execute()) {
            // Berhasil menyimpan ke database
            $_SESSION['order'] = [
                'service' => $service,
                'service_name' => $serviceName,
                'weight' => $weight,
                'price' => $price,
                'pickup_date' => $pickupDate,
                'pickup_time' => $pickupTime,
                'delivery_date' => $deliveryDate,
                'delivery_time' => $deliveryTime,
                'address' => $address,
                'notes' => $notes,
                'order_date' => date('Y-m-d H:i:s'),
                'order_id' => $orderId
            ];
            
            header("Location: my_orders.php");
            exit;
        } else {
            // Gagal menyimpan ke database
            $error = "Gagal menyimpan pesanan: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Error dalam persiapan query: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - DNA Laundry</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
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
        
        /* Header styles */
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
        
        .nav-link {
            color: var(--text-dark);
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-color);
        }
        
        /* Page Header */
        .page-header {
            background-color: var(--secondary-color);
            padding: 60px 0;
            position: relative;
            text-align: center;
        }
        
        .page-title {
            font-size: 36px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .page-subtitle {
            font-size: 18px;
            color: var(--text-light);
        }
        
        /* Order Form */
        .order-section {
            padding: 80px 0;
        }
        
        .order-form {
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 40px;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--text-dark);
        }
        
        .form-control, .form-select {
            padding: 12px;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
            margin-bottom: 20px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(30, 136, 229, 0.25);
        }
        
        .price-calculator {
            background-color: var(--secondary-color);
            border-radius: 8px;
            padding: 30px;
            position: sticky;
            top: 20px;
        }
        
        .price-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: var(--text-light);
        }
        
        .price-total {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            font-weight: 700;
            font-size: 18px;
            color: var(--text-dark);
        }
        
        .btn-submit {
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            padding: 12px 30px;
            border-radius: 4px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }
        
        .btn-submit:hover {
            background-color: #1565c0;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        /* Footer */
        .footer {
            background-color: #f8f9fa;
            padding: 30px 0;
            color: var(--text-light);
        }
        
        .footer-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .footer-links a {
            display: block;
            color: var(--text-light);
            margin-bottom: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .footer-social a {
            display: inline-flex;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: var(--white);
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .footer-social a:hover {
            background-color: #1565c0;
            transform: translateY(-2px);
        }
        
        .footer-bottom {
            padding-top: 20px;
            border-top: 1px solid #eee;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">DNA Laundry</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-4">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services.php">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pricing.php">Pricing</a>
                    </li>
                </ul>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['user_name']; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="my_orders.php"><i class="fas fa-list me-2"></i> My Orders</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Place Your Order</h1>
            <p class="page-subtitle">Fill in the details and we'll take care of the rest</p>
        </div>
    </section>

    <!-- Order Form Section -->
    <section class="order-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="order-form">
                        <form action="order.php" method="post" id="orderForm">
                            <div class="mb-4">
                                <label for="service" class="form-label">Select Service</label>
                                <select class="form-select" id="service" name="service" required>
                                    <option value="">Choose a service...</option>
                                    <?php foreach ($services as $code => $service): ?>
                                    <option value="<?php echo $code; ?>" data-price="<?php echo $service['price']; ?>" <?php echo ($selectedService === $code) ? 'selected' : ''; ?>>
                                        <?php echo $service['name']; ?> (Rp <?php echo number_format($service['price'], 0, ',', '.'); ?>/<?php echo $service['unit']; ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label for="weight" class="form-label">Estimated Weight (kg)</label>
                                <input type="number" class="form-control" id="weight" name="weight" min="1" max="20" value="1" required>
                                <small class="text-muted">Final weight will be confirmed after pickup</small>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="pickup_date" class="form-label">Pickup Date</label>
                                    <input type="date" class="form-control" id="pickup_date" name="pickup_date" required min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="pickup_time" class="form-label">Pickup Time</label>
                                    <select class="form-select" id="pickup_time" name="pickup_time" required>
                                        <option value="">Choose a time...</option>
                                        <option value="08:00 - 10:00">08:00 - 10:00</option>
                                        <option value="10:00 - 12:00">10:00 - 12:00</option>
                                        <option value="12:00 - 14:00">12:00 - 14:00</option>
                                        <option value="14:00 - 16:00">14:00 - 16:00</option>
                                        <option value="16:00 - 18:00">16:00 - 18:00</option>
                                        <option value="18:00 - 20:00">18:00 - 20:00</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="delivery_date" class="form-label">Delivery Date</label>
                                    <input type="date" class="form-control" id="delivery_date" name="delivery_date" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="delivery_time" class="form-label">Delivery Time</label>
                                    <select class="form-select" id="delivery_time" name="delivery_time" required>
                                        <option value="">Choose a time...</option>
                                        <option value="08:00 - 10:00">08:00 - 10:00</option>
                                        <option value="10:00 - 12:00">10:00 - 12:00</option>
                                        <option value="12:00 - 14:00">12:00 - 14:00</option>
                                        <option value="14:00 - 16:00">14:00 - 16:00</option>
                                        <option value="16:00 - 18:00">16:00 - 18:00</option>
                                        <option value="18:00 - 20:00">18:00 - 20:00</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="address" class="form-label">Pickup & Delivery Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label for="notes" class="form-label">Special Instructions (Optional)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Any special instructions or preferences?"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="price-calculator">
                        <h3 class="mb-4">Order Summary</h3>
                        
                        <div class="price-item">
                            <span>Service:</span>
                            <span id="summaryService"><?php echo $selectedServiceData ? $selectedServiceData['name'] : 'Not selected'; ?></span>
                        </div>
                        
                        <div class="price-item">
                            <span>Price per kg:</span>
                            <span id="summaryPricePerKg"><?php echo $selectedServiceData ? 'Rp ' . number_format($selectedServiceData['price'], 0, ',', '.') : '-'; ?></span>
                        </div>
                        
                        <div class="price-item">
                            <span>Estimated Weight:</span>
                            <span id="summaryWeight">1 kg</span>
                        </div>
                        
                        <div class="price-total">
                            <span>Total:</span>
                            <span id="summaryTotal"><?php echo $selectedServiceData ? 'Rp ' . number_format($selectedServiceData['price'], 0, ',', '.') : '-'; ?></span>
                        </div>
                        
                        <button type="submit" form="orderForm" class="btn btn-submit">
                            <i class="my_orders.php"></i> payment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h3 class="footer-title">DNA Laundry</h3>
                    <p>Providing quality laundry services since 2010. We take care of your clothes so you don't have to.</p>
                    <div class="footer-social mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h3 class="footer-title">Quick Links</h3>
                    <div class="footer-links">
                        <a href="about.php">About Us</a>
                        <a href="services.php">Services</a>
                        <a href="pricing.php">Pricing</a>
                        <a href="contact.php">Contact Us</a>
                        <a href="faq.php">FAQ</a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h3 class="footer-title">Contact Info</h3>
                    <p><i class="fas fa-map-marker-alt me-2"></i> 123 Laundry Street, City, Country</p>
                    <p><i class="fas fa-phone-alt me-2"></i> +123 456 7890</p>
                    <p><i class="fas fa-envelope me-2"></i> info@dnalaundry.com</p>
                    <p><i class="fas fa-clock me-2"></i> Mon-Sat: 8AM - 8PM</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> DNA Laundry Service. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS & Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Real-time price calculation
        document.addEventListener('DOMContentLoaded', function() {
            const serviceSelect = document.getElementById('service');
            const weightInput = document.getElementById('weight');
            const summaryService = document.getElementById('summaryService');
            const summaryPricePerKg = document.getElementById('summaryPricePerKg');
            const summaryWeight = document.getElementById('summaryWeight');
            const summaryTotal = document.getElementById('summaryTotal');
            
            // Set minimum date for pickup to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('pickup_date').min = today;
            
            // Set minimum date for delivery to tomorrow
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            document.getElementById('delivery_date').min = tomorrow.toISOString().split('T')[0];
            
            // Calculate price when service or weight changes
            function calculatePrice() {
                const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
                const weight = parseFloat(weightInput.value) || 0;
                
                if (selectedOption && selectedOption.value) {
                    const pricePerKg = parseFloat(selectedOption.dataset.price);
                    const total = pricePerKg * weight;
                    
                    summaryService.textContent = selectedOption.textContent.split(' (')[0];
                    summaryPricePerKg.textContent = 'Rp ' + pricePerKg.toLocaleString('id-ID');
                    summaryWeight.textContent = weight + ' kg';
                    summaryTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
                } else {
                    summaryService.textContent = 'Not selected';
                    summaryPricePerKg.textContent = '-';
                    summaryWeight.textContent = weight + ' kg';
                    summaryTotal.textContent = '-';
                }
            }
            
            // Initial calculation
            calculatePrice();
            
            // Update price when service changes
            serviceSelect.addEventListener('change', calculatePrice);
            
            // Update price when weight changes
            weightInput.addEventListener('input', calculatePrice);
            
            // Validate delivery date is after pickup date
            document.getElementById('pickup_date').addEventListener('change', function() {
                const pickupDate = new Date(this.value);
                pickupDate.setDate(pickupDate.getDate() + 1);
                const minDeliveryDate = pickupDate.toISOString().split('T')[0];
                document.getElementById('delivery_date').min = minDeliveryDate;
                
                // If current delivery date is less than new minimum, update it
                const deliveryDateInput = document.getElementById('delivery_date');
                if (deliveryDateInput.value && deliveryDateInput.value < minDeliveryDate) {
                    deliveryDateInput.value = minDeliveryDate;
                }
            });
        });
    </script>
</body>
</html>