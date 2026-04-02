<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (validateCsrfToken($_POST['csrf_token'] ?? '')) {
        if (isset($_POST['status']) && isset($_POST['order_id'])) {
            $orderId = (int)$_POST['order_id'];
            $status = $_POST['status'];
            $allowedStatuses = ['pending', 'completed', 'cancelled'];
            if (in_array($status, $allowedStatuses) && updateOrderStatus($orderId, $status)) {
                $message = 'Order status updated successfully';
            }
        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['order_id'])) {
            $orderId = (int)$_POST['order_id'];
            if (deleteOrder($orderId)) {
                $message = 'Order deleted successfully';
            }
        }
    }
}

$orders = getOrdersWithProducts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Orders</h1>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <div class="card">
                <?php if (empty($orders)): ?>
                    <div class="card-body" style="text-align: center; padding: 60px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="color: var(--gray-400); margin-bottom: 16px;">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                        <h3 style="color: var(--gray-600); margin-bottom: 8px;">No orders yet</h3>
                        <p style="color: var(--gray-400);">Orders will appear here when customers place them.</p>
                    </div>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr data-testid="row-order-<?php echo $order['id']; ?>">
                                <td>#<?php echo $order['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong><br>
                                    <small style="color: var(--gray-500);"><?php echo htmlspecialchars($order['customer_email']); ?></small>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($order['product_name'] ?? 'N/A'); ?>
                                    <?php if (!empty($order['color'])): ?>
                                    <br><small style="color: var(--gray-500);">Colour: <?php echo htmlspecialchars(ucwords($order['color'])); ?></small>
                                    <?php endif; ?>
                                    <?php if (!empty($order['size'])): ?>
                                    <br><small style="color: var(--gray-500);">Size: <?php echo htmlspecialchars($order['size']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $order['quantity']; ?></td>
                                <td>£<?php echo number_format(($order['total_price'] ?? 0) / 100, 0); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?>
                                    <?php if (!empty($order['payment_proof'])): ?>
                                    <br><a href="<?php echo htmlspecialchars($order['payment_proof']); ?>" target="_blank" style="color:var(--primary); font-size:12px;">View Proof</a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="action-btn" title="View Details" style="color: var(--primary); padding: 4px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>

                                        <form method="POST" style="display: inline;">
                                            <?php echo csrfField(); ?>
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <select name="status" class="form-control" style="width: auto; padding: 6px 12px; font-size: 13px;" onchange="this.form.submit()">
                                                <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                        </form>
                                        
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this order?');">
                                            <?php echo csrfField(); ?>
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button type="submit" class="action-btn delete" title="Delete Order" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 4px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
