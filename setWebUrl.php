<?php
// setWebUrl.php
require_once 'config.php';

if (!isset($_GET['url'])) {
    die('Missing url');
}

$url = trim($_GET['url']);
// اعتبارسنجی ساده
if (filter_var($url, FILTER_VALIDATE_URL) === false) {
    die('Invalid URL');
}

file_put_contents(DATA_DIR . 'url.txt', $url);

echo 'OK - URL updated';