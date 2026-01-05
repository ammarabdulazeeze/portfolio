<?php
require 'includes/config.php';
$works = $db->query("SELECT * FROM works ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> معرض أعمال المهندس عمار | تصميمات وإبداعات </title>
    <meta name="description" content="معرض أعمال المهندس عمار يقدم أحدث التصاميم والإنجازات المتميزة">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="header-wrapper">
        <div class="container">
            <h1 class="engineer-title"> المهندس <span> عمار  </span></h1>
            <p class="tagline">إبداع هندسي يتجاوز الحدود</p>
            
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="login.php" class="btn btn-secondary" style="margin-top: 1.5rem;">
                    <i class="fas fa-lock"></i>دخول المهندس عمار
                </a>
            <?php else: ?>
                <a href="admin/dashboard.php" class="btn btn-secondary" style="margin-top: 1.5rem;">
                    <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                </a>
            <?php endif; ?>
        </div>
    </div>

    <main>
        <div class="portfolio-grid">
            <?php foreach ($works as $work): ?>
            <div class="portfolio-card">
                <img src="images/<?= htmlspecialchars($work['image_url']) ?>" 
                     alt="<?= htmlspecialchars($work['title']) ?>" 
                     class="portfolio-image">
                <div class="portfolio-content">
                    <?php if(!empty($work['category'])): ?>
                        <span class="portfolio-category"><?= htmlspecialchars($work['category']) ?></span>
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($work['title']) ?></h3>
                    <p><?= htmlspecialchars($work['description']) ?></p>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="admin-actions" style="margin-top: 1rem;">
                        <a href="admin/edit_work.php?id=<?= $work['id'] ?>" class="btn btn-primary" style="padding: 0.5rem 1rem;">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <a href="admin/delete_work.php?id=<?= $work['id'] ?>" 
                           class="btn btn-secondary" style="padding: 0.5rem 1rem;"
                           onclick="return confirm('هل أنت متأكد من الحذف؟')">
                            <i class="fas fa-trash"></i> حذف
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-links">
                <a href="#" class="footer-link">عن المهندس</a>
                <a href="#" class="footer-link">اتصل بنا</a>
                <a href="#" class="footer-link">الشروط والأحكام</a>
            </div>
            <p>جميع الحقوق محفوظة &copy; معرض أعمال المهندس عمار <?= date('Y') ?></p>
            <div class="social-links" style="margin-top: 1rem;">
                <a href="#" style="color: white; margin: 0 0.5rem;"><i class="fab fa-twitter fa-lg"></i></a>
                <a href="#" style="color: white; margin: 0 0.5rem;"><i class="fab fa-linkedin fa-lg"></i></a>
                <a href="#" style="color: white; margin: 0 0.5rem;"><i class="fab fa-behance fa-lg"></i></a>
            </div>
        </div>
    </footer>

    <script>
        
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.portfolio-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>