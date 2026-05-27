<?php
session_start();
// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    // Jika belum login, redirect ke halaman login
    header("Location: login.php");
    exit();
}

// Check if order_id is provided or if order data is in session
if (!isset($_GET['order_id']) && !isset($_SESSION['order_data'])) {
    header("Location: index.php");
    exit();
}

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : $_SESSION['order_data']['order_id'];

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

// Get order details
$orderDetails = [];
$orderItems = [];
$error = false;

// If order data is not in session, fetch from database
if (!isset($_SESSION['order_data'])) {
    // Query to get order details
    $stmt = $conn->prepare("
        SELECT o.*, u.fullname, u.email 
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE o.id = ? AND o.user_id = ?
    ");
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $orderDetails = $result->fetch_assoc();
        
        // Query to get order items
        $stmt = $conn->prepare("
            SELECT oi.*, s.name as service_name, s.description 
            FROM order_items oi
            JOIN services s ON oi.service_id = s.id
            WHERE oi.order_id = ?
        ");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $orderItems[] = $row;
        }
        
        // Store in session for confirmation page
        $_SESSION['order_data'] = [
            'order_id' => $orderDetails['id'],
            'service_name' => $orderItems[0]['service_name'],
            'quantity' => $orderItems[0]['quantity'],
            'price' => $orderItems[0]['price'],
            'total_amount' => $orderDetails['total_amount'],
            'pickup_datetime' => $orderDetails['pickup_date'],
            'address' => $orderDetails['delivery_address'],
            'phone' => $orderDetails['phone']
        ];
    } else {
        // Order not found or doesn't belong to this user
        $error = true;
    }
} else {
    // Use data from session
    $orderDetails = [
        'id' => $_SESSION['order_data']['order_id'],
        'total_amount' => $_SESSION['order_data']['total_amount'],
        'pickup_date' => $_SESSION['order_data']['pickup_datetime'],
        'delivery_address' => $_SESSION['order_data']['address'],
        'phone' => $_SESSION['order_data']['phone'],
        'fullname' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email']
    ];
    
    $orderItems[] = [
        'service_name' => $_SESSION['order_data']['service_name'],
        'quantity' => $_SESSION['order_data']['quantity'],
        'price' => $_SESSION['order_data']['price']
    ];
}

// Process payment form submission
$successMessage = '';
$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : '';
    
    if (empty($payment_method)) {
        $errorMessage = "Please select a payment method";
    } else {
        // Update order status to paid
        $stmt = $conn->prepare("UPDATE orders SET status = 'paid', payment_method = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("sii", $payment_method, $order_id, $_SESSION['user_id']);
        if ($stmt->execute()) {
            // Store payment method in session
            $_SESSION['order_data']['payment_method'] = $payment_method;
            
            // Redirect to confirmation page
            header("Location: order_confirmation.php?order_id=" . $order_id);
            exit();
        } else {
            $errorMessage = "Error processing payment: " . $conn->error;
        }
    }
}

$conn->close();

// Generate invoice number
$invoice_number = "INV-" . date('Ymd') . "-" . str_pad($order_id, 4, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - DNA Laundry</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1e88e5;
            --secondary-color: #e3f2fd;
            --accent-color: #ff80ab;
            --text-dark: #333;
            --text-light: #666;
            --white: #fff;
            --success: #4CAF50;
            --danger: #F44336;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            background-color: #f8f9fa;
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
        
        .page-header {
            background-color: var(--secondary-color);
            padding: 60px 0;
            position: relative;
            text-align: center;
            margin-bottom: 40px;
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
        
        /* Payment section */
        .payment-section {
            padding: 40px 0 80px;
        }
        
        .payment-card {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .payment-card h3 {
            color: var(--primary-color);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 25px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }
        
        /* Order summary */
        .order-summary {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #ddd;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            font-weight: 600;
            font-size: 18px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 2px solid #ddd;
        }
        
        /* Payment methods */
        .payment-method {
            margin-top: 30px;
        }
        
        .payment-option {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .payment-option:hover {
            border-color: var(--primary-color);
            background-color: #f8f9fa;
        }
        
        .payment-option.selected {
            border-color: var(--primary-color);
            background-color: var(--secondary-color);
        }
        
        .payment-icon {
            font-size: 24px;
            color: var(--primary-color);
            margin-right: 10px;
        }
        
        .payment-details {
            display: none;
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        
        .payment-option.selected .payment-details {
            display: block;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 6px;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .btn-primary:hover {
            background-color: #1565c0;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 12px 25px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        /* Invoice styles */
        .invoice-card {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        
        .invoice-logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .invoice-number {
            font-weight: 600;
        }
        
        .invoice-date {
            color: var(--text-light);
        }
        
        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        
        .invoice-to, .invoice-info {
            flex: 1;
        }
        
        .invoice-to h5, .invoice-info h5 {
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--primary-color);
        }
        
        .invoice-items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .invoice-items th {
            background-color: var(--secondary-color);
            color: var(--primary-color);
            font-weight: 600;
            text-align: left;
            padding: 12px;
        }
        
        .invoice-items td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        
        .invoice-items .text-end {
            text-align: right;
        }
        
        .invoice-total {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }
        
        .invoice-total-table {
            width: 300px;
        }
        
        .invoice-total-table td {
            padding: 8px 0;
        }
        
        .invoice-total-table .total-row {
            font-weight: 700;
            font-size: 18px;
            border-top: 2px solid #ddd;
            padding-top: 12px;
        }
        
        .invoice-note {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-style: italic;
            color: var(--text-light);
        }
        
        .invoice-actions {
            margin-top: 30px;
            text-align: center;
        }
        
        /* Progress steps */
        .checkout-progress {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }
        
        .checkout-progress::before {
            content: '';
            position: absolute;
            top: 24px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: #ddd;
            z-index: 0;
        }
        
        .progress-step {
            position: relative;
            z-index: 1;
            text-align: center;
            width: 33.333%;
        }
        
        .step-icon {
            width: 50px;
            height: 50px;
            background-color: #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            color: white;
            font-size: 20px;
        }
        
        .progress-step.active .step-icon {
            background-color: var(--primary-color);
        }
        
        .progress-step.active .step-text {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .progress-step.completed .step-icon {
            background-color: var(--success);
        }
        
        /* Alert styles */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background-color: rgba(76, 175, 80, 0.1);
            border: 1px solid rgba(76, 175, 80, 0.2);
            color: var(--success);
        }
        
        .alert-danger {
            background-color: rgba(244, 67, 54, 0.1);
            border: 1px solid rgba(244, 67, 54, 0.2);
            color: var(--danger);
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
        
        @media print {
            .no-print {
                display: none;
            }
            body {
                background-color: white;
            }
            .invoice-card {
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light no-print">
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
                        <a class="nav-link" href="order.php">Order</a>
                    </li>
                </ul>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['user_name']; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="my_orders.php"><i class="fas fa-list me-2"></i> My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header no-print">
        <div class="container">
            <h1 class="page-title">Payment</h1>
            <p class="page-subtitle">Complete your payment to confirm your order</p>
        </div>
    </section>

    <!-- Checkout Progress -->
    <div class="container no-print">
        <div class="checkout-progress">
            <div class="progress-step completed">
                <div class="step-icon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="step-text">Order</div>
            </div>
            <div class="progress-step active">
                <div class="step-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="step-text">Payment</div>
            </div>
            <div class="progress-step">
                <div class="step-icon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="step-text">Confirmation</div>
            </div>
        </div>
    </div>

    <!-- Payment Section -->
    <section class="payment-section">
        <div class="container">
            <?php if($error): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> Order not found or access denied.
                </div>
                <div class="text-center mb-5">
                    <a href="order.php" class="btn btn-primary">Place a New Order</a>
                </div>
            <?php else: ?>
                <?php if(!empty($errorMessage)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $errorMessage; ?>
                    </div>
                <?php endif; ?>
                
                <?php if(!empty($successMessage)): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?php echo $successMessage; ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <!-- Invoice -->
                    <div class="col-lg-7">
                        <div class="invoice-card" id="invoice">
                            <div class="invoice-header">
                                <div class="invoice-logo">
                                    DNA Laundry
                                </div>
                                <div class="invoice-info text-end">
                                    <div class="invoice-number"><?php echo $invoice_number; ?></div>
                                    <div class="invoice-date">Date: <?php echo date('d/m/Y'); ?></div>
                                </div>
                            </div>
                            
                            <div class="invoice-details">
                                <div class="invoice-to">
                                    <h5>Invoice To:</h5>
                                    <div><?php echo htmlspecialchars($orderDetails['fullname']); ?></div>
                                    <div><?php echo htmlspecialchars($orderDetails['email']); ?></div>
                                    <div><?php echo htmlspecialchars($orderDetails['phone']); ?></div>
                                    <div><?php echo htmlspecialchars($orderDetails['delivery_address']); ?></div>
                                </div>
                                <div class="invoice-info">
                                    <h5>Order Info:</h5>
                                    <div><strong>Order ID:</strong> #<?php echo $orderDetails['id']; ?></div>
                                    <div><strong>Order Date:</strong> <?php echo date('d/m/Y', strtotime($orderDetails['pickup_date'])); ?></div>
                                    <div><strong>Pickup Date:</strong> <?php echo date('d/m/Y', strtotime($orderDetails['pickup_date'])); ?></div>
                                    <div><strong>Pickup Time:</strong> <?php echo date('g:i A', strtotime($orderDetails['pickup_date'])); ?></div>
                                </div>
                            </div>
                            
                            <table class="invoice-items">
                                <thead>
                                    <tr>
                                        <th>Service</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($orderItems as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['service_name']); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                        <td class="text-end">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            
                            <div class="invoice-total">
                                <table class="invoice-total-table">
                                    <tr>
                                        <td>Subtotal:</td>
                                        <td class="text-end">Rp <?php echo number_format($orderDetails['total_amount'], 0, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Tax (0%):</td>
                                        <td class="text-end">Rp 0</td>
                                    </tr>
                                    <tr class="total-row">
                                        <td>Total:</td>
                                        <td class="text-end">Rp <?php echo number_format($orderDetails['total_amount'], 0, ',', '.'); ?></td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="invoice-note">
                                <p>Thank you for choosing DNA Laundry. We appreciate your business!</p>
                                <p>Payment is due upon pickup or delivery of your laundry.</p>
                            </div>
                            
                            <div class="invoice-actions no-print mt-4">
                                <button onclick="window.print()" class="btn btn-outline-primary">
                                    <i class="fas fa-print me-2"></i> Print Invoice
                                </button>
                                <button onclick="downloadInvoice()" class="btn btn-outline-primary">
                                    <i class="fas fa-download me-2"></i> Download Invoice
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Methods -->
                    <div class="col-lg-5 no-print">
                        <div class="payment-card">
                            <h3><i class="fas fa-credit-card me-2"></i> Payment Method</h3>
                            
                            <div class="order-summary mb-4">
                                <h5 class="mb-3">Order Summary</h5>
                                <div class="summary-item">
                                    <span>Order ID:</span>
                                    <span>#<?php echo $orderDetails['id']; ?></span>
                                </div>
                                <div class="summary-item">
                                    <span>Pickup Date:</span>
                                    <span><?php echo date('d/m/Y', strtotime($orderDetails['pickup_date'])); ?></span>
                                </div>
                                <div class="summary-item">
                                    <span>Pickup Time:</span>
                                    <span><?php echo date('g:i A', strtotime($orderDetails['pickup_date'])); ?></span>
                                </div>
                                <div class="summary-total">
                                    <span>Total:</span>
                                    <span>Rp <?php echo number_format($orderDetails['total_amount'], 0, ',', '.'); ?></span>
                                </div>
                            </div>
                            
                            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?order_id=" . $order_id); ?>" id="paymentForm">
                                <div class="payment-method">
                                    <h5 class="mb-3">Select Payment Method</h5>
                                    
                                    <div class="payment-option" data-method="cash">
                                        <div class="d-flex align-items-center">
                                            <input type="radio" name="payment_method" id="cash" value="cash" class="me-2">
                                            <label for="cash" class="mb-0 w-100">
                                                <i class="fas fa-money-bill-wave payment-icon"></i>
                                                Cash on Delivery
                                            </label>
                                        </div>
                                        <div class="payment-details">
                                            <p>Pay with cash when your laundry is delivered.</p>
                                            <p class="mb-0 text-success"><i class="fas fa-info-circle me-1"></i> No additional fees.</p>
                                        </div>
                                    </div>
                                    
                                    <div class="payment-option" data-method="bank_transfer">
                                        <div class="d-flex align-items-center">
                                            <input type="radio" name="payment_method" id="bank_transfer" value="bank_transfer" class="me-2">
                                            <label for="bank_transfer" class="mb-0 w-100">
                                                <i class="fas fa-university payment-icon"></i>
                                                Bank Transfer
                                            </label>
                                        </div>
                                        <div class="payment-details">
                                            <p>Transfer the amount to our bank account:</p>
                                            <p><strong>Bank:</strong> BCA</p>
                                            <p><strong>Account Number:</strong> 1234567890</p>
                                            <p><strong>Account Name:</strong> DNA Laundry</p>
                                            <p class="mb-0 text-info"><i class="fas fa-info-circle me-1"></i> Please include your Order ID (#<?php echo $order_id; ?>) in the transfer description.</p>
                                        </div>
                                    </div>
                                    
                                    <div class="payment-option" data-method="credit_card">
                                        <div class="d-flex align-items-center">
                                            <input type="radio" name="payment_method" id="credit_card" value="credit_card" class="me-2">
                                            <label for="credit_card" class="mb-0 w-100">
                                                <i class="fas fa-credit-card payment-icon"></i>
                                                Credit/Debit Card
                                            </label>
                                        </div>
                                        <div class="payment-details">
                                            <div class="mb-3">
                                                <label for="card_number" class="form-label">Card Number</label>
                                                <input type="text" class="form-control" id="card_number" placeholder="1234 5678 9012 3456">
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-6">
                                                    <label for="expiry_date" class="form-label">Expiry Date</label>
                                                    <input type="text" class="form-control" id="expiry_date" placeholder="MM/YY">
                                                </div>
                                                <div class="col-6">
                                                    <label for="cvv" class="form-label">CVV</label>
                                                    <input type="text" class="form-control" id="cvv" placeholder="123">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="card_name" class="form-label">Name on Card</label>
                                                <input type="text" class="form-control" id="card_name" placeholder="John Doe">
                                            </div>
                                            <p class="text-info"><i class="fas fa-info-circle me-1"></i> Your card details are secure. We use encryption to protect your information.</p>
                                        </div>
                                    </div>
                                    
                                    <div class="payment-option" data-method="e_wallet">
                                        <div class="d-flex align-items-center">
                                            <input type="radio" name="payment_method" id="e_wallet" value="e_wallet" class="me-2">
                                            <label for="e_wallet" class="mb-0 w-100">
                                                <i class="fas fa-wallet payment-icon"></i>
                                                E-Wallet
                                            </label>
                                        </div>
                                        <div class="payment-details">
                                            <div class="mb-3">
                                                <label class="form-label">Select E-Wallet</label>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="wallet_type" id="gopay" value="gopay">
                                                    <label class="form-check-label" for="gopay">GoPay</label>
                                                </div>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="wallet_type" id="ovo" value="ovo">
                                                    <label class="form-check-label" for="ovo">OVO</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="wallet_type" id="dana" value="dana">
                                                    <label class="form-check-label" for="dana">DANA</label>
                                                </div>
                                            </div>
                                            <p class="text-info"><i class="fas fa-info-circle me-1"></i> You will be redirected to the selected e-wallet payment page.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-check mb-4 mt-3">
                                    <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                    <label class="form-check-label" for="agreeTerms">
                                        I agree to the payment terms and conditions
                                    </label>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-check me-2"></i> Complete Payment
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer no-print">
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
                        <a href="index.php">Home</a>
                        <a href="services.php">Services</a>
                        <a href="pricing.php">Pricing</a>
                        <a href="contact.php">Contact Us</a>
                        <a href="my_orders.php">My Orders</a>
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
                <p class="mb-0">&copy; <?php echo date('Y'); ?> DNA Laundry. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS & Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Payment method selection
            const paymentOptions = document.querySelectorAll('.payment-option');
            const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
            
            paymentOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const methodId = this.dataset.method;
                    const radio = document.getElementById(methodId);
                    radio.checked = true;
                    
                    // Update UI
                    paymentOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                });
            });
            
            paymentRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    paymentOptions.forEach(opt => opt.classList.remove('selected'));
                    if (this.checked) {
                        const option = document.querySelector(`.payment-option[data-method="${this.value}"]`);
                        option.classList.add('selected');
                    }
                });
            });
            
            // Form validation
            document.getElementById('paymentForm').addEventListener('submit', function(e) {
                const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
                if (!selectedMethod) {
                    e.preventDefault();
                    alert('Please select a payment method');
                    return false;
                }
                
                // Additional validation for credit card
                if (selectedMethod.value === 'credit_card') {
                    const cardNumber = document.getElementById('card_number').value;
                    const expiryDate = document.getElementById('expiry_date').value;
                    const cvv = document.getElementById('cvv').value;
                    const cardName = document.getElementById('card_name').value;
                    
                    if (!cardNumber || !expiryDate || !cvv || !cardName) {
                        e.preventDefault();
                        alert('Please complete all credit card details');
                        return false;
                    }
                }
                
                // Additional validation for e-wallet
                if (selectedMethod.value === 'e_wallet') {
                    const walletType = document.querySelector('input[name="wallet_type"]:checked');
                    if (!walletType) {
                        e.preventDefault();
                        alert('Please select an e-wallet type');
                        return false;
                    }
                }
                
                // Check terms agreement
                const agreeTerms = document.getElementById('agreeTerms');
                if (!agreeTerms.checked) {
                    e.preventDefault();
                    alert('Please agree to the payment terms and conditions');
                    return false;
                }
                
                return true;
            });
        });
        
        // Function to download invoice as PDF
        function downloadInvoice() {
            const element = document.getElementById('invoice');
            const options = {
                margin: 1,
                filename: '<?php echo $invoice_number; ?>.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            
            // Hide buttons before generating PDF
            const buttons = element.querySelector('.invoice-actions');
            buttons.style.display = 'none';
            
            // Generate PDF
            html2pdf().set(options).from(element).save().then(() => {
                // Show buttons again after PDF is generated
                buttons.style.display = 'block';
            });
        }
    </script>
</body>
</html>