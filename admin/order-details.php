<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = getOrder($orderId);

if (!$order) {
    header('Location: orders.php');
    exit;
}

$product = getProduct($order['product_id']);
$pageTitle = "Order Details #" . $order['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
    <style>
        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-top: 24px;
        }
        .detail-item {
            margin-bottom: 16px;
        }
        .detail-label {
            font-weight: 600;
            color: var(--gray-500);
            font-size: 13px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .detail-value {
            color: var(--gray-800);
            font-size: 16px;
        }
        .product-preview {
            display: flex;
            gap: 16px;
            align-items: center;
        }
        .product-preview img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .proof-img {
            max-width: 100%;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <a href="orders.php" class="btn btn-secondary" style="padding: 8px 12px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                    </a>
                    <h1 class="page-title">Order #<?php echo $order['id']; ?></h1>
                </div>
                <div class="header-actions">
                    <span class="badge badge-<?php echo $order['status']; ?>" style="font-size: 14px; padding: 8px 16px;">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>
            </div>

            <div class="details-grid">
                <!-- Customer Information -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Customer Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="detail-item">
                            <div class="detail-label">Full Name</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Email Address</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['customer_email']); ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">WhatsApp Number</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Date Placed</div>
                            <div class="detail-value"><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Delivery Address</h2>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($order['address']) || !empty($order['city']) || !empty($order['postcode'])): ?>
                        <div class="detail-item">
                            <div class="detail-label">Street Address</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['address'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">City</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['city'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Postcode</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['postcode'] ?? 'N/A'); ?></div>
                        </div>
                        <?php else: ?>
                        <p style="color: var(--gray-400); font-style: italic;">No address provided for this order.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Product Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="product-preview">
                            <?php if ($product && !empty($product['image'])): ?>
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="">
                            <?php endif; ?>
                            <div>
                                <div class="detail-value"><?php echo htmlspecialchars($product['name'] ?? 'Product Deleted'); ?></div>
                                <div class="detail-label">Quantity: <?php echo $order['quantity']; ?></div>
                                <?php if (!empty($order['color'])): ?>
                                <div class="detail-label" style="margin-top: 4px;">Colour: <span style="text-transform: capitalize;"><?php echo htmlspecialchars($order['color']); ?></span></div>
                                <?php endif; ?>
                                <?php if (!empty($order['size'])): ?>
                                <div class="detail-label" style="margin-top: 4px;">Size: <?php echo htmlspecialchars($order['size']); ?></div>
                                <?php endif; ?>
                                <div class="detail-value" style="color: var(--primary); font-weight: 700; margin-top: 4px;">
                                    £<?php echo number_format($order['total_price'] / 100, 2); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Payment Details</h2>
                    </div>
                    <div class="card-body">
                        <div class="detail-item">
                            <div class="detail-label">Payment Method</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></div>
                        </div>
                        <?php if (!empty($order['payment_proof'])): ?>
                        <div class="detail-item">
                            <div class="detail-label">Payment Proof</div>
                            <a href="<?php echo htmlspecialchars($order['payment_proof']); ?>" target="_blank">
                                <?php 
                                $ext = strtolower(pathinfo($order['payment_proof'], PATHINFO_EXTENSION));
                                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): 
                                ?>
                                    <img src="<?php echo htmlspecialchars($order['payment_proof']); ?>" class="proof-img" alt="Payment Proof">
                                <?php else: ?>
                                    View Document (<?php echo strtoupper($ext); ?>)
                                <?php endif; ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
