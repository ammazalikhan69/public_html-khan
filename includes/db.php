<?php
$dataDir = __DIR__ . '/../data';

function readJsonFile($filename) {
    global $dataDir;
    $path = $dataDir . '/' . $filename;
    if (!file_exists($path)) {
        return [];
    }
    $content = file_get_contents($path);
    return json_decode($content, true) ?: [];
}

function writeJsonFile($filename, $data) {
    global $dataDir;
    $path = $dataDir . '/' . $filename;
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

function getNextId($items) {
    if (empty($items)) return 1;
    return max(array_column($items, 'id')) + 1;
}

// Product functions
function getProducts() {
    return readJsonFile('products.json');
}

function getProduct($id) {
    $products = getProducts();
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }
    return null;
}

function getProductsByCategory($category) {
    $products = getProducts();
    return array_values(array_filter($products, function($p) use ($category) {
        if (isset($p['categories']) && is_array($p['categories'])) {
            return in_array($category, $p['categories']);
        }
        return $p['category'] === $category;
    }));
}

function getProductsByCategoryAndSubcategory($category, $subcategory) {
    $products = getProducts();
    return array_values(array_filter($products, function($p) use ($category, $subcategory) {
        $inCategory = false;
        $inSubcategory = false;
        if (isset($p['categories']) && is_array($p['categories'])) {
            $inCategory = in_array($category, $p['categories']);
        } else {
            $inCategory = ($p['category'] === $category);
        }
        if (isset($p['subcategories']) && is_array($p['subcategories'])) {
            $inSubcategory = in_array($subcategory, $p['subcategories']);
        } else {
            $inSubcategory = (isset($p['subcategory']) && $p['subcategory'] === $subcategory);
        }
        return $inCategory && $inSubcategory;
    }));
}

function searchProducts($query) {
    $products = getProducts();
    $query = strtolower($query);
    return array_values(array_filter($products, function($p) use ($query) {
        return strpos(strtolower($p['name']), $query) !== false || 
               strpos(strtolower($p['description']), $query) !== false;
    }));
}

function sanitizeColorImages($colorImages) {
    if (!is_array($colorImages)) return [];
    $clean = [];
    foreach ($colorImages as $color => $imgs) {
        if (!is_string($color)) continue;
        if (!is_array($imgs)) continue;
        $cleanImgs = array_values(array_filter($imgs, 'is_string'));
        if (!empty($cleanImgs)) {
            $clean[trim($color)] = $cleanImgs;
        }
    }
    return $clean;
}

function sanitizeSizeVariations($sizeVariations) {
    if (!is_array($sizeVariations)) return [];
    $clean = [];
    foreach ($sizeVariations as $sv) {
        if (!is_array($sv)) continue;
        $name = trim($sv['name'] ?? '');
        $price = floatval($sv['price'] ?? 0);
        if ($name === '' || $price <= 0) continue;
        $clean[] = ['name' => $name, 'price' => $price];
    }
    return $clean;
}

function createProduct($name, $description, $price, $monthlyPrice, $images, $category, $colors, $subcategory = '', $categories = [], $subcategories = [], $colorImages = [], $sizeVariations = []) {
    $products = getProducts();
    $imagesArray = is_array($images) ? $images : [$images];
    $imagesArray = array_filter($imagesArray);
    $colorImages = sanitizeColorImages($colorImages);
    if (empty($categories) && !empty($category)) {
        $categories = [$category];
    }
    if (empty($subcategories) && !empty($subcategory)) {
        $subcategories = [$subcategory];
    }
    $allImages = $imagesArray;
    if (!empty($colorImages)) {
        foreach ($colorImages as $cImgs) {
            if (is_array($cImgs)) {
                foreach ($cImgs as $ci) {
                    if (!in_array($ci, $allImages)) {
                        $allImages[] = $ci;
                    }
                }
            }
        }
    }
    $newProduct = [
        'id' => getNextId($products),
        'name' => $name,
        'description' => $description,
        'price' => $price,
        'monthlyPrice' => $monthlyPrice,
        'image' => !empty($allImages) ? $allImages[0] : '',
        'images' => array_values($allImages),
        'category' => !empty($categories) ? $categories[0] : $category,
        'subcategory' => !empty($subcategories) ? $subcategories[0] : $subcategory,
        'categories' => array_values($categories),
        'subcategories' => array_values($subcategories),
        'colors' => $colors,
        'color_images' => $colorImages,
        'size_variations' => sanitizeSizeVariations($sizeVariations)
    ];
    $products[] = $newProduct;
    writeJsonFile('products.json', $products);
    return $newProduct;
}

function updateProduct($id, $name, $description, $price, $monthlyPrice, $images, $category, $colors, $subcategory = '', $categories = [], $subcategories = [], $colorImages = [], $sizeVariations = []) {
    $products = getProducts();
    $imagesArray = is_array($images) ? $images : [$images];
    $imagesArray = array_filter($imagesArray);
    $colorImages = sanitizeColorImages($colorImages);
    if (empty($categories) && !empty($category)) {
        $categories = [$category];
    }
    if (empty($subcategories) && !empty($subcategory)) {
        $subcategories = [$subcategory];
    }
    $allImages = $imagesArray;
    if (!empty($colorImages)) {
        foreach ($colorImages as $cImgs) {
            if (is_array($cImgs)) {
                foreach ($cImgs as $ci) {
                    if (!in_array($ci, $allImages)) {
                        $allImages[] = $ci;
                    }
                }
            }
        }
    }
    foreach ($products as &$product) {
        if ($product['id'] == $id) {
            $product['name'] = $name;
            $product['description'] = $description;
            $product['price'] = $price;
            $product['monthlyPrice'] = $monthlyPrice;
            $product['image'] = !empty($allImages) ? $allImages[0] : '';
            $product['images'] = array_values($allImages);
            $product['category'] = !empty($categories) ? $categories[0] : $category;
            $product['subcategory'] = !empty($subcategories) ? $subcategories[0] : $subcategory;
            $product['categories'] = array_values($categories);
            $product['subcategories'] = array_values($subcategories);
            $product['colors'] = $colors;
            $product['color_images'] = $colorImages;
            $product['size_variations'] = sanitizeSizeVariations($sizeVariations);
            writeJsonFile('products.json', $products);
            return true;
        }
    }
    return false;
}

function deleteProduct($id) {
    $products = getProducts();
    $products = array_values(array_filter($products, function($p) use ($id) {
        return $p['id'] != $id;
    }));
    writeJsonFile('products.json', $products);
    return true;
}

// Category functions
function getCategories() {
    return readJsonFile('categories.json');
}

function getCategory($id) {
    $categories = getCategories();
    foreach ($categories as $category) {
        if ($category['id'] == $id) {
            return $category;
        }
    }
    return null;
}

function getCategoryByName($name) {
    $categories = getCategories();
    foreach ($categories as $category) {
        if ($category['name'] === $name) {
            return $category;
        }
    }
    return null;
}

function createCategory($name, $description, $image) {
    $categories = getCategories();
    $newCategory = [
        'id' => getNextId($categories),
        'name' => $name,
        'description' => $description,
        'image' => $image,
        'created_at' => date('c')
    ];
    $categories[] = $newCategory;
    writeJsonFile('categories.json', $categories);
    return $newCategory;
}

function updateCategory($id, $name, $description, $image) {
    $categories = getCategories();
    foreach ($categories as &$category) {
        if ($category['id'] == $id) {
            $category['name'] = $name;
            $category['description'] = $description;
            $category['image'] = $image;
            writeJsonFile('categories.json', $categories);
            return true;
        }
    }
    return false;
}

function deleteCategory($id) {
    $categories = getCategories();
    $categories = array_values(array_filter($categories, function($c) use ($id) {
        return $c['id'] != $id;
    }));
    writeJsonFile('categories.json', $categories);
    return true;
}

// Subcategory functions
function getSubcategories() {
    return readJsonFile('subcategories.json');
}

function getSubcategory($id) {
    $subcategories = getSubcategories();
    foreach ($subcategories as $sub) {
        if ($sub['id'] == $id) {
            return $sub;
        }
    }
    return null;
}

function getSubcategoriesByCategory($categoryId) {
    $subcategories = getSubcategories();
    return array_values(array_filter($subcategories, function($s) use ($categoryId) {
        return $s['category_id'] == $categoryId;
    }));
}

function getSubcategoryByName($name) {
    $subcategories = getSubcategories();
    foreach ($subcategories as $sub) {
        if ($sub['name'] === $name) {
            return $sub;
        }
    }
    return null;
}

function createSubcategory($name, $categoryId, $description) {
    $subcategories = getSubcategories();
    $newSub = [
        'id' => getNextId($subcategories),
        'name' => $name,
        'category_id' => (int)$categoryId,
        'description' => $description,
        'created_at' => date('c')
    ];
    $subcategories[] = $newSub;
    writeJsonFile('subcategories.json', $subcategories);
    return $newSub;
}

function updateSubcategory($id, $name, $categoryId, $description) {
    $subcategories = getSubcategories();
    foreach ($subcategories as &$sub) {
        if ($sub['id'] == $id) {
            $sub['name'] = $name;
            $sub['category_id'] = (int)$categoryId;
            $sub['description'] = $description;
            writeJsonFile('subcategories.json', $subcategories);
            return true;
        }
    }
    return false;
}

function deleteSubcategory($id) {
    $subcategories = getSubcategories();
    $subcategories = array_values(array_filter($subcategories, function($s) use ($id) {
        return $s['id'] != $id;
    }));
    writeJsonFile('subcategories.json', $subcategories);
    return true;
}

function getSubcategoryCount() {
    return count(getSubcategories());
}

// Order functions
function getOrders() {
    return readJsonFile('orders.json');
}

function getOrder($id) {
    $orders = getOrders();
    foreach ($orders as $order) {
        if ($order['id'] == $id) {
            return $order;
        }
    }
    return null;
}

function createOrder($customerName, $customerEmail, $customerPhone, $productId, $quantity, $totalPrice, $paymentMethod = '', $paymentProof = '', $address = '', $city = '', $postcode = '', $color = '', $size = '') {
    $orders = getOrders();
    $newOrder = [
        'id' => getNextId($orders),
        'customer_name' => $customerName,
        'customer_email' => $customerEmail,
        'customer_phone' => $customerPhone,
        'product_id' => $productId,
        'quantity' => $quantity,
        'total_price' => $totalPrice,
        'payment_method' => $paymentMethod,
        'payment_proof' => $paymentProof,
        'address' => $address,
        'city' => $city,
        'postcode' => $postcode,
        'color' => $color,
        'size' => $size,
        'status' => 'pending',
        'created_at' => date('c')
    ];
    $orders[] = $newOrder;
    writeJsonFile('orders.json', $orders);
    return $newOrder;
}

function getPendingOrderCount() {
    $orders = getOrders();
    return count(array_filter($orders, function($o) { return $o['status'] === 'pending'; }));
}

function updateOrderStatus($id, $status) {
    $orders = getOrders();
    foreach ($orders as &$order) {
        if ($order['id'] == $id) {
            $order['status'] = $status;
            writeJsonFile('orders.json', $orders);
            return true;
        }
    }
    return false;
}

function deleteOrder($id) {
    $orders = getOrders();
    $orders = array_values(array_filter($orders, function($o) use ($id) {
        return $o['id'] != $id;
    }));
    writeJsonFile('orders.json', $orders);
    return true;
}

// Admin functions
function getAdmins() {
    return readJsonFile('admins.json');
}

function getAdminByUsername($username) {
    $admins = getAdmins();
    foreach ($admins as $admin) {
        if ($admin['username'] === $username) {
            return $admin;
        }
    }
    return null;
}

function verifyAdmin($username, $password) {
    $admin = getAdminByUsername($username);
    if ($admin && password_verify($password, $admin['password'])) {
        return $admin;
    }
    return null;
}

// FAQ functions
function getFaqs() {
    return readJsonFile('faqs.json');
}

function getFaq($id) {
    $faqs = getFaqs();
    foreach ($faqs as $faq) {
        if ($faq['id'] == $id) {
            return $faq;
        }
    }
    return null;
}

function createFaq($question, $answer, $sortOrder = 0) {
    $faqs = getFaqs();
    $newFaq = [
        'id' => getNextId($faqs),
        'question' => $question,
        'answer' => $answer,
        'sort_order' => $sortOrder,
        'created_at' => date('c')
    ];
    $faqs[] = $newFaq;
    writeJsonFile('faqs.json', $faqs);
    return $newFaq;
}

function updateFaq($id, $question, $answer, $sortOrder = 0) {
    $faqs = getFaqs();
    foreach ($faqs as &$faq) {
        if ($faq['id'] == $id) {
            $faq['question'] = $question;
            $faq['answer'] = $answer;
            $faq['sort_order'] = $sortOrder;
            writeJsonFile('faqs.json', $faqs);
            return true;
        }
    }
    return false;
}

function deleteFaq($id) {
    $faqs = getFaqs();
    $faqs = array_values(array_filter($faqs, function($f) use ($id) {
        return $f['id'] != $id;
    }));
    writeJsonFile('faqs.json', $faqs);
    return true;
}

function getFaqCount() {
    return count(getFaqs());
}

// Payment method functions
function getPaymentMethods() {
    return readJsonFile('payment_methods.json');
}

function getPaymentMethod($id) {
    $methods = getPaymentMethods();
    foreach ($methods as $method) {
        if ($method['id'] == $id) {
            return $method;
        }
    }
    return null;
}

function getActivePaymentMethods() {
    $methods = getPaymentMethods();
    return array_values(array_filter($methods, function($m) {
        return ($m['active'] ?? true);
    }));
}

function createPaymentMethod($name, $logo, $details, $active = true) {
    $methods = getPaymentMethods();
    $newMethod = [
        'id' => getNextId($methods),
        'name' => $name,
        'logo' => $logo,
        'details' => $details,
        'active' => $active,
        'created_at' => date('c')
    ];
    $methods[] = $newMethod;
    writeJsonFile('payment_methods.json', $methods);
    return $newMethod;
}

function updatePaymentMethod($id, $name, $logo, $details, $active = true) {
    $methods = getPaymentMethods();
    foreach ($methods as &$method) {
        if ($method['id'] == $id) {
            $method['name'] = $name;
            $method['logo'] = $logo;
            $method['details'] = $details;
            $method['active'] = $active;
            writeJsonFile('payment_methods.json', $methods);
            return true;
        }
    }
    return false;
}

function deletePaymentMethod($id) {
    $methods = getPaymentMethods();
    $methods = array_values(array_filter($methods, function($m) use ($id) {
        return $m['id'] != $id;
    }));
    writeJsonFile('payment_methods.json', $methods);
    return true;
}

// Contact submission functions
function getContactSubmissions() {
    return readJsonFile('contact_submissions.json');
}

function saveContactSubmission($name, $email, $phone, $subject, $message) {
    $submissions = getContactSubmissions();
    $newSubmission = [
        'id' => getNextId($submissions),
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'message' => $message,
        'submitted_at' => date('c'),
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? ''
    ];
    $submissions[] = $newSubmission;
    writeJsonFile('contact_submissions.json', $submissions);
    return $newSubmission;
}

function deleteContactSubmission($id) {
    $submissions = getContactSubmissions();
    $submissions = array_values(array_filter($submissions, function($s) use ($id) {
        return $s['id'] != $id;
    }));
    writeJsonFile('contact_submissions.json', $submissions);
    return true;
}

// Traffic tracking functions
function getTrafficLogs() {
    return readJsonFile('traffic_logs.json');
}

function logTrafficVisit($data) {
    $logs = getTrafficLogs();
    $newLog = [
        'id' => getNextId($logs),
        'page' => $data['page'] ?? '',
        'referrer' => $data['referrer'] ?? '',
        'user_agent' => $data['user_agent'] ?? '',
        'ip_address' => $data['ip_address'] ?? '',
        'screen_width' => $data['screen_width'] ?? '',
        'screen_height' => $data['screen_height'] ?? '',
        'language' => $data['language'] ?? '',
        'platform' => $data['platform'] ?? '',
        'timezone' => $data['timezone'] ?? '',
        'connection_type' => $data['connection_type'] ?? '',
        'visited_at' => date('c')
    ];
    $logs[] = $newLog;
    if (count($logs) > 10000) {
        $logs = array_slice($logs, -10000);
    }
    writeJsonFile('traffic_logs.json', $logs);
    return $newLog;
}

// Notification functions
function getNotificationSettings() {
    $settings = readJsonFile('notifications.json');
    if (empty($settings)) {
        return [
            'text' => 'Winter Sale - Up to 50% off selected sofas | Free delivery on orders over £999',
            'enabled' => true
        ];
    }
    return $settings;
}

function saveNotificationSettings($text, $enabled) {
    $settings = [
        'text' => $text,
        'enabled' => (bool)$enabled,
        'updated_at' => date('c')
    ];
    writeJsonFile('notifications.json', $settings);
    return true;
}

// Stats functions
function getProductCount() {
    return count(getProducts());
}

function getCategoryCount() {
    return count(getCategories());
}

function getOrderCount() {
    return count(getOrders());
}
?>
