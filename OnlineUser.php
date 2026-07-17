<?php
require_once 'config.php';

if (!isset($_GET['androidId'])) {
    die('Missing androidId');
}

$androidId = trim($_GET['androidId']);
$now = time();
$onlineFile = DATA_DIR . 'onlines.json';

/* ثبت آنلاین بودن */

if (file_exists($onlineFile)) {
    $data = json_decode(file_get_contents($onlineFile), true) ?? [];
} else {
    $data = [];
}

$found = false;
foreach ($data as &$entry) {
    if ($entry['androidId'] === $androidId) {
        $entry['last_seen'] = $now;
        $found = true;
        break;
    }
}
unset($entry);

if (!$found) {
    $data[] = [
        'androidId' => $androidId,
        'last_seen' => $now
    ];
}

$data = array_filter($data, function($entry) use ($now) {
    return ($now - $entry['last_seen']) <= OFFLINE_TIMEOUT;
});

file_put_contents(
    $onlineFile,
    json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

/* Long Poll */

ignore_user_abort(true);
set_time_limit(190);

$start = time();

while ((time() - $start) < 180) {

    clearstatcache();

    // اگر اتفاقی افتاد اینجا پاسخ بده
    // مثال:
    // if (file_exists(DATA_DIR . "event.flag")) {
    //     echo "EVENT";
    //     exit;
    // }

    sleep(1);
}

echo "TIMEOUT";