<?php
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Checkout';
$success = false;
$orderIds = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $cartData = $_POST['cart_data'] ?? '';
    $paymentMethodId = (int)($_POST['payment_method'] ?? 0);
    
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $postcode = trim($_POST['postcode'] ?? '');
    
    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($city) || empty($postcode)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (empty($cartData)) {
        $error = 'Your cart is empty.';
    } elseif ($paymentMethodId === 0) {
        $error = 'Please select a payment method.';
    } elseif (empty($_FILES['payment_proof']['tmp_name'])) {
        $error = 'Please upload your payment proof (screenshot or receipt).';
    } else {
        $cart = json_decode($cartData, true);
        if (!is_array($cart) || empty($cart)) {
            $error = 'Invalid cart data.';
        } else {
            $paymentMethodObj = getPaymentMethod($paymentMethodId);
            $paymentMethodName = $paymentMethodObj ? $paymentMethodObj['name'] : 'Unknown';
            
            $paymentProof = '';
            if (!empty($_FILES['payment_proof']['tmp_name'])) {
                $uploadDir = __DIR__ . '/uploads/';
                $ext = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];
                if (in_array($ext, $allowed)) {
                    $filename = uniqid() . '_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['payment_proof']['tmp_name'], $uploadDir . $filename);
                    $paymentProof = '/uploads/' . $filename;
                }
            }
            
            try {
                foreach ($cart as $item) {
                    $productId = (int)($item['id'] ?? 0);
                    $quantity = (int)($item['quantity'] ?? 1);
                    
                    $product = getProduct($productId);
                    if (!$product) {
                        throw new Exception("Product not found: $productId");
                    }
                    
                    $unitPrice = $product['price'];
                    $itemColor = trim($item['color'] ?? '');
                    $itemSize = trim($item['size'] ?? '');
                    
                    if ($itemSize !== '' && !empty($product['size_variations'])) {
                        foreach ($product['size_variations'] as $sv) {
                            if ($sv['name'] === $itemSize && isset($sv['price'])) {
                                $unitPrice = $sv['price'];
                                break;
                            }
                        }
                    }
                    $totalPrice = $unitPrice * $quantity;
                    
                    $result = createOrder($name, $email, $phone, $productId, $quantity, $totalPrice, $paymentMethodName, $paymentProof, $address, $city, $postcode, $itemColor, $itemSize);
                    if ($result) {
                        $orderIds[] = $result['id'];
                    }
                }
                $success = true;
            } catch (Exception $e) {
                $error = 'Failed to create order. Please try again.';
            }
        }
    }
}

$paymentMethods = getActivePaymentMethods();

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="checkout-section">
        <div class="container">
            <?php if ($success): ?>
            <div class="order-confirmation" data-testid="order-confirmation">
                <div class="confirmation-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <h1>Order Placed!</h1>
                <p>Thank you for your order. Your order number<?php echo count($orderIds) > 1 ? 's are' : ' is'; ?> <strong>#<?php echo implode(', #', $orderIds); ?></strong></p>
                <div style="background: #dcfce7; border: 1px solid #86efac; border-radius: 12px; padding: 24px; margin: 24px 0; text-align: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="#25D366" style="margin-bottom:8px;">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <h3 style="color: #166534; margin-bottom: 8px;">Order Placed Successfully!</h3>
                    <p style="color: #166534; font-weight: 500;">Your Order Will Be Confirmed Within Working Hours: 9 AM - 6 PM (Sunday Off)</p>
                </div>
                <div class="confirmation-actions">
                    <a href="/shop.php" class="btn btn-primary" data-testid="button-continue-shopping">Continue Shopping</a>
                    <a href="/" class="btn btn-secondary" data-testid="button-home">Back to Home</a>
                </div>
            </div>
            <script>localStorage.removeItem('cart');</script>
            <?php else: ?>
            
            <h1 data-testid="text-page-title">Checkout</h1>
            
            <?php if ($error): ?>
            <div class="alert alert-danger" data-testid="alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="checkout-grid">
                <div class="checkout-form-wrapper">
                    <form method="POST" action="" class="checkout-form" id="checkout-form" enctype="multipart/form-data">
                        <input type="hidden" name="cart_data" id="checkout-cart-data">
                        
                        <h2>Contact Information</h2>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="name">Full Name *</label>
                                <input type="text" id="name" name="name" class="form-control" required data-testid="input-name">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="email">Email Address *</label>
                                <input type="email" id="email" name="email" class="form-control" required data-testid="input-email">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="phone">WhatsApp Number *</label>
                            <input type="tel" id="phone" name="phone" class="form-control" required placeholder="e.g. 07902425261" data-testid="input-phone">
                            <small style="color: var(--gray-400); font-size: 12px;">We'll use this to confirm your order via WhatsApp</small>
                        </div>
                        
                        <h2>Delivery Address</h2>
                        <div class="form-group">
                            <label class="form-label" for="address">Street Address *</label>
                            <input type="text" id="address" name="address" class="form-control" required data-testid="input-address">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="city">City *</label>
                                <input type="text" id="city" name="city" class="form-control" required data-testid="input-city">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="postcode">Postcode *</label>
                                <input type="text" id="postcode" name="postcode" class="form-control" required data-testid="input-postcode">
                            </div>
                        </div>
                        
                        <h2>Payment Method</h2>
                        <?php if (empty($paymentMethods)): ?>
                        <div class="payment-info">
                            <p>No payment methods are currently available. Please contact us.</p>
                        </div>
                        <?php else: ?>
                        <div class="payment-methods-section">
                            <?php foreach ($paymentMethods as $pm): ?>
                            <div class="payment-method-card" onclick="selectPayment(this, <?php echo $pm['id']; ?>)">
                                <div class="method-header">
                                    <input type="radio" name="payment_method" value="<?php echo $pm['id']; ?>" id="pm_<?php echo $pm['id']; ?>" required>
                                    <?php if ($pm['logo']): ?>
                                    <img src="<?php echo htmlspecialchars($pm['logo']); ?>" alt="" class="method-logo">
                                    <?php endif; ?>
                                    <span class="method-name"><?php echo htmlspecialchars($pm['name']); ?></span>
                                </div>
                                <div class="method-details" style="display:none;">
                                    <?php echo nl2br(htmlspecialchars($pm['details'])); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="proof-upload-section" id="proof-section" style="display:none;">
                            <label for="payment_proof">Upload Payment Proof (screenshot or receipt) *</label>
                            <p style="font-size:13px; color:#666; margin-bottom:8px;">Please upload a screenshot or photo of your payment confirmation.</p>
                            <input type="file" id="payment_proof" name="payment_proof" accept="image/*,.pdf">
                        </div>
                        <?php endif; ?>
                        
                        <button type="submit" class="btn btn-primary btn-block" style="margin-top:24px;" data-testid="button-place-order">Place Order</button>
                    </form>
                </div>
                
                <div class="checkout-summary">
                    <h3>Order Summary</h3>
                    <div id="checkout-items"></div>
                    <div class="summary-totals">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span id="checkout-subtotal">£0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Delivery</span>
                            <span id="checkout-delivery">FREE</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span id="checkout-total">£0.00</span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script>
function selectPayment(card, id) {
    document.querySelectorAll('.payment-method-card').forEach(function(c) {
        c.classList.remove('selected');
        c.querySelector('.method-details').style.display = 'none';
    });
    card.classList.add('selected');
    card.querySelector('input[type="radio"]').checked = true;
    card.querySelector('.method-details').style.display = 'block';
    document.getElementById('proof-section').style.display = 'block';
}

function getCart() {
    return JSON.parse(localStorage.getItem('cart') || '[]');
}

function renderCheckout() {
    const cart = getCart();
    
    if (cart.length === 0) {
        window.location.href = '/cart.php';
        return;
    }
    
    let subtotal = 0;
    let html = '';
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        
        html += `
            <div class="checkout-item">
                <img src="${item.image}" alt="${item.name}">
                <div class="checkout-item-info">
                    <h4>${item.name}</h4>
                    ${item.color ? `<p style="font-size:13px;color:#666;">Colour: ${item.color.trim().split(/[\s-]+/).map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join(' ')}</p>` : ''}
                    ${item.size ? `<p style="font-size:13px;color:#666;">Size: ${item.size}</p>` : ''}
                    <p>Qty: ${item.quantity}</p>
                </div>
                <div class="checkout-item-price">£${(itemTotal / 100).toFixed(2)}</div>
            </div>
        `;
    });
    
    document.getElementById('checkout-items').innerHTML = html;
    
    const delivery = subtotal >= 99900 ? 0 : 4999;
    const total = subtotal + delivery;
    
    document.getElementById('checkout-subtotal').textContent = '£' + (subtotal / 100).toFixed(2);
    document.getElementById('checkout-delivery').textContent = delivery === 0 ? 'FREE' : '£' + (delivery / 100).toFixed(2);
    document.getElementById('checkout-total').textContent = '£' + (total / 100).toFixed(2);
    
    document.getElementById('checkout-cart-data').value = JSON.stringify(cart);
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('checkout-form');
    if (form) {
        renderCheckout();
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
