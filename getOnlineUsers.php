<?php
// getOnlineUsers.php
require_once 'config.php';

$onlineFile = DATA_DIR . 'onlines.json';
if (file_exists($onlineFile)) {
    $data = json_decode(file_get_contents($onlineFile), true);
} else {
    $data = [];
}

// فقط androidId ها را به‌صورت آرایه برگردان
$onlineIds = array_column($data, 'androidId');

header('Content-Type: application/json');
echo json_encode($onlineIds, JSON_UNESCAPED_UNICODE);