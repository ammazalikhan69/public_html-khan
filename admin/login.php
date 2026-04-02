<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (login($username, $password)) {
        header('Location: /admin/');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}

if (isLoggedIn()) {
    header('Location: /admin/');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Comfort247</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="login-page">
        <div class="login-box">
            <div class="login-logo">
                <h1>Comfort247</h1>
                <span>Admin Panel</span>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required data-testid="input-username">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required data-testid="input-password">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;" data-testid="button-login">
                    Sign In
                </button>
            </form>
            
        </div>
    </div>
</body>
</html>
