<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$subcategory = getSubcategory($id);

if (!$subcategory) {
    header('Location: /admin/subcategories.php');
    exit;
}

$error = '';
$categories = getCategories();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        
        if (empty($name)) {
            $error = 'Subcategory name is required';
        } elseif ($categoryId === 0) {
            $error = 'Please select a parent category';
        } else {
            if (updateSubcategory($id, $name, $categoryId, $description)) {
                header('Location: /admin/subcategories.php?success=1');
                exit;
            } else {
                $error = 'Failed to update subcategory';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Subcategory | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Edit Subcategory</h1>
                <a href="/admin/subcategories.php" class="btn btn-secondary">Back to Subcategories</a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="">
                        <?php echo csrfField(); ?>
                        <div class="form-group">
                            <label class="form-label" for="name">Subcategory Name *</label>
                            <input type="text" id="name" name="name" class="form-control" required value="<?php echo htmlspecialchars($subcategory['name']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="category_id">Parent Category *</label>
                            <select id="category_id" name="category_id" class="form-control" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $subcategory['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <textarea id="description" name="description" class="form-control"><?php echo htmlspecialchars($subcategory['description'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Subcategory</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
