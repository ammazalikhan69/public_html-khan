<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../includes/db.php';

$input = json_decode(file_get_contents('php://input'), true);

$data = [
    'page' => $input['page'] ?? '',
    'referrer' => $input['referrer'] ?? '',
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
    'ip_address' => $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '',
    'screen_width' => $input['screen_width'] ?? '',
    'screen_height' => $input['screen_height'] ?? '',
    'language' => $input['language'] ?? '',
    'platform' => $input['platform'] ?? '',
    'timezone' => $input['timezone'] ?? '',
    'connection_type' => $input['connection_type'] ?? ''
];

logTrafficVisit($data);

echo json_encode(['success' => true]);
