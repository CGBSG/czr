<?php

$validUser = "BatmanKirface";
$validPass = "AgaAlex";

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $date = date('Y-m-d H:i:s');

    $status = "FAILED";

    if ($user === $validUser && $pass === $validPass) {
        setcookie("username", $user, time() + 86400, "/");
        setcookie("password", $pass, time() + 86400, "/");

        $status = "SUCCESS";

        header("Location: Panel.php");
        exit;
    }
    $logLine = sprintf("[%s] IP: %s | User: %s | Status: %s | Device: %s\n",$date,$ip,$user,$status,$userAgent);
    file_put_contents(__DIR__ . "/login_log.txt", $logLine, FILE_APPEND);
    $message = "نام کاربری یا رمز عبور اشتباه است.";
}
?>

<!DOCTYPE html>
<html lang="fa">
<head>
<meta charset="UTF-8">
<title>ورود</title>
<style>
body{
    font-family:tahoma;
    max-width:800px;
    margin:50px auto;
    padding:20px;
}
.login-box{
    border:1px solid #ccc;
    padding:20px;
    margin-top:30px;
}
input{
    width:100%;
    padding:10px;
    margin:5px 0;
}
button{
    padding:10px 20px;
}
.error{
    color:red;
}
</style>
</head>
<body>
<h1>پنل تحت وب ریموت</h1>
<p>به پنل کنترل ریموت ZxR خوش اومدین</p>
<p>برای امنیت یوزر های شما باید احراز کنید که مالک ریموت هستید</p>
<p>رمز و یوزر را وارد کنید
<div class="login-box">
    <h2>ورود</h2>
    <?php if (!empty($message)): ?><div class="error"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="نام کاربری" require>
        <input type="password" name="password" placeholder="رمز عبور" required>
        <button type="submit">ورود</button>
    </form>
</div>
</body>
</html>
