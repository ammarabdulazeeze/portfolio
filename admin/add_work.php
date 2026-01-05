<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';            //روابط تضمين الملفات
require_once '../includes/functions.php';
redirectIfNotLoggedIn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $category = sanitizeInput($_POST['category']);
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../images/';
        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $stmt = $db->prepare("INSERT INTO works (title, description, image_url, category) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $description, $fileName, $category]);
            
            header("Location: dashboard.php?success=1");
            exit();
        } else {
            $error = "حدث خطأ أثناء رفع الصورة";
        }
    } else {
        $error = "الرجاء اختيار صورة صالحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة عمل جديد | لوحة التحكم</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="admin-container">
        
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <h2>المهندس عمار</h2>
                <p>لوحة التحكم</p>
            </div>
            
            <ul class="admin-menu">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i>الرئيسية</a></li>
                <li><a href="add_work.php" class="active"><i class="fas fa-plus-circle"></i>إضافة عمل</a></li>
                <li><a href="../index.php"><i class="fas fa-eye"></i>عرض الموقع</a></li>
                <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i>تسجيل الخروج</a></li>
            </ul>
        </aside>

        
        <main class="admin-main">
            <div class="admin-header">
                <h1 class="admin-title">إضافة عمل جديد</h1>
                <a href="dashboard.php" class="admin-btn btn-add">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert alert-error">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form class="admin-form" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title" class="form-label">عنوان العمل</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">وصف العمل</label>
                    <textarea id="description" name="description" class="form-control" rows="5" required></textarea>
                </div>

                <div class="form-group">
                    <label for="category" class="form-label">التصنيف (اختياري)</label>
                    <input type="text" id="category" name="category" class="form-control">
                </div>

                <div class="form-group">
                    <label for="image" class="form-label">صورة العمل</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                    <small>اختر صورة واضحة وجذابة للعمل</small>
                </div>

                <button type="submit" class="admin-btn btn-add" style="width: 100%; padding: 1rem;">
                    <i class="fas fa-save"></i> حفظ العمل
                </button>
            </form>
        </main>
    </div>
</body>
</html>