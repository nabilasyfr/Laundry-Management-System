<?php
session_start();
// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    // Jika belum login, berikan pesan error
    echo '<div class="text-center text-danger">
            <i class="fas fa-exclamation-circle fa-3x my-3"></i>
            <p>Access denied. Please login first.</p>
          </div>';
    exit;
}

// Cek apakah order_id ada
if (!isset($_GET['order_id'])) {
    echo '<div class="text-center text-danger">
            <i class="fas fa-exclamation-circle fa-3x my-3"></i>
            <p>Order ID is required.</p>
          </div>';
    exit;
}

$order_id = intval($_GET['order_id']);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dna_loundry";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo '<div class="text-center text-danger">
            <i class="fas fa-exclamation-circle fa-3x my-3"></i>
            <p>Database connection failed. Please try again later.</p>
          </div>';
    exit;
}

// Get order details
$stmt = $conn->prepare("
    SELECT o.*, u.fullname, u.email 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo '<div class="text-center text-danger">
            <i class="fas fa-exclamation-circle fa-3x my-3"></i>
            <p>Order not found or access denied.</p>
          </div>';
    $stmt->close();
    $conn->close();
    exit;
}

$orderDetails = $result->fetch_assoc();
$stmt->close();

// Get order items
$orderItems = [];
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
$stmt->close();
$conn->close();

// Generate invoice number
$invoice_number = "INV-" . date('Ymd', strtotime($orderDetails['created_at'])) . "-" . str_pad($order_id, 4, '0', STR_PAD_LEFT);
?>

<div id="invoice">
    <div class="invoice-header d-flex justify-content-between align-items-start mb-4">
        <div class="invoice-logo">
            DNA Laundry
        </div>
        <div class="text-end">
            <div class="fw-bold"><?php echo $invoice_number; ?></div>
            <div class="text-muted">Date: <?php echo date('d/m/Y', strtotime($orderDetails['created_at'])); ?></div>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <h6 class="fw-bold text-primary mb-3">Invoice To:</h6>
            <div><?php echo htmlspecialchars($orderDetails['fullname']); ?></div>
            <div><?php echo htmlspecialchars($orderDetails['email']); ?></div>
            <div><?php echo htmlspecialchars($orderDetails['phone']); ?></div>
            <div><?php echo htmlspecialchars($orderDetails['delivery_address']); ?></div>
        </div>
        <div class="col-md-6 text-md-end">
            <h6 class="fw-bold text-primary mb-3">Order Details:</h6>
            <div><strong>Order ID:</strong> #<?php echo $orderDetails['id']; ?></div>
            <div><strong>Order Date:</strong> <?php echo date('d/m/Y', strtotime($orderDetails['created_at'])); ?></div>
            <div><strong>Pickup Date:</strong> <?php echo date('d/m/Y', strtotime($orderDetails['pickup_date'])); ?></div>
            <div><strong>Pickup Time:</strong> <?php echo date('g:i A', strtotime($orderDetails['pickup_date'])); ?></div>
            <div><strong>Status:</strong> <span class="badge <?php echo $orderDetails['status'] == 'completed' ? 'bg-success' : ($orderDetails['status'] == 'cancelled' ? 'bg-danger' : 'bg-primary'); ?>"><?php echo ucfirst($orderDetails['status']); ?></span></div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Service</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-end">Unit Price</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orderItems as $item): ?>
                <tr>
                    <td>
                        <div class="fw-bold"><?php echo htmlspecialchars($item['service_name']); ?></div>
                        <div class="text-muted small"><?php echo htmlspecialchars(substr($item['description'], 0, 100) . '...'); ?></div>
                    </td>
                    <td class="text-center"><?php echo $item['quantity']; ?></td>
                    <td class="text-end">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                    <td class="text-end">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card border">
                <div class="card-body">
                    <h6 class="fw-bold text-primary mb-3">Payment Information:</h6>
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td>Payment Method:</td>
                            <td><?php echo $orderDetails['payment_method'] ? ucfirst(str_replace('_', ' ', $orderDetails['payment_method'])) : 'Not paid'; ?></td>
                        </tr>
                        <tr>
                            <td>Payment Status:</td>
                            <td>
                                <span class="badge <?php echo $orderDetails['status'] != 'pending' ? 'bg-success' : 'bg-warning'; ?>">
                                    <?php echo $orderDetails['status'] != 'pending' ? 'Paid' : 'Pending'; ?>
                                </span>
                            </td>
                        </tr>
                        <?php if($orderDetails['payment_method'] == 'bank_transfer'): ?>
                        <tr>
                            <td>Bank Account:</td>
                            <td>BCA - 1234567890 (DNA Laundry)</td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="bg-light p-3 rounded">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td>Subtotal:</td>
                        <td class="text-end">Rp <?php echo number_format($orderDetails['total_amount'], 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <td>Tax (0%):</td>
                        <td class="text-end">Rp 0</td>
                    </tr>
                    <tr>
                        <td>Shipping:</td>
                        <td class="text-end">Rp 0</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Total:</td>
                        <td class="text-end fw-bold">Rp <?php echo number_format($orderDetails['total_amount'], 0, ',', '.'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <?php if(!empty($orderDetails['notes'])): ?>
    <div class="mt-4">
        <h6 class="fw-bold text-primary mb-2">Notes:</h6>
        <p class="mb-0"><?php echo htmlspecialchars($orderDetails['notes']); ?></p>
    </div>
    <?php endif; ?>
    
    <div class="mt-4 pt-3 border-top">
        <div class="row">
            <div class="col-md-6">
                <p class="fw-bold mb-1">Thank you for your business!</p>
                <p class="text-muted small mb-0">If you have any questions about this invoice, please contact us.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="text-muted small mb-0">DNA Laundry<br>
                123 Laundry Street, City, Country<br>
                info@dnalaundry.com | +123 456 7890</p>
            </div>
        </div>
    </div>
</div>