<?php
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'Shopping Cart';
require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="cart-section">
        <div class="container">
            <h1 data-testid="text-page-title">Your Shopping Cart</h1>
            
            <div class="cart-content" id="cart-content">
                <div class="cart-empty" id="cart-empty">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <h2>Your cart is empty</h2>
                    <p>Looks like you haven't added anything to your cart yet.</p>
                    <a href="/shop.php" class="btn btn-primary" data-testid="button-continue-shopping">Continue Shopping</a>
                </div>

                <div class="cart-items" id="cart-items" style="display: none;">
                    <div class="cart-grid">
                        <div class="cart-products">
                            <div class="cart-header">
                                <span>Product</span>
                                <span>Price</span>
                                <span>Quantity</span>
                                <span>Total</span>
                                <span></span>
                            </div>
                            <div id="cart-list"></div>
                        </div>
                        
                        <div class="cart-summary">
                            <h3>Order Summary</h3>
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span id="cart-subtotal">£0.00</span>
                            </div>
                            <div class="summary-row">
                                <span>Delivery</span>
                                <span id="cart-delivery">FREE</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span id="cart-total">£0.00</span>
                            </div>
                            <a href="/checkout.php" class="btn btn-primary btn-block" data-testid="button-checkout">Proceed to Checkout</a>
                            <a href="/shop.php" class="btn btn-secondary btn-block" data-testid="button-continue">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
function getCart() {
    return JSON.parse(localStorage.getItem('cart') || '[]');
}

function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
    updateCartCount();
}

function updateCartCount() {
    const cart = getCart();
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const badges = document.querySelectorAll('.cart-count');
    badges.forEach(badge => {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    });
}

function removeFromCart(productId, color, size) {
    let cart = getCart();
    cart = cart.filter(item => !(item.id === productId && (item.color || '') === (color || '') && (item.size || '') === (size || '')));
    saveCart(cart);
}

function updateQuantity(productId, color, size, quantity) {
    let cart = getCart();
    const item = cart.find(item => item.id === productId && (item.color || '') === (color || '') && (item.size || '') === (size || ''));
    if (item) {
        item.quantity = Math.max(1, quantity);
        saveCart(cart);
    }
}

function renderCart() {
    const cart = getCart();
    const cartEmpty = document.getElementById('cart-empty');
    const cartItems = document.getElementById('cart-items');
    const cartList = document.getElementById('cart-list');
    
    if (cart.length === 0) {
        cartEmpty.style.display = 'block';
        cartItems.style.display = 'none';
        return;
    }
    
    cartEmpty.style.display = 'none';
    cartItems.style.display = 'block';
    
    let subtotal = 0;
    let html = '';
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        
        html += `
            <div class="cart-item" data-testid="cart-item-${item.id}">
                <div class="cart-item-product">
                    <img src="${item.image}" alt="${item.name}">
                    <div class="cart-item-info">
                        <h4>${item.name}</h4>
                        ${item.color ? `<p>Colour: ${item.color.trim().split(/[\s-]+/).map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join(' ')}</p>` : ''}
                        ${item.size ? `<p>Size: ${item.size}</p>` : ''}
                    </div>
                </div>
                <div class="cart-item-price">£${(item.price / 100).toFixed(2)}</div>
                <div class="cart-item-quantity">
                    <button class="qty-btn" onclick="updateQuantity(${item.id}, '${(item.color || '').replace(/'/g, "\\'")}', '${(item.size || '').replace(/'/g, "\\'")}', ${item.quantity - 1})" data-testid="button-decrease-${item.id}">-</button>
                    <span>${item.quantity}</span>
                    <button class="qty-btn" onclick="updateQuantity(${item.id}, '${(item.color || '').replace(/'/g, "\\'")}', '${(item.size || '').replace(/'/g, "\\'")}', ${item.quantity + 1})" data-testid="button-increase-${item.id}">+</button>
                </div>
                <div class="cart-item-total">£${(itemTotal / 100).toFixed(2)}</div>
                <button class="cart-item-remove" onclick="removeFromCart(${item.id}, '${(item.color || '').replace(/'/g, "\\'")}', '${(item.size || '').replace(/'/g, "\\'")}')\" data-testid="button-remove-${item.id}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        `;
    });
    
    cartList.innerHTML = html;
    
    const delivery = subtotal >= 99900 ? 0 : 4999;
    const total = subtotal + delivery;
    
    document.getElementById('cart-subtotal').textContent = '£' + (subtotal / 100).toFixed(2);
    document.getElementById('cart-delivery').textContent = delivery === 0 ? 'FREE' : '£' + (delivery / 100).toFixed(2);
    document.getElementById('cart-total').textContent = '£' + (total / 100).toFixed(2);
}

document.addEventListener('DOMContentLoaded', renderCart);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
