<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

if (isset($_GET['action']) && $_GET['action'] === 'csv') {
    $logs = getTrafficLogs();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="traffic_logs_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Page', 'IP Address', 'User Agent', 'Referrer', 'Screen Width', 'Screen Height', 'Language', 'Platform', 'Timezone', 'Connection Type', 'Visited At']);
    foreach ($logs as $log) {
        fputcsv($output, [
            $log['id'],
            $log['page'],
            $log['ip_address'] ?? '',
            $log['user_agent'] ?? '',
            $log['referrer'] ?? '',
            $log['screen_width'] ?? '',
            $log['screen_height'] ?? '',
            $log['language'] ?? '',
            $log['platform'] ?? '',
            $log['timezone'] ?? '',
            $log['connection_type'] ?? '',
            $log['visited_at']
        ]);
    }
    fclose($output);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_all'])) {
    writeJsonFile('traffic_logs.json', []);
    header('Location: ' . $baseUrl . '/admin/traffic.php');
    exit;
}

$logs = getTrafficLogs();
$logs = array_reverse($logs);

$totalVisits = count($logs);
$todayCount = 0;
$today = date('Y-m-d');
$uniqueIps = [];
$pageCounts = [];
foreach ($logs as $log) {
    if (substr($log['visited_at'], 0, 10) === $today) {
        $todayCount++;
    }
    $ip = $log['ip_address'] ?? '';
    if ($ip && !in_array($ip, $uniqueIps)) {
        $uniqueIps[] = $ip;
    }
    $page = $log['page'] ?? 'Unknown';
    $pageCounts[$page] = ($pageCounts[$page] ?? 0) + 1;
}
arsort($pageCounts);
$topPages = array_slice($pageCounts, 0, 5, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traffic Monitor | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Live Traffic Monitor</h1>
                <div style="display:flex; gap:8px;">
                    <a href="<?php echo $baseUrl; ?>/admin/traffic.php?action=csv" class="btn btn-primary btn-sm">Download CSV</a>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Clear all traffic logs?')">
                        <input type="hidden" name="clear_all" value="1">
                        <button type="submit" class="btn btn-danger btn-sm">Clear All</button>
                    </form>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card primary">
                    <h3>Total Visits</h3>
                    <div class="value"><?php echo $totalVisits; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Today's Visits</h3>
                    <div class="value"><?php echo $todayCount; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Unique Visitors</h3>
                    <div class="value"><?php echo count($uniqueIps); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Top Page</h3>
                    <div class="value" style="font-size:16px;"><?php echo !empty($topPages) ? htmlspecialchars(array_key_first($topPages)) : 'N/A'; ?></div>
                </div>
            </div>

            <?php if (!empty($topPages)): ?>
            <div class="card" style="margin-bottom:24px;">
                <div class="card-header">
                    <h2 class="card-title">Top Pages</h2>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Page</th>
                            <th>Visits</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topPages as $page => $count): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($page); ?></td>
                            <td><?php echo $count; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Visitors</h2>
                    <span style="color:var(--gray-400); font-size:13px;">Auto-refreshes every 30 seconds</span>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Page</th>
                            <th>IP Address</th>
                            <th>Platform</th>
                            <th>Screen</th>
                            <th>Language</th>
                            <th>Timezone</th>
                            <th>Referrer</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody id="traffic-body">
                        <?php if (empty($logs)): ?>
                        <tr><td colspan="8" style="text-align:center; padding:40px; color:var(--gray-400);">No traffic data yet. Visitors will appear here automatically.</td></tr>
                        <?php else: ?>
                        <?php $displayLogs = array_slice($logs, 0, 100); ?>
                        <?php foreach ($displayLogs as $log): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($log['page']); ?></td>
                            <td><?php echo htmlspecialchars($log['ip_address'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($log['platform'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars(($log['screen_width'] ?? '') . 'x' . ($log['screen_height'] ?? '')); ?></td>
                            <td><?php echo htmlspecialchars($log['language'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($log['timezone'] ?? ''); ?></td>
                            <td style="max-width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?php echo htmlspecialchars($log['referrer'] ?? ''); ?>"><?php echo htmlspecialchars($log['referrer'] ?? ''); ?></td>
                            <td><?php echo date('d M H:i:s', strtotime($log['visited_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    <script>
    setTimeout(function(){ location.reload(); }, 30000);
    </script>
</body>
</html>
