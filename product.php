<?php
require_once __DIR__ . '/includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProduct($id);

if (!$product) {
    header('Location: /');
    exit;
}

$pageTitle = $product['name'];

$colors = $product['colors'];
if (is_array($colors)) {
    // Already an array from JSON
} elseif (is_string($colors)) {
    $colors = str_replace(['{', '}', '"'], '', $colors);
    $colors = explode(',', $colors);
}

$images = $product['images'] ?? [];
if (empty($images) && !empty($product['image'])) {
    $images = [$product['image']];
}
$colorImages = $product['color_images'] ?? [];
$mainImage = !empty($images) ? $images[0] : '';

$productCategory = $product['category'] ?? '';
$relatedProducts = [];
if (!empty($productCategory)) {
    $catProducts = getProductsByCategory($productCategory);
    foreach ($catProducts as $cp) {
        if ($cp['id'] != $id) {
            $relatedProducts[] = $cp;
        }
        if (count($relatedProducts) >= 6) break;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="product-detail">
        <div class="container">
            <div class="product-detail-grid">
                <div class="product-gallery">
                    <div class="thumbnail-gallery thumbnail-gallery-vertical" id="thumbnail-gallery" data-testid="thumbnails-container">
                        <?php foreach ($images as $index => $img): ?>
                        <div class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" onclick="changeMainImage('<?php echo htmlspecialchars($img); ?>', this)" data-testid="thumbnail-<?php echo $index; ?>">
                            <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> view <?php echo $index + 1; ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="main-image-container" id="magnifier-container">
                        <img src="<?php echo htmlspecialchars($mainImage); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" id="main-product-image" data-testid="img-product-main">
                        <div class="magnifier-lens" id="magnifier-lens"></div>
                    </div>
                </div>
                
                <div class="product-details">
                    <h1 data-testid="text-product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                    <div class="price" data-testid="text-product-price">£<?php echo number_format($product['price'] / 100, 0); ?></div>
                    <?php if (!empty($product['monthlyPrice'])): ?>
                    <div class="monthly" data-testid="text-product-monthly"><?php echo htmlspecialchars($product['monthlyPrice']); ?></div>
                    <?php endif; ?>
                    
                    <?php 
                    $sizeVariations = $product['size_variations'] ?? [];
                    if (!empty($sizeVariations)): ?>
                    <div class="product-sizes" data-testid="product-sizes">
                        <h4>Select Size</h4>
                        <div class="size-options">
                            <?php foreach ($sizeVariations as $index => $sv): ?>
                            <button type="button" class="size-option <?php echo $index === 0 ? 'active' : ''; ?>" 
                                    data-size="<?php echo htmlspecialchars($sv['name']); ?>"
                                    data-price="<?php echo (int)($sv['price'] * 100); ?>"
                                    data-testid="size-option-<?php echo $index; ?>">
                                <span class="size-name"><?php echo htmlspecialchars($sv['name']); ?></span>
                                <span class="size-price">&pound;<?php echo number_format($sv['price'], 0); ?></span>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($colors)): ?>
                    <div class="product-colors">
                        <h4>Colour</h4>
                        <div class="swatches" data-testid="swatches-product-detail">
                            <?php foreach ($colors as $index => $color): ?>
                                <div class="swatch <?php echo $index === 0 ? 'active' : ''; ?>" 
                                     style="background-color: <?php echo htmlspecialchars(trim($color)); ?>"
                                     data-color="<?php echo htmlspecialchars(trim($color)); ?>"
                                     title="<?php echo htmlspecialchars(ucwords(trim($color))); ?>"
                                     data-testid="swatch-detail-<?php echo $index; ?>"></div>
                            <?php endforeach; ?>
                        </div>
                        <div class="selected-color-name" id="selected-color-name" data-testid="text-selected-color">
                            <?php echo htmlspecialchars(ucwords(trim($colors[0]))); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="product-description-section">
                        <h4>Description</h4>
                        <p class="description" data-testid="text-product-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>
                    
                    <div class="add-to-basket">
                        <button class="btn btn-primary" id="add-to-cart-btn" data-testid="button-add-to-basket">Add to Basket</button>
                        <button class="btn btn-outline" style="background: transparent; color: #000; border-color: #000;" data-testid="button-save-wishlist">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                            Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($relatedProducts)): ?>
    <section class="related-products-section">
        <div class="container">
            <div class="products-header">
                <div>
                    <div class="label">You May Also Like</div>
                    <h2>Similar Products</h2>
                </div>
            </div>
            <div class="products-grid">
                <?php foreach ($relatedProducts as $rp): ?>
                <a href="<?php echo $baseUrl; ?>/product.php?id=<?php echo $rp['id']; ?>" class="product-card" data-testid="card-related-<?php echo $rp['id']; ?>">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($rp['image']); ?>" alt="<?php echo htmlspecialchars($rp['name']); ?>">
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($rp['name']); ?></h3>
                        <div class="product-price">£<?php echo number_format($rp['price'] / 100, 0); ?></div>
                        <?php if (!empty($rp['monthlyPrice'])): ?>
                        <div class="product-monthly"><?php echo htmlspecialchars($rp['monthlyPrice']); ?></div>
                        <?php endif; ?>
                        <?php
                        $rpColors = $rp['colors'];
                        if (is_string($rpColors)) {
                            $rpColors = str_replace(['{', '}', '"'], '', $rpColors);
                            $rpColors = explode(',', $rpColors);
                        }
                        if (!empty($rpColors)):
                        ?>
                        <div class="color-swatches">
                            <?php foreach (array_slice($rpColors, 0, 4) as $rpColor): ?>
                            <div class="color-swatch" style="background-color: <?php echo htmlspecialchars(trim($rpColor)); ?>"></div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<script>
const generalImages = <?php echo json_encode(array_values($images)); ?>;
const colorImagesMap = <?php echo json_encode($colorImages ?: new stdClass()); ?>;

function changeMainImage(src, thumbnail) {
    const img = document.getElementById('main-product-image');
    img.src = src;
    document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
    if (thumbnail) thumbnail.classList.add('active');
    updateMagnifierBg(src);
}

function updateGallery(imagesToShow) {
    const gallery = document.getElementById('thumbnail-gallery');
    const mainImg = document.getElementById('main-product-image');
    
    if (!imagesToShow || imagesToShow.length === 0) {
        imagesToShow = generalImages;
    }

    if (imagesToShow.length > 0) {
        mainImg.src = imagesToShow[0];
        updateMagnifierBg(imagesToShow[0]);
    }

    gallery.innerHTML = imagesToShow.map((img, index) => 
        `<div class="thumbnail ${index === 0 ? 'active' : ''}" onclick="changeMainImage('${img.replace(/'/g, "\\'")}', this)">
            <img src="${img}" alt="Product view ${index + 1}">
        </div>`
    ).join('');

    gallery.style.display = imagesToShow.length > 0 ? 'flex' : 'none';
}

const product = {
    id: <?php echo $product['id']; ?>,
    name: "<?php echo addslashes($product['name']); ?>",
    price: <?php echo $product['price']; ?>,
    image: "<?php echo addslashes($mainImage); ?>",
    color: <?php echo !empty($colors) ? '"' . addslashes(trim($colors[0])) . '"' : 'null'; ?>,
    size: null
};

document.querySelectorAll('.size-option').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.size-option').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const sizePrice = parseInt(this.getAttribute('data-price'));
        const sizeName = this.getAttribute('data-size');
        product.price = sizePrice;
        product.size = sizeName;
        const priceEl = document.querySelector('.product-details .price');
        if (priceEl) priceEl.textContent = '\u00A3' + Math.floor(sizePrice / 100).toLocaleString();
    });
});

const firstSize = document.querySelector('.size-option.active');
if (firstSize) {
    product.price = parseInt(firstSize.getAttribute('data-price'));
    product.size = firstSize.getAttribute('data-size');
    const priceEl = document.querySelector('.product-details .price');
    if (priceEl) priceEl.textContent = '\u00A3' + Math.floor(product.price / 100).toLocaleString();
}

document.querySelectorAll('.swatch').forEach(swatch => {
    swatch.addEventListener('click', function() {
        document.querySelectorAll('.swatch').forEach(s => s.classList.remove('active'));
        this.classList.add('active');
        const colorKey = this.getAttribute('data-color');
        product.color = colorKey;
        const colorNameEl = document.getElementById('selected-color-name');
        if (colorNameEl) {
            colorNameEl.textContent = colorKey.trim().split(/[\s-]+/).map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join(' ');
        }

        const normalizedKey = colorKey.trim().toLowerCase();
        const cImgs = Object.keys(colorImagesMap).reduce((found, k) => {
            if (k.trim().toLowerCase() === normalizedKey) return colorImagesMap[k];
            return found;
        }, null);
        if (cImgs && cImgs.length > 0) {
            const merged = cImgs.concat(generalImages.filter(img => !cImgs.includes(img)));
            updateGallery(merged);
        } else {
            updateGallery(generalImages);
        }
    });
});

document.getElementById('add-to-cart-btn').addEventListener('click', function() {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const existingItem = cart.find(item => item.id === product.id && item.size === product.size && item.color === product.color);
    
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image,
            color: product.color,
            size: product.size,
            quantity: 1
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    
    this.textContent = 'Added to Basket!';
    this.style.background = '#16a34a';
    setTimeout(() => {
        this.textContent = 'Add to Basket';
        this.style.background = '';
    }, 2000);
});

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const badges = document.querySelectorAll('.cart-count');
    badges.forEach(badge => {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});

function updateMagnifierBg(src) {
    const lens = document.getElementById('magnifier-lens');
    const img = document.getElementById('main-product-image');
    if (lens && img) {
        setTimeout(function() {
            lens.style.backgroundImage = 'url("' + src + '")';
            lens.style.backgroundSize = (img.width * 2.5) + 'px ' + (img.height * 2.5) + 'px';
        }, 50);
    }
}

(function() {
    const container = document.getElementById('magnifier-container');
    const img = document.getElementById('main-product-image');
    const lens = document.getElementById('magnifier-lens');
    if (!container || !img || !lens) return;

    const zoom = 2.5;
    const lensSize = 200;

    function initMagnifier() {
        lens.style.backgroundImage = 'url("' + img.src + '")';
        lens.style.backgroundSize = (img.width * zoom) + 'px ' + (img.height * zoom) + 'px';
    }

    img.addEventListener('load', initMagnifier);
    if (img.complete) initMagnifier();

    container.addEventListener('mousemove', function(e) {
        const rect = container.getBoundingClientRect();
        let x = Math.max(0, Math.min(e.clientX - rect.left, rect.width));
        let y = Math.max(0, Math.min(e.clientY - rect.top, rect.height));

        let lensX = x - lensSize / 2;
        let lensY = y - lensSize / 2;

        lens.style.left = lensX + 'px';
        lens.style.top = lensY + 'px';

        const bgX = -(x * zoom - lensSize / 2);
        const bgY = -(y * zoom - lensSize / 2);
        lens.style.backgroundPosition = bgX + 'px ' + bgY + 'px';
        lens.style.backgroundSize = (img.width * zoom) + 'px ' + (img.height * zoom) + 'px';
    });

    container.addEventListener('mouseleave', function() {
        lens.style.display = 'none';
    });

    container.addEventListener('mouseenter', function() {
        lens.style.display = 'block';
    });
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
