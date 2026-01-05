<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
redirectIfNotLoggedIn();

$works = $db->query("SELECT * FROM works ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | المهندسة مايا</title>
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
                <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i>الرئيسية</a></li>
                <li><a href="add_work.php"><i class="fas fa-plus-circle"></i>إضافة عمل</a></li>
                <li><a href="../index.php"><i class="fas fa-eye"></i>عرض الموقع</a></li>
                <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i>تسجيل الخروج</a></li>
            </ul>
        </aside>

        
        <main class="admin-main">
            <div class="admin-header">
                <h1 class="admin-title">الأعمال المضافة</h1>
                <a href="add_work.php" class="admin-btn btn-add">
                    <i class="fas fa-plus"></i> إضافة جديد
                </a>
            </div>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    تم تنفيذ العملية بنجاح!
                </div>
            <?php endif; ?>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>العنوان</th>
                        <th>التصنيف</th>
                        <th>التاريخ</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($works as $work): ?>
                    <tr>
                        <td><img src="../images/<?= htmlspecialchars($work['image_url']) ?>" class="thumbnail" alt="صورة العمل"></td>
                        <td><?= htmlspecialchars($work['title']) ?></td>
                        <td><?= htmlspecialchars($work['category'] ?? '--') ?></td>
                        <td><?= date('Y-m-d', strtotime($work['created_at'])) ?></td>
                        <td>
                            <a href="edit_work.php?id=<?= $work['id'] ?>" class="admin-btn btn-edit">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                            <a href="delete_work.php?id=<?= $work['id'] ?>" class="admin-btn btn-delete" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                <i class="fas fa-trash"></i> حذف
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>