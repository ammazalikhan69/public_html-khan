<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    if (validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $id = (int)$_POST['delete'];
        if (deleteProduct($id)) {
            $message = 'Product deleted successfully';
        }
    }
}

$products = getProducts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Products</h1>
                <a href="/admin/product-add.php" class="btn btn-primary" data-testid="button-add-product">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Add Product
                </a>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Monthly</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr data-testid="row-product-<?php echo $product['id']; ?>">
                            <td><img src="<?php echo htmlspecialchars($product['image']); ?>" class="table-img" alt=""></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>
                                <div class="category-badges">
                                    <?php 
                                    $cats = isset($product['categories']) && is_array($product['categories']) ? $product['categories'] : ($product['category'] ? [$product['category']] : []);
                                    foreach ($cats as $c): ?>
                                    <span class="category-badge"><?php echo htmlspecialchars($c); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td>£<?php echo number_format($product['price'] / 100, 0); ?></td>
                            <td><?php echo htmlspecialchars($product['monthlyPrice']); ?></td>
                            <td>
                                <div class="actions">
                                    <a href="/admin/product-edit.php?id=<?php echo $product['id']; ?>" class="action-btn" title="Edit" data-testid="button-edit-<?php echo $product['id']; ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="delete" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="action-btn delete" title="Delete" data-testid="button-delete-<?php echo $product['id']; ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
