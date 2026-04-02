<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$faq = getFaq($id);

if (!$faq) {
    header('Location: /admin/faqs.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $question = trim($_POST['question'] ?? '');
        $answer = trim($_POST['answer'] ?? '');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        
        if (empty($question)) {
            $error = 'Question is required';
        } elseif (empty($answer)) {
            $error = 'Answer is required';
        } else {
            if (updateFaq($id, $question, $answer, $sortOrder)) {
                header('Location: /admin/faqs.php?success=1');
                exit;
            } else {
                $error = 'Failed to update FAQ';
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
    <title>Edit FAQ | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Edit FAQ</h1>
                <a href="/admin/faqs.php" class="btn btn-secondary">Back to FAQs</a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="">
                        <?php echo csrfField(); ?>
                        <div class="form-group">
                            <label class="form-label" for="question">Question *</label>
                            <input type="text" id="question" name="question" class="form-control" required value="<?php echo htmlspecialchars($faq['question']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="answer">Answer *</label>
                            <textarea id="answer" name="answer" class="form-control" required style="min-height: 180px;"><?php echo htmlspecialchars($faq['answer']); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="sort_order">Sort Order</label>
                            <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?php echo htmlspecialchars($faq['sort_order'] ?? 0); ?>" style="max-width: 200px;">
                            <p style="font-size: 13px; color: var(--gray-500); margin-top: 6px;">Lower numbers appear first</p>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update FAQ</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
