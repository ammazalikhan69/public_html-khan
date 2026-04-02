<?php
require_once __DIR__ . '/includes/db.php';

$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$subcategory = isset($_GET['subcategory']) ? trim($_GET['subcategory']) : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search) {
    $products = searchProducts($search);
    $pageTitle = 'Search: ' . $search;
} elseif ($category && $subcategory) {
    $products = getProductsByCategoryAndSubcategory($category, $subcategory);
    $pageTitle = $subcategory;
} elseif ($category) {
    $products = getProductsByCategory($category);
    $pageTitle = $category;
} else {
    $products = getProducts();
    $pageTitle = 'Shop All';
}

$categories = getCategories();
$allSubcategories = getSubcategories();

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="shop-header">
        <div class="container">
            <h1 data-testid="text-page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
            <p><?php echo count($products); ?> products</p>
        </div>
    </section>

    <section class="shop-content">
        <div class="container">
            <div class="shop-layout">
                <aside class="shop-sidebar">
                    <div class="filter-section">
                        <h3>Categories</h3>
                        <ul class="filter-list">
                            <li><a href="shop.php" class="<?php echo empty($category) ? 'active' : ''; ?>" data-testid="link-all-products">All Products</a></li>
                            <?php foreach ($categories as $cat): ?>
                            <?php 
                                $catSubs = array_filter($allSubcategories, function($s) use ($cat) {
                                    return $s['category_id'] == $cat['id'];
                                });
                                $isActiveCat = ($category === $cat['name']);
                                $hasActiveSub = ($isActiveCat && !empty($subcategory));
                            ?>
                            <li class="<?php echo $hasActiveSub ? 'has-active-sub' : ''; ?>">
                                <a href="shop.php?category=<?php echo urlencode($cat['name']); ?>" class="<?php echo ($isActiveCat && empty($subcategory)) ? 'active' : ''; ?>" data-testid="link-category-<?php echo htmlspecialchars($cat['id']); ?>"><?php echo htmlspecialchars($cat['name']); ?></a>
                                <?php if (!empty($catSubs)): ?>
                                <ul class="filter-sublist">
                                    <?php foreach ($catSubs as $sub): ?>
                                    <li><a href="shop.php?category=<?php echo urlencode($cat['name']); ?>&subcategory=<?php echo urlencode($sub['name']); ?>" class="<?php echo ($subcategory === $sub['name'] && $category === $cat['name']) ? 'active' : ''; ?>"><?php echo htmlspecialchars($sub['name']); ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php endif; ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="filter-section">
                        <h3>Search</h3>
                        <form action="/shop.php" method="GET" class="search-form">
                            <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>" data-testid="input-search">
                            <button type="submit" class="btn btn-primary btn-sm" data-testid="button-search">Search</button>
                        </form>
                    </div>
                </aside>

                <div class="shop-products">
                    <?php if (empty($products)): ?>
                    <div class="no-products">
                        <p>No products found.</p>
                        <a href="/shop.php" class="btn btn-primary">View All Products</a>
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
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
