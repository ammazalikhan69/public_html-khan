document.addEventListener('DOMContentLoaded', function() {
    // Initialize cart count
    updateCartCount();

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Color swatch selection on product detail page
    const swatches = document.querySelectorAll('.product-colors .swatch');
    swatches.forEach(swatch => {
        swatch.addEventListener('click', function() {
            swatches.forEach(s => s.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Quick view button click handling
    const quickViewButtons = document.querySelectorAll('.quick-view button');
    quickViewButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const productCard = this.closest('.product-card');
            if (productCard) {
                window.location.href = productCard.href;
            }
        });
    });

    // Header scroll effect
    const header = document.querySelector('.header');
    let lastScroll = 0;

    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
        } else {
            header.style.boxShadow = 'none';
        }
        
        lastScroll = currentScroll;
    });

    // Add to basket animation
    const addToBasketBtn = document.querySelector('.add-to-basket .btn-primary');
    if (addToBasketBtn) {
        addToBasketBtn.addEventListener('click', function() {
            const originalText = this.textContent;
            this.textContent = 'Added!';
            this.style.background = '#00805c';
            
            setTimeout(() => {
                this.textContent = originalText;
                this.style.background = '';
            }, 2000);
        });
    }

    // Product card hover animations (CSS handles most, but adding class for JS hooks)
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.classList.add('is-hovered');
        });
        card.addEventListener('mouseleave', function() {
            this.classList.remove('is-hovered');
        });
    });

    // Side menu toggle
    const menuToggle = document.getElementById('menu-toggle');
    const sideMenu = document.getElementById('side-menu');
    const sideMenuClose = document.getElementById('side-menu-close');
    const sideMenuOverlay = document.getElementById('side-menu-overlay');

    function openSideMenu() {
        if (sideMenu) sideMenu.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeSideMenu() {
        if (sideMenu) sideMenu.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (menuToggle) menuToggle.addEventListener('click', openSideMenu);
    if (sideMenuClose) sideMenuClose.addEventListener('click', closeSideMenu);
    if (sideMenuOverlay) sideMenuOverlay.addEventListener('click', closeSideMenu);

    // Side menu category toggle
    const sideMenuToggles = document.querySelectorAll('.side-menu-toggle');
    sideMenuToggles.forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.closest('.side-menu-category');
            if (category) category.classList.toggle('expanded');
        });
    });


    // Search toggle
    const searchToggle = document.getElementById('search-toggle');
    const searchBar = document.getElementById('search-bar');
    const searchClose = document.getElementById('search-close');
    const searchInput = searchBar ? searchBar.querySelector('input') : null;

    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', function() {
            searchBar.classList.add('active');
            if (searchInput) {
                setTimeout(() => searchInput.focus(), 100);
            }
        });
    }

    if (searchClose && searchBar) {
        searchClose.addEventListener('click', function() {
            searchBar.classList.remove('active');
        });
    }

    // Close search on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && searchBar && searchBar.classList.contains('active')) {
            searchBar.classList.remove('active');
        }
    });
});

// Cart count update function
function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const badges = document.querySelectorAll('.cart-count');
    badges.forEach(badge => {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    });
}
