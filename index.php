<?php
require_once __DIR__ . '/includes/db.php';

$allProducts = getProducts();
$products = array_slice($allProducts, 0, 18);
$pageTitle = 'Home';

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=2000&auto=format&fit=crop" alt="Luxury Living Room">
            <div class="hero-overlay"></div>
        </div>
        <div class="hero-content">
            <h1>The art of <br><span>feeling at home</span></h1>
            <p>Beautifully crafted sofas, designed for comfort and built to last.</p>
            <div class="hero-buttons">
                <a href="#products" class="btn btn-primary" data-testid="button-shop-sofas">Shop Sofas</a>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section" id="products">
        <div class="container">
            <div class="products-header">
                <div>
                    <div class="label">Our Favorites</div>
                    <h2>Trending Now</h2>
                </div>
                <a href="/shop.php" class="view-all" data-testid="link-view-all">Explore More →</a>
            </div>
            
            <div class="products-grid" id="products-grid">
                <?php if (empty($products)): ?>
                    <div class="loading">
                        <div class="spinner"></div>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <a href="<?php echo $baseUrl; ?>/product.php?id=<?php echo $product['id']; ?>" class="product-card" data-testid="card-product-<?php echo $product['id']; ?>">
                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" data-testid="img-product-<?php echo $product['id']; ?>">
                                <div class="quick-view">
                                    <button type="button" data-testid="button-quickview-<?php echo $product['id']; ?>">Quick View</button>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3 data-testid="text-product-name-<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <div class="product-price" data-testid="text-product-price-<?php echo $product['id']; ?>">£<?php echo number_format($product['price'] / 100, 0); ?></div>
                                <?php if (!empty($product['monthlyPrice'])): ?>
                                <div class="product-monthly" data-testid="text-product-monthly-<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['monthlyPrice']); ?></div>
                                <?php endif; ?>
                                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                                <div class="color-swatches" data-testid="swatches-product-<?php echo $product['id']; ?>">
                                    <?php 
                                    $colors = $product['colors'];
                                    if (is_string($colors)) {
                                        $colors = str_replace(['{', '}', '"'], '', $colors);
                                        $colors = explode(',', $colors);
                                    }
                                    $colorIndex = 0;
                                    foreach (array_slice($colors, 0, 4) as $color): 
                                    ?>
                                        <div class="color-swatch" style="background-color: <?php echo htmlspecialchars(trim($color)); ?>" data-testid="swatch-product-<?php echo $product['id']; ?>-<?php echo $colorIndex++; ?>"></div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="explore-more-wrap">
                <a href="/shop.php" class="btn btn-primary" data-testid="button-explore-more">Explore More</a>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
