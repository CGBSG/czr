<?php
// SetCommand.php
require_once 'config.php';

if (!isset($_GET['androidId']) || !isset($_GET['Command'])) {
    die('Missing androidId or Command');
}

$androidId = trim($_GET['androidId']);
$command   = trim($_GET['Command']);
$deviceDir = DATA_DIR . $androidId . '/';

if (!file_exists($deviceDir)) {
    mkdir($deviceDir, 0755, true);
}

// نوشتن دستور در Command.txt (بازنویسی می‌شود)
file_put_contents($deviceDir . 'Command.txt', $command);

echo 'OK';