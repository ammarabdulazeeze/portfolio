<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
require_once '../includes/functions.php';
redirectIfNotLoggedIn();

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$workId = $_GET['id'];
$work = $db->query("SELECT * FROM works WHERE id = $workId")->fetch();

if (!$work) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $category = sanitizeInput($_POST['category']);
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../images/';
        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            
            if (file_exists($uploadDir . $work['image_url'])) {
                unlink($uploadDir . $work['image_url']);
            }
            
            $stmt = $db->prepare("UPDATE works SET title = ?, description = ?, image_url = ?, category = ? WHERE id = ?");
            $stmt->execute([$title, $description, $fileName, $category, $workId]);
        } else {
            $error = "حدث خطأ أثناء رفع الصورة";
        }
    } else {
        
        $stmt = $db->prepare("UPDATE works SET title = ?, description = ?, category = ? WHERE id = ?");
        $stmt->execute([$title, $description, $category, $workId]);
    }
    
    header("Location: dashboard.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل العمل | لوحة التحكم</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="admin-container">
        
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <h2>المهندسة مايا</h2>
                <p>لوحة التحكم</p>
            </div>
            
            <ul class="admin-menu">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i>الرئيسية</a></li>
                <li><a href="add_work.php"><i class="fas fa-plus-circle"></i>إضافة عمل</a></li>
                <li><a href="../index.php"><i class="fas fa-eye"></i>عرض الموقع</a></li>
                <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i>تسجيل الخروج</a></li>
            </ul>
        </aside>

        
        <main class="admin-main">
            <div class="admin-header">
                <h1 class="admin-title">تعديل العمل</h1>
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
                    <input type="text" id="title" name="title" class="form-control" value="<?= htmlspecialchars($work['title']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">وصف العمل</label>
                    <textarea id="description" name="description" class="form-control" rows="5" required><?= htmlspecialchars($work['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="category" class="form-label">التصنيف (اختياري)</label>
                    <input type="text" id="category" name="category" class="form-control" value="<?= htmlspecialchars($work['category']) ?>">
                </div>

                <div class="form-group">
                    <label for="image" class="form-label">صورة جديدة (اختياري)</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    
                    <div class="current-image" style="margin-top: 1rem;">
                        <p>الصورة الحالية:</p>
                        <img src="../images/<?= htmlspecialchars($work['image_url']) ?>" alt="الصورة الحالية" style="max-width: 300px; border: 1px solid #ddd; padding: 5px; background: white;">
                    </div>
                </div>

                <button type="submit" class="admin-btn btn-add" style="width: 100%; padding: 1rem;">
                    <i class="fas fa-save"></i> حفظ التعديلات
                </button>
            </form>
        </main>
    </div>
</body>
</html>