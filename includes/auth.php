<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

require_once __DIR__ . '/db.php';

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function login($username, $password) {
    $admin = verifyAdmin($username, $password);
    if ($admin) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        return true;
    }
    return false;
}

function logout() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
    header('Location: /admin/login.php');
    exit;
}

function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(generateCsrfToken()) . '">';
}

function getDashboardStats() {
    return [
        'products' => getProductCount(),
        'categories' => getCategoryCount(),
        'orders' => getOrderCount(),
        'pending_orders' => count(array_filter(getOrders(), function($o) { return $o['status'] === 'pending'; }))
    ];
}

function getOrdersWithProducts() {
    $orders = getOrders();
    $products = getProducts();
    $productMap = [];
    foreach ($products as $p) {
        $productMap[$p['id']] = $p['name'];
    }
    foreach ($orders as &$order) {
        $order['product_name'] = $productMap[$order['product_id']] ?? 'Unknown';
    }
    return $orders;
}
?>
