<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $text = trim($_POST['text'] ?? '');
        $enabled = isset($_POST['enabled']) ? true : false;
        
        if (empty($text)) {
            $error = 'Notification text cannot be empty.';
        } else {
            if (saveNotificationSettings($text, $enabled)) {
                $message = 'Notification settings updated successfully.';
            } else {
                $error = 'Failed to save settings.';
            }
        }
    } else {
        $error = 'Invalid request. Please try again.';
    }
}

$settings = getNotificationSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notifications | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Manage Notifications</h1>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="card" style="max-width: 800px;">
                <div class="card-header">
                    <h2 class="card-title">Top Bar Notification</h2>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <?php echo csrfField(); ?>
                        
                        <div class="form-group">
                            <label class="form-label" for="text">Notification Text</label>
                            <input type="text" id="text" name="text" class="form-control" value="<?php echo htmlspecialchars($settings['text']); ?>" placeholder="e.g. Winter Sale - Up to 50% off selected sofas">
                            <small style="color: var(--gray-500); display: block; margin-top: 4px;">This message will appear at the very top of every page.</small>
                        </div>
                        
                        <div class="form-group" style="margin-top: 24px;">
                            <label class="checkbox-container">
                                <input type="checkbox" name="enabled" <?php echo $settings['enabled'] ? 'checked' : ''; ?>>
                                <span class="checkbox-label">Enable notification bar</span>
                            </label>
                        </div>
                        
                        <div style="margin-top: 32px;">
                            <button type="submit" class="btn btn-primary">Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
