<?php
include 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);
    $name = $_POST['name'];
    $email = $_POST['email'];

    $check_sql = "SELECT * FROM users WHERE username = ? OR email =?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ss",$username,$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        $error = "ชื่อผู้ใช้หรืออีเมลนี้มีอยู่แล้วในระบบ";
    }
    else{
        $insert_sql = "INSERT INTO users (username,password,name,email) VALUES(?,?,?,?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt ->bind_param("ssss",$username,$password,$name,$email);

        if($stmt->execute()) {
            $success = "ลงทะเบียนสำเร็จ! คูณสามารถเข้าสู่ระบบได้ ";
            header("refresh:2; url=login.php");
        }
        else{
            $error = "เกิดข้อผิดพลาดในการลงทะเบียน" . $conn->error;
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียน</title>
    <!-- <link rel="stylesheet" href="styles-register.css"> -->
  
</head>
<body>
    <div class="container">
        <h2>ลงทะเบียน</h2>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label for="username">ชื่อผู้ใช้:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">รหัสผ่าน:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="name">ชื่อ-สกุล:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">อีเมล:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <button type="submit">ลงทะเบียน</button>
        </form>
        
        <div class="login-link">
            มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a>
        </div>
    </div>
</body>
</html>