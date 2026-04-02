<?php
require_once __DIR__ . '/includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = null;

if ($id) {
    $category = getCategory($id);
}

if (!$category) {
    header('Location: /shop.php');
    exit;
}

$products = getProductsByCategory($category['name']);
$pageTitle = $category['name'];

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="category-hero" style="background-image: url('<?php echo htmlspecialchars($category['image']); ?>');">
        <div class="category-hero-overlay"></div>
        <div class="category-hero-content">
            <h1 data-testid="text-category-name"><?php echo htmlspecialchars($category['name']); ?></h1>
            <?php if ($category['description']): ?>
            <p><?php echo htmlspecialchars($category['description']); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="products-section">
        <div class="container">
            <div class="products-header">
                <h2><?php echo count($products); ?> Products</h2>
                <a href="/shop.php" class="btn btn-secondary" data-testid="button-view-all">View All Products</a>
            </div>
            
            <?php if (empty($products)): ?>
            <div class="no-products">
                <p>No products in this category yet.</p>
                <a href="/shop.php" class="btn btn-primary">Browse All Products</a>
            </div>
            <?php else: ?>
            <div class="products-grid" data-testid="products-grid">
                <?php foreach ($products as $product): ?>
                <a href="<?php echo $baseUrl; ?>/product.php?id=<?php echo $product['id']; ?>" class="product-card" data-testid="card-product-<?php echo $product['id']; ?>">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="product-price">£<?php echo number_format($product['price'] / 100, 2); ?></div>
                        <?php if (!empty($product['monthlyPrice'])): ?>
                        <div class="product-monthly"><?php echo htmlspecialchars($product['monthlyPrice']); ?></div>
                        <?php endif; ?>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
