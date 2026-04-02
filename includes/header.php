<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
$navCategories = getCategories();
$navSubcategories = getSubcategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | Comfort247' : 'Comfort247 - Premium Furniture'; ?></title>
    <meta name="description" content="Discover beautifully crafted sofas and furniture designed for comfort and built to last.">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/css/style.css">
    <link rel="icon" type="image/png" href="<?php echo $baseUrl; ?>/images/favicon.png">
</head>
<body>
    <?php 
    $notification = getNotificationSettings();
    if ($notification && $notification['enabled']): 
    ?>
    <div class="top-bar">
        <div class="container">
            <?php echo htmlspecialchars($notification['text']); ?>
        </div>
    </div>
    <?php endif; ?>
    
    <header class="header">
        <div class="header-main">
            <div class="header-left">
                <div class="nav-icon" id="menu-toggle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                    <span>Menu</span>
                </div>
                <div class="nav-icon" id="search-toggle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <span>Search</span>
                </div>
            </div>
            
            <div class="search-bar" id="search-bar">
                <div class="container">
                    <form action="<?php echo $baseUrl; ?>/shop.php" method="GET" class="search-form">
                        <input type="text" name="search" placeholder="Search for sofas, chairs, tables..." autofocus>
                        <button type="button" id="search-close">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </form>
                </div>
            </div>
            
            <a href="<?php echo $baseUrl; ?>/" class="logo">Comfort247</a>
            
            <div class="header-right">
                <div class="nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Account</span>
                </div>
                <div class="nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                    <span>Wishlist</span>
                </div>
                <a href="<?php echo $baseUrl; ?>/cart.php" class="nav-icon" data-testid="link-cart">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span>Basket</span>
                    <span class="cart-count" style="display: none;">0</span>
                </a>
            </div>
        </div>
        
        <nav class="main-nav">
            <a href="<?php echo $baseUrl; ?>/" class="nav-link">Home</a>
            <a href="<?php echo $baseUrl; ?>/shop.php" class="nav-link" data-testid="link-shop">Shop All</a>
            <a href="<?php echo $baseUrl; ?>/about.php" class="nav-link" data-testid="link-about">About</a>
            <a href="<?php echo $baseUrl; ?>/faq.php" class="nav-link">FAQs</a>
            <a href="<?php echo $baseUrl; ?>/contact.php" class="nav-link" data-testid="link-contact">Contact</a>
        </nav>

        <div class="side-menu" id="side-menu">
            <div class="side-menu-overlay" id="side-menu-overlay"></div>
            <div class="side-menu-panel">
                <div class="side-menu-header">
                    <span class="side-menu-title">Menu</span>
                    <button class="side-menu-close" id="side-menu-close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
                <div class="side-menu-links">
                    <a href="<?php echo $baseUrl; ?>/" class="side-menu-link">Home</a>
                    <a href="<?php echo $baseUrl; ?>/shop.php" class="side-menu-link">Shop All</a>
                </div>
                <div class="side-menu-categories">
                    <h4 class="side-menu-section-title">Categories</h4>
                    <?php foreach ($navCategories as $navCat): ?>
                    <?php
                        $catSubs = array_filter($navSubcategories, function($s) use ($navCat) {
                            return $s['category_id'] == $navCat['id'];
                        });
                    ?>
                    <div class="side-menu-category">
                        <div class="side-menu-category-header">
                            <a href="<?php echo $baseUrl; ?>/shop.php?category=<?php echo urlencode($navCat['name']); ?>" class="side-menu-link"><?php echo htmlspecialchars($navCat['name']); ?></a>
                            <?php if (!empty($catSubs)): ?>
                            <button class="side-menu-toggle" aria-label="Toggle subcategories">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($catSubs)): ?>
                        <ul class="side-menu-sublist">
                            <?php foreach ($catSubs as $sub): ?>
                            <li><a href="<?php echo $baseUrl; ?>/shop.php?category=<?php echo urlencode($navCat['name']); ?>&subcategory=<?php echo urlencode($sub['name']); ?>"><?php echo htmlspecialchars($sub['name']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="side-menu-links side-menu-bottom-links">
                    <a href="<?php echo $baseUrl; ?>/about.php" class="side-menu-link">About</a>
                    <a href="<?php echo $baseUrl; ?>/faq.php" class="side-menu-link">FAQs</a>
                    <a href="<?php echo $baseUrl; ?>/contact.php" class="side-menu-link">Contact</a>
                </div>
            </div>
        </div>
    </header>
