<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$stats = getDashboardStats();
$products = getProducts();
$recentProducts = array_slice($products, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Dashboard</h1>
                <span>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card primary">
                    <h3>Total Products</h3>
                    <div class="value" data-testid="stat-products"><?php echo $stats['products']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Categories</h3>
                    <div class="value" data-testid="stat-categories"><?php echo $stats['categories']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Orders</h3>
                    <div class="value" data-testid="stat-orders"><?php echo $stats['orders']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Pending Orders</h3>
                    <div class="value" data-testid="stat-pending"><?php echo $stats['pending_orders']; ?></div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Products</h2>
                    <a href="/admin/products.php" class="btn btn-secondary btn-sm">View All</a>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentProducts as $product): ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($product['image']); ?>" class="table-img" alt=""></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                            <td>£<?php echo number_format($product['price'] / 100, 0); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
