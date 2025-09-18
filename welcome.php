<?php
session_start();

// ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ยินดีต้อนรับ</title>
    <link rel="stylesheet" href="styles_welcome.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=account_circle" />
</head>
<body>
    <div class="container">
        <h2>ยินดีต้อนรับ</h2>
        
        <div class="user-info">
            <p>สวัสดี, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
            <p>ชื่อผู้ใช้: <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>
        
        <a href="logout.php" class="logout-btn">ออกจากระบบ</a>
    </div>
</body>
</html>