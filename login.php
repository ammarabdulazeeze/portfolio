<?php
session_start();
require 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ? AND password = ?");
    $stmt->execute([$username, $password]);
    
    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch();
        $_SESSION['user_id'] = $user['id'];
        header("Location: admin/dashboard.php");
        exit();
    } else {
        $error = "بيانات الدخول غير صحيحة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | لوحة تحكم المهندس عمار </title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-logo">
            <i class="fas fa-user-lock" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
            <h1 class="login-title">تسجيل الدخول</h1>
            <p style="color: var(--text);">لوحة تحكم المهندس عمار</p>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="alert" style="background: #FFEBEE; color: #C62828; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="login-form">
            <div class="form-group">
                <label for="username" class="form-label">
                    <i class="fas fa-user"></i> اسم المستخدم
                </label>
                <input type="text" id="username" name="username" class="form-input" required autocomplete="off">
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-key"></i> كلمة المرور
                </label>
                <input type="password" id="password" name="password" class="form-input" required autocomplete="new-password">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                <i class="fas fa-sign-in-alt"></i> دخول
            </button>
        </form>
        
        <div style="margin-top: 2rem; text-align: center;">
            <a href="../index.php" style="color: var(--primary); text-decoration: none;">
                <i class="fas fa-arrow-right"></i> العودة إلى الصفحة الرئيسية
            </a>
        </div>
    </div>
</body>
</html>