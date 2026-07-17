<?php
// ==============================================
// SUPER FILE MANAGER - نسخه کامل نهایی
// دانلود فایل + مرتب‌سازی (پوشه اول) + گرافیک پیشرفته
// ==============================================

$basePath = isset($_GET['path']) ? $_GET['path'] : getcwd();
$currentPath = realpath($basePath);
if ($currentPath === false) $currentPath = getcwd();

// دانلود فایل
if (isset($_GET['download'])) {
    $file = $currentPath . '/' . $_GET['download'];
    if (is_file($file)) {
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    }
}

// ساخت فایل جدید
if (isset($_POST['create_file'])) {
    $newFile = $currentPath . '/' . $_POST['file_name_new'];
    if (!empty($_POST['file_name_new']) && !file_exists($newFile)) {
        file_put_contents($newFile, $_POST['file_content_new'] ?? '');
    }
    header("Location: ?path=" . urlencode($currentPath));
    exit;
}

// حذف
if (isset($_POST['delete_file'])) {
    $target = $currentPath . '/' . $_POST['file_to_delete'];
    if (is_file($target)) unlink($target);
    elseif (is_dir($target)) rmdir($target);
    header("Location: ?path=" . urlencode($currentPath));
    exit;
}

// ساخت پوشه
if (isset($_POST['create_dir'])) {
    $newDir = $currentPath . '/' . $_POST['dir_name'];
    if (!empty($_POST['dir_name']) && !file_exists($newDir)) mkdir($newDir, 0777, true);
    header("Location: ?path=" . urlencode($currentPath));
    exit;
}

// آپلود
if (isset($_FILES['upload_file'])) {
    move_uploaded_file($_FILES['upload_file']['tmp_name'], $currentPath . '/' . $_FILES['upload_file']['name']);
    header("Location: ?path=" . urlencode($currentPath));
    exit;
}

// ذخیره ویرایش
if (isset($_POST['save_file'])) {
    file_put_contents($currentPath . '/' . $_POST['file_name'], $_POST['file_content']);
    header("Location: ?path=" . urlencode($currentPath));
    exit;
}

$editFile = isset($_GET['edit']) ? $_GET['edit'] : null;
$editContent = '';
if ($editFile) {
    $editPath = $currentPath . '/' . $editFile;
    if (is_file($editPath)) $editContent = file_get_contents($editPath);
}

// گرفتن لیست فایل‌ها و مرتب‌سازی: اول پوشه‌ها، بعد فایل‌ها، هرکدام به ترتیب نام
$items = scandir($currentPath);
if ($items === false) $items = [];

$folders = [];
$files = [];
foreach ($items as $item) {
    if ($item == '.' || $item == '..') continue;
    if (is_dir($currentPath . '/' . $item)) {
        $folders[] = $item;
    } else {
        $files[] = $item;
    }
}
sort($folders, SORT_NATURAL | SORT_FLAG_CASE);
sort($files, SORT_NATURAL | SORT_FLAG_CASE);
$sortedItems = array_merge($folders, $files);
?>

<!DOCTYPE html>
<html dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>🔥 NEBULA FILE MANAGER - نسخه حرفه‌ای</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: radial-gradient(ellipse at 30% 40%, #0a0f2a, #02010a);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', monospace;
            padding: 20px;
            color: #e0f0ff;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* انیمیشن شناور */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        
        /* کارت‌های شیشه‌ای */
        .card {
            background: rgba(8, 18, 38, 0.75);
            backdrop-filter: blur(14px);
            border-radius: 24px;
            border: 1px solid rgba(0, 255, 255, 0.3);
            padding: 24px;
            margin-bottom: 24px;
            transition: all 0.3s ease;
            animation: float 6s ease-in-out infinite;
        }
        
        .card:hover {
            border-color: rgba(0, 255, 255, 0.8);
            box-shadow: 0 8px 32px rgba(0, 255, 255, 0.15);
        }
        
        h1 {
            font-size: 2rem;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #0ff, #a55cff, #ff66cc);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: gradientShift 4s ease infinite;
        }
        
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        h2, h3 {
            margin-bottom: 16px;
            color: #8ecaff;
            font-size: 1.3rem;
        }
        
        .path-box {
            background: rgba(1, 10, 26, 0.9);
            padding: 16px;
            border-radius: 20px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            word-break: break-all;
            border-left: 4px solid #0ff;
        }
        
        .flex-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }
        
        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        input, textarea, button, select {
            background: #021a2a;
            color: #0ff;
            border: 1px solid #0ff;
            border-radius: 40px;
            padding: 10px 18px;
            font-size: 0.9rem;
            font-family: inherit;
            outline: none;
            transition: all 0.2s;
        }
        
        input:focus, textarea:focus {
            box-shadow: 0 0 12px cyan;
            border-color: #0ff;
            background: #031f2f;
        }
        
        button {
            cursor: pointer;
            background: linear-gradient(135deg, #0a3a4a, #021a2a);
            font-weight: bold;
            transition: all 0.3s;
        }
        
        button:hover {
            background: linear-gradient(135deg, #0ff, #2a6f8f);
            color: #000;
            transform: scale(1.02);
            box-shadow: 0 0 15px cyan;
        }
        
        .btn-danger {
            border-color: #ff44aa;
            color: #ff88cc;
        }
        
        .btn-danger:hover {
            background: #ff44aa;
            color: white;
        }
        
        .btn-success {
            border-color: #44ff88;
            color: #88ffaa;
        }
        
        /* جدول حرفه‌ای */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 20px;
            background: rgba(1, 10, 26, 0.5);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 255, 255, 0.2);
        }
        
        th {
            background: rgba(0, 255, 255, 0.1);
            color: #0ff;
            font-weight: bold;
            font-size: 0.9rem;
        }
        
        tr:hover {
            background: rgba(0, 255, 255, 0.05);
        }
        
        .folder-row {
            background: rgba(100, 255, 200, 0.03);
        }
        
        .folder-name {
            color: #88ffaa;
            font-weight: bold;
            font-size: 1rem;
        }
        
        .file-name {
            color: #7ac7ff;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .action-btn {
            background: none;
            border: none;
            padding: 5px 10px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: 0.2s;
            border-radius: 20px;
        }
        
        .action-btn:hover {
            background: rgba(0, 255, 255, 0.2);
            transform: scale(1.05);
        }
        
        .icon {
            margin-right: 8px;
        }
        
        /* ادیتور پیشرفته */
        .editor-area {
            width: 100%;
            background: #0a0e1a;
            color: #e0f0ff;
            border-radius: 16px;
            padding: 18px;
            font-family: 'Fira Code', 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.6;
            border: 1px solid cyan;
            resize: vertical;
        }
        
        /* دکمه‌های سریع */
        .quick-btns {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        
        .badge {
            display: inline-block;
            background: rgba(0, 255, 255, 0.15);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
        }
        
        /* موبایل */
        @media (max-width: 768px) {
            body { padding: 12px; }
            .card { padding: 16px; }
            h1 { font-size: 1.4rem; }
            th, td { padding: 10px 8px; font-size: 0.75rem; }
            .action-buttons { gap: 5px; }
            .action-btn { padding: 4px 8px; font-size: 0.7rem; }
            input, button { padding: 8px 12px; font-size: 0.8rem; }
        }
        
        hr {
            border-color: rgba(0, 255, 255, 0.3);
            margin: 15px 0;
        }
        
        footer {
            text-align: center;
            font-size: 11px;
            opacity: 0.7;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- هدر -->
    <div class="card">
        <div class="flex-between">
            <div>
                <h1><i class="fas fa-cloud-upload-alt icon"></i> NEBULA FILE MANAGER</h1>
                <div class="badge"><i class="fas fa-infinity"></i> بدون محدودیت | دسترسی کامل به سیستم</div>
            </div>
            <div class="badge">
                <i class="fas fa-mobile-alt"></i> موبایل ریسپانسیو
            </div>
        </div>
        
        <div class="path-box" style="margin-top: 18px;">
            <i class="fas fa-folder-open"></i> <strong>مسیر فعلی:</strong>
            <code><?= htmlspecialchars($currentPath) ?></code>
            <div class="flex-row" style="margin-top: 12px;">
                <form method="GET" style="flex: 1; display: flex; gap: 8px; flex-wrap: wrap;">
                    <input type="text" name="path" value="<?= htmlspecialchars($currentPath) ?>" style="flex: 3;" placeholder="/home/user یا C:/xampp ...">
                    <button type="submit"><i class="fas fa-location-arrow"></i> برو</button>
                </form>
            </div>
            <div class="quick-btns">
                <a href="?path=<?= urlencode(dirname($currentPath)) ?>"><button type="button"><i class="fas fa-level-up-alt"></i> بالاتر</button></a>
                <a href="?path=<?= urlencode(getcwd()) ?>"><button type="button"><i class="fas fa-home"></i> ریشه پروژه</button></a>
                <?php if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN'): ?>
                    <a href="?path=C:/"><button type="button"><i class="fab fa-windows"></i> C:</button></a>
                    <a href="?path=D:/"><button type="button"><i class="fas fa-hdd"></i> D:</button></a>
                <?php else: ?>
                    <a href="?path=/"><button type="button"><i class="fab fa-linux"></i> ریشه /</button></a>
                    <a href="?path=/home"><button type="button"><i class="fas fa-user"></i> /home</button></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ابزارها -->
    <div class="card">
        <div style="display: flex; flex-wrap: wrap; gap: 24px;">
            <div style="flex: 1; min-width: 200px;">
                <h3><i class="fas fa-folder-plus"></i> ساخت پوشه</h3>
                <form method="POST" class="flex-row">
                    <input type="text" name="dir_name" placeholder="نام پوشه" required style="flex: 2;">
                    <button type="submit" name="create_dir"><i class="fas fa-plus"></i> ساخت</button>
                </form>
            </div>
            <div style="flex: 2; min-width: 250px;">
                <h3><i class="fas fa-file-alt"></i> ساخت فایل جدید</h3>
                <form method="POST">
                    <input type="text" name="file_name_new" placeholder="نام فایل (مثل index.php)" required style="width: 100%; margin-bottom: 8px;">
                    <textarea name="file_content_new" rows="2" placeholder="محتوای اولیه (اختیاری)" style="width: 100%; border-radius: 20px;"></textarea>
                    <button type="submit" name="create_file" style="margin-top: 8px;"><i class="fas fa-plus-circle"></i> ایجاد فایل</button>
                </form>
            </div>
            <div style="flex: 1; min-width: 200px;">
                <h3><i class="fas fa-upload"></i> آپلود فایل</h3>
                <form method="POST" enctype="multipart/form-data" class="flex-row">
                    <input type="file" name="upload_file" required>
                    <button type="submit"><i class="fas fa-cloud-upload-alt"></i> آپلود</button>
                </form>
            </div>
        </div>
    </div>

    <!-- ادیتور یا لیست فایل‌ها -->
    <?php if ($editFile): ?>
        <div class="card">
            <div class="flex-between">
                <h2><i class="fas fa-edit"></i> ویرایش فایل: <span style="color:#aaffdd;"><?= htmlspecialchars($editFile) ?></span></h2>
                <a href="?path=<?= urlencode($currentPath) ?>"><button type="button"><i class="fas fa-arrow-left"></i> بازگشت</button></a>
            </div>
            <form method="POST">
                <input type="hidden" name="file_name" value="<?= htmlspecialchars($editFile) ?>">
                <textarea name="file_content" class="editor-area" rows="22" spellcheck="false"><?= htmlspecialchars($editContent) ?></textarea>
                <div style="margin-top: 18px;">
                    <button type="submit" name="save_file"><i class="fas fa-save"></i> ذخیره تغییرات</button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <h3><i class="fas fa-list"></i> لیست فایل‌ها و پوشه‌ها</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th><i class="fas fa-tag"></i> نوع</th>
                            <th><i class="fas fa-font"></i> نام</th>
                            <th><i class="fas fa-weight-hanging"></i> اندازه</th>
                            <th><i class="fas fa-tools"></i> عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sortedItems as $item): ?>
                            <?php 
                                $fullPath = $currentPath . '/' . $item;
                                $isDir = is_dir($fullPath);
                                $size = $isDir ? '—' : number_format(filesize($fullPath)) . ' B';
                                $icon = $isDir ? '<i class="fas fa-folder" style="color:#88ffaa;"></i>' : '<i class="fas fa-file" style="color:#7ac7ff;"></i>';
                            ?>
                            <tr class="<?= $isDir ? 'folder-row' : '' ?>">
                                <td><?= $icon ?> <?= $isDir ? 'پوشه' : 'فایل' ?></td>
                                <td>
                                    <?php if ($isDir): ?>
                                        <a href="?path=<?= urlencode($fullPath) ?>" class="folder-name"><?= htmlspecialchars($item) ?></a>
                                    <?php else: ?>
                                        <a href="?path=<?= urlencode($currentPath) ?>&edit=<?= urlencode($item) ?>" class="file-name"><?= htmlspecialchars($item) ?></a>
                                    <?php endif; ?>
                                </td>
                                <td><?= $size ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if (!$isDir): ?>
                                            <a href="?path=<?= urlencode($currentPath) ?>&edit=<?= urlencode($item) ?>">
                                                <button type="button" class="action-btn" title="ویرایش"><i class="fas fa-edit"></i> ویرایش</button>
                                            </a>
                                            <a href="?path=<?= urlencode($currentPath) ?>&download=<?= urlencode($item) ?>">
                                                <button type="button" class="action-btn" title="دانلود"><i class="fas fa-download"></i> دانلود</button>
                                            </a>
                                        <?php endif; ?>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('حذف <?= htmlspecialchars($item) ?> ؟');">
                                            <input type="hidden" name="file_to_delete" value="<?= htmlspecialchars($item) ?>">
                                            <button type="submit" name="delete_file" class="action-btn btn-danger" title="حذف"><i class="fas fa-trash-alt"></i> حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($sortedItems)): ?>
                            <tr><td colspan="4" style="text-align: center; padding: 40px;">📂 پوشه خالی است</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="badge" style="margin-top: 15px;">
                <i class="fas fa-sort-alpha-down"></i> مرتب‌سازی: اول پوشه‌ها | سپس فایل‌ها | به ترتیب نام
            </div>
        </div>
    <?php endif; ?>

    <footer>
        <i class="fas fa-shield-alt"></i> دسترسی کامل به سیستم | دانلود فایل | ساخت فایل/پوشه | ادیتور پیشرفته
        <br>
        <span style="color: #ff88aa;">⚠️ فقط برای لوکال هاست و تست امنیتی</span>
    </footer>
</div>
</body>
</html>