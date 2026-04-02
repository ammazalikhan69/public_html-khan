<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

if (isset($_GET['action']) && $_GET['action'] === 'csv') {
    $submissions = getContactSubmissions();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="contact_submissions_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'IP Address', 'Submitted At']);
    foreach ($submissions as $s) {
        fputcsv($output, [
            $s['id'],
            $s['name'],
            $s['email'],
            $s['phone'],
            $s['subject'],
            $s['message'],
            $s['ip_address'] ?? '',
            $s['submitted_at']
        ]);
    }
    fclose($output);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    deleteContactSubmission((int)$_POST['delete_id']);
    header('Location: ' . $baseUrl . '/admin/contact-submissions.php');
    exit;
}

$submissions = getContactSubmissions();
$submissions = array_reverse($submissions);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Submissions | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Contact Submissions</h1>
                <a href="<?php echo $baseUrl; ?>/admin/contact-submissions.php?action=csv" class="btn btn-primary btn-sm">Download CSV</a>
            </div>

            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($submissions)): ?>
                        <tr><td colspan="7" style="text-align:center; padding:40px; color:var(--gray-400);">No contact submissions yet.</td></tr>
                        <?php else: ?>
                        <?php foreach ($submissions as $s): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($s['name']); ?></td>
                            <td><a href="mailto:<?php echo htmlspecialchars($s['email']); ?>"><?php echo htmlspecialchars($s['email']); ?></a></td>
                            <td><?php echo htmlspecialchars($s['phone']); ?></td>
                            <td><?php echo htmlspecialchars($s['subject']); ?></td>
                            <td style="max-width:250px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?php echo htmlspecialchars($s['message']); ?>"><?php echo htmlspecialchars($s['message']); ?></td>
                            <td><?php echo date('d M Y H:i', strtotime($s['submitted_at'])); ?></td>
                            <td>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this submission?')">
                                    <input type="hidden" name="delete_id" value="<?php echo $s['id']; ?>">
                                    <button type="submit" class="action-btn delete" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </form>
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
