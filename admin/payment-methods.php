<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $details = trim($_POST['details'] ?? '');
        $active = isset($_POST['active']) ? true : false;
        
        $logo = '';
        if (!empty($_FILES['logo']['tmp_name'])) {
            $uploadDir = __DIR__ . '/../uploads/';
            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
            if (in_array($ext, $allowed)) {
                $filename = uniqid() . '_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . $filename);
                $logo = $baseUrl . '/uploads/' . $filename;
            }
        } elseif (!empty($_POST['logo_url'])) {
            $logo = trim($_POST['logo_url']);
        }
        
        if (!empty($name)) {
            createPaymentMethod($name, $logo, $details, $active);
            $message = 'Payment method added successfully.';
        } else {
            $error = 'Method name is required.';
        }
    }
    
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $details = trim($_POST['details'] ?? '');
        $active = isset($_POST['active']) ? true : false;
        
        $method = getPaymentMethod($id);
        $logo = $method['logo'] ?? '';
        
        if (!empty($_FILES['logo']['tmp_name'])) {
            $uploadDir = __DIR__ . '/../uploads/';
            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
            if (in_array($ext, $allowed)) {
                $filename = uniqid() . '_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . $filename);
                $logo = $baseUrl . '/uploads/' . $filename;
            }
        } elseif (!empty($_POST['logo_url'])) {
            $logo = trim($_POST['logo_url']);
        }
        
        if (!empty($name) && $id > 0) {
            updatePaymentMethod($id, $name, $logo, $details, $active);
            $message = 'Payment method updated successfully.';
        }
    }
    
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            deletePaymentMethod($id);
            $message = 'Payment method deleted.';
        }
    }
    }
}

$methods = getPaymentMethods();
$editMethod = null;
if (isset($_GET['edit'])) {
    $editMethod = getPaymentMethod((int)$_GET['edit']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Methods | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title"><?php echo $editMethod ? 'Edit Payment Method' : 'Payment Methods'; ?></h1>
            </div>
            
            <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="card" style="margin-bottom:24px;">
                <div class="card-header">
                    <h2 class="card-title"><?php echo $editMethod ? 'Edit Method' : 'Add New Payment Method'; ?></h2>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="action" value="<?php echo $editMethod ? 'update' : 'add'; ?>">
                        <?php if ($editMethod): ?>
                        <input type="hidden" name="id" value="<?php echo $editMethod['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="name">Method Name *</label>
                                <input type="text" id="name" name="name" class="form-control" required value="<?php echo $editMethod ? htmlspecialchars($editMethod['name']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="logo">Logo (upload file or enter URL)</label>
                                <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
                                <input type="text" name="logo_url" class="form-control" style="margin-top:8px;" placeholder="Or enter logo URL" value="<?php echo $editMethod ? htmlspecialchars($editMethod['logo']) : ''; ?>">
                                <?php if ($editMethod && $editMethod['logo']): ?>
                                <img src="<?php echo htmlspecialchars($editMethod['logo']); ?>" style="width:40px; height:40px; object-fit:contain; margin-top:8px;">
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="details">Payment Details (shown to customers)</label>
                            <textarea id="details" name="details" class="form-control" rows="5"><?php echo $editMethod ? htmlspecialchars($editMethod['details']) : ''; ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                                <input type="checkbox" name="active" <?php echo (!$editMethod || ($editMethod['active'] ?? true)) ? 'checked' : ''; ?>>
                                Active (visible to customers)
                            </label>
                        </div>
                        
                        <div style="display:flex; gap:8px;">
                            <button type="submit" class="btn btn-primary"><?php echo $editMethod ? 'Update Method' : 'Add Method'; ?></button>
                            <?php if ($editMethod): ?>
                            <a href="<?php echo $baseUrl; ?>/admin/payment-methods.php" class="btn btn-secondary">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Current Methods</h2>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Details</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($methods)): ?>
                        <tr><td colspan="5" style="text-align:center; padding:40px; color:var(--gray-400);">No payment methods set up yet.</td></tr>
                        <?php else: ?>
                        <?php foreach ($methods as $m): ?>
                        <tr>
                            <td>
                                <?php if ($m['logo']): ?>
                                <img src="<?php echo htmlspecialchars($m['logo']); ?>" style="width:40px; height:40px; object-fit:contain;">
                                <?php else: ?>
                                <span style="color:var(--gray-400);">No logo</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($m['name']); ?></strong></td>
                            <td style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?php echo htmlspecialchars(substr($m['details'], 0, 80)); ?></td>
                            <td>
                                <span class="badge <?php echo ($m['active'] ?? true) ? 'badge-completed' : 'badge-cancelled'; ?>">
                                    <?php echo ($m['active'] ?? true) ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="?edit=<?php echo $m['id']; ?>" class="action-btn" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this payment method?')">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                                        <button type="submit" class="action-btn delete" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
