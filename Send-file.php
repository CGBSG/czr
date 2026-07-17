<?php
// Send-file.php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Only POST allowed");
}

$androidId = $_POST["androidId"] ?? null;
$fileType  = $_POST["file"] ?? null;
$datafile  = $_POST["datafile"] ?? null;

if (!$androidId || !$fileType || $datafile === null) {
    die("Missing parameters");
}

$deviceDir = DATA_DIR . $androidId . "/";
if (!file_exists($deviceDir)) {
    mkdir($deviceDir, 0755, true);
}

$fileName = "";
if ($fileType === "sms") {
    $fileName = "Sms-" . $androidId . ".txt";
} elseif ($fileType === "contacts") {
    $fileName = "Contacts-" . $androidId . ".txt";
} elseif ($fileType === "apps") {
    $fileName = "AppList.txt";
} else {
    die("Invalid file type");
}

// ذخیره فایل
file_put_contents($deviceDir . $fileName, $datafile);

echo "OK";